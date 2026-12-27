<?php

namespace App\Http\Controllers\PublicPortal;

use App\Http\Controllers\Controller;
use App\Models\DailyReport;
use App\Models\Project;
use App\Models\Update;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class UpdateController extends Controller
{
    /**
     * Publicly visible update statuses.
     */
    private const PUBLIC_STATUSES = [
        'processing',
        'achieved',
        'completed',
    ];

    /**
     * Base query for publicly accessible updates.
     */
    private function publicUpdatesQuery(): Builder
    {
        return Update::query()
            ->whereIn('status', self::PUBLIC_STATUSES)
            ->whereNull('cancelled_at')
            ->whereHas('project', function (Builder $query) {
                $query->where('is_confidential', false)
                    ->where('status', '!=', 'cancelled');
            })
            ->whereHas('milestone', function (Builder $query) {
                $query->where('status', '!=', 'cancelled');
            });
    }

    /**
     * Display the public updates journal.
     */
    public function index(): View
    {
        $updates = $this->publicUpdatesQuery()
            ->with([
                'project:id,name,slug,code',
                'milestone:id,name',
            ])
            ->latest('report_date')
            ->latest('id')
            ->paginate(12);

        $projects = Project::query()
            ->where('is_confidential', false)
            ->where('status', '!=', 'cancelled')
            ->with('department')
            ->latest()
            ->take(3)
            ->get();

        return view('public-portal.updates.index', compact(
            'updates',
            'projects'
        ));
    }

    /**
     * Display a single public progress update.
     */
    public function show(Update $update): View
    {
        abort_unless(
            in_array($update->status, self::PUBLIC_STATUSES, true)
                && $update->cancelled_at === null,
            404
        );

        $update->loadMissing([
            'project:id,name,slug,code,description,cover_image_path,status,is_confidential',
            'milestone:id,name,status',
        ]);

        abort_if(
            !$update->project
                || $update->project->is_confidential
                || $update->project->status === 'cancelled'
                || !$update->milestone
                || $update->milestone->status === 'cancelled',
            404
        );

        $photos = DailyReport::query()
            ->where('update_id', $update->id)
            ->where('project_id', $update->project_id)
            ->where('is_public', true)
            ->whereNotNull('photograph_path')
            ->whereHas('updateRecord', function (Builder $query) {
                $query->whereIn('status', self::PUBLIC_STATUSES)
                    ->whereNull('cancelled_at')
                    ->whereHas('milestone', function (Builder $milestoneQuery) {
                        $milestoneQuery->where('status', '!=', 'cancelled');
                    });
            })
            ->whereHas('project', function (Builder $query) {
                $query->where('is_confidential', false)
                    ->where('status', '!=', 'cancelled');
            })
            ->orderByDesc('report_date')
            ->get(['id', 'update_id', 'project_id', 'report_date', 'description']);

        $related = $this->publicUpdatesQuery()
            ->where('project_id', $update->project_id)
            ->whereKeyNot($update->id)
            ->with([
                'project:id,name,slug',
                'milestone:id,name',
            ])
            ->latest('report_date')
            ->latest('id')
            ->limit(3)
            ->get();

        return view(
            'public-portal.updates.show',
            compact('update', 'photos', 'related')
        );
    }

    /**
     * Display a publicly accessible progress photograph.
     */
    public function photo(DailyReport $report)
    {
        abort_unless(
            $report->is_public
                && $report->photograph_path
                && $report->update_id,
            404
        );

        $report->loadMissing([
            'updateRecord.project',
            'updateRecord.milestone',
            'project',
        ]);

        $update = $report->updateRecord;

        abort_unless(
            $update
                && $report->project_id === $update->project_id
                && in_array($update->status, self::PUBLIC_STATUSES, true)
                && $update->cancelled_at === null
                && $update->milestone
                && $update->milestone->status !== 'cancelled',
            404
        );

        abort_unless(
            $update->project
                && !$update->project->is_confidential
                && $update->project->status !== 'cancelled'
                && $report->project
                && !$report->project->is_confidential
                && $report->project->status !== 'cancelled',
            404
        );

        abort_unless(
            Storage::disk('local')->exists($report->photograph_path),
            404
        );

        return Storage::disk('local')->response(
            $report->photograph_path,
            null,
            [
                'Cache-Control' => 'private, no-store, max-age=0',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }
}
