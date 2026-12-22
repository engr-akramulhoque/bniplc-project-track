<?php

namespace App\Http\Controllers\DailyReports;

use App\Http\Controllers\Controller;
use App\Models\DailyReport;
use App\Models\Project;
use App\Models\Milestone;
use App\Models\Update;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DailyReportController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', DailyReport::class);
        $query = DailyReport::query()->visibleTo($request->user())->with(['project:id,name,code', 'milestone:id,name,code', 'updateRecord:id,title,reference_number', 'creator:id,name'])->withCount('documents');
        $this->applyFilters($query, $request);
        $projects = $this->visibleProjects($request->user())->orderBy('name')->get(['id', 'name', 'code']);
        return view('daily-reports.index', [
            'reports' => $query->latest('report_date')->latest()->paginate(20)->withQueryString(),
            'projects' => $projects,
            'milestones' => Milestone::whereIn('project_id', $projects->pluck('id'))->orderBy('name')->get(['id', 'project_id', 'name', 'code']),
        ]);
    }

    public function create(Request $request): View
    {
        $projects = $this->visibleProjects($request->user())->with('milestones:id,project_id,name,code')->orderBy('name')->get(['id', 'name', 'code']);
        abort_if($projects->isEmpty(), 403, 'No accessible projects are available for daily reporting.');
        return view('daily-reports.create', ['projects' => $projects]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $project = $this->visibleProjects($request->user())->findOrFail($data['project_id']);
        $this->authorize('create', [DailyReport::class, $project]);
        $this->assertAssociations($data);

        $report = DB::transaction(function () use ($request, $data) {
            $data['reference_number'] = $this->reference();
            $data['created_by'] = $request->user()->id;
            if ($request->user()->can('projects.manage')) {
                $data['is_public'] = $request->boolean('is_public');
            } elseif ($request->hasFile('photograph')) {
                $data['is_public'] = false;
            } else {
                unset($data['is_public']);
            }
            unset($data['photograph'], $data['documents']);
            if ($request->hasFile('photograph')) $data['photograph_path'] = $request->file('photograph')->store('daily-reports/photographs', 'local');
            $report = DailyReport::create($data);
            $this->storeDocuments($request, $report);
            $report->histories()->create(['user_id' => $request->user()->id, 'action' => 'created', 'changes' => ['reference_number' => $report->reference_number], 'remarks' => 'Daily progress report created.']);
            return $report;
        });

        return redirect()->route('daily-reports.show', $report)->with('status', 'Daily progress report created successfully.');
    }

    public function show(Request $request, DailyReport $dailyReport): View
    {
        $this->authorize('view', $dailyReport);
        $dailyReport->load(['project', 'milestone', 'updateRecord', 'creator', 'documents.uploader', 'histories.user']);
        return view('daily-reports.show', ['report' => $dailyReport]);
    }

    public function edit(Request $request, DailyReport $dailyReport): View
    {
        $this->authorize('update', $dailyReport);
        $projects = $this->visibleProjects($request->user())->with('milestones:id,project_id,name,code')->orderBy('name')->get(['id', 'name', 'code']);
        return view('daily-reports.edit', ['report' => $dailyReport->load(['documents']), 'projects' => $projects]);
    }

    public function update(Request $request, DailyReport $dailyReport): RedirectResponse
    {
        $this->authorize('update', $dailyReport);
        $data = $this->validated($request);
        $project = $this->visibleProjects($request->user())->findOrFail($data['project_id']);
        $this->authorize('view', $project);
        $this->assertAssociations($data);
        DB::transaction(function () use ($request, $dailyReport, $data) {
            $before = $dailyReport->only(['project_id', 'milestone_id', 'update_id', 'report_date', 'description']);
            $before['photograph_path'] = $dailyReport->photograph_path;
            if ($request->user()->can('projects.manage')) {
                $data['is_public'] = $request->boolean('is_public');
            } elseif ($request->hasFile('photograph')) {
                $data['is_public'] = false;
            } else {
                unset($data['is_public']);
            }
            unset($data['photograph'], $data['documents']);
            if ($request->hasFile('photograph')) {
                if ($dailyReport->photograph_path) Storage::disk('local')->delete($dailyReport->photograph_path);
                $data['photograph_path'] = $request->file('photograph')->store('daily-reports/photographs', 'local');
            }
            $dailyReport->update($data);
            $this->storeDocuments($request, $dailyReport);
            $dailyReport->histories()->create([
                'user_id' => $request->user()->id, 'action' => 'updated',
                'changes' => ['before' => $before, 'after' => $dailyReport->only(array_keys($before))],
                'remarks' => 'Daily progress report updated.',
            ]);
        });
        return redirect()->route('daily-reports.show', $dailyReport)->with('status', 'Daily progress report updated.');
    }

    public function destroy(Request $request, DailyReport $dailyReport): RedirectResponse
    {
        $this->authorize('delete', $dailyReport);
        $dailyReport->histories()->create(['user_id' => $request->user()->id, 'action' => 'deleted', 'remarks' => 'Daily progress report archived.']);
        $dailyReport->delete();
        return redirect()->route('daily-reports.index')->with('status', 'Daily progress report archived.');
    }

    public function photograph(Request $request, DailyReport $dailyReport)
    {
        $this->authorize('view', $dailyReport);
        abort_unless($dailyReport->photograph_path && Storage::disk('local')->exists($dailyReport->photograph_path), 404);
        app(\App\Services\AuditLogger::class)->record('document_downloaded', $dailyReport, [], ['file_name' => basename($dailyReport->photograph_path), 'kind' => 'photograph'], 'Daily report photograph viewed.');
        return Storage::disk('local')->response($dailyReport->photograph_path);
    }

    public function downloadDocument(Request $request, DailyReport $dailyReport, \App\Models\DailyReportDocument $document)
    {
        $this->authorize('view', $dailyReport);
        abort_unless($document->daily_report_id === $dailyReport->id && Storage::disk('local')->exists($document->file_path), 404);
        app(\App\Services\AuditLogger::class)->record('document_downloaded', $document, [], ['file_name' => $document->original_name], 'Daily report supporting document downloaded.');
        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }

    public function destroyDocument(Request $request, DailyReport $dailyReport, \App\Models\DailyReportDocument $document): RedirectResponse
    {
        $this->authorize('update', $dailyReport);
        abort_unless($document->daily_report_id === $dailyReport->id, 404);
        Storage::disk('local')->delete($document->file_path);
        $document->delete();
        $dailyReport->histories()->create(['user_id' => $request->user()->id, 'action' => 'document_removed', 'remarks' => 'Supporting document removed: '.$document->original_name]);
        return back()->with('status', 'Supporting document removed.');
    }

    public function export(Request $request): StreamedResponse
    {
        $this->authorize('viewAny', DailyReport::class);
        abort_unless($request->user()->can('reports.export') || $request->user()->can('daily_reports.manage'), 403);
        $query = DailyReport::query()->visibleTo($request->user())->with(['project:id,name,code', 'milestone:id,name,code', 'updateRecord:id,reference_number,title', 'creator:id,name']);
        $this->applyFilters($query, $request);
        $filename = 'bni-daily-progress-reports-'.now()->format('Ymd-His').'.csv';
        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Reference', 'Report Date', 'Project Code', 'Project', 'Milestone', 'Update Reference', 'Update Title', 'Description', 'Created By', 'Created At']);
            $query->orderByDesc('report_date')->chunk(500, function ($reports) use ($out) {
                foreach ($reports as $report) fputcsv($out, [$report->reference_number, $report->report_date?->format('Y-m-d'), $report->project?->code, $report->project?->name, $report->milestone?->name, $report->updateRecord?->reference_number, $report->updateRecord?->title, $report->description, $report->creator?->name, $report->created_at?->toDateTimeString()]);
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'project_id' => ['required', 'integer', Rule::exists('projects', 'id')->whereNull('deleted_at')],
            'milestone_id' => ['nullable', 'integer', Rule::exists('milestones', 'id')->whereNull('deleted_at')],
            'update_id' => ['nullable', 'integer', Rule::exists('updates', 'id')->whereNull('deleted_at')],
            'report_date' => ['required', 'date', 'before_or_equal:today'],
            'description' => ['required', 'string', 'max:30000'],
            'is_public' => ['nullable', 'boolean'],
            'photograph' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'documents' => ['nullable', 'array', 'max:5'],
            'documents.*' => ['file', 'mimes:'.config('projecttrack.document.allowed_mimes', 'pdf,doc,docx,xls,xlsx,ppt,pptx,csv,txt,jpg,jpeg,png'), 'max:'.(int) config('projecttrack.document.max_upload_kb', 20480)],
        ]);
    }

    private function assertAssociations(array $data): void
    {
        if (!empty($data['milestone_id'])) abort_unless(Milestone::whereKey($data['milestone_id'])->where('project_id', $data['project_id'])->exists(), 422, 'Selected milestone does not belong to the selected project.');
        if (!empty($data['update_id'])) {
            abort_unless(!empty($data['milestone_id']), 422, 'Select the milestone associated with the chosen update.');
            $update = Update::findOrFail($data['update_id']);
            abort_if($update->status === 'cancelled' || $update->cancelled_at, 422, 'Cancelled updates cannot be linked to a daily report.');
            abort_unless($update->project_id == $data['project_id'] && (empty($data['milestone_id']) || $update->milestone_id == $data['milestone_id']), 422, 'Selected update does not belong to the selected project and milestone.');
        }
    }

    private function visibleProjects($user)
    {
        $query = Project::query();
        if (!$user->hasAnyRole(['super-admin', 'system-admin', 'director']) && !$user->can('projects.manage')) {
            $query->where(function ($scope) use ($user) {
                $scope->where('project_manager_id', $user->id)->orWhere('created_by', $user->id)
                    ->orWhereHas('teamMembers', fn ($team) => $team->where('users.id', $user->id))
                    ->orWhereHas('milestones', fn ($milestones) => $milestones->where('responsible_user_id', $user->id)->orWhereHas('updates', fn ($updates) => $updates->where('responsible_user_id', $user->id)->orWhere('created_by', $user->id)));
                if ($user->hasRole('department-head') && $user->department_id) $scope->orWhere('department_id', $user->department_id);
            });
        }
        return $query;
    }

    private function applyFilters($query, Request $request): void
    {
        $query->when($request->filled('from_date'), fn ($q) => $q->whereDate('report_date', '>=', $request->input('from_date')))
            ->when($request->filled('to_date'), fn ($q) => $q->whereDate('report_date', '<=', $request->input('to_date')))
            ->when($request->filled('project_id'), fn ($q) => $q->where('project_id', $request->integer('project_id')))
            ->when($request->filled('milestone_id'), fn ($q) => $q->where('milestone_id', $request->integer('milestone_id')))
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($s) => $s->where('reference_number', 'like', '%'.$request->input('q').'%')->orWhere('description', 'like', '%'.$request->input('q').'%')));
    }

    private function storeDocuments(Request $request, DailyReport $report): void
    {
        $uploaded = [];
        foreach ($request->file('documents', []) as $file) {
            $path = $file->store('daily-reports/documents', 'local');
            $report->documents()->create(['original_name' => $file->getClientOriginalName(), 'file_path' => $path, 'mime_type' => $file->getMimeType(), 'file_size' => $file->getSize(), 'uploaded_by' => $request->user()->id]);
            $uploaded[] = $file->getClientOriginalName();
        }
        if ($uploaded) $report->histories()->create(['user_id' => $request->user()->id, 'action' => 'documents_uploaded', 'changes' => ['files' => $uploaded], 'remarks' => 'Supporting documents uploaded.']);
    }

    private function reference(): string
    {
        do { $reference = 'BNI-DPR-'.now()->format('Y').'-'.Str::upper(Str::random(6)); }
        while (DailyReport::withTrashed()->where('reference_number', $reference)->exists());
        return $reference;
    }
}
