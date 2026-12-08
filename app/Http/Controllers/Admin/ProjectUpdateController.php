<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendProjectUpdateNotification;
use App\Models\ActivityProgressHistory;
use App\Models\NotificationLog;
use App\Models\Project;
use App\Models\ProjectActivity;
use App\Models\ProjectProgress;
use App\Models\ProjectUpdate;
use App\Services\ProjectReportLinkService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;
use Throwable;

class ProjectUpdateController extends Controller
{
    public function index(Project $project): View
    {
        return view('admin.updates.index', ['project' => $project, 'updates' => $project->updates()->with(['creator', 'activity', 'category', 'attachments', 'notification'])->paginate(15)]);
    }

    public function create(Project $project): View
    {
        return view('admin.updates.create', ['project' => $project, 'update' => new ProjectUpdate(), 'categories' => $project->categories()->with('activities')->get()]);
    }

    public function store(Request $request, Project $project): RedirectResponse
    {
        $data = $this->validated($request, $project);
        $record = DB::transaction(function () use ($request, $project, $data) {
            $update = $project->updates()->create($this->payload($data) + ['created_by' => $request->user()->id, 'status' => 'draft']);
            $this->storeAttachments($request, $update);
            return $update;
        });

        return redirect()->route('admin.projects.updates.edit', [$project, $record])->with('success', 'Project update saved as draft.');
    }

    public function edit(Project $project, ProjectUpdate $update): View
    {
        $this->assertProject($project, $update);
        abort_unless(in_array($update->status, ['draft', 'rejected'], true), 403, 'Only draft or rejected updates can be edited.');
        return view('admin.updates.edit', ['project' => $project, 'update' => $update->load('attachments'), 'categories' => $project->categories()->with('activities')->get()]);
    }

    public function update(Request $request, Project $project, ProjectUpdate $update): RedirectResponse
    {
        $this->assertProject($project, $update);
        abort_unless(in_array($update->status, ['draft', 'rejected'], true), 403);
        $data = $this->validated($request, $project);
        DB::transaction(function () use ($request, $update, $data) {
            $locked = ProjectUpdate::query()->whereKey($update->id)->lockForUpdate()->firstOrFail();
            if (!in_array($locked->status, ['draft', 'rejected'], true)) {
                throw ValidationException::withMessages(['status' => 'Only draft or rejected updates can be edited.']);
            }
            $locked->update($this->payload($data) + ['status' => 'draft', 'review_note' => null, 'rejected_at' => null]);
            $this->storeAttachments($request, $locked);
        });
        return redirect()->route('admin.projects.updates.index', $project)->with('success', 'Draft updated successfully.');
    }

    public function submit(Project $project, ProjectUpdate $update): RedirectResponse
    {
        $this->assertProject($project, $update);
        DB::transaction(function () use ($update) {
            $locked = ProjectUpdate::query()->whereKey($update->id)->lockForUpdate()->firstOrFail();
            if (!in_array($locked->status, ['draft', 'rejected'], true)) {
                throw ValidationException::withMessages(['status' => 'Only draft or rejected updates can be submitted.']);
            }
            if ($locked->update_type === 'progress' && (!$locked->project_activity_id || $locked->proposed_completion === null)) {
                throw ValidationException::withMessages(['project_activity_id' => 'A progress update must reference an activity and proposed completion percentage.']);
            }
            $locked->update(['status' => 'pending', 'submitted_at' => now(), 'review_note' => null]);
        });
        return back()->with('success', 'Update submitted for review. Official progress has not changed.');
    }

