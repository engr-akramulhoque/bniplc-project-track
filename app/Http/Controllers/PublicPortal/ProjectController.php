<?php

namespace App\Http\Controllers\PublicPortal;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\DailyReport;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function cover(Project $project)
    {
        abort_if($project->is_confidential || $project->status === 'cancelled', 404);
        abort_unless($project->cover_image_path && Storage::disk('local')->exists($project->cover_image_path), 404);
        return Storage::disk('local')->response($project->cover_image_path, null, ['Cache-Control' => 'private, no-store, max-age=0']);
    }

    public function show(Project $project): View
    {
        abort_if($project->is_confidential || $project->status === 'cancelled', 404);
        $project->load([
            'department:id,name',
            'milestones' => fn ($q) => $q->whereNotIn('status', ['cancelled'])->orderBy('start_date')->orderBy('id'),
            'milestones.updates' => fn ($q) => $q->whereIn('status', ['processing', 'achieved', 'completed'])->whereNull('cancelled_at')->latest('report_date'),
        ]);
        $updates = $project->updates()->whereIn('status', ['processing', 'achieved', 'completed'])->whereNull('cancelled_at')
            ->whereHas('milestone', fn ($q) => $q->where('status', '!=', 'cancelled'))
            ->with('milestone:id,name')->latest('report_date')->paginate(9);
        $photos = DailyReport::query()->where('project_id', $project->id)->where('is_public', true)->whereNotNull('photograph_path')
            ->whereHas('updateRecord', fn ($q) => $q->whereIn('status', ['processing', 'achieved', 'completed'])->whereNull('cancelled_at')->whereHas('milestone', fn ($m) => $m->where('status', '!=', 'cancelled')))
            ->latest('report_date')->limit(9)->get(['id', 'report_date']);
        return view('public-portal.projects.show', compact('project', 'updates', 'photos'));
    }
}
