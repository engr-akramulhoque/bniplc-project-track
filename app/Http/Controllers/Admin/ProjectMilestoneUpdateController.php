<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendMilestoneUpdateNotification;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\ProjectMilestoneUpdate;
use App\Models\MilestoneNotificationLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ProjectMilestoneUpdateController extends Controller
{
    public function index(Project $project, ProjectMilestone $milestone): View
    {
        $this->assertScope($project, $milestone);
        abort_unless($milestone->milestone_type === 'standalone', 404);

        return view('admin.milestones.updates.index', [
            'project' => $project,
            'milestone' => $milestone,
            'updates' => $milestone->updates()->with(['creator', 'reviewer', 'attachments', 'notificationLogs'])->paginate(15),
        ]);
    }

    public function create(Project $project, ProjectMilestone $milestone): View
    {
        $this->assertScope($project, $milestone);
        abort_unless($milestone->milestone_type === 'standalone', 404);

        return view('admin.milestones.updates.form', compact('project', 'milestone'))
            ->with('milestoneUpdate', new ProjectMilestoneUpdate(['proposed_completion' => $milestone->progress]));
    }

    public function store(Request $request, Project $project, ProjectMilestone $milestone): RedirectResponse
    {
        $this->assertScope($project, $milestone);
        abort_unless($milestone->milestone_type === 'standalone', 404);
        $data = $this->validateUpdate($request);
        unset($data['attachments']);

        $update = DB::transaction(function () use ($request, $milestone, $data) {
            $record = $milestone->updates()->create($data + ['created_by' => $request->user()->id, 'status' => 'draft']);
            $this->storeAttachments($request, $record);
            return $record;
        });

        return redirect()->route('admin.projects.milestones.updates.index', [$project, $milestone])->with('success', 'Milestone update saved as draft.');
    }

    public function edit(Project $project, ProjectMilestone $milestone, ProjectMilestoneUpdate $milestoneUpdate): View
    {
        $this->assertUpdateScope($project, $milestone, $milestoneUpdate);
        abort_unless(in_array($milestoneUpdate->status, ['draft', 'rejected'], true), 403);
        $milestoneUpdate->load('attachments');
        return view('admin.milestones.updates.form', compact('project', 'milestone', 'milestoneUpdate'));
    }

    public function update(Request $request, Project $project, ProjectMilestone $milestone, ProjectMilestoneUpdate $milestoneUpdate): RedirectResponse
    {
        $this->assertUpdateScope($project, $milestone, $milestoneUpdate);
        abort_unless(in_array($milestoneUpdate->status, ['draft', 'rejected'], true), 403);
        $data = $this->validateUpdate($request);
        unset($data['attachments']);
        DB::transaction(function () use ($request, $milestoneUpdate, $data) {
            $locked = ProjectMilestoneUpdate::query()->whereKey($milestoneUpdate->id)->lockForUpdate()->firstOrFail();
            abort_unless(in_array($locked->status, ['draft', 'rejected'], true), 403);
            $locked->update($data + ['status' => 'draft', 'review_note' => null, 'reviewed_at' => null]);
            $this->storeAttachments($request, $locked);
        });
        return redirect()->route('admin.projects.milestones.updates.index', [$project, $milestone])->with('success', 'Milestone update draft saved.');
    }

    public function destroy(Project $project, ProjectMilestone $milestone, ProjectMilestoneUpdate $milestoneUpdate): RedirectResponse
    {
        $this->assertUpdateScope($project, $milestone, $milestoneUpdate);
        abort_unless(in_array($milestoneUpdate->status, ['draft', 'rejected'], true), 403);
        $paths = DB::transaction(function () use ($milestoneUpdate) {
            $locked = ProjectMilestoneUpdate::query()->whereKey($milestoneUpdate->id)->lockForUpdate()->firstOrFail();
            abort_unless(in_array($locked->status, ['draft', 'rejected'], true), 403);
            $files = $locked->attachments->map(fn ($attachment) => [$attachment->disk, $attachment->path])->all();
            $locked->delete();
            return $files;
        });
        foreach ($paths as [$disk, $path]) {
            Storage::disk($disk)->delete($path);
        }
        return back()->with('success', 'Eligible milestone update deleted.');
    }

    public function submit(Project $project, ProjectMilestone $milestone, ProjectMilestoneUpdate $milestoneUpdate): RedirectResponse
    {
        $this->assertUpdateScope($project, $milestone, $milestoneUpdate);
        DB::transaction(function () use ($milestoneUpdate) {
            $locked = ProjectMilestoneUpdate::query()->whereKey($milestoneUpdate->id)->lockForUpdate()->firstOrFail();
            abort_unless(in_array($locked->status, ['draft', 'rejected'], true), 403);
            $locked->update(['status' => 'pending', 'submitted_at' => now(), 'review_note' => null, 'reviewed_at' => null]);
        });
        $this->queueNotification($project, $milestoneUpdate->fresh(), 'milestone_update_submitted');

        return back()->with('success', 'Milestone update submitted for review. Official completion is unchanged until approval.');
    }

    public function approve(Project $project, ProjectMilestone $milestone, ProjectMilestoneUpdate $milestoneUpdate): RedirectResponse
    {
        $this->assertUpdateScope($project, $milestone, $milestoneUpdate);

        $reviewerId = auth()->id();
        DB::transaction(function () use ($milestone, $milestoneUpdate, $reviewerId) {
            $lockedMilestone = ProjectMilestone::query()->whereKey($milestone->id)->lockForUpdate()->firstOrFail();
            $lockedUpdate = ProjectMilestoneUpdate::query()->whereKey($milestoneUpdate->id)->lockForUpdate()->firstOrFail();
            abort_unless($lockedMilestone->milestone_type === 'standalone' && $lockedUpdate->status === 'pending' && !$lockedUpdate->progress_applied_at, 403, 'Only unapplied pending standalone milestone updates can be approved.');
            $lockedUpdate->update([
                'status' => 'approved', 'reviewed_by' => $reviewerId, 'reviewed_at' => now(),
                'progress_applied_at' => now(),
            ]);
        });
        $event = (float) $milestoneUpdate->proposed_completion >= 100 ? 'milestone_completed' : 'milestone_approved';
        $this->queueNotification($project, $milestoneUpdate->fresh(), $event);

        return back()->with('success', 'Milestone update approved. Official milestone progress has been updated.');
    }

    public function reject(Request $request, Project $project, ProjectMilestone $milestone, ProjectMilestoneUpdate $milestoneUpdate): RedirectResponse
    {
        $this->assertUpdateScope($project, $milestone, $milestoneUpdate);
        $data = $request->validate(['review_note' => ['required', 'string', 'max:5000']]);
        DB::transaction(function () use ($milestoneUpdate, $data, $request) {
            $locked = ProjectMilestoneUpdate::query()->whereKey($milestoneUpdate->id)->lockForUpdate()->firstOrFail();
            abort_unless($locked->status === 'pending', 403);
            $locked->update($data + ['status' => 'rejected', 'reviewed_by' => $request->user()->id, 'reviewed_at' => now()]);
        });

        return back()->with('success', 'Milestone update rejected. Official progress is unchanged.');
    }

    public function retryNotification(Project $project, ProjectMilestone $milestone, ProjectMilestoneUpdate $milestoneUpdate, MilestoneNotificationLog $notification): RedirectResponse
    {
        $this->assertUpdateScope($project, $milestone, $milestoneUpdate);
        abort_unless((int) $notification->project_milestone_update_id === (int) $milestoneUpdate->id, 404);
        abort_unless(in_array($notification->status, ['pending', 'failed'], true), 403);
        try {
            $notification->update(['status' => 'queued', 'queued_at' => now(), 'failed_at' => null]);
            SendMilestoneUpdateNotification::dispatch($notification->id);
            return back()->with('success', 'Milestone notification queued for retry.');
        } catch (Throwable $exception) {
            $notification->update(['status' => 'failed', 'failed_at' => now(), 'last_error' => mb_substr($exception->getMessage(), 0, 60000)]);
            return back()->with('error', 'Notification could not be queued. Check the queue configuration and retry again.');
        }
    }

    public function download(Project $project, ProjectMilestone $milestone, ProjectMilestoneUpdate $milestoneUpdate, int $attachment): StreamedResponse
    {
        $this->assertUpdateScope($project, $milestone, $milestoneUpdate);
        abort_unless(in_array($milestoneUpdate->status, ['draft', 'pending', 'approved', 'rejected'], true), 404);
        $file = $milestoneUpdate->attachments()->whereKey($attachment)->firstOrFail();
        abort_unless(Storage::disk($file->disk)->exists($file->path), 404);

        return Storage::disk($file->disk)->download($file->path, $file->original_name);
    }

    private function queueNotification(Project $project, ProjectMilestoneUpdate $update, string $event): void
    {
        $notification = MilestoneNotificationLog::firstOrCreate(
            ['project_milestone_update_id' => $update->id, 'event' => $event],
            ['recipient' => $project->director_email, 'status' => 'pending']
        );
        if ($notification->status === 'sent' || $notification->status === 'queued' || $notification->status === 'sending') {
            return;
        }
        try {
            $notification->update(['recipient' => $project->director_email, 'status' => 'queued', 'queued_at' => now(), 'failed_at' => null]);
            SendMilestoneUpdateNotification::dispatch($notification->id);
        } catch (Throwable $exception) {
            $notification->update(['status' => 'failed', 'failed_at' => now(), 'last_error' => mb_substr($exception->getMessage(), 0, 60000)]);
        }
    }

    private function validateUpdate(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string', 'max:20000'],
            'proposed_completion' => ['required', 'numeric', 'min:0', 'max:100'],
            'attachments' => ['nullable', 'array', 'max:10'],
            'attachments.*' => ['file', 'max:10240', 'mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx'],
        ]);
    }

    private function storeAttachments(Request $request, ProjectMilestoneUpdate $update): void
    {
        foreach ($request->file('attachments', []) as $file) {
            $path = $file->store('project-milestone-updates/'.$update->id, 'local');
            $update->attachments()->create([
                'uploaded_by' => $request->user()->id,
                'original_name' => $file->getClientOriginalName(),
                'disk' => 'local', 'path' => $path,
                'mime_type' => $file->getMimeType(), 'size_bytes' => $file->getSize(),
            ]);
        }
    }

    private function assertScope(Project $project, ProjectMilestone $milestone): void
    {
        abort_unless((int) $milestone->project_id === (int) $project->id, 404);
    }

    private function assertUpdateScope(Project $project, ProjectMilestone $milestone, ProjectMilestoneUpdate $update): void
    {
        $this->assertScope($project, $milestone);
        abort_unless((int) $update->project_milestone_id === (int) $milestone->id, 404);
    }
}
