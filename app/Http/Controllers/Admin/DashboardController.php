<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Services\ProjectReportLinkService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, ProjectReportLinkService $reportLinks): View
    {
        $baseQuery = Project::query();
        $statistics = [
            'total' => (clone $baseQuery)->count(),
            'active' => (clone $baseQuery)->where('status', 'active')->count(),
            'completed' => (clone $baseQuery)->where('status', 'completed')->count(),
            'on_hold' => (clone $baseQuery)->where('status', 'on_hold')->count(),
        ];

        $allProjects = Project::query()
            ->with(['categories' => fn ($query) => $query->where('is_active', true), 'categories.activities' => fn ($query) => $query->where('is_active', true)])
            ->latest()
            ->get();

        $averageProgress = $allProjects->isEmpty()
            ? 0
            : round($allProjects->avg(fn (Project $project) => $project->progress), 1);

        $query = Project::query()
            ->with([
                'accessLink',
                'categories' => fn ($query) => $query->where('is_active', true),
                'categories.activities' => fn ($query) => $query->where('is_active', true),
                'milestones' => fn ($query) => $query->where('is_active', true),
                'updates' => fn ($query) => $query->where('status', 'published')->orderByDesc('published_at')->limit(2),
                'updates.category',
                'updates.activity',
            ])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->string('search')->toString());
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('project_code', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhere('director_name', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()));

        $projects = $query->latest()->get();

        $projects->transform(function (Project $project) use ($reportLinks) {
            $reportUrl = $reportLinks->currentUrl($project);
            $project->setAttribute('director_report_url', $reportUrl ?: null);
            $project->setAttribute('director_archive_url', $reportUrl ? rtrim($reportUrl, '/').'/updates' : null);

            return $project;
        });

        $projectProgress = $allProjects->sortByDesc(fn (Project $project) => $project->progress)
            ->take(8)->values()->map(fn (Project $project) => [
                'name' => $project->name,
                'code' => $project->project_code,
                'progress' => $project->progress,
                'status' => $project->status,
            ]);

        $statusChart = [
            'labels' => ['Active', 'Completed', 'On Hold'],
            'values' => [$statistics['active'], $statistics['completed'], $statistics['on_hold']],
        ];

        return view('dashboard', compact(
            'statistics', 'averageProgress', 'projects', 'projectProgress', 'statusChart'
        ));
    }
}
