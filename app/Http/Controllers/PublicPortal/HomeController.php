<?php

namespace App\Http\Controllers\PublicPortal;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Update;
use App\Models\Milestone;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $projects = Project::query()
            ->where('is_confidential', false)
            ->whereNotIn('status', ['cancelled'])
            ->with('department:id,name')
            ->withCount('milestones')
            ->orderByDesc('updated_at')
            ->limit(6)
            ->get();

        $updates = Update::query()
            ->whereIn('status', ['processing', 'achieved', 'completed'])
            ->whereNull('cancelled_at')
            ->whereHas('project', fn($q) => $q
                ->where('is_confidential', false)
                ->whereNotIn('status', ['cancelled']))
            ->whereHas('milestone', fn($q) => $q
                ->where('status', '!=', 'cancelled'))
            ->with(['project:id,name,slug', 'milestone:id,name'])
            ->latest('report_date')
            ->limit(4)
            ->get();

        $allProjects = Project::query()
            ->where('is_confidential', false)
            ->whereNotIn('status', ['cancelled']);

        $stats = [
            'total' => (clone $allProjects)->count(),
            'ongoing' => (clone $allProjects)
                ->whereIn('status', ['planning', 'active', 'on_hold'])
                ->count(),
            'completed' => (clone $allProjects)
                ->where('status', 'completed')
                ->count(),
            'progress' => round((float) (
                (clone $allProjects)->avg('progress_percentage') ?? 0
            )),
        ];

        // Public project progress comparison
        $projectChart = Project::query()
            ->where('is_confidential', false)
            ->whereNotIn('status', ['cancelled'])
            ->select('id', 'name', 'progress_percentage')
            ->orderByDesc('progress_percentage')
            ->limit(8)
            ->get();

        // Public active milestone progress comparison
        $milestoneChart = Milestone::query()
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->whereHas('project', fn($q) => $q
                ->where('is_confidential', false)
                ->whereNotIn('status', ['cancelled']))
            ->with('project:id,code')
            ->select('id', 'project_id', 'name', 'progress_percentage')
            ->orderByDesc('progress_percentage')
            ->limit(10)
            ->get();

        return view('public-portal.home', compact(
            'projects',
            'updates',
            'stats',
            'projectChart',
            'milestoneChart'
        ));
    }
}
