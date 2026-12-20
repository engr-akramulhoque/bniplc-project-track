<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\DailyReport;
use App\Models\DeadlineExtensionRequest;
use App\Models\DirectorFeedback;
use App\Models\DocumentActivity;
use App\Models\Milestone;
use App\Models\Project;
use App\Models\ProjectActivity;
use App\Models\Update;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReportController extends Controller
{
    private const REPORTS = [
        'overview' => 'Overall Project Progress', 'projects' => 'Project Report',
        'milestones' => 'Milestone Report', 'updates' => 'Update Status Report',
        'daily' => 'Daily Progress Report', 'overdue' => 'Overdue Milestones',
        'extensions' => 'Deadline Extension Report', 'feedback' => 'Director Feedback Report',
        'users' => 'User Activity Report', 'documents' => 'Document Activity Report',
    ];

    public function index(Request $request)
    {
        $type = array_key_exists($request->string('type')->toString(), self::REPORTS) ? $request->string('type')->toString() : 'overview';
        [$rows, $summary] = $this->buildReport($request, $type);
        $projects = Project::query()->visibleTo($request->user())->orderBy('name')->get(['id', 'name', 'code']);
        return view('reports.index', ['type' => $type, 'types' => self::REPORTS, 'rows' => $rows, 'summary' => $summary, 'projects' => $projects]);
    }

    public function export(Request $request, string $format)
    {
        abort_unless(in_array($format, ['csv', 'excel', 'pdf'], true), 404);
        abort_unless($request->user()->can('reports.export'), 403);
        $type = array_key_exists($request->string('type')->toString(), self::REPORTS) ? $request->string('type')->toString() : 'overview';
        [$rows] = $this->buildReport($request, $type);
        $title = self::REPORTS[$type];
        $filename = 'bni-projecttrack-'.$type.'-'.now()->format('Ymd-His');

        if ($format === 'pdf') {
            $lines = [$title, 'Generated: '.now()->format('d M Y H:i'), ''];
            foreach ($rows as $row) $lines[] = implode(' | ', array_map(fn ($v) => (string) $v, array_values($row)));
            $pdf = $this->makePdf($lines);
            return response($pdf, 200, ['Content-Type' => 'application/pdf', 'Content-Disposition' => 'attachment; filename="'.$filename.'.pdf"']);
        }

        if ($format === 'excel') {
            $xml = $this->makeExcelXml($title, $rows);
            return response($xml, 200, ['Content-Type' => 'application/vnd.ms-excel; charset=UTF-8', 'Content-Disposition' => 'attachment; filename="'.$filename.'.xls"']);
        }

        $callback = function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            if ($rows) fputcsv($out, array_keys($rows[0]));
            foreach ($rows as $row) fputcsv($out, array_values($row));
            fclose($out);
        };
        return response()->streamDownload($callback, $filename.'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function buildReport(Request $request, string $type): array
    {
        $projectId = $request->integer('project_id') ?: null;
        $from = $request->date('from'); $to = $request->date('to');
        $projectScope = fn ($q) => $q->visibleTo($request->user())->when($projectId, fn ($b) => $b->where('id', $projectId));
        $filterDates = function ($q, string $column) use ($from, $to) { return $q->when($from, fn ($b) => $b->whereDate($column, '>=', $from))->when($to, fn ($b) => $b->whereDate($column, '<=', $to)); };

        switch ($type) {
            case 'overview':
            case 'projects':
                $q = $projectScope(Project::query())->with(['manager', 'department', 'milestones']);
                if ($type === 'overview') {
                    $rows = $q->get()->map(fn ($p) => ['Project Code'=>$p->code, 'Project'=>$p->name, 'Department'=>$p->department?->name ?? '-', 'Manager'=>$p->manager?->name ?? '-', 'Status'=>Str::headline($p->status), 'Progress (%)'=>number_format((float)$p->progress_percentage, 2), 'Milestones'=>$p->milestones->count(), 'Target Date'=>$p->target_completion_date?->format('Y-m-d') ?? '-'])->all();
                } else {
                    $rows = $q->get()->map(fn ($p) => ['Project Code'=>$p->code, 'Project'=>$p->name, 'Category'=>$p->category ?? '-', 'Manager'=>$p->manager?->name ?? '-', 'Status'=>Str::headline($p->status), 'Progress (%)'=>number_format((float)$p->progress_percentage,2), 'Start Date'=>$p->start_date?->format('Y-m-d') ?? '-', 'Target Date'=>$p->target_completion_date?->format('Y-m-d') ?? '-'])->all();
                }
                return [$rows, ['Projects'=>count($rows), 'Active'=>collect($rows)->where('Status','Active')->count(), 'Completed'=>collect($rows)->where('Status','Completed')->count()]];

            case 'milestones':
            case 'overdue':
                $q = Milestone::query()->whereHas('project', fn ($p) => $p->visibleTo($request->user())->when($projectId, fn ($b) => $b->whereKey($projectId)))->with(['project','responsible']);
                if ($type === 'overdue') $q->overdue();
                $filterDates($q, 'current_approved_deadline');
                $rows = $q->get()->map(fn ($m) => ['Project'=>$m->project?->name ?? '-', 'Milestone Code'=>$m->code, 'Milestone'=>$m->name, 'Responsible'=>$m->responsible?->name ?? '-', 'Status'=>Str::headline($m->status), 'Progress (%)'=>number_format((float)$m->progress_percentage,2), 'Original Deadline'=>$m->original_deadline?->format('Y-m-d') ?? '-', 'Approved Deadline'=>$m->current_approved_deadline?->format('Y-m-d') ?? '-', 'Actual Completion'=>$m->actual_completion_date?->format('Y-m-d') ?? '-', 'Late vs Original'=>$m->wasCompletedLate() ? 'Yes' : 'No'])->all();
                return [$rows, ['Milestones'=>count($rows), 'Overdue'=>collect($rows)->filter(fn ($r) => $r['Status'] !== 'Completed' && $r['Status'] !== 'Cancelled' && $r['Approved Deadline'] !== '-' && $r['Approved Deadline'] < today()->toDateString())->count()]];

            case 'updates':
                $q = Update::query()->whereHas('project', fn ($p) => $p->visibleTo($request->user())->when($projectId, fn ($b) => $b->whereKey($projectId)))->with(['project','milestone','responsible','creator']);
                $filterDates($q, 'report_date');
                $q->when($request->filled('status'), fn ($b) => $b->where('status', $request->string('status')->toString()));
                $rows = $q->get()->map(fn ($u) => ['Reference'=>$u->reference_number, 'Project'=>$u->project?->name ?? '-', 'Milestone'=>$u->milestone?->name ?? '-', 'Title'=>$u->title, 'Responsible'=>$u->responsible?->name ?? '-', 'Created By'=>$u->creator?->name ?? '-', 'Status'=>Str::headline($u->status), 'Progress (%)'=>number_format((float)$u->progress_percentage,2), 'Report Date'=>$u->report_date?->format('Y-m-d') ?? '-'])->all();
                return [$rows, ['Updates'=>count($rows), 'Completed'=>collect($rows)->where('Status','Completed')->count()]];

            case 'daily':
                $q = DailyReport::query()->visibleTo($request->user())->with(['project','milestone','creator'])->when($projectId, fn ($b) => $b->where('project_id',$projectId));
                $filterDates($q, 'report_date');
                $rows = $q->get()->map(fn ($r) => ['Reference'=>$r->reference_number, 'Date'=>$r->report_date?->format('Y-m-d') ?? '-', 'Project'=>$r->project?->name ?? '-', 'Milestone'=>$r->milestone?->name ?? '-', 'Reported By'=>$r->creator?->name ?? '-', 'Description'=>Str::limit(strip_tags($r->description),500)])->all();
                return [$rows, ['Daily Reports'=>count($rows)]];

            case 'extensions':
                $q = DeadlineExtensionRequest::query()->whereHas('milestone.project', fn ($p) => $p->visibleTo($request->user())->when($projectId, fn ($b) => $b->whereKey($projectId)))->with(['milestone.project','requester','reviewer']);
                $filterDates($q, 'created_at');
                $rows = $q->get()->map(fn ($e) => ['Project'=>$e->milestone?->project?->name ?? '-', 'Milestone'=>$e->milestone?->name ?? '-', 'Requested By'=>$e->requester?->name ?? '-', 'Previous Deadline'=>$e->previous_deadline?->format('Y-m-d'), 'Proposed Deadline'=>$e->proposed_deadline?->format('Y-m-d'), 'Reason'=>Str::limit($e->reason,350), 'Status'=>Str::headline($e->status), 'Reviewed By'=>$e->reviewer?->name ?? '-', 'Reviewed At'=>$e->reviewed_at?->format('Y-m-d H:i') ?? '-'])->all();
                return [$rows, ['Requests'=>count($rows), 'Pending'=>collect($rows)->where('Status','Pending')->count(), 'Approved'=>collect($rows)->where('Status','Approved')->count(), 'Rejected'=>collect($rows)->where('Status','Rejected')->count()]];

            case 'feedback':
                $q = DirectorFeedback::query()->threads()->whereHas('project', fn ($p) => $p->visibleTo($request->user())->when($projectId, fn ($b) => $b->whereKey($projectId)))->with(['project','milestone','updateRecord','user']);
                $filterDates($q, 'created_at');
                $rows = $q->get()->map(fn ($f) => ['Project'=>$f->project?->name ?? '-', 'Milestone'=>$f->milestone?->name ?? '-', 'Update'=>$f->updateRecord?->reference_number ?? '-', 'Type'=>Str::headline($f->type), 'Subject'=>$f->subject, 'Raised By'=>$f->user?->name ?? '-', 'Status'=>Str::headline($f->status), 'Created'=>$f->created_at?->format('Y-m-d H:i')])->all();
                return [$rows, ['Feedback Threads'=>count($rows), 'Open'=>collect($rows)->where('Status','Open')->count(), 'Resolved'=>collect($rows)->where('Status','Resolved')->count()]];

            case 'users':
                abort_unless($request->user()->can('audit_logs.view') || $request->user()->hasAnyRole(['super-admin','system-admin','director']), 403);
                $activities = collect();
                $projectActivities = ProjectActivity::query()->with(['user','project'])->whereHas('project', fn ($p) => $p->visibleTo($request->user())->when($projectId, fn ($b) => $b->whereKey($projectId)));
                $filterDates($projectActivities, 'created_at');
                foreach ($projectActivities->latest()->limit(1000)->get() as $a) $activities->push(['Date'=>$a->created_at?->format('Y-m-d H:i'), 'User'=>$a->user?->name ?? 'System/Deleted User', 'Project'=>$a->project?->name ?? '-', 'Action'=>Str::headline($a->action), 'Description'=>$a->description ?? '-']);

                $milestoneActivities = \App\Models\MilestoneActivity::query()->with(['user','milestone.project'])->whereHas('milestone.project', fn ($p) => $p->visibleTo($request->user())->when($projectId, fn ($b) => $b->whereKey($projectId)));
                $filterDates($milestoneActivities, 'created_at');
                foreach ($milestoneActivities->latest()->limit(1000)->get() as $a) $activities->push(['Date'=>$a->created_at?->format('Y-m-d H:i'), 'User'=>$a->user?->name ?? 'System/Deleted User', 'Project'=>$a->milestone?->project?->name ?? '-', 'Action'=>Str::headline($a->action), 'Description'=>$a->description ?? '-']);

                $updateActivities = \App\Models\UpdateStatusHistory::query()->with(['user','updateRecord.project'])->whereHas('updateRecord.project', fn ($p) => $p->visibleTo($request->user())->when($projectId, fn ($b) => $b->whereKey($projectId)));
                $filterDates($updateActivities, 'created_at');
                foreach ($updateActivities->latest()->limit(1000)->get() as $a) $activities->push(['Date'=>$a->created_at?->format('Y-m-d H:i'), 'User'=>$a->user?->name ?? 'System/Deleted User', 'Project'=>$a->updateRecord?->project?->name ?? '-', 'Action'=>'Update status changed to '.Str::headline($a->to_status), 'Description'=>$a->remarks ?? '-']);

                $dailyActivities = \App\Models\DailyReportHistory::query()->with(['user','report.project'])->whereHas('report', fn ($r) => $r->visibleTo($request->user())->when($projectId, fn ($b) => $b->where('project_id',$projectId)));
                $filterDates($dailyActivities, 'created_at');
                foreach ($dailyActivities->latest()->limit(1000)->get() as $a) $activities->push(['Date'=>$a->created_at?->format('Y-m-d H:i'), 'User'=>$a->user?->name ?? 'System/Deleted User', 'Project'=>$a->report?->project?->name ?? '-', 'Action'=>'Daily report '.Str::headline($a->action), 'Description'=>$a->remarks ?? '-']);

                $rows = $activities->sortByDesc('Date')->take(2000)->values()->all();
                return [$rows, ['Activity Records'=>count($rows)]];

            case 'documents':
                abort_unless($request->user()->can('audit_logs.view') || $request->user()->can('documents.manage'), 403);
                $q = DocumentActivity::query()->with(['user','document'])->whereHas('document', function ($d) use ($request, $projectId) {
                    $d->where(function ($types) use ($request, $projectId) {
                        $types->where(function ($p) use ($request, $projectId) {
                            $p->where('documentable_type', Project::class)->whereIn('documentable_id', Project::query()->visibleTo($request->user())->when($projectId, fn ($b) => $b->whereKey($projectId))->select('id'));
                        })->orWhere(function ($m) use ($request, $projectId) {
                            $m->where('documentable_type', Milestone::class)->whereIn('documentable_id', Milestone::query()->whereHas('project', fn ($p) => $p->visibleTo($request->user())->when($projectId, fn ($b) => $b->whereKey($projectId)))->select('id'));
                        })->orWhere(function ($r) use ($request, $projectId) {
                            $r->where('documentable_type', DailyReport::class)->whereIn('documentable_id', DailyReport::query()->visibleTo($request->user())->when($projectId, fn ($b) => $b->where('project_id', $projectId))->select('id'));
                        })->orWhere(function ($u) use ($request, $projectId) {
                            $u->where('documentable_type', Update::class)->whereIn('documentable_id', Update::query()->whereHas('project', fn ($p) => $p->visibleTo($request->user())->when($projectId, fn ($b) => $b->whereKey($projectId)))->select('id'));
                        });
                    });
                });
                $filterDates($q, 'created_at');
                $rows = $q->latest()->limit(2000)->get()->map(fn ($a) => ['Date'=>$a->created_at?->format('Y-m-d H:i'), 'User'=>$a->user?->name ?? 'System/Deleted User', 'Document'=>$a->document?->original_name ?? '-', 'Action'=>Str::headline($a->action), 'IP Address'=>$a->ip_address ?? '-'])->all();
                return [$rows, ['Document Activities'=>count($rows)]];
        }
        return [[], []];
    }

    private function makeExcelXml(string $title, array $rows): string
    {
        $cell = fn ($value) => '<Cell><Data ss:Type="String">'.htmlspecialchars((string)$value, ENT_XML1 | ENT_COMPAT, 'UTF-8').'</Data></Cell>';
        $xml = '<?xml version="1.0" encoding="UTF-8"?><Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"><Worksheet ss:Name="Report"><Table>';
        $xml .= '<Row>'.$cell($title).'</Row>';
        if ($rows) { $xml .= '<Row>'.implode('', array_map($cell, array_keys($rows[0]))).'</Row>'; foreach ($rows as $row) $xml .= '<Row>'.implode('', array_map($cell, array_values($row))).'</Row>'; }
        return $xml.'</Table></Worksheet></Workbook>';
    }

    /** Generate a small dependency-free, multi-page PDF report using standard Helvetica. */
    private function makePdf(array $lines): string
    {
        $wrapped = [];
        foreach ($lines as $line) foreach (explode("\n", wordwrap(Str::ascii((string)$line), 105, "\n", true)) as $part) $wrapped[] = $part;
        $pages = array_chunk($wrapped ?: ['No records found.'], 48);
        $objects = []; $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>'; $pageRefs = [];
        $fontId = 3 + count($pages) * 2; $objects[$fontId] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
        foreach ($pages as $i => $pageLines) {
            $pageId = 3 + $i * 2; $contentId = $pageId + 1; $pageRefs[] = "$pageId 0 R";
            $stream = "BT\n/F1 9 Tf\n40 800 Td\n13 TL\n";
            foreach ($pageLines as $line) $stream .= '('.str_replace(['\\','(',')'], ['\\\\','\\(','\\)'], $line).") Tj\nT*\n";
            $stream .= 'ET';
            $objects[$contentId] = '<< /Length '.strlen($stream)." >>\nstream\n{$stream}\nendstream";
            $objects[$pageId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 842] /Resources << /Font << /F1 {$fontId} 0 R >> >> /Contents {$contentId} 0 R >>";
        }
        $objects[2] = '<< /Type /Pages /Kids ['.implode(' ', $pageRefs).'] /Count '.count($pages).' >>';
        ksort($objects); $pdf = "%PDF-1.4\n"; $offsets = [0];
        foreach ($objects as $id => $object) { $offsets[$id] = strlen($pdf); $pdf .= "$id 0 obj\n$object\nendobj\n"; }
        $xref = strlen($pdf); $max = max(array_keys($objects)); $pdf .= "xref\n0 ".($max+1)."\n0000000000 65535 f \n";
        for ($i=1; $i <= $max; $i++) $pdf .= sprintf("%010d 00000 n \n", $offsets[$i] ?? 0);
        return $pdf.'trailer << /Size '.($max+1).' /Root 1 0 R >>'."\nstartxref\n{$xref}\n%%EOF";
    }
}
