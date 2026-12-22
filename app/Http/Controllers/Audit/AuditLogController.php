<?php

namespace App\Http\Controllers\Audit;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', AuditLog::class);
        $filters = $this->validatedFilters($request);
        $logs = AuditLog::query()->with('user:id,name,email')
            ->search($filters)->latest('created_at')->latest('id')->paginate(30)->withQueryString();

        return view('audit.index', [
            'logs' => $logs,
            'filters' => $filters,
            'users' => User::query()->whereHas('auditLogs')->orderBy('name')->get(['id', 'name']),
            'events' => AuditLog::query()->select('event')->distinct()->orderBy('event')->pluck('event'),
            'total' => AuditLog::query()->count(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $this->authorize('export', AuditLog::class);
        $filters = $this->validatedFilters($request);
        app(\App\Services\AuditLogger::class)->record('audit_exported', null, [], ['filters' => $filters], 'Audit log CSV export generated.', 'Audit Trail');
        $filename = 'bni-projecttrack-audit-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($filters): void {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Timestamp', 'User', 'Email', 'Event', 'Subject', 'Description', 'Previous Values', 'New Values', 'IP Address', 'User Agent']);

            AuditLog::query()->with('user:id,name,email')->search($filters)
                ->orderBy('created_at')->orderBy('id')->chunk(500, function ($logs) use ($output): void {
                    foreach ($logs as $log) {
                        fputcsv($output, [
                            $log->created_at?->toDateTimeString(),
                            $this->csvSafe($log->user?->name ?? 'System / Deleted user'),
                            $this->csvSafe($log->user?->email),
                            $this->csvSafe($log->event),
                            $this->csvSafe($log->subject),
                            $this->csvSafe($log->description),
                            $this->csvSafe(json_encode($log->old_values, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)),
                            $this->csvSafe(json_encode($log->new_values, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)),
                            $this->csvSafe($log->ip_address),
                            $this->csvSafe($log->user_agent),
                        ]);
                    }
                });
            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function validatedFilters(Request $request): array
    {
        return $request->validate([
            'q' => ['nullable', 'string', 'max:150'],
            'event' => ['nullable', 'string', 'max:80'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', function (string $attribute, mixed $value, \Closure $fail) use ($request): void {
                if ($value && $request->filled('from') && $value < $request->input('from')) {
                    $fail('The end date must be on or after the start date.');
                }
            }],
        ]);
    }

    private function csvSafe(?string $value): ?string
    {
        if ($value !== null && preg_match('/^[=+\-@\t\r]/', $value)) {
            return "'".$value;
        }
        return $value;
    }
}
