<x-app-layout>
    <x-slot name="header">Employee & User Administration</x-slot>

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Employees & user accounts</h1>
            <p class="text-secondary small mb-0">
                Manage employee profiles, departments, access roles and account status.
            </p>
        </div>

        @can('users.create')
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm px-3">
                <i class="bi bi-person-plus me-1"></i> Add employee
            </a>
        @endcan
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card metric-card">
                <div class="metric-label">Total employees</div>
                <div class="metric-value">{{ $users->total() }}</div>
                <div class="metric-foot">Matching current filters</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card metric-card">
                <div class="metric-label">Departments</div>
                <div class="metric-value">{{ $departments->count() }}</div>
                <div class="metric-foot">Active departments</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card metric-card">
                <div class="metric-label">Available roles</div>
                <div class="metric-value">{{ $roles->count() }}</div>
                <div class="metric-foot">Organizational access profiles</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card metric-card">
                <div class="metric-label">Current page</div>
                <div class="metric-value">{{ $users->currentPage() }}</div>
                <div class="metric-foot">Of {{ $users->lastPage() }} pages</div>
            </div>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i>
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-1"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Employee Table --}}
    <div class="card section-card">
        {{-- Filters --}}
        <form method="GET" class="row g-2 align-items-end mb-3">
            <div class="col-12 col-lg-4">
                <label class="form-label">Search employees</label>
                <input class="form-control" name="q" value="{{ request('q') }}"
                    placeholder="Name, employee ID, email or phone">
            </div>

            <div class="col-6 col-lg-2">
                <label class="form-label">Department</label>
                <select class="form-select" name="department">
                    <option value="">All departments</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected(request('department') == $department->id)>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-lg-2">
                <label class="form-label">Role</label>
                <select class="form-select" name="role">
                    <option value="">All roles</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->name }}" @selected(request('role') === $role->name)>
                            {{ str($role->name)->replace('-', ' ')->title() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-lg-2">
                <label class="form-label">Account status</label>
                <select class="form-select" name="status">
                    <option value="">All statuses</option>
                    <option value="active" @selected(request('status') === 'active')>
                        Active
                    </option>
                    <option value="inactive" @selected(request('status') === 'inactive')>
                        Inactive
                    </option>
                </select>
            </div>

            <div class="col-6 col-lg-2 d-flex gap-2">
                <button class="btn btn-primary btn-sm flex-fill">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>

                <a href="{{ route('admin.users.index') }}" class="btn btn-light border btn-sm">
                    Reset
                </a>
            </div>
        </form>

        {{-- Table --}}
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Employee ID</th>
                        <th>Department / Designation</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Last login</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            {{-- Employee --}}
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $user->profile_photo_url }}" class="rounded-circle flex-shrink-0"
                                        width="36" height="36" alt="">

                                    <div>
                                        <a href="{{ route('admin.users.show', $user) }}"
                                            class="fw-semibold text-decoration-none text-dark">
                                            {{ $user->name }}
                                        </a>

                                        <div class="text-secondary small">
                                            {{ $user->email }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Employee ID --}}
                            <td>{{ $user->employee_id ?: '—' }}</td>

                            {{-- Department / Designation --}}
                            <td>
                                <div>{{ $user->department?->name ?? 'Unassigned' }}</div>
                                <small class="text-secondary">
                                    {{ $user->designation ?: '—' }}
                                </small>
                            </td>

                            {{-- Roles --}}
                            <td>
                                {{ $user->roles->pluck('name')->map(fn($role) => str($role)->replace('-', ' ')->title())->join(', ') ?:
                                    'Unassigned' }}
                            </td>

                            {{-- Status --}}
                            <td>
                                <span class="badge {{ $user->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            {{-- Last Login --}}
                            <td>
                                {{ $user->last_login_at?->format(config('projecttrack.date_format', 'd M Y') . ', h:i A') ?? 'Never' }}
                            </td>

                            {{-- Actions --}}
                            <td>
                                <div class="d-flex justify-content-end align-items-center gap-1">
                                    <a href="{{ route('admin.users.show', $user) }}"
                                        class="btn btn-sm btn-light border" title="View employee">
                                        <i class="bi bi-eye"></i>
                                        <span class="d-none d-xl-inline">View</span>
                                    </a>

                                    @if ((auth()->user()->can('users.delete') || auth()->user()->can('users.manage')) && !auth()->user()->is($user))
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                            onsubmit="return confirm('Are you sure you want to permanently delete {{ addslashes($user->name) }}? This action cannot be undone.');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                title="Delete employee">
                                                <i class="bi bi-trash"></i>
                                                <span class="d-none d-xl-inline">Delete</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-5">
                                <i class="bi bi-people fs-3 d-block mb-2"></i>
                                No employee accounts match your search.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $users->withQueryString()->links() }}
        </div>
    </div>
</x-app-layout>
