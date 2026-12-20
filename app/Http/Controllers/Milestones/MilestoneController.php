<?php

namespace App\Http\Controllers\Milestones;

use App\Http\Controllers\Controller;
use App\Models\Milestone;
use App\Models\MilestoneDocument;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MilestoneController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Milestone::class);
        $user = $request->user();
        $query = Milestone::query()->with(['project:id,code,name,department_id,project_manager_id,created_by', 'responsible:id,name,employee_id'])->withCount('documents');

        if (! $user->hasAnyRole(['super-admin', 'system-admin', 'director']) && ! $user->can('projects.manage')) {
            $query->whereHas('project', function ($projects) use ($user) {
                $projects->where(function ($visible) use ($user) {
                    $visible->where('project_manager_id', $user->id)
                        ->orWhere('created_by', $user->id)
                        ->orWhereHas('teamMembers', fn ($team) => $team->where('users.id', $user->id))
                        ->orWhereHas('milestones', fn ($assigned) => $assigned->where('responsible_user_id', $user->id)->orWhereHas('updates', fn ($updates) => $updates->where('responsible_user_id', $user->id)->orWhere('created_by', $user->id)));
                    if ($user->hasRole('department-head') && $user->department_id) {
                        $visible->orWhere('department_id', $user->department_id);
                    }
                });
            });
        }

        $query->when($request->filled('q'), fn ($q) => $q->where(fn ($sub) => $sub->where('name', 'like', '%'.$request->q.'%')->orWhere('code', 'like', '%'.$request->q.'%')))
            ->when($request->filled('project_id'), fn ($q) => $q->where('project_id', $request->integer('project_id')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->boolean('overdue'), fn ($q) => $q->overdue());

        return view('milestones.index', [
            'milestones' => $query->latest()->paginate(15)->withQueryString(),
            'statuses' => config('projecttrack.milestone_status_labels', []),
            'projects' => Project::query()->when(! $user->hasAnyRole(['super-admin', 'system-admin', 'director']) && ! $user->can('projects.manage'), function ($q) use ($user) {
                $q->where(function ($visible) use ($user) {
                    $visible->where('project_manager_id', $user->id)->orWhere('created_by', $user->id)->orWhereHas('teamMembers', fn ($team) => $team->where('users.id', $user->id))
                        ->orWhereHas('milestones', fn ($assigned) => $assigned->where('responsible_user_id', $user->id)->orWhereHas('updates', fn ($updates) => $updates->where('responsible_user_id', $user->id)->orWhere('created_by', $user->id)));
                    if ($user->hasRole('department-head') && $user->department_id) $visible->orWhere('department_id', $user->department_id);
                });
            })->orderBy('name')->get(['id', 'name', 'code']),
        ]);
    }

    public function create(Project $project): View
    {
        $this->authorize('create', [Milestone::class, $project]);
        return view('milestones.create', $this->formOptions($project));
    }

    public function store(Request $request, Project $project): RedirectResponse
    {
        $this->authorize('create', [Milestone::class, $project]);
        $data = $this->validated($request, true);
        if (! empty($data['responsible_user_id'])) $this->authorize('assign', [Milestone::class, $project]);
        $data['project_id'] = $project->id;
        $data['code'] = $this->generateCode();
        $data['current_approved_deadline'] = ($data['current_approved_deadline'] ?? null) ?: ($data['original_deadline'] ?? null);
        $data['created_by'] = $request->user()->id;
        if (($data['status'] ?? null) === 'completed') {
            $data['actual_completion_date'] = today()->toDateString();
        }

        $milestone = DB::transaction(function () use ($data, $project) {
            $milestone = Milestone::create($data);
            $milestone->logActivity('created', 'Milestone created.', [
                'project_id' => $project->id,
                'original_deadline' => $milestone->original_deadline?->toDateString(),
                'actual_completion_date' => $milestone->actual_completion_date?->toDateString(),
                'current_approved_deadline' => $milestone->current_approved_deadline?->toDateString(),
            ]);
            return $milestone;
        });

        return redirect()->route('projects.milestones.show', [$project, $milestone])->with('status', 'Milestone created successfully.');
    }

    public function show(Project $project, Milestone $milestone): View
    {
        abort_unless($milestone->project_id === $project->id, 404);
        $this->authorize('view', $milestone);
        $milestone->load(['project', 'responsible.department', 'creator', 'documents.uploader', 'activities.user', 'updates.responsible', 'updates.creator', 'deadlineExtensionRequests.requester', 'deadlineExtensionRequests.reviewer']);
        return view('milestones.show', compact('project', 'milestone'));
    }

    public function edit(Project $project, Milestone $milestone): View
    {
        abort_unless($milestone->project_id === $project->id, 404);
        $this->authorize('update', $milestone);
        return view('milestones.edit', array_merge($this->formOptions($project), compact('milestone')));
    }

    public function update(Request $request, Project $project, Milestone $milestone): RedirectResponse
    {
        abort_unless($milestone->project_id === $project->id, 404);
        $this->authorize('update', $milestone);
        $data = $this->validated($request, false);
        if (array_key_exists('responsible_user_id', $data) && (string) ($data['responsible_user_id'] ?: '') !== (string) ($milestone->responsible_user_id ?: '')) {
            $this->authorize('assign', [Milestone::class, $project]);
        }
        $before = $milestone->only(['name', 'status', 'responsible_user_id', 'start_date', 'actual_completion_date']);
        if (($data['status'] ?? null) === 'completed' && ! $milestone->actual_completion_date) {
            $data['actual_completion_date'] = today()->toDateString();
        } elseif (($data['status'] ?? null) !== 'completed' && $milestone->status === 'completed') {
            $data['actual_completion_date'] = null;
        }

        DB::transaction(function () use ($milestone, $data, $before) {
            $milestone->update($data);
            $after = $milestone->fresh()->only(array_keys($before));
            $milestone->logActivity('updated', 'Milestone details updated.', ['before' => $before, 'after' => $after]);
            if ($before['status'] !== $after['status']) {
                $milestone->logActivity('status_changed', 'Milestone status changed.', ['from' => $before['status'], 'to' => $after['status']]);
            }
        });

        return redirect()->route('projects.milestones.show', [$project, $milestone])->with('status', 'Milestone updated successfully.');
    }

    public function destroy(Project $project, Milestone $milestone): RedirectResponse
    {
        abort_unless($milestone->project_id === $project->id, 404);
        $this->authorize('delete', $milestone);
        $milestone->logActivity('archived', 'Milestone archived.');
        $milestone->delete();
        return redirect()->route('projects.show', $project)->with('status', 'Milestone archived successfully.');
    }

    public function storeDocument(Request $request, Project $project, Milestone $milestone): RedirectResponse
    {
        abort_unless($milestone->project_id === $project->id, 404);
        $this->authorize('view', $milestone);
        abort_unless($request->user()->can('documents.upload') || $request->user()->can('documents.manage'), 403);
        $data = $request->validate(['document' => ['required', 'file', 'max:'.(int) config('projecttrack.document.max_upload_kb',20480), 'mimes:'.config('projecttrack.document.allowed_mimes','pdf,doc,docx,xls,xlsx,ppt,pptx,csv,jpg,jpeg,png')]]);
        $file = $data['document'];
        $path = $file->store('milestones/'.$milestone->id.'/documents', 'public');
        $document = $milestone->documents()->create([
            'uploaded_by' => $request->user()->id,
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ]);
        $milestone->logActivity('document_uploaded', 'Milestone document uploaded.', ['document_id' => $document->id, 'name' => $document->original_name]);
        return back()->with('status', 'Milestone document uploaded.');
    }

    public function downloadDocument(Request $request, Project $project, Milestone $milestone, MilestoneDocument $document)
    {
        abort_unless($milestone->project_id === $project->id && $document->milestone_id === $milestone->id, 404);
        $this->authorize('view', $milestone);
        abort_unless($request->user()->can('documents.view') || $request->user()->can('documents.manage'), 403);
        abort_unless(Storage::disk('public')->exists($document->file_path), 404);
        app(\App\Services\AuditLogger::class)->record('document_downloaded', $document, [], ['file_name' => $document->original_name], 'Milestone document downloaded.');
        return Storage::disk('public')->download($document->file_path, $document->original_name);
    }

    public function destroyDocument(Request $request, Project $project, Milestone $milestone, MilestoneDocument $document): RedirectResponse
    {
        abort_unless($milestone->project_id === $project->id && $document->milestone_id === $milestone->id, 404);
        $this->authorize('update', $milestone);
        abort_unless($request->user()->can('documents.delete') || $request->user()->can('documents.manage'), 403);
        Storage::disk('public')->delete($document->file_path);
        $milestone->logActivity('document_deleted', 'Milestone document deleted.', ['document_id' => $document->id, 'name' => $document->original_name]);
        $document->delete();
        return back()->with('status', 'Milestone document deleted.');
    }

    private function validated(Request $request, bool $creating): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'start_date' => ['nullable', 'date'],
            'status' => ['required', Rule::in(array_keys(config('projecttrack.milestone_status_labels', [])))],
            'responsible_user_id' => ['nullable', 'integer', Rule::exists('users', 'id')->where('is_active', true)],
        ];

        if ($creating) {
            $rules['original_deadline'] = ['nullable', 'date'];
            $rules['current_approved_deadline'] = ['nullable', 'date'];
        }

        $data = $request->validate($rules);
        $start = $data['start_date'] ?? null;
        $original = $creating ? ($data['original_deadline'] ?? null) : null;
        $approved = $creating ? ($data['current_approved_deadline'] ?? null) : null;
        foreach (['original deadline' => $original, 'current approved deadline' => $approved] as $label => $date) {
            if ($date && $start && $date < $start) {
                throw \Illuminate\Validation\ValidationException::withMessages([$label === 'original deadline' ? 'original_deadline' : 'current_approved_deadline' => ucfirst($label).' must be on or after the start date.']);
            }
        }
        if ($original && $approved && $approved < $original) {
            throw \Illuminate\Validation\ValidationException::withMessages(['current_approved_deadline' => 'The current approved deadline cannot be earlier than the original deadline.']);
        }
        return $data;
    }

    private function formOptions(Project $project): array
    {
        return [
            'project' => $project,
            'employees' => User::where('is_active', true)->orderBy('name')->get(['id', 'name', 'employee_id', 'designation']),
            'statuses' => config('projecttrack.milestone_status_labels', []),
        ];
    }

    private function generateCode(): string
    {
        do {
            $code = 'BNI-MST-'.now()->format('Y').'-'.Str::upper(Str::random(6));
        } while (Milestone::withTrashed()->where('code', $code)->exists());
        return $code;
    }
}
