<x-app-layout>
    <x-slot name="header">Roles & Permissions</x-slot>

    @php
        $currentUser = auth()->user();

        $protectedRoles = ['super-admin', 'system-admin'];

        $canCreate = $currentUser->can('roles.create');
        $canUpdate = $currentUser->can('roles.update');
        $canDelete = $currentUser->can('roles.delete');
        $isSuperAdmin = $currentUser->hasRole('super-admin');

        $oldFormType = old('form_type');
        $oldRoleId = old('role_id');

        // Calculate assigned user counts without withCount().
        $totalAssignedUsers = 0;

        foreach ($roles as $role) {
            $role->setAttribute('assigned_users_count', $role->users()->count());
            $totalAssignedUsers += $role->assigned_users_count;
        }
    @endphp

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Roles & Permissions</h1>
            <p class="text-muted mb-0">
                Manage application roles, user assignments and access permissions.
            </p>
        </div>

        @if ($canCreate)
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createRoleModal">
                <i class="bi bi-plus-lg me-1"></i> Create role
            </button>
        @endif
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
                        <i class="bi bi-shield-lock fs-4"></i>
                    </div>

                    <div>
                        <div class="text-muted small">Total roles</div>
                        <div class="h4 fw-bold mb-0">{{ $roles->count() }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                        <i class="bi bi-people fs-4"></i>
                    </div>

                    <div>
                        <div class="text-muted small">Assigned users</div>
                        <div class="h4 fw-bold mb-0">{{ $totalAssignedUsers }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-info bg-opacity-10 text-info p-3">
                        <i class="bi bi-key fs-4"></i>
                    </div>

                    <div>
                        <div class="text-muted small">Available permissions</div>
                        <div class="h4 fw-bold mb-0">
                            {{ $permissions->flatten()->count() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Roles List --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h2 class="h6 fw-bold mb-1">Application roles</h2>
                    <p class="text-muted small mb-0">
                        Manage role details and assigned permissions.
                    </p>
                </div>

                <span class="badge bg-light text-dark border">
                    {{ $roles->count() }} {{ Str::plural('role', $roles->count()) }}
                </span>
            </div>
        </div>

        @if ($roles->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-shield-lock display-5 text-muted"></i>

                <h3 class="h6 fw-bold mt-3">No roles found</h3>

                <p class="text-muted small mb-0">
                    Create your first application role to get started.
                </p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Role</th>
                            <th>Type</th>
                            <th class="text-center">Users</th>
                            <th class="text-center">Permissions</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($roles as $role)
                            @php
                                $protected = in_array($role->name, $protectedRoles, true);

                                $roleLabel = str($role->name)->replace('-', ' ')->title();

                                $userCount = $role->assigned_users_count;

                                $canEditRole = !$protected && $canUpdate;

                                $canDeleteRole = !$protected && $canDelete && $userCount === 0;
                            @endphp

                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div
                                            class="rounded-3 p-2
                                            {{ $protected ? 'bg-warning bg-opacity-10 text-warning' : 'bg-primary bg-opacity-10 text-primary' }}">
                                            <i
                                                class="bi {{ $protected ? 'bi-shield-fill-check' : 'bi-shield' }} fs-5"></i>
                                        </div>

                                        <div>
                                            <div class="fw-semibold">{{ $roleLabel }}</div>
                                            <small class="text-muted">{{ $role->name }}</small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    @if ($protected)
                                        <span
                                            class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle">
                                            Protected
                                        </span>
                                    @else
                                        <span
                                            class="badge bg-success bg-opacity-10 text-success border border-success-subtle">
                                            Custom
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <span class="fw-semibold">{{ $userCount }}</span>
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-light text-dark border">
                                        {{ $role->permissions->count() }}
                                    </span>
                                </td>

                                <td class="text-end pe-4">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <button type="button"
                                            class="btn btn-sm {{ $canEditRole ? 'btn-outline-primary' : 'btn-outline-secondary' }}"
                                            data-bs-toggle="modal" data-bs-target="#roleModal{{ $role->id }}"
                                            title="{{ $canEditRole ? 'Edit role' : 'View role' }}">

                                            <i class="bi {{ $canEditRole ? 'bi-pencil-square' : 'bi-eye' }}"></i>

                                            <span class="d-none d-lg-inline ms-1">
                                                {{ $canEditRole ? 'Edit' : 'View' }}
                                            </span>
                                        </button>

                                        @if ($canDeleteRole)
                                            <form method="POST" action="{{ route('admin.roles.destroy', $role) }}"
                                                onsubmit="return confirm('Are you sure you want to delete this role?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    title="Delete role">

                                                    <i class="bi bi-trash"></i>

                                                    <span class="d-none d-lg-inline ms-1">
                                                        Delete
                                                    </span>
                                                </button>
                                            </form>
                                        @elseif (!$protected && $canDelete && $userCount > 0)
                                            <button type="button" class="btn btn-sm btn-outline-secondary" disabled
                                                title="Reassign users before deleting this role">

                                                <i class="bi bi-lock"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- ==========================================
         CREATE ROLE MODAL
    ========================================== --}}
    @if ($canCreate)
        <div class="modal fade role-management-modal" id="createRoleModal" tabindex="-1"
            aria-labelledby="createRoleModalLabel" aria-hidden="true">

            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">

                    <form method="POST" action="{{ route('admin.roles.store') }}">
                        @csrf

                        <input type="hidden" name="form_type" value="create">

                        {{-- Modal Header --}}
                        <div class="modal-header">
                            <div>
                                <h5 class="modal-title fw-bold" id="createRoleModalLabel">
                                    <i class="bi bi-plus-circle text-primary me-2"></i>
                                    Create new role
                                </h5>

                                <p class="text-muted small mb-0 mt-1">
                                    Define a role and assign its permissions.
                                </p>
                            </div>

                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        {{-- Scrollable Modal Body --}}
                        <div class="modal-body p-3 p-lg-4">

                            {{-- Role Name --}}
                            <div class="mb-4">
                                <label for="createRoleName" class="form-label fw-semibold">
                                    Role name <span class="text-danger">*</span>
                                </label>

                                <input type="text" id="createRoleName" name="name"
                                    class="form-control @if ($oldFormType === 'create') @error('name') is-invalid @enderror @endif"
                                    value="{{ $oldFormType === 'create' ? old('name') : '' }}"
                                    placeholder="e.g. regional-reviewer" pattern="[a-z][a-z0-9-]*" maxlength="80"
                                    required>

                                @if ($oldFormType === 'create')
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif

                                <div class="form-text">
                                    Use lowercase letters, numbers and hyphens.
                                    Example: <code>regional-reviewer</code>
                                </div>
                            </div>

                            {{-- Permission Heading --}}
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <div>
                                    <h6 class="fw-bold mb-1">Assign permissions</h6>

                                    <p class="text-muted small mb-0">
                                        Select the permissions this role should have.
                                    </p>
                                </div>

                                <span class="badge bg-light text-dark border">
                                    {{ $permissions->flatten()->count() }} available
                                </span>
                            </div>

                            {{-- Permission Groups --}}
                            <div class="row g-3">
                                @foreach ($permissions as $module => $items)
                                    @php
                                        $moduleId = 'create-' . Str::slug($module) . '-' . $loop->index;
                                    @endphp

                                    <div class="col-12 col-md-6 col-xl-4">
                                        <div class="card permission-group-card h-100 shadow-none">

                                            <div class="card-header bg-light py-2">
                                                <div class="d-flex justify-content-between align-items-center gap-2">
                                                    <strong class="small text-uppercase">
                                                        {{ str($module)->replace('_', ' ')->replace('-', ' ')->title() }}
                                                    </strong>

                                                    <div class="d-flex gap-2">
                                                        <button type="button"
                                                            class="btn btn-link btn-sm p-0 text-decoration-none"
                                                            onclick="setRolePermissions('{{ $moduleId }}', true)">
                                                            All
                                                        </button>

                                                        <button type="button"
                                                            class="btn btn-link btn-sm p-0 text-decoration-none text-muted"
                                                            onclick="setRolePermissions('{{ $moduleId }}', false)">
                                                            None
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="card-body py-2">
                                                @foreach ($items as $permission)
                                                    @php
                                                        $grantable =
                                                            $isSuperAdmin || $currentUser->can($permission->name);

                                                        $checked =
                                                            $oldFormType === 'create' &&
                                                            in_array($permission->name, old('permissions', []), true);
                                                    @endphp

                                                    <label
                                                        class="d-flex align-items-start gap-2 py-2 small border-bottom
                                                        {{ $loop->last ? 'border-bottom-0' : '' }}
                                                        {{ !$grantable ? 'text-muted' : '' }}"
                                                        for="create-permission-{{ $permission->id }}">

                                                        <input type="checkbox"
                                                            class="form-check-input mt-1 {{ $moduleId }}"
                                                            id="create-permission-{{ $permission->id }}"
                                                            name="permissions[]" value="{{ $permission->name }}"
                                                            @checked($checked) @disabled(!$grantable)>

                                                        <span class="flex-grow-1">
                                                            <span class="d-block fw-semibold">
                                                                {{ str($permission->name)->after('.')->replace('-', ' ')->replace('_', ' ')->title() }}
                                                            </span>

                                                            <small class="text-muted">
                                                                {{ $permission->name }}
                                                            </small>
                                                        </span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Fixed Modal Footer --}}
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                Cancel
                            </button>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>
                                Create role
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- ==========================================
         EDIT / VIEW ROLE MODALS
    ========================================== --}}
    @foreach ($roles as $role)
        @php
            $protected = in_array($role->name, $protectedRoles, true);

            $canEditRole = !$protected && $canUpdate;

            $roleLabel = str($role->name)->replace('-', ' ')->title();

            $selectedPermissions =
                $oldFormType === 'edit' && (string) $oldRoleId === (string) $role->id
                    ? old('permissions', [])
                    : $role->permissions->pluck('name')->all();

            $roleNameValue =
                $oldFormType === 'edit' && (string) $oldRoleId === (string) $role->id
                    ? old('name', $role->name)
                    : $role->name;

            $userCount = $role->assigned_users_count;
        @endphp

        <div class="modal fade role-management-modal" id="roleModal{{ $role->id }}" tabindex="-1"
            aria-labelledby="roleModalLabel{{ $role->id }}" aria-hidden="true">

            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">

                    @if ($canEditRole)
                        <form method="POST" action="{{ route('admin.roles.update', $role) }}">
                            @csrf
                            @method('PUT')

                            <input type="hidden" name="form_type" value="edit">
                            <input type="hidden" name="role_id" value="{{ $role->id }}">
                    @endif

                    {{-- Modal Header --}}
                    <div class="modal-header">
                        <div>
                            <h5 class="modal-title fw-bold" id="roleModalLabel{{ $role->id }}">
                                <i
                                    class="bi {{ $canEditRole ? 'bi-pencil-square text-primary' : 'bi-shield-lock text-secondary' }} me-2"></i>

                                {{ $canEditRole ? 'Edit role' : 'Role details' }}
                            </h5>

                            <p class="text-muted small mb-0 mt-1">
                                {{ $roleLabel }} · {{ $userCount }} assigned users
                            </p>
                        </div>

                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    {{-- Scrollable Modal Body --}}
                    <div class="modal-body p-3 p-lg-4">

                        {{-- Role Information --}}
                        <div class="row g-3 mb-4">
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">Role name</label>

                                <input type="text" name="{{ $canEditRole ? 'name' : '' }}"
                                    class="form-control @if ($oldFormType === 'edit' && (string) $oldRoleId === (string) $role->id) @error('name') is-invalid @enderror @endif"
                                    value="{{ $roleNameValue }}" pattern="[a-z][a-z0-9-]*" maxlength="80"
                                    {{ $canEditRole ? 'required' : 'disabled' }}>

                                @if ($oldFormType === 'edit' && (string) $oldRoleId === (string) $role->id)
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif

                                @if ($canEditRole)
                                    <div class="form-text">
                                        Lowercase letters, numbers and hyphens only.
                                    </div>
                                @endif
                            </div>

                            <div class="col-6 col-md-3">
                                <label class="form-label fw-semibold">Assigned users</label>

                                <div class="form-control bg-light">
                                    <i class="bi bi-people me-1 text-muted"></i>
                                    {{ $userCount }}
                                </div>
                            </div>

                            <div class="col-6 col-md-3">
                                <label class="form-label fw-semibold">Permissions</label>

                                <div class="form-control bg-light">
                                    <i class="bi bi-key me-1 text-muted"></i>
                                    {{ $role->permissions->count() }}
                                </div>
                            </div>
                        </div>

                        {{-- Permission Heading --}}
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <h6 class="fw-bold mb-1">Role permissions</h6>

                                <p class="text-muted small mb-0">
                                    {{ $canEditRole
                                        ? 'Select the permissions to assign to this role.'
                                        : 'Review the permissions currently assigned to this role.' }}
                                </p>
                            </div>

                            @if ($protected)
                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle">
                                    <i class="bi bi-lock me-1"></i>
                                    Protected role
                                </span>
                            @endif
                        </div>

                        {{-- Permission Groups --}}
                        <div class="row g-3">
                            @foreach ($permissions as $module => $items)
                                @php
                                    $moduleId = 'edit-' . $role->id . '-' . Str::slug($module) . '-' . $loop->index;
                                @endphp

                                <div class="col-12 col-md-6 col-xl-4">
                                    <div class="card permission-group-card h-100 shadow-none">

                                        <div class="card-header bg-light py-2">
                                            <div class="d-flex justify-content-between align-items-center gap-2">
                                                <strong class="small text-uppercase">
                                                    {{ str($module)->replace('_', ' ')->replace('-', ' ')->title() }}
                                                </strong>

                                                @if ($canEditRole)
                                                    <div class="d-flex gap-2">
                                                        <button type="button"
                                                            class="btn btn-link btn-sm p-0 text-decoration-none"
                                                            onclick="setRolePermissions('{{ $moduleId }}', true)">
                                                            All
                                                        </button>

                                                        <button type="button"
                                                            class="btn btn-link btn-sm p-0 text-decoration-none text-muted"
                                                            onclick="setRolePermissions('{{ $moduleId }}', false)">
                                                            None
                                                        </button>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="card-body py-2">
                                            @foreach ($items as $permission)
                                                @php
                                                    $assigned = in_array($permission->name, $selectedPermissions, true);

                                                    $grantable = $isSuperAdmin || $currentUser->can($permission->name);

                                                    $disabled = !$canEditRole || !$grantable;
                                                @endphp

                                                <label
                                                    class="d-flex align-items-start gap-2 py-2 small border-bottom
                                                    {{ $loop->last ? 'border-bottom-0' : '' }}
                                                    {{ $disabled ? 'text-muted' : '' }}"
                                                    for="role-{{ $role->id }}-permission-{{ $permission->id }}">

                                                    <input type="checkbox"
                                                        class="form-check-input mt-1 {{ $moduleId }}"
                                                        id="role-{{ $role->id }}-permission-{{ $permission->id }}"
                                                        name="{{ $canEditRole ? 'permissions[]' : '' }}"
                                                        value="{{ $permission->name }}" @checked($assigned)
                                                        @disabled($disabled)>

                                                    <span class="flex-grow-1">
                                                        <span class="d-block fw-semibold">
                                                            {{ str($permission->name)->after('.')->replace('-', ' ')->replace('_', ' ')->title() }}
                                                        </span>

                                                        <small class="text-muted">
                                                            {{ $permission->name }}
                                                        </small>
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Security Notices --}}
                        @if ($canEditRole && !$isSuperAdmin)
                            <div class="alert alert-light border small mt-4 mb-0">
                                <i class="bi bi-info-circle text-primary me-1"></i>

                                Permissions outside your own authority are locked and will be preserved when you save.
                            </div>
                        @elseif ($protected)
                            <div class="alert alert-warning small mt-4 mb-0">
                                <i class="bi bi-shield-lock me-1"></i>

                                This administrator role is protected and cannot be modified here.
                            </div>
                        @elseif (!$canEditRole)
                            <div class="alert alert-light border small mt-4 mb-0">
                                <i class="bi bi-eye me-1"></i>

                                You have view-only access to this role.
                            </div>
                        @endif
                    </div>

                    {{-- Fixed Modal Footer --}}
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            Close
                        </button>

                        @if ($canEditRole)
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>
                                Save changes
                            </button>
                        @endif
                    </div>

                    @if ($canEditRole)
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @endforeach

    {{-- Security Information --}}
    <div class="alert alert-light border mt-4 mb-0">
        <div class="d-flex gap-2">
            <i class="bi bi-shield-check text-primary fs-5"></i>

            <div>
                <strong class="small">Security information</strong>

                <p class="small text-muted mb-0 mt-1">
                    Super Administrator and System Administrator roles are protected from editing and deletion.
                    A role cannot be deleted while users are assigned to it. Direct user permissions are managed
                    separately through the employee profile editor.
                </p>
            </div>
        </div>
    </div>

    {{-- ==========================================
         MODAL RESPONSIVE & SCROLL FIX
    ========================================== --}}
    <style>
        .role-management-modal .modal-dialog {
            width: calc(100% - 2rem);
            max-width: 1400px;
            height: calc(100dvh - 2rem);
            margin: 1rem auto;
        }

        .role-management-modal .modal-content {
            display: flex;
            flex-direction: column;
            width: 100%;
            height: 100%;
            max-height: 100%;
            min-height: 0;
            overflow: hidden;
            border: 0;
            border-radius: 14px;
        }

        /*
         * The modal form must also be a flex container.
         * This allows its body to shrink and scroll correctly.
         */
        .role-management-modal .modal-content>form {
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
            min-height: 0;
            overflow: hidden;
        }

        .role-management-modal .modal-header {
            flex: 0 0 auto;
            padding: 1rem 1.5rem;
            background: var(--bs-body-bg);
            border-bottom: 1px solid var(--bs-border-color);
        }

        .role-management-modal .modal-body {
            flex: 1 1 auto;
            min-height: 0;
            overflow-x: hidden;
            overflow-y: auto !important;
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
        }

        .role-management-modal .modal-footer {
            flex: 0 0 auto;
            padding: 1rem 1.5rem;
            background: var(--bs-body-bg);
            border-top: 1px solid var(--bs-border-color);
        }

        .role-management-modal .permission-group-card {
            min-width: 0;
            height: 100%;
            border: 1px solid var(--bs-border-color);
            border-radius: 12px;
            overflow: hidden;
        }

        .role-management-modal .permission-group-card .card-header {
            border-bottom: 1px solid var(--bs-border-color);
        }

        .role-management-modal .permission-group-card .card-body {
            min-width: 0;
        }

        .role-management-modal label {
            overflow-wrap: anywhere;
        }

        .role-management-modal .form-check-input {
            flex-shrink: 0;
            cursor: pointer;
        }

        .role-management-modal .modal-title {
            line-height: 1.4;
        }

        @media (max-width: 991.98px) {
            .role-management-modal .modal-dialog {
                width: calc(100% - 1.5rem);
                max-width: none;
                height: calc(100dvh - 1.5rem);
                margin: .75rem auto;
            }
        }

        @media (max-width: 575.98px) {
            .role-management-modal .modal-dialog {
                width: calc(100% - 1rem);
                height: calc(100dvh - 1rem);
                margin: .5rem auto;
            }

            .role-management-modal .modal-content {
                border-radius: 10px;
            }

            .role-management-modal .modal-header {
                padding: .85rem 1rem;
            }

            .role-management-modal .modal-body {
                padding: 1rem !important;
            }

            .role-management-modal .modal-footer {
                padding: .75rem 1rem;
                gap: .5rem;
            }

            .role-management-modal .modal-footer .btn {
                flex: 1;
            }

            .role-management-modal .modal-title {
                font-size: 1rem;
            }
        }
    </style>

    {{-- ==========================================
         JAVASCRIPT
    ========================================== --}}
    <script>
        function setRolePermissions(className, checked) {
            document.querySelectorAll('.' + className).forEach(function(checkbox) {
                if (!checkbox.disabled) {
                    checkbox.checked = checked;
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            @if ($errors->any() && $oldFormType === 'create')
                const createModal = document.getElementById('createRoleModal');

                if (createModal && window.bootstrap) {
                    bootstrap.Modal.getOrCreateInstance(createModal).show();
                }
            @elseif ($errors->any() && $oldFormType === 'edit' && $oldRoleId)
                const editModal = document.getElementById('roleModal{{ $oldRoleId }}');

                if (editModal && window.bootstrap) {
                    bootstrap.Modal.getOrCreateInstance(editModal).show();
                }
            @endif
        });
    </script>
</x-app-layout>