    public function publish(Project $project, ProjectUpdate $update): RedirectResponse
    {
        $this->assertProject($project, $update);
        $reportUrl = app(ProjectReportLinkService::class)->currentUrl($project);
        if (config('project-reporting.secure_url') && $reportUrl === '') {
            throw ValidationException::withMessages(['status' => 'A usable secure Director report link is required before publishing. Rotate the project report link, then try again.']);
        }

        $notification = DB::transaction(function () use ($project, $update, $reportUrl) {
            $locked = ProjectUpdate::query()->whereKey($update->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== 'published' && $locked->status !== 'pending') {
                throw ValidationException::withMessages(['status' => 'Only pending updates can be published.']);
            }

            if ($locked->status !== 'published') {
                if ($locked->update_type === 'progress') {
                    $activity = ProjectActivity::query()->where('project_id', $project->id)->whereKey($locked->project_activity_id)->lockForUpdate()->firstOrFail();
                    if ((int) $activity->project_progress_id !== (int) $locked->project_progress_id) {
                        throw ValidationException::withMessages(['project_activity_id' => 'The selected activity does not belong to the selected category.']);
                    }
                    if ($locked->progress_applied_at || ActivityProgressHistory::where('project_update_id', $locked->id)->exists()) {
                        throw ValidationException::withMessages(['status' => 'Progress for this update has already been applied.']);
                    }
                    $previous = (float) $activity->completion_percentage;
                    $next = (float) $locked->proposed_completion;
                    $activity->update([
                        'completion_percentage' => number_format($next, 2, '.', ''),
                        'status' => ProjectActivity::statusForCompletion($next, $activity->status),
                    ]);
                    ActivityProgressHistory::create([
                        'project_id' => $project->id,
                        'project_activity_id' => $activity->id,
                        'project_update_id' => $locked->id,
                        'changed_by' => Auth::id(),
                        'previous_completion' => number_format($previous, 2, '.', ''),
                        'new_completion' => number_format($next, 2, '.', ''),
                        'applied_at' => now(),
                    ]);
                    $locked->progress_applied_at = now();
                }

                $locked->status = 'published';
                $locked->published_at = now();
                $locked->reviewed_by = Auth::id();
                $locked->save();
            }

            $notification = NotificationLog::firstOrCreate(
                ['project_update_id' => $locked->id, 'event' => 'update_published'],
                ['recipient' => $project->director_email, 'report_url' => $reportUrl, 'status' => 'pending']
            );
            if ($notification->status !== 'sent') {
                $notification->forceFill(['recipient' => $project->director_email, 'report_url' => $reportUrl])->save();
            }
            return $notification;
        });

        // Queue only after the publication transaction commits. Delivery failures never roll back progress.
        if (in_array($notification->status, ['pending', 'failed'], true)) {
            try {
                $notification->forceFill(['status' => 'queued', 'queued_at' => now(), 'failed_at' => null])->save();
                SendProjectUpdateNotification::dispatch($notification->id);
            } catch (Throwable $exception) {
                $notification->forceFill([
                    'status' => 'failed',
                    'failed_at' => now(),
                    'last_error' => mb_substr($exception->getMessage(), 0, 60000),
                ])->save();
            }
        }

        return redirect()->route('admin.projects.updates.index', $project)->with('success', 'Update published. Any proposed progress was applied once and recorded in history. Director email notification has been queued separately.');
    }

    public function retryNotification(Project $project, ProjectUpdate $update): RedirectResponse
    {
        $this->assertProject($project, $update);
        abort_unless($update->status === 'published', 404);
        $notification = $update->notification;
        abort_unless($notification && in_array($notification->status, ['pending', 'failed'], true), 403, 'This notification is not eligible for retry.');

        try {
            $notification->forceFill(['status' => 'queued', 'queued_at' => now(), 'failed_at' => null])->save();
            SendProjectUpdateNotification::dispatch($notification->id);
            return back()->with('success', 'Director email notification has been queued for retry.');
        } catch (Throwable $exception) {
            $notification->forceFill(['status' => 'failed', 'failed_at' => now(), 'last_error' => mb_substr($exception->getMessage(), 0, 60000)])->save();
            return back()->with('error', 'The notification could not be queued. Check queue configuration and retry again.');
        }
    }

    public function reject(Request $request, Project $project, ProjectUpdate $update): RedirectResponse
    {
        $this->assertProject($project, $update);
        $data = $request->validate(['review_note' => ['required', 'string', 'max:3000']]);
        $locked = DB::transaction(function () use ($update, $data) {
            $record = ProjectUpdate::whereKey($update->id)->lockForUpdate()->firstOrFail();
            if ($record->status !== 'pending') throw ValidationException::withMessages(['status' => 'Only pending updates can be rejected.']);
            $record->update(['status' => 'rejected', 'review_note' => $data['review_note'], 'reviewed_by' => Auth::id(), 'rejected_at' => now()]);
            return $record;
        });
        return back()->with('success', 'Update rejected. It has not changed official progress.');
    }

