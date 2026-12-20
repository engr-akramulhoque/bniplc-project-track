<x-app-layout>
    <x-slot name="header">Employee & User Administration</x-slot>
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div><h1 class="h4 fw-bold mb-1">Employees & user accounts</h1><p class="text-secondary small mb-0">Manage employee profiles, departments, access roles and account status.</p></div>
        @can('users.create')<a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm px-3"><i class="bi bi-person-plus me-1"></i> Add employee</a>@endcan
    </div>
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3"><div class="card metric-card"><div class="metric-label">Total employees</div><div class="metric-value">{{ $users->total() }}</div><div class="metric-foot">Matching current filters</div></div></div>
        <div class="col-6 col-xl-3"><div class="card metric-card"><div class="metric-label">Departments</div><div class="metric-value">{{ $departments->count() }}</div><div class="metric-foot">Active departments</div></div></div>
        <div class="col-6 col-xl-3"><div class="card metric-card"><div class="metric-label">Available roles</div><div class="metric-value">{{ $roles->count() }}</div><div class="metric-foot">Organizational access profiles</div></div></div>
        <div class="col-6 col-xl-3"><div class="card metric-card"><div class="metric-label">Current page</div><div class="metric-value">{{ $users->currentPage() }}</div><div class="metric-foot">Of {{ $users->lastPage() }} pages</div></div></div>
    </div>
    <div class="card section-card">
        <form method="GET" class="row g-2 align-items-end mb-3">
            <div class="col-12 col-lg-4"><label class="form-label">Search employees</label><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Name, employee ID, email or phone"></div>
            <div class="col-6 col-lg-2"><label class="form-label">Department</label><select class="form-select" name="department"><option value="">All departments</option>@foreach($departments as $department)<option value="{{ $department->id }}" @selected(request('department') == $department->id)>{{ $department->name }}</option>@endforeach</select></div>
            <div class="col-6 col-lg-2"><label class="form-label">Role</label><select class="form-select" name="role"><option value="">All roles</option>@foreach($roles as $role)<option value="{{ $role->name }}" @selected(request('role') === $role->name)>{{ str($role->name)->replace('-', ' ')->title() }}</option>@endforeach</select></div>
            <div class="col-6 col-lg-2"><label class="form-label">Account status</label><select class="form-select" name="status"><option value="">All statuses</option><option value="active" @selected(request('status') === 'active')>Active</option><option value="inactive" @selected(request('status') === 'inactive')>Inactive</option></select></div>
            <div class="col-6 col-lg-2 d-flex gap-2"><button class="btn btn-primary btn-sm flex-fill">Filter</button><a href="{{ route('admin.users.index') }}" class="btn btn-light border btn-sm">Reset</a></div>
        </form>
        <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Employee</th><th>Employee ID</th><th>Department / Designation</th><th>Role</th><th>Status</th><th>Last login</th><th></th></tr></thead><tbody>
        @forelse($users as $user)
            <tr>
                <td><div class="d-flex align-items-center gap-2"><img src="{{ $user->profile_photo_url }}" class="rounded-circle" width="36" height="36" alt=""><div><a href="{{ route('admin.users.show', $user) }}" class="fw-semibold text-decoration-none text-dark">{{ $user->name }}</a><div class="text-secondary small">{{ $user->email }}</div></div></div></td>
                <td>{{ $user->employee_id ?: '—' }}</td>
                <td><div>{{ $user->department?->name ?? 'Unassigned' }}</div><small class="text-secondary">{{ $user->designation ?: '—' }}</small></td>
                <td>{{ $user->roles->pluck('name')->map(fn($role) => str($role)->replace('-', ' ')->title())->join(', ') ?: 'Unassigned' }}</td>
                <td><span class="badge {{ $user->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $user->is_active ? 'Active' : 'Inactive' }}</span></td>
                <td>{{ $user->last_login_at?->format(config('projecttrack.date_format', 'd M Y').', h:i A') ?? 'Never' }}</td>
                <td class="text-end"><a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-light border">View</a></td>
            </tr>
        @empty<tr><td colspan="7" class="text-center text-secondary py-5">No employee accounts match your search.</td></tr>@endforelse
        </tbody></table></div>
        <div class="mt-3">{{ $users->links() }}</div>
    </div>
</x-app-layout>
