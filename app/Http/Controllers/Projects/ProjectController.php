<?php

namespace App\Http\Controllers\Projects;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Project::class);
        $query = Project::query()->with(['manager:id,name', 'department:id,name'])->withCount(['teamMembers', 'documents']);
        $user = $request->user();
        if (!$user->hasAnyRole(['super-admin', 'system-admin', 'director']) && !$user->can('projects.manage')) {
            $query->where(function ($q) use ($user) {
                $q->where('project_manager_id', $user->id)->orWhere('created_by', $user->id)->orWhereHas('teamMembers', fn($team) => $team->where('users.id', $user->id))->orWhereHas('milestones', fn($milestones) => $milestones->where('responsible_user_id', $user->id)->orWhereHas('updates', fn($updates) => $updates->where('responsible_user_id', $user->id)->orWhere('created_by', $user->id)));
                if ($user->hasRole('department-head') && $user->department_id) $q->orWhere('department_id', $user->department_id);
            });
        }
        $query->when($request->filled('q'), fn($q) => $q->where(fn($sub) => $sub->where('name', 'like', '%' . $request->q . '%')->orWhere('code', 'like', '%' . $request->q . '%')->orWhere('reference_number', 'like', '%' . $request->q . '%')))
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->when($request->filled('department_id'), fn($q) => $q->where('department_id', $request->department_id))
            ->when($request->filled('category'), fn($q) => $q->where('category', $request->category));
        return view('projects.index', [
            'projects' => $query->latest()->paginate(15)->withQueryString(),
            'departments' => Department::where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'statuses' => config('projecttrack.project_status_labels', []),
            'categories' => config('projecttrack.project_categories', []),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Project::class);
        return view('projects.create', $this->formOptions());
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Project::class);
        $data = $this->validated($request);
        if (!$request->user()->can('projects.manage')) unset($data['is_confidential']);
        else $data['is_confidential'] = $request->boolean('is_confidential');
        if ($request->filled('project_manager_id') || $request->filled('department_id') || count($request->input('team_members', [])) > 0) $this->authorize('assign', new Project());
        $team = $data['team_members'] ?? [];
        unset($data['team_members'], $data['cover_image']);
        $data['code'] = $this->generateCode();
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['reference_number'] = $data['reference_number'] ?? $this->generateReference();
        $data['created_by'] = $request->user()->id;
        if ($request->hasFile('cover_image')) $data['cover_image_path'] = $request->file('cover_image')->store('projects/covers', 'local');

        $project = DB::transaction(function () use ($data, $team) {
            $project = Project::create($data);
            $project->teamMembers()->sync($team);
            $project->logActivity('created', 'Project created.');
            if ($team) $project->logActivity('team_assigned', 'Initial project team assigned.', ['user_ids' => $team]);
            return $project;
        });
        return redirect()->route('projects.show', $project)->with('status', 'Project created successfully.');
    }

    public function show(Project $project): View
    {
        $this->authorize('view', $project);
        $project->load(['manager', 'department', 'teamMembers.department', 'documents.uploader', 'activities.user', 'milestones.responsible']);
        return view('projects.show', compact('project'));
    }

    public function cover(Project $project)
    {
        $this->authorize('view', $project);
        abort_unless($project->cover_image_path && \Illuminate\Support\Facades\Storage::disk('local')->exists($project->cover_image_path), 404);
        return \Illuminate\Support\Facades\Storage::disk('local')->response($project->cover_image_path);
    }

    public function edit(Project $project): View
    {
        $this->authorize('update', $project);
        return view('projects.edit', array_merge($this->formOptions(), compact('project')));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $this->authorize('update', $project);
        $data = $this->validated($request, $project);
        if (!$request->user()->can('projects.manage')) unset($data['is_confidential']);
        else $data['is_confidential'] = $request->boolean('is_confidential');
        $data['reference_number'] = $data['reference_number'] ?: $project->reference_number;
        if ($project->name !== $data['name']) $data['slug'] = $this->uniqueSlug($data['name'], $project->id);
        $currentTeam = $project->teamMembers()->pluck('users.id')->map(fn($id) => (int) $id)->sort()->values()->all();
        $submittedTeam = collect($request->input('team_members', []))->map(fn($id) => (int) $id)->sort()->values()->all();
        $assignmentChanged = (string) ($request->input('project_manager_id') ?: '') !== (string) ($project->project_manager_id ?: '')
            || (string) ($request->input('department_id') ?: '') !== (string) ($project->department_id ?: '')
            || $submittedTeam !== $currentTeam;
        if ($assignmentChanged) $this->authorize('assign', $project);
        $team = $data['team_members'] ?? [];
        unset($data['team_members'], $data['cover_image']);
        if ($request->hasFile('cover_image')) {
            if ($project->cover_image_path) \Illuminate\Support\Facades\Storage::disk('local')->delete($project->cover_image_path);
            $data['cover_image_path'] = $request->file('cover_image')->store('projects/covers', 'local');
        }
        $before = $project->only(['name', 'status', 'department_id', 'project_manager_id', 'target_completion_date']);
        DB::transaction(function () use ($project, $data, $team, $before, $currentTeam) {
            $project->update($data);
            $project->teamMembers()->sync($team);
            $project->logActivity('updated', 'Project details updated.', ['before' => $before, 'after' => $project->fresh()->only(array_keys($before))]);
            $project->logActivity('team_updated', 'Project team assignment updated.', ['before_user_ids' => $currentTeam, 'after_user_ids' => $team]);
        });
        return redirect()->route('projects.show', $project)->with('status', 'Project updated successfully.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->authorize('delete', $project);
        $project->logActivity('archived', 'Project archived.');
        $project->delete();
        return redirect()->route('projects.index')->with('status', 'Project archived successfully.');
    }

    private function validated(Request $request, ?Project $project = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'reference_number' => ['nullable', 'string', 'max:80', Rule::unique('projects', 'reference_number')->ignore($project?->id)],
            'category' => ['nullable', 'string', 'max:120', Rule::in(array_values(array_filter(array_merge(config('projecttrack.project_categories', []), [$project?->category]))))],
            'description' => ['nullable', 'string', 'max:10000'],
            'start_date' => ['nullable', 'date'],
            'target_completion_date' => ['nullable', 'date', function ($attribute, $value, $fail) use ($request) {
                if ($value && $request->filled('start_date') && $value < $request->input('start_date')) $fail('The target completion date must be on or after the start date.');
            }],
            'project_manager_id' => ['nullable', Rule::exists('users', 'id')->where('is_active', true)],
            'department_id' => ['nullable', Rule::exists('departments', 'id')->where('is_active', true)],
            'status' => ['required', Rule::in(array_keys(config('projecttrack.project_status_labels', [])))],
            'is_confidential' => ['nullable', 'boolean'],
            'team_members' => ['nullable', 'array'],
            'team_members.*' => ['integer', 'distinct', Rule::exists('users', 'id')->where('is_active', true)],
            'cover_image' => ['nullable', 'image', 'max:5120'],
        ]);
    }

    private function formOptions(): array
    {
        return [
            'departments' => Department::where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'employees' => User::where('is_active', true)->orderBy('name')->get(['id', 'name', 'employee_id', 'department_id']),
            'statuses' => config('projecttrack.project_status_labels', []),
            'categories' => config('projecttrack.project_categories', []),
        ];
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'project';
        $slug = $base;
        $suffix = 2;
        while (Project::withTrashed()->where('slug', $slug)->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))->exists()) $slug = $base . '-' . $suffix++;
        return $slug;
    }

    private function generateCode(): string
    {
        do {
            $code = 'BNI-PRJ-' . now()->format('Y') . '-' . Str::upper(Str::random(6));
        } while (Project::withTrashed()->where('code', $code)->exists());
        return $code;
    }

    private function generateReference(): string
    {
        do {
            $reference = 'BNI/PRJ/' . now()->format('Y') . '/' . Str::upper(Str::random(8));
        } while (Project::withTrashed()->where('reference_number', $reference)->exists());
        return $reference;
    }
}
