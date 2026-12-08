<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectActivity;
use App\Models\ProjectProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectActivityController extends Controller
{
    public function index(Project $project, int $category): View
    {
        $category = $this->findCategory($project, $category);
        $activities = $category->activities()->get();

        return view('admin.activities.index', [
            'project' => $project,
            'category' => $category,
            'activities' => $activities,
            'activeWeight' => round($activities->where('is_active', true)->sum(fn($item) => (float) $item->weight), 2),
            'activeCount' => $activities->where('is_active', true)->count(),
            'categoryProgress' => $category->progress,
            'projectProgress' => $project->progress,
        ]);
    }

    public function create(Project $project, int $category): View
    {
        $category = $this->findCategory($project, $category);

        return view('admin.activities.create', [
            'project' => $project,
            'category' => $category,
            'activity' => new ProjectActivity(['sort_order' => ($category->activities()->max('sort_order') ?? 0) + 1]),
        ]);
    }

    public function store(Request $request, Project $project, int $category): RedirectResponse
    {
        $category = $this->findCategory($project, $category);
        $data = $this->validateActivity($request, $category);
        $category->activities()->create([
            'project_id' => $project->id,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'],
            'weight' => 0,
            'completion_percentage' => 0,
            'status' => 'not_started',
            'is_active' => false,
        ]);

        return redirect()->route('admin.projects.categories.activities.index', [$project, $category->id])
            ->with('success', 'Activity created as inactive. Configure its weight and activation in Activity allocation.');
    }

    public function edit(Project $project, int $category, int $activity): View
    {
        $category = $this->findCategory($project, $category);

        return view('admin.activities.edit', [
            'project' => $project,
            'category' => $category,
            'activity' => $this->findActivity($category, $activity),
        ]);
    }

    public function update(Request $request, Project $project, int $category, int $activity): RedirectResponse
    {
        $category = $this->findCategory($project, $category);
        $record = $this->findActivity($category, $activity);
        $data = $this->validateActivity($request, $category, $record);
        $completion = (float) $record->completion_percentage;
        $requestedStatus = $data['status'] ?? $record->status;

        $record->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'],
            'status' => ProjectActivity::statusForCompletion($completion, $requestedStatus),
        ]);

        return redirect()->route('admin.projects.categories.activities.index', [$project, $category->id])
            ->with('success', 'Activity details updated. Official completion changes must be made through a published project update.');
    }

    public function destroy(Project $project, int $category, int $activity): RedirectResponse
    {
        $category = $this->findCategory($project, $category);
        $record = $this->findActivity($category, $activity);

        if ($record->is_active) {
            return back()->with('error', 'Active activities cannot be deleted. Deactivate the activity through Activity allocation first.');
        }
        if ($record->progressHistories()->exists() || $record->updates()->exists() || $record->milestones()->exists()) {
            return back()->with('error', 'This activity has historical updates or linked milestones. Deactivate it to preserve the project history.');
        }

        $record->delete();

        return redirect()->route('admin.projects.categories.activities.index', [$project, $category->id])
            ->with('success', 'Inactive activity deleted successfully.');
    }

    public function updateAllocation(Request $request, Project $project, int $category): RedirectResponse
    {
        $category = $this->findCategory($project, $category);
        $validated = $request->validate([
            'activities' => ['required', 'array', 'min:1'],
            'activities.*.weight' => ['required', 'numeric', 'min:0', 'max:100', 'regex:/^\\d{1,3}(\\.\\d{1,2})?$/'],
            'activities.*.is_active' => ['nullable', 'boolean'],
        ], ['activities.*.weight.regex' => 'Weights may contain no more than two decimal places.']);

        $submittedIds = collect($validated['activities'])->keys()->map(fn($id) => (int) $id)->sort()->values();
        $existingIds = $category->activities()->pluck('id')->sort()->values();
        if ($submittedIds->all() !== $existingIds->all()) {
            return back()->withErrors(['activities' => 'The activity list changed. Reload the page and try again.'])->withInput();
        }

        $allocation = [];
        $totalHundredths = 0;
        foreach ($validated['activities'] as $id => $data) {
            $isActive = $request->input("activities.{$id}.is_active") === '1';
            $weightHundredths = (int) round(((float) $data['weight']) * 100);
            if ($isActive) {
                $totalHundredths += $weightHundredths;
            }
            $allocation[(int) $id] = [
                'weight' => number_format($weightHundredths / 100, 2, '.', ''),
                'is_active' => $isActive,
            ];
        }

        $hasActiveActivities = collect($allocation)->contains(fn($item) => $item['is_active']);
        $mustTotalOneHundred = $category->is_active || $hasActiveActivities;
        if (($mustTotalOneHundred && $totalHundredths !== 10000) || (!$mustTotalOneHundred && $totalHundredths !== 0)) {
            return back()->withErrors(['activities' => 'Active activity weights must total exactly 100.00% within this category. Current total: ' . number_format($totalHundredths / 100, 2) . '%'])->withInput();
        }

        DB::transaction(function () use ($project, $category, $allocation) {
            Project::query()->whereKey($project->id)->lockForUpdate()->firstOrFail();
            ProjectProgress::query()->whereKey($category->id)->lockForUpdate()->firstOrFail();
            $records = $category->activities()->lockForUpdate()->get()->keyBy('id');
            foreach ($allocation as $id => $values) {
                $records->get($id)->update($values);
            }
        });

        return redirect()->route('admin.projects.categories.activities.index', [$project, $category->id])
            ->with('success', 'Activity weights and activation status saved. Active activity weights total ' . number_format($totalHundredths / 100, 2) . '%.');
    }

    private function validateActivity(Request $request, ProjectProgress $category, ?ProjectActivity $activity = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:180', Rule::unique('project_activities', 'name')->where('project_progress_id', $category->id)->ignore($activity?->id)],
            'description' => ['nullable', 'string', 'max:5000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
            'status' => ['sometimes', 'required', Rule::in(array_keys(ProjectActivity::STATUSES))],
        ]);
    }

    private function findCategory(Project $project, int $id): ProjectProgress
    {
        return $project->categories()->whereKey($id)->firstOrFail();
    }

    private function findActivity(ProjectProgress $category, int $id): ProjectActivity
    {
        return $category->activities()->whereKey($id)->firstOrFail();
    }
}
