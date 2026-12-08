<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectProgressController extends Controller
{
    public function index(Project $project): View
    {
        $categories = $project->categories()->with('activities')->get();
        $project->setRelation('categories', $categories);

        return view('admin.categories.index', [
            'project' => $project,
            'categories' => $categories,
            'activeWeight' => round($categories->where('is_active', true)->sum(fn ($item) => (float) $item->weight), 2),
            'activeCount' => $categories->where('is_active', true)->count(),
        ]);
    }

    public function create(Project $project): View
    {
        return view('admin.categories.create', [
            'project' => $project,
            'category' => new ProjectProgress(['sort_order' => ($project->categories()->max('sort_order') ?? 0) + 1]),
        ]);
    }

    public function store(Request $request, Project $project): RedirectResponse
    {
        $validated = $this->validateCategory($request, $project);

        $project->categories()->create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'],
            'weight' => 0,
            'is_active' => false,
        ]);

        return redirect()->route('admin.projects.categories.index', $project)
            ->with('success', 'Category created as inactive. Configure its weight and activation in Weight allocation.');
    }

    public function edit(Project $project, int $category): View
    {
        return view('admin.categories.edit', [
            'project' => $project,
            'category' => $this->findCategory($project, $category),
        ]);
    }

    public function update(Request $request, Project $project, int $category): RedirectResponse
    {
        $record = $this->findCategory($project, $category);
        $validated = $this->validateCategory($request, $project, $record);

        $record->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'],
        ]);

        return redirect()->route('admin.projects.categories.index', $project)
            ->with('success', 'Category details updated. Weight and activation are managed separately.');
    }

    public function destroy(Project $project, int $category): RedirectResponse
    {
        $record = $this->findCategory($project, $category);

        if ($record->is_active) {
            return back()->with('error', 'Active categories cannot be deleted. Deactivate the category through Weight allocation first.');
        }

        if ($record->activities()->exists() || \App\Models\ProjectUpdate::where('project_progress_id', $record->id)->exists()) {
            return back()->with('error', 'This category has activities or update history. Deactivate it to preserve project records.');
        }

        $record->delete();

        return redirect()->route('admin.projects.categories.index', $project)
            ->with('success', 'Inactive category deleted successfully.');
    }

    public function updateAllocation(Request $request, Project $project): RedirectResponse
    {
        $validated = $request->validate([
            'categories' => ['required', 'array', 'min:1'],
            'categories.*.weight' => ['required', 'numeric', 'min:0', 'max:100', 'regex:/^\\d{1,3}(\\.\\d{1,2})?$/'],
            'categories.*.is_active' => ['nullable', 'boolean'],
        ], [
            'categories.*.weight.regex' => 'Weights may contain no more than two decimal places.',
        ]);

        $submittedIds = collect($validated['categories'])->keys()->map(fn ($id) => (int) $id)->sort()->values();
        $existingIds = $project->categories()->pluck('id')->sort()->values();

        if ($submittedIds->all() !== $existingIds->all()) {
            return back()->withErrors(['categories' => 'The category list changed. Reload the page and try again.'])->withInput();
        }

        $allocation = [];
        $activeTotalHundredths = 0;

        foreach ($validated['categories'] as $id => $data) {
            $isActive = $request->input("categories.{$id}.is_active") === '1';
            $weightHundredths = (int) round(((float) $data['weight']) * 100);

            if ($isActive) {
                $activeTotalHundredths += $weightHundredths;
            }

            $allocation[(int) $id] = [
                'weight' => number_format($weightHundredths / 100, 2, '.', ''),
                'is_active' => $isActive,
            ];
        }

        if ($activeTotalHundredths !== 10000) {
            return back()
                ->withErrors(['categories' => 'The combined weight of active categories must equal exactly 100.00%. Current total: '.number_format($activeTotalHundredths / 100, 2).'%'])
                ->withInput();
        }

        DB::transaction(function () use ($project, $allocation) {
            Project::query()->whereKey($project->id)->lockForUpdate()->firstOrFail();
            $records = $project->categories()->lockForUpdate()->get()->keyBy('id');

            foreach ($allocation as $id => $values) {
                $records->get($id)->update($values);
            }
        });

        return redirect()->route('admin.projects.categories.index', $project)
            ->with('success', 'Category weights and activation status saved. Active category weights total 100.00%.');
    }

    private function validateCategory(Request $request, Project $project, ?ProjectProgress $category = null): array
    {
        return $request->validate([
            'name' => [
                'required', 'string', 'max:150',
                Rule::unique('project_progress', 'name')
                    ->where('project_id', $project->id)
                    ->ignore($category?->id),
            ],
            'description' => ['nullable', 'string', 'max:3000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
        ]);
    }

    private function findCategory(Project $project, int $id): ProjectProgress
    {
        return $project->categories()->whereKey($id)->firstOrFail();
    }
}