    public function destroy(Project $project, ProjectUpdate $update): RedirectResponse
    {
        $this->assertProject($project, $update);
        $paths = DB::transaction(function () use ($update) {
            $locked = ProjectUpdate::query()->whereKey($update->id)->lockForUpdate()->firstOrFail();
            if (!in_array($locked->status, ['draft', 'rejected'], true)) {
                abort(403, 'Pending or published updates cannot be deleted.');
            }
            $files = $locked->attachments->map(fn ($attachment) => [$attachment->disk, $attachment->path])->all();
            $locked->delete();
            return $files;
        });
        foreach ($paths as [$disk, $path]) Storage::disk($disk)->delete($path);
        return redirect()->route('admin.projects.updates.index', $project)->with('success', 'Update deleted.');
    }

    public function downloadAttachment(Project $project, ProjectUpdate $update, int $attachment)
    {
        $this->assertProject($project, $update);
        $file = $update->attachments()->whereKey($attachment)->firstOrFail();
        abort_unless(Storage::disk($file->disk)->exists($file->path), 404);
        return Storage::disk($file->disk)->download($file->path, $file->original_name);
    }

    public function history(Project $project): View
    {
        return view('admin.updates.history', ['project' => $project, 'histories' => $project->progressHistories()->with(['activity.category', 'update', 'activity'])->paginate(20)]);
    }

    private function validated(Request $request, Project $project): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string', 'max:30000'],
            'update_type' => ['required', Rule::in(array_keys(ProjectUpdate::TYPES))],
            'project_progress_id' => ['nullable', 'integer', Rule::exists('project_progress', 'id')->where('project_id', $project->id)],
            'project_activity_id' => ['nullable', 'integer', Rule::exists('project_activities', 'id')->where('project_id', $project->id)],
            'proposed_completion' => ['nullable', 'numeric', 'min:0', 'max:100', 'regex:/^\d{1,3}(\.\d{1,2})?$/'],
            'attachments' => ['nullable', 'array', 'max:10'],
            'attachments.*' => ['file', 'max:10240', 'mimes:pdf,jpg,jpeg,png,webp,doc,docx,xls,xlsx'],
        ], ['proposed_completion.regex' => 'Completion must have no more than two decimal places.']);

        if (!empty($validated['project_activity_id'])) {
            $activity = ProjectActivity::query()->where('project_id', $project->id)->findOrFail($validated['project_activity_id']);
            if (!empty($validated['project_progress_id']) && (int) $validated['project_progress_id'] !== (int) $activity->project_progress_id) {
                throw ValidationException::withMessages(['project_activity_id' => 'The selected activity does not belong to the selected category.']);
            }
            $validated['project_progress_id'] = $activity->project_progress_id;
        }
        if (($validated['update_type'] ?? null) === 'progress' && empty($validated['project_activity_id'])) {
            throw ValidationException::withMessages(['project_activity_id' => 'A progress update must be associated with an activity.']);
        }
        if (($validated['update_type'] ?? null) === 'progress' && !array_key_exists('proposed_completion', $validated)) {
            throw ValidationException::withMessages(['proposed_completion' => 'Enter the proposed completion percentage.']);
        }
        return $validated;
    }

    private function payload(array $data): array
    {
        return [
            'title' => $data['title'],
            'body' => $data['body'],
            'update_type' => $data['update_type'],
            'project_progress_id' => $data['project_progress_id'] ?? null,
            'project_activity_id' => $data['project_activity_id'] ?? null,
            'proposed_completion' => $data['update_type'] === 'progress' ? $data['proposed_completion'] : null,
        ];
    }

    private function storeAttachments(Request $request, ProjectUpdate $update): void
    {
        foreach ($request->file('attachments', []) as $file) {
            $path = $file->store('project-updates/' . $update->project_id . '/' . $update->id, 'local');
            $update->attachments()->create([
                'uploaded_by' => $request->user()->id,
                'original_name' => $file->getClientOriginalName(),
                'disk' => 'local',
                'path' => $path,
                'mime_type' => $file->getMimeType(),
                'size_bytes' => $file->getSize(),
            ]);
        }
    }

    private function assertProject(Project $project, ProjectUpdate $update): void
    {
        abort_unless((int) $update->project_id === (int) $project->id, 404);
    }
}
