@extends('layouts.admin')
@section('title', 'Project Milestones')
@section('page-heading', 'Project Milestones')
@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div><a href="{{ route('admin.projects.show', $project) }}" class="small text-decoration-none">{{ $project->name }}</a><h1 class="h4 fw-bold mb-0 mt-1">Milestones</h1></div>
    <a href="{{ route('admin.projects.milestones.create', $project) }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add milestone</a>
</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="section-card p-3 p-lg-4">
    <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Milestone</th><th>Target date</th><th>Completed date</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody>
    @forelse($milestones as $milestone)
        @php($colors=['planned'=>'secondary','in_progress'=>'info','completed'=>'success','delayed'=>'danger','on_hold'=>'warning'])
        <tr><td><div class="fw-semibold">{{ $milestone->title }}</div><div class="small text-secondary">{{ $milestone->description }}</div></td><td>{{ $milestone->target_date->format('d M Y') }}</td><td>{{ $milestone->completed_at?->format('d M Y') ?? '—' }}</td><td><span class="badge text-bg-{{ $colors[$milestone->status] ?? 'secondary' }}">{{ $milestone->status_label }}</span></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.projects.milestones.edit', [$project,$milestone]) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('admin.projects.milestones.destroy', [$project,$milestone]) }}" onsubmit="return confirm('Delete this milestone?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
    @empty<tr><td colspan="5" class="text-center text-secondary py-5">No milestones have been added.</td></tr>@endforelse
    </tbody></table></div>{{ $milestones->links() }}
</div>
@endsection
