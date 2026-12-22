<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\DirectorFeedback;
use App\Models\Milestone;
use App\Models\MilestoneActivity;
use App\Models\Project;
use App\Models\ProjectActivity;
use App\Models\Update;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $projectsQuery = Project::query()->visibleTo($user)->with(['manager:id,name', 'department:id,name']);

        if ($request->filled('status') && array_key_exists($request->status, config('projecttrack.project_status_labels', []))) {
            $projectsQuery->where('status', $request->status);
        }
        if ($request->filled('department_id')) {
            $projectsQuery->where('department_id', (int) $request->department_id);
        }
        if ($request->filled('q')) {
            $term = trim((string) $request->q);
            $projectsQuery->where(fn ($q) => $q->where('name', 'like', "%{$term}%")
                ->orWhere('code', 'like', "%{$term}%")
                ->orWhere('reference_number', 'like', "%{$term}%"));
        }

        $projects = (clone $projectsQuery)->latest('updated_at')->paginate(8)->withQueryString();
        $visibleProjectIds = Project::query()->visibleTo($user)->select('projects.id');
        $allProjects = Project::query()->visibleTo($user);
        $projectCounts = [
            'total' => (clone $allProjects)->count(),
            'active' => (clone $allProjects)->where('status', 'active')->count(),
            'completed' => (clone $allProjects)->where('status', 'completed')->count(),
            'on_hold' => (clone $allProjects)->where('status', 'on_hold')->count(),
            'cancelled' => (clone $allProjects)->where('status', 'cancelled')->count(),
        ];
        $overallProgress = (float) ((clone $allProjects)->whereNotIn('status', ['cancelled'])->avg('progress_percentage') ?? 0);

        $milestones = Milestone::query()->whereIn('project_id', $visibleProjectIds);
        $milestoneCounts = [
            'total' => (clone $milestones)->count(),
            'completed' => (clone $milestones)->where('status', 'completed')->count(),
            'overdue' => (clone $milestones)->overdue()->count(),
        ];
        $updates = Update::query()->whereIn('project_id', $visibleProjectIds)->active();
        $pendingUpdateQuery = (clone $updates)->whereIn('status', ['submitted', 'processing', 'achieved']);
        $pendingUpdateCount = (clone $pendingUpdateQuery)->count();
        $pendingUpdates = $pendingUpdateQuery->with(['project:id,name,code', 'milestone:id,name', 'responsible:id,name'])->latest('submitted_at')->limit(8)->get();

        $upcomingDeadlines = Milestone::query()->whereIn('project_id', $visibleProjectIds)
            ->whereNotNull('current_approved_deadline')->whereBetween('current_approved_deadline', [today(), today()->addDays(30)])
            ->whereNotIn('status', ['completed', 'cancelled'])->with('project:id,name,code', 'responsible:id,name')
            ->orderBy('current_approved_deadline')->limit(8)->get();
        $recentlyCompleted = Milestone::query()->whereIn('project_id', $visibleProjectIds)->where('status', 'completed')
            ->with('project:id,name,code')->latest('actual_completion_date')->limit(6)->get();

        $pendingFeedback = collect();
        $pendingFeedbackCount = 0;
        if ($user->can('director_feedback.view')) {
            $pendingFeedbackQuery = DirectorFeedback::query()->threads()->whereIn('project_id', $visibleProjectIds)
                ->whereIn('status', ['open', 'info_requested']);
            $pendingFeedbackCount = (clone $pendingFeedbackQuery)->count();
            $pendingFeedback = $pendingFeedbackQuery->with(['project:id,name,code', 'user:id,name'])
                ->latest()->limit(6)->get();
        }

        $recentActivities = collect();
        if ($user->can('projects.view')) {
            $projectActivity = ProjectActivity::query()->whereIn('project_id', $visibleProjectIds)
                ->with(['project:id,name,code', 'user:id,name'])->latest()->limit(10)->get();
            $milestoneActivity = MilestoneActivity::query()->whereHas('milestone', fn ($q) => $q->whereIn('project_id', $visibleProjectIds))
                ->with(['milestone.project:id,name,code', 'user:id,name'])->latest()->limit(10)->get();
            foreach ($milestoneActivity as $activity) {
                $activity->setRelation('project', $activity->milestone?->project);
            }
            $recentActivities = $projectActivity->concat($milestoneActivity)->sortByDesc('created_at')->take(10)->values();
        }

        $projectChart = Project::query()->visibleTo($user)->whereNotIn('status', ['cancelled'])
            ->orderByDesc('progress_percentage')->limit(8)->get(['id', 'name', 'progress_percentage']);
        $milestoneChart = Milestone::query()->whereIn('project_id', $visibleProjectIds)
            ->whereNotIn('status', ['cancelled'])->with('project:id,code')->orderByDesc('progress_percentage')->limit(8)
            ->get(['id', 'project_id', 'name', 'progress_percentage']);

        $departments = Department::query()->whereIn('id', Project::query()->visibleTo($user)->select('department_id')->whereNotNull('department_id'))
            ->orderBy('name')->get(['id', 'name']);

        $attention = ($user->can('milestones.view') ? $milestoneCounts['overdue'] : 0)
            + ($user->can('updates.view') ? $pendingUpdateCount : 0)
            + ($user->can('director_feedback.view') ? $pendingFeedbackCount : 0);

        return view('dashboard', compact(
            'projects', 'projectCounts', 'overallProgress', 'milestoneCounts', 'pendingUpdates', 'pendingUpdateCount', 'pendingFeedbackCount',
            'upcomingDeadlines', 'recentlyCompleted', 'pendingFeedback', 'recentActivities',
            'projectChart', 'milestoneChart', 'departments', 'attention'
        ));
    }
}
