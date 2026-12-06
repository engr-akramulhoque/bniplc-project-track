<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectMilestone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectMilestoneController extends Controller
{
    public function index(Project $project): View
    {
        return view('admin.milestones.index', ['project' => $project, 'milestones' => $project->milestones()->paginate(15)]);
    }
    public function create(Project $project): View
    {
        return view('admin.milestones.create', ['project' => $project, 'milestone' => new ProjectMilestone(['status' => 'planned']), 'statuses' => ProjectMilestone::STATUSES]);
    }
    public function store(Request $request, Project $project): RedirectResponse
    {
        $project->milestones()->create($this->validated($request));
        return redirect()->route('admin.projects.milestones.index', $project)->with('success', 'Milestone created successfully.');
    }
    public function edit(Project $project, ProjectMilestone $milestone): View
    {
        abort_unless($milestone->project_id === $project->id, 404);
        return view('admin.milestones.edit', ['project' => $project, 'milestone' => $milestone, 'statuses' => ProjectMilestone::STATUSES]);
    }
    public function update(Request $request, Project $project, ProjectMilestone $milestone): RedirectResponse
    {
        abort_unless($milestone->project_id === $project->id, 404);
        $milestone->update($this->validated($request));
        return redirect()->route('admin.projects.milestones.index', $project)->with('success', 'Milestone updated successfully.');
    }
    public function destroy(Project $project, ProjectMilestone $milestone): RedirectResponse
    {
        abort_unless($milestone->project_id === $project->id, 404);
        $milestone->delete();
        return back()->with('success', 'Milestone deleted successfully.');
    }
    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'], 'description' => ['nullable', 'string', 'max:10000'],
            'target_date' => ['required', 'date'], 'completed_at' => ['nullable', 'date'],
            'status' => ['required', Rule::in(array_keys(ProjectMilestone::STATUSES))], 'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ]);
    }
}
