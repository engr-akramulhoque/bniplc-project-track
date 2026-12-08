<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectActivity;
use App\Models\ProjectMilestone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProjectMilestoneController extends Controller
{
    public function index(Project $project): View
    {
        return view('admin.milestones.index', [
            'project' => $project,
            'milestones' => $project->milestones()->with('activity')->paginate(15),
        ]);
    }

    public function create(Project $project): View
    {
        return view('admin.milestones.create', [
            'project' => $project,
            'milestone' => new ProjectMilestone(['milestone_type' => 'standalone', 'status' => 'planned', 'is_active' => true]),
            'statuses' => ProjectMilestone::STATUSES,
            'activities' => $project->activities()->with('category')->where('is_active', true)->orderBy('name')->get(),
            'types' => ProjectMilestone::TYPES,
        ]);
    }

    public function store(Request $request, Project $project): RedirectResponse
    {
        $project->milestones()->create($this->validated($request, $project));
        return redirect()->route('admin.projects.milestones.index', $project)->with('success', 'Milestone created successfully.');
    }

    public function show(Project $project, ProjectMilestone $milestone): View
    {
        $this->assertScope($project, $milestone);
        $milestone->load(['activity.category', 'updates.creator', 'updates.reviewer', 'updates.attachments']);
        return view('admin.milestones.show', compact('project', 'milestone'));
    }

    public function edit(Project $project, ProjectMilestone $milestone): View
    {
        $this->assertScope($project, $milestone);
        return view('admin.milestones.edit', [
            'project' => $project, 'milestone' => $milestone,
            'statuses' => ProjectMilestone::STATUSES,
            'activities' => $project->activities()->with('category')->where(fn ($query) => $query->where('is_active', true)->orWhere('id', $milestone->project_activity_id))->orderBy('name')->get(),
            'types' => ProjectMilestone::TYPES,
        ]);
    }

    public function update(Request $request, Project $project, ProjectMilestone $milestone): RedirectResponse
    {
        $this->assertScope($project, $milestone);
        $milestone->update($this->validated($request, $project));
        return redirect()->route('admin.projects.milestones.index', $project)->with('success', 'Milestone updated successfully.');
    }

    public function destroy(Project $project, ProjectMilestone $milestone): RedirectResponse
    {
        $this->assertScope($project, $milestone);
        if ($milestone->updates()->exists()) {
            return back()->with('error', 'This milestone has update history and cannot be deleted.');
        }
        $milestone->delete();
        return back()->with('success', 'Milestone deleted successfully.');
    }

    private function validated(Request $request, Project $project): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
            'milestone_type' => ['required', Rule::in(array_keys(ProjectMilestone::TYPES))],
            'project_activity_id' => ['nullable', 'integer', Rule::exists('project_activities', 'id')->where('project_id', $project->id)],
            'target_date' => ['required', 'date'],
            'weight' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'status' => ['nullable', Rule::in(['planned', 'on_hold'])],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($data['milestone_type'] === 'activity' && empty($data['project_activity_id'])) {
            throw ValidationException::withMessages(['project_activity_id' => 'Select an activity for an activity-linked milestone.']);
        }
        if ($data['milestone_type'] === 'standalone') {
            $data['project_activity_id'] = null;
        } else {
            $activity = ProjectActivity::query()->where('project_id', $project->id)->findOrFail($data['project_activity_id']);
            $data['status'] = $activity->status === 'on_hold' ? 'on_hold' : 'planned';
        }

        $data['weight'] = $data['weight'] ?? 0;
        $data['is_active'] = $request->boolean('is_active', true);
        $data['status'] = $data['status'] ?? 'planned';
        $data['sort_order'] = $data['sort_order'] ?? 0;
        return $data;
    }

    private function assertScope(Project $project, ProjectMilestone $milestone): void
    {
        abort_unless((int) $milestone->project_id === (int) $project->id, 404);
    }
}
