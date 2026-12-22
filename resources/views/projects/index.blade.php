<x-app-layout>
    <x-slot name="header">Project Management</x-slot>
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Projects</h1>
            <p class="text-secondary small mb-0">Create, monitor and administer BNI PLC projects.</p>
        </div>
        @can('create', App\Models\Project::class)
            <a href="{{ route('projects.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> New project</a>
        @endcan
    </div>
    <div class="card section-card mb-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-lg-4"><label class="form-label small">Search projects</label><input class="form-control"
                    name="q" value="{{ request('q') }}" placeholder="Name, project code or reference"></div>
            <div class="col-sm-6 col-lg-2"><label class="form-label small">Status</label><select class="form-select"
                    name="status">
                    <option value="">All statuses</option>
                    @foreach ($statuses as $status => $label)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-lg-2"><label class="form-label small">Department</label><select class="form-select"
                    name="department_id">
                    <option value="">All departments</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected(request('department_id') == $department->id)>{{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-lg-2"><label class="form-label small">Category</label><select class="form-select"
                    name="category">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                    @endforeach
                </select></div>
            <div class="col-sm-6 col-lg-2 d-flex gap-2"><button class="btn btn-primary flex-grow-1">Filter</button><a
                    href="{{ route('projects.index') }}" class="btn btn-light border">Reset</a></div>
        </form>
    </div>
    <div class="card section-card">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Project</th>
                        <th>Department</th>
                        <th>Project manager</th>
                        <th>Team</th>
                        <th>Status</th>
                        <th>Target date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                        <tr>
                            <td><a class="fw-semibold text-decoration-none"
                                    href="{{ route('projects.show', $project) }}">{{ $project->name }}</a>
                                <div class="text-secondary small">{{ $project->code }} ·
                                    {{ $project->reference_number }}</div>
                            </td>
                            <td>{{ $project->department?->name ?? '—' }}</td>
                            <td>{{ $project->manager?->name ?? 'Unassigned' }}</td>
                            <td>{{ $project->team_members_count }}</td>
                            <td><span
                                    class="badge {{ $project->status === 'completed' ? 'text-bg-success' : ($project->status === 'on_hold' ? 'text-bg-warning' : ($project->status === 'cancelled' ? 'text-bg-secondary' : 'text-bg-primary')) }}">{{ config('projecttrack.project_status_labels.' . $project->status, str_replace('_', ' ', ucfirst($project->status))) }}</span>
                            </td>
                            <td>{{ $project->target_completion_date?->format(config('projecttrack.date_format', 'd M Y')) ?? '—' }}
                            </td>
                            <td><a href="{{ route('projects.show', $project) }}"
                                    class="btn btn-sm btn-light border">View</a></td>
                    </tr>@empty<tr>
                            <td colspan="7" class="text-center text-secondary py-5">No projects found. Adjust your
                                filters or create a project.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3">{{ $projects->links() }}</div>
    </div>
</x-app-layout>
