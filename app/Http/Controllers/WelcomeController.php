<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WelcomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $baseQuery = Project::query()->where('status', '!=', 'archived');

        $statistics = [
            'total' => (clone $baseQuery)->count(),
            'active' => (clone $baseQuery)->where('status', 'active')->count(),
            'completed' => (clone $baseQuery)->where('status', 'completed')->count(),
            'on_hold' => (clone $baseQuery)->where('status', 'on_hold')->count(),
        ];

        $allProjects = (clone $baseQuery)
            ->with(['categories' => fn($query) => $query->where('is_active', true), 'categories.activities' => fn($query) => $query->where('is_active', true)])
            ->get();

        $averageProgress = $allProjects->isEmpty()
            ? 0
            : round($allProjects->avg(fn(Project $project) => $project->progress), 1);

        $projects = Project::query()
            ->where('status', '!=', 'archived')
            ->with([
                'categories' => fn($query) => $query->where('is_active', true),
                'categories.activities' => fn($query) => $query->where('is_active', true),
                'milestones' => fn ($query) => $query->where('is_active', true),
                'updates' => fn($query) => $query->where('status', 'published')->orderByDesc('published_at')->limit(3),
            ])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->string('search')->toString());
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('project_code', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn($query) => $query->where('status', $request->string('status')->toString()))
            ->latest()
            ->get();

        $projectProgress = $allProjects->sortByDesc(fn(Project $project) => $project->progress)
            ->take(10)->values()->map(fn(Project $project) => [
                'name' => $project->name,
                'code' => $project->project_code,
                'progress' => $project->progress,
            ]);

        $statusChart = [
            'labels' => ['Active', 'Completed', 'On Hold'],
            'values' => [$statistics['active'], $statistics['completed'], $statistics['on_hold']],
        ];

        // Never publish bearer tokens from a public landing page. Secure report links
        // must be distributed privately by an administrator.
        $publicReportLinksEnabled = ! config('project-reporting.secure_url');

        return view('welcome', compact(
            'statistics',
            'averageProgress',
            'projects',
            'projectProgress',
            'statusChart',
            'publicReportLinksEnabled'
        ));
    }
}
