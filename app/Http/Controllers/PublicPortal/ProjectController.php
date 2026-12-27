<?php

namespace App\Http\Controllers\PublicPortal;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\DailyReport;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    /**
     * Public projects directory.
     */
    public function index(Request $request): View
    {
        $query = Project::query()
            ->where('is_confidential', false)
            ->where('status', '!=', 'cancelled')
            ->with('department:id,name')
            ->withCount('milestones')
            ->latest('created_at');

        // Search projects
        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('reference_number', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        // Filter by project status
        if ($request->filled('status')) {
            $status = $request->input('status');

            if (in_array($status, ['planning', 'active', 'on_hold', 'completed'], true)) {
                $query->where('status', $status);
            }
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        $projects = $query->paginate(12)->withQueryString();

        $categories = Project::query()
            ->where('is_confidential', false)
            ->where('status', '!=', 'cancelled')
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $projectStats = [
            'total' => Project::where('is_confidential', false)
                ->where('status', '!=', 'cancelled')
                ->count(),

            'ongoing' => Project::where('is_confidential', false)
                ->where('status', 'active')
                ->count(),

            'completed' => Project::where('is_confidential', false)
                ->where('status', 'completed')
                ->count(),
        ];

        return view('public-portal.projects.index', compact(
            'projects',
            'categories',
            'projectStats'
        ));
    }

    public function cover(Project $project)
    {
        abort_if($project->is_confidential || $project->status === 'cancelled', 404);

        abort_unless(
            $project->cover_image_path &&
                Storage::disk('local')->exists($project->cover_image_path),
            404
        );

        return Storage::disk('local')->response(
            $project->cover_image_path,
            null,
            ['Cache-Control' => 'private, no-store, max-age=0']
        );
    }

    public function show(Project $project): View
    {
        abort_if($project->is_confidential || $project->status === 'cancelled', 404);

        $project->load([
            'department:id,name',
            'milestones' => fn($q) => $q
                ->whereNotIn('status', ['cancelled'])
                ->orderBy('start_date')
                ->orderBy('id'),

            'milestones.updates' => fn($q) => $q
                ->whereIn('status', ['processing', 'achieved', 'completed'])
                ->whereNull('cancelled_at')
                ->latest('report_date'),
        ]);

        $updates = $project->updates()
            ->whereIn('status', ['processing', 'achieved', 'completed'])
            ->whereNull('cancelled_at')
            ->whereHas('milestone', fn($q) => $q->where('status', '!=', 'cancelled'))
            ->with('milestone:id,name')
            ->latest('report_date')
            ->paginate(9);

        $photos = DailyReport::query()
            ->where('project_id', $project->id)
            ->where('is_public', true)
            ->whereNotNull('photograph_path')
            ->whereHas(
                'updateRecord',
                fn($q) => $q
                    ->whereIn('status', ['processing', 'achieved', 'completed'])
                    ->whereNull('cancelled_at')
                    ->whereHas('milestone', fn($m) => $m->where('status', '!=', 'cancelled'))
            )
            ->latest('report_date')
            ->limit(9)
            ->get(['id', 'report_date']);

        return view('public-portal.projects.show', compact(
            'project',
            'updates',
            'photos'
        ));
    }
}
