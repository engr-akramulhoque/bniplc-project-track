<x-app-layout>
    <x-slot name="header">Milestone Management</x-slot>
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4"><div><h1 class="h4 fw-bold mb-1">Milestones</h1><p class="text-secondary small mb-0">Track project deliverables, owners and approved deadlines.</p></div></div>
    <div class="card section-card mb-3"><form method="GET" class="row g-2 align-items-end">
        <div class="col-lg-4"><label class="form-label small">Search milestones</label><input name="q" class="form-control" value="{{ request('q') }}" placeholder="Milestone name or code"></div>
        <div class="col-md-3"><label class="form-label small">Project</label><select name="project_id" class="form-select"><option value="">All accessible projects</option>@foreach($projects as $item)<option value="{{ $item->id }}" @selected(request('project_id')==$item->id)>{{ $item->name }} · {{ $item->code }}</option>@endforeach</select></div>
        <div class="col-md-2"><label class="form-label small">Status</label><select name="status" class="form-select"><option value="">All statuses</option>@foreach($statuses as $status=>$label)<option value="{{ $status }}" @selected(request('status')===$status)>{{ $label }}</option>@endforeach</select></div>
        <div class="col-md-1"><div class="form-check mb-2"><input type="checkbox" class="form-check-input" name="overdue" value="1" id="overdue" @checked(request()->boolean('overdue'))><label for="overdue" class="form-check-label small">Overdue</label></div></div>
        <div class="col-md-2 d-flex gap-2"><button class="btn btn-primary flex-grow-1">Filter</button><a href="{{ route('milestones.index') }}" class="btn btn-light border">Reset</a></div>
    </form></div>
    <div class="card section-card"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Milestone</th><th>Project</th><th>Responsible</th><th>Status</th><th>Approved deadline</th><th>Deadline flag</th><th></th></tr></thead><tbody>
    @forelse($milestones as $milestone)<tr>
        <td><a class="fw-semibold text-decoration-none" href="{{ route('projects.milestones.show', [$milestone->project, $milestone]) }}">{{ $milestone->name }}</a><div class="text-secondary small">{{ $milestone->code }}</div></td>
        <td>{{ $milestone->project?->name }}<div class="text-secondary small">{{ $milestone->project?->code }}</div></td>
        <td>{{ $milestone->responsible?->name ?? 'Unassigned' }}</td>
        <td><span class="badge {{ $milestone->status==='completed'?'text-bg-success':($milestone->status==='on_hold'?'text-bg-warning':($milestone->status==='cancelled'?'text-bg-secondary':'text-bg-primary')) }}">{{ config('projecttrack.milestone_status_labels.'.$milestone->status, str_replace('_',' ',ucfirst($milestone->status))) }}</span></td>
        <td>{{ $milestone->current_approved_deadline?->format(config('projecttrack.date_format', 'd M Y')) ?? '—' }}</td>
        <td>@if($milestone->isOverdue())<span class="badge text-bg-danger">Overdue</span>@else<span class="text-secondary small">On track</span>@endif</td>
        <td><a href="{{ route('projects.milestones.show', [$milestone->project, $milestone]) }}" class="btn btn-sm btn-light border">View</a></td>
    </tr>@empty<tr><td colspan="7" class="text-center text-secondary py-5">No milestones found for the selected filters.</td></tr>@endforelse
    </tbody></table></div><div class="d-flex justify-content-end mt-3">{{ $milestones->links() }}</div></div>
</x-app-layout>
