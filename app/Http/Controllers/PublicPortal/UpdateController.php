<?php

namespace App\Http\Controllers\PublicPortal;

use App\Http\Controllers\Controller;
use App\Models\DailyReport;
use App\Models\Update;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class UpdateController extends Controller
{
    public function show(Update $update): View
    {
        abort_unless(in_array($update->status, ['processing', 'achieved', 'completed'], true) && $update->cancelled_at === null, 404);
        abort_if(!$update->project || $update->project->is_confidential || $update->project->status === 'cancelled' || !$update->milestone || $update->milestone->status === 'cancelled', 404);
        $update->load(['project:id,name,slug,code,description,cover_image_path', 'milestone:id,name']);
        $photos = DailyReport::query()->where('update_id', $update->id)->where('is_public', true)
            ->whereNotNull('photograph_path')->whereHas('project', fn ($q) => $q->where('is_confidential', false)->where('status', '!=', 'cancelled'))
            ->orderByDesc('report_date')->get(['id', 'report_date', 'description']);
        $related = Update::query()->where('project_id', $update->project_id)->whereKeyNot($update->id)
            ->whereIn('status', ['processing', 'achieved', 'completed'])->whereNull('cancelled_at')
            ->whereHas('milestone', fn ($q) => $q->where('status', '!=', 'cancelled'))->latest('report_date')->limit(3)->get();
        return view('public-portal.updates.show', compact('update', 'photos', 'related'));
    }

    public function photo(DailyReport $report)
    {
        abort_unless($report->is_public && $report->photograph_path && $report->update_id, 404);
        $update = $report->updateRecord;
        abort_unless($update && $report->project_id === $update->project_id && in_array($update->status, ['processing', 'achieved', 'completed'], true) && !$update->cancelled_at && $update->milestone && $update->milestone->status !== 'cancelled', 404);
        abort_unless($update->project && !$update->project->is_confidential && $update->project->status !== 'cancelled', 404);
        abort_unless(Storage::disk('local')->exists($report->photograph_path), 404);
        return Storage::disk('local')->response($report->photograph_path, null, ['Cache-Control' => 'private, no-store, max-age=0']);
    }
}
