@extends('layouts.admin')
@section('title', 'Projects')
@section('page-heading', 'Project Management')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Projects</h1>
            <p class="text-secondary mb-0">Manage BNI PLC real estate and building projects.</p>
        </div>
        <a href="{{ route('admin.projects.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add project</a>
    </div>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="alert alert-warning">{{ session('error') }}</div>@endif

    <section class="section-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.projects.index') }}" class="row g-2">
            <div class="col-12 col-md-7">
                <input name="search" value="{{ request('search') }}" class="form-control"
                       placeholder="Search project name, code, location or Director">
            </div>
            <div class="col-8 col-md-3">
                <select name="status" class="form-select">
                    <option value="">All statuses</option>
                    @foreach (\App\Models\Project::STATUSES as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-4 col-md-2 d-flex gap-2">
                <button class="btn btn-outline-primary flex-grow-1">Filter</button>
                <a href="{{ route('admin.projects.index') }}" class="btn btn-light border" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </section>

    <section class="section-card overflow-hidden">
        <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
            <h2 class="h6 fw-bold mb-0">Project directory</h2>
            <span class="text-secondary small">{{ $projects->total() }} project(s)</span>
        </div>
        @if ($projects->count())
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Project</th>
                            <th>Location</th>
                            <th>Director</th>
                            <th>Status</th>
                            <th class="text-end pe-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach ($projects as $project)
                        <tr>
                            <td class="ps-3">
                                <a href="{{ route('admin.projects.show', $project) }}" class="fw-semibold text-decoration-none">{{ $project->name }}</a>
                                <div class="text-secondary small">{{ $project->project_code }}</div>
                            </td>
                            <td>{{ $project->location }}</td>
                            <td>
                                <div>{{ $project->director_name }}</div>
                                <div class="text-secondary small">{{ $project->director_email }}</div>
                            </td>
                            <td>
                                @php($badge = ['active'=>'success','on_hold'=>'warning','completed'=>'primary','archived'=>'secondary'][$project->status] ?? 'secondary')
                                <span class="badge text-bg-{{ $badge }}">{{ $project->status_label }}</span>
                            </td>
                            <td class="text-end pe-3">
                                <a href="{{ route('admin.projects.show', $project) }}" class="btn btn-sm btn-light border" title="View"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-sm btn-light border" title="Edit"><i class="bi bi-pencil"></i></a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3 border-top">{{ $projects->links() }}</div>
        @else
            <div class="text-center py-5 px-3">
                <div class="metric-icon mx-auto mb-3"><i class="bi bi-buildings"></i></div>
                <h3 class="h6 fw-bold">No projects found</h3>
                <p class="text-secondary small">Create your first project to start managing project information.</p>
                <a href="{{ route('admin.projects.create') }}" class="btn btn-primary btn-sm">Create first project</a>
            </div>
        @endif
    </section>
@endsection
