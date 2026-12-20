<x-app-layout>
    <x-slot name="header">Audit Trail</x-slot>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="h4 mb-1">System Audit Trail</h1>
            <p class="text-muted mb-0">Review authentication, project, workflow, document and administration activity.</p>
        </div>
        @can('audit_logs.export')
            <a class="btn btn-outline-primary" href="{{ route('audit-logs.export', request()->query()) }}"><i class="bi bi-download me-1"></i>Export CSV</a>
        @endcan
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-muted small">Total recorded events</div><div class="fs-3 fw-semibold">{{ number_format($total) }}</div></div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-muted small">Matching records</div><div class="fs-3 fw-semibold">{{ number_format($logs->total()) }}</div></div></div></div>
    </div>

    <div class="card border-0 shadow-sm mb-4"><div class="card-body">
        <form method="GET" action="{{ route('audit-logs.index') }}" class="row g-3 align-items-end">
            <div class="col-lg-3"><label class="form-label" for="q">Search</label><input id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" placeholder="Subject, description, event or IP"></div>
            <div class="col-md-6 col-lg-2"><label class="form-label" for="event">Event</label><select id="event" name="event" class="form-select"><option value="">All events</option>@foreach($events as $event)<option value="{{ $event }}" @selected(($filters['event'] ?? '') === $event)>{{ str($event)->replace('_',' ')->title() }}</option>@endforeach</select></div>
            <div class="col-md-6 col-lg-2"><label class="form-label" for="user_id">User</label><select id="user_id" name="user_id" class="form-select"><option value="">All users</option>@foreach($users as $user)<option value="{{ $user->id }}" @selected((string)($filters['user_id'] ?? '') === (string)$user->id)>{{ $user->name }}</option>@endforeach</select></div>
            <div class="col-md-6 col-lg-2"><label class="form-label" for="from">From</label><input type="date" id="from" name="from" value="{{ $filters['from'] ?? '' }}" class="form-control"></div>
            <div class="col-md-6 col-lg-2"><label class="form-label" for="to">To</label><input type="date" id="to" name="to" value="{{ $filters['to'] ?? '' }}" class="form-control"></div>
            <div class="col-lg-1 d-flex gap-2"><button class="btn btn-primary flex-grow-1" type="submit" title="Filter"><i class="bi bi-search"></i></button><a class="btn btn-outline-secondary" href="{{ route('audit-logs.index') }}" title="Clear"><i class="bi bi-x-lg"></i></a></div>
        </form>
    </div></div>

    <div class="card border-0 shadow-sm"><div class="card-body p-0">
        <div class="table-responsive"><table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th class="ps-3">Timestamp</th><th>User / IP</th><th>Event</th><th>Subject & Description</th><th>Changes</th></tr></thead>
            <tbody>
            @forelse($logs as $log)
                <tr>
                    <td class="ps-3 text-nowrap"><div class="fw-semibold">{{ $log->created_at?->format(config('projecttrack.date_format', 'd M Y')) }}</div><small class="text-muted">{{ $log->created_at?->format('H:i:s') }}</small></td>
                    <td><div class="fw-semibold">{{ $log->user?->name ?? 'System / Deleted user' }}</div><small class="text-muted">{{ $log->ip_address ?? 'IP unavailable' }}</small></td>
                    <td><span class="badge text-bg-light border">{{ str($log->event)->replace('_',' ')->title() }}</span></td>
                    <td><div class="fw-semibold">{{ $log->subject ?? 'System' }}</div><small class="text-muted">{{ $log->description }}</small></td>
                    <td style="min-width:220px">
                        @if($log->old_values || $log->new_values)
                            <details><summary class="small text-primary">View previous / new values</summary>
                                @if($log->old_values)<div class="small mt-2"><strong>Previous</strong><pre class="small bg-light rounded p-2 mb-2 text-wrap">{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre></div>@endif
                                @if($log->new_values)<div class="small"><strong>New</strong><pre class="small bg-light rounded p-2 mb-0 text-wrap">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre></div>@endif
                            </details>
                        @else<span class="text-muted small">—</span>@endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-5">No audit records match the selected filters.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </div><div class="card-footer bg-white">{{ $logs->links() }}</div></div>
</x-app-layout>
