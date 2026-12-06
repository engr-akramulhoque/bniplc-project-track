<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Services\ProjectReportLinkService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $projects = Project::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->string('search')->toString());
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('project_code', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhere('director_name', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.projects.index', compact('projects'));
    }

    public function create(): View
    {
        return view('admin.projects.create', [
            'project' => new Project(['status' => 'active']),
            'statuses' => Project::STATUSES,
        ]);
    }

    public function store(Request $request, ProjectReportLinkService $links): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $validated['slug'] = $this->uniqueSlug($validated['name']);

        $project = Project::create($validated);

        $reportUrl = null;
        if (config('project-reporting.secure_url')) {
            $reportUrl = $links->rotate($project)['url'];
        } else {
            $reportUrl = $links->currentUrl($project);
        }

        return redirect()
            ->route('admin.projects.show', $project)
            ->with('success', 'Project created successfully.')
            ->with('new_report_url', $reportUrl);
    }

    public function show(Project $project, ProjectReportLinkService $links): View
    {
        $project->load(['accessLink', 'categories.activities']);

        return view('admin.projects.show', [
            'project' => $project,
            'reportUrl' => $links->currentUrl($project),
        ]);
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.edit', [
            'project' => $project,
            'statuses' => Project::STATUSES,
        ]);
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $this->validatedData($request, $project);
        $validated['slug'] = $project->slug;
        $project->update($validated);

        return redirect()
            ->route('admin.projects.show', $project)
            ->with('success', 'Project information updated successfully.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        // Retain the archived status and soft-delete the record for audit/history.
        $project->update(['status' => 'archived']);
        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project archived from the active project list.');
    }

    public function rotateReportLink(Project $project, ProjectReportLinkService $links): RedirectResponse
    {
        if (! config('project-reporting.secure_url')) {
            return back()->with('error', 'Secure report URLs are disabled. Change the global reporting URL mode to enable token rotation.');
        }

        $result = $links->rotate($project);

        return back()
            ->with('success', 'A new secure Director link was generated. The previous link has been invalidated.')
            ->with('new_report_url', $result['url']);
    }

    private function validatedData(Request $request, ?Project $project = null): array
    {
        return $request->validate([
            'project_code' => [
                'required', 'string', 'max:40',
                Rule::unique('projects', 'project_code')->ignore($project?->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'director_name' => ['required', 'string', 'max:255'],
            'director_email' => ['required', 'email:rfc', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'expected_completion_date' => [
                'nullable', 'date',
                'after_or_equal:start_date',
            ],
            'status' => ['required', Rule::in(array_keys(Project::STATUSES))],
        ]);
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'project';
        $slug = $base;
        $counter = 2;

        while (Project::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
