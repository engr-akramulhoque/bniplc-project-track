<x-app-layout>
    <x-slot name="header">Department Administration</x-slot>

    @php
        $canCreate = auth()->user()->can('create', App\Models\Department::class);
        $canManage = auth()->user()->can('departments.manage');

        $oldFormType = old('form_type');
        $oldDepartmentId = old('department_id');
    @endphp

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Departments</h1>
            <p class="text-secondary small mb-0">
                Maintain organizational departments and employee assignments.
            </p>
        </div>

        @if ($canCreate)
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createDepartmentModal">
                <i class="bi bi-plus-lg me-1"></i>
                Add department
            </button>
        @endif
    </div>

    {{-- Flash Messages --}}
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Please check the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
                        <i class="bi bi-diagram-3 fs-4"></i>
                    </div>
                    <div>
                        <div class="text-secondary small">Total departments</div>
                        <div class="h4 fw-bold mb-0">{{ $departments->total() }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                        <i class="bi bi-check-circle fs-4"></i>
                    </div>
                    <div>
                        <div class="text-secondary small">Active departments</div>
                        <div class="h4 fw-bold mb-0">
                            {{ $departments->where('is_active', true)->count() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-info bg-opacity-10 text-info p-3">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                    <div>
                        <div class="text-secondary small">Employees on this page</div>
                        <div class="h4 fw-bold mb-0">
                            {{ $departments->sum('employees_count') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Departments Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h2 class="h6 fw-bold mb-1">Department directory</h2>
                    <p class="text-secondary small mb-0">
                        View and manage organizational departments.
                    </p>
                </div>

                <span class="badge bg-light text-dark border">
                    {{ $departments->total() }} departments
                </span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Department</th>
                        <th>Code</th>
                        <th class="text-center">Employees</th>
                        <th>Status</th>

                        @if ($canManage)
                            <th class="text-end pe-4">Actions</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse ($departments as $department)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-2">
                                        <i class="bi bi-building fs-5"></i>
                                    </div>

                                    <div>
                                        <div class="fw-semibold">{{ $department->name }}</div>

                                        <small class="text-secondary">
                                            {{ $department->description ?: 'No description provided' }}
                                        </small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $department->code }}
                                </span>
                            </td>

                            <td class="text-center">
                                <span class="fw-semibold">
                                    {{ $department->employees_count }}
                                </span>
                            </td>

                            <td>
                                @if ($department->is_active)
                                    <span
                                        class="badge bg-success bg-opacity-10 text-success border border-success-subtle">
                                        <i class="bi bi-check-circle me-1"></i> Active
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border">
                                        <i class="bi bi-pause-circle me-1"></i> Inactive
                                    </span>
                                @endif
                            </td>

                            @if ($canManage)
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        {{-- Edit --}}
                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editDepartmentModal{{ $department->id }}"
                                            title="Edit department">
                                            <i class="bi bi-pencil-square"></i>
                                            <span class="d-none d-lg-inline ms-1">Edit</span>
                                        </button>

                                        {{-- Delete --}}
                                        @if ($department->employees_count === 0)
                                            <form method="POST"
                                                action="{{ route('admin.departments.destroy', $department) }}"
                                                onsubmit="return confirm('Are you sure you want to delete {{ addslashes($department->name) }}? This action cannot be undone.');">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    title="Delete department">
                                                    <i class="bi bi-trash"></i>
                                                    <span class="d-none d-lg-inline ms-1">Delete</span>
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-sm btn-outline-secondary" disabled
                                                title="Reassign employees before deleting this department">
                                                <i class="bi bi-lock"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $canManage ? 5 : 4 }}" class="text-center py-5">
                                <i class="bi bi-building display-5 text-secondary"></i>
                                <h3 class="h6 fw-bold mt-3">No departments found</h3>
                                <p class="text-secondary small mb-0">
                                    No departments have been configured yet.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($departments->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $departments->links() }}
            </div>
        @endif
    </div>

    {{-- ==========================================
         CREATE DEPARTMENT MODAL
    ========================================== --}}
    @if ($canCreate)
        <div class="modal fade department-management-modal" id="createDepartmentModal" tabindex="-1"
            aria-labelledby="createDepartmentModalLabel" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">

                    <form method="POST" action="{{ route('admin.departments.store') }}">
                        @csrf

                        <input type="hidden" name="form_type" value="create">

                        {{-- Header --}}
                        <div class="modal-header">
                            <div>
                                <h5 class="modal-title fw-bold" id="createDepartmentModalLabel">
                                    <i class="bi bi-plus-circle text-primary me-2"></i>
                                    Create department
                                </h5>

                                <p class="text-secondary small mb-0 mt-1">
                                    Add a new organizational department.
                                </p>
                            </div>

                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        {{-- Scrollable Body --}}
                        <div class="modal-body p-3 p-lg-4">

                            <div class="mb-3">
                                <label for="createDepartmentName" class="form-label fw-semibold">
                                    Department name <span class="text-danger">*</span>
                                </label>

                                <input type="text" id="createDepartmentName" name="name"
                                    class="form-control @if ($oldFormType === 'create') @error('name') is-invalid @enderror @endif"
                                    value="{{ $oldFormType === 'create' ? old('name') : '' }}"
                                    placeholder="e.g. Finance Department" maxlength="255" required>

                                @if ($oldFormType === 'create')
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif
                            </div>

                            <div class="mb-3">
                                <label for="createDepartmentCode" class="form-label fw-semibold">
                                    Department code <span class="text-danger">*</span>
                                </label>

                                <input type="text" id="createDepartmentCode" name="code"
                                    class="form-control @if ($oldFormType === 'create') @error('code') is-invalid @enderror @endif"
                                    value="{{ $oldFormType === 'create' ? old('code') : '' }}" placeholder="e.g. FIN"
                                    maxlength="30" required>

                                @if ($oldFormType === 'create')
                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif
                            </div>

                            <div class="mb-3">
                                <label for="createDepartmentDescription" class="form-label fw-semibold">
                                    Description
                                </label>

                                <textarea id="createDepartmentDescription" name="description"
                                    class="form-control @if ($oldFormType === 'create') @error('description') is-invalid @enderror @endif"
                                    rows="4" maxlength="2000" placeholder="Enter department description...">{{ $oldFormType === 'create' ? old('description') : '' }}</textarea>

                                @if ($oldFormType === 'create')
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif

                                <div class="form-text">
                                    Maximum 2000 characters.
                                </div>
                            </div>
                        </div>

                        {{-- Fixed Footer --}}
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                Cancel
                            </button>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>
                                Create department
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- ==========================================
         EDIT DEPARTMENT MODALS
    ========================================== --}}
    @if ($canManage)
        @foreach ($departments as $department)
            @php
                $isOldDepartment = $oldFormType === 'edit' && (string) $oldDepartmentId === (string) $department->id;

                $departmentName = $isOldDepartment ? old('name', $department->name) : $department->name;

                $departmentCode = $isOldDepartment ? old('code', $department->code) : $department->code;

                $departmentDescription = $isOldDepartment
                    ? old('description', $department->description)
                    : $department->description;

                $departmentActive = $isOldDepartment
                    ? (string) old('is_active', $department->is_active ? '1' : '0')
                    : ($department->is_active
                        ? '1'
                        : '0');
            @endphp

            <div class="modal fade department-management-modal" id="editDepartmentModal{{ $department->id }}"
                tabindex="-1" aria-labelledby="editDepartmentModalLabel{{ $department->id }}" aria-hidden="true">

                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">

                        <form method="POST" action="{{ route('admin.departments.update', $department) }}">

                            @csrf
                            @method('PUT')

                            <input type="hidden" name="form_type" value="edit">
                            <input type="hidden" name="department_id" value="{{ $department->id }}">

                            {{-- Header --}}
                            <div class="modal-header">
                                <div>
                                    <h5 class="modal-title fw-bold"
                                        id="editDepartmentModalLabel{{ $department->id }}">
                                        <i class="bi bi-pencil-square text-primary me-2"></i>
                                        Edit department
                                    </h5>

                                    <p class="text-secondary small mb-0 mt-1">
                                        Update department information and status.
                                    </p>
                                </div>

                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>

                            {{-- Scrollable Body --}}
                            <div class="modal-body p-3 p-lg-4">

                                {{-- Department Name --}}
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="departmentName{{ $department->id }}">
                                        Department name <span class="text-danger">*</span>
                                    </label>

                                    <input type="text" id="departmentName{{ $department->id }}" name="name"
                                        class="form-control @if ($isOldDepartment) @error('name') is-invalid @enderror @endif"
                                        value="{{ $departmentName }}" maxlength="255" required>

                                    @if ($isOldDepartment)
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>

                                {{-- Department Code --}}
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="departmentCode{{ $department->id }}">
                                        Department code <span class="text-danger">*</span>
                                    </label>

                                    <input type="text" id="departmentCode{{ $department->id }}" name="code"
                                        class="form-control @if ($isOldDepartment) @error('code') is-invalid @enderror @endif"
                                        value="{{ $departmentCode }}" maxlength="30" required>

                                    @if ($isOldDepartment)
                                        @error('code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>

                                {{-- Description --}}
                                <div class="mb-3">
                                    <label class="form-label fw-semibold"
                                        for="departmentDescription{{ $department->id }}">
                                        Description
                                    </label>

                                    <textarea id="departmentDescription{{ $department->id }}" name="description"
                                        class="form-control @if ($isOldDepartment) @error('description') is-invalid @enderror @endif"
                                        rows="4" maxlength="2000" placeholder="Enter department description...">{{ $departmentDescription }}</textarea>

                                    @if ($isOldDepartment)
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>

                                {{-- Department Status --}}
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        Department status
                                    </label>

                                    <select name="is_active"
                                        class="form-select @if ($isOldDepartment) @error('is_active') is-invalid @enderror @endif"
                                        required>

                                        <option value="1" @selected($departmentActive === '1')>
                                            Active
                                        </option>

                                        <option value="0" @selected($departmentActive === '0')>
                                            Inactive
                                        </option>
                                    </select>

                                    @if ($isOldDepartment)
                                        @error('is_active')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>

                                {{-- Employee Information --}}
                                <div class="alert alert-light border mb-0">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-people text-primary fs-5"></i>

                                        <div>
                                            <div class="fw-semibold small">
                                                Assigned employees
                                            </div>

                                            <div class="text-secondary small">
                                                {{ $department->employees_count }}
                                                {{ Str::plural('employee', $department->employees_count) }}
                                                currently assigned to this department.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Fixed Footer --}}
                            <div class="modal-footer bg-light">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                    Cancel
                                </button>

                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-lg me-1"></i>
                                    Save changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    @endif

    {{-- ==========================================
         RESPONSIVE MODAL CSS
    ========================================== --}}
    <style>
        .department-management-modal .modal-dialog {
            width: calc(100% - 2rem);
            max-width: 700px;
            height: calc(100dvh - 2rem);
            margin: 1rem auto;
        }

        .department-management-modal .modal-content {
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

        .department-management-modal .modal-content>form {
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
            min-height: 0;
            overflow: hidden;
        }

        .department-management-modal .modal-header {
            flex: 0 0 auto;
            padding: 1rem 1.5rem;
            background: var(--bs-body-bg);
            border-bottom: 1px solid var(--bs-border-color);
        }

        .department-management-modal .modal-body {
            flex: 1 1 auto;
            min-height: 0;
            overflow-x: hidden;
            overflow-y: auto !important;
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
        }

        .department-management-modal .modal-footer {
            flex: 0 0 auto;
            padding: 1rem 1.5rem;
            background: var(--bs-body-bg);
            border-top: 1px solid var(--bs-border-color);
        }

        @media (max-width: 575.98px) {
            .department-management-modal .modal-dialog {
                width: calc(100% - 1rem);
                max-width: none;
                height: calc(100dvh - 1rem);
                margin: .5rem auto;
            }

            .department-management-modal .modal-content {
                border-radius: 10px;
            }

            .department-management-modal .modal-header {
                padding: .85rem 1rem;
            }

            .department-management-modal .modal-body {
                padding: 1rem !important;
            }

            .department-management-modal .modal-footer {
                padding: .75rem 1rem;
                gap: .5rem;
            }

            .department-management-modal .modal-footer .btn {
                flex: 1;
            }

            .department-management-modal .modal-title {
                font-size: 1rem;
            }
        }
    </style>

    {{-- ==========================================
         JAVASCRIPT
    ========================================== --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if ($errors->any() && $oldFormType === 'create')
                const createModal = document.getElementById('createDepartmentModal');

                if (createModal && window.bootstrap) {
                    bootstrap.Modal.getOrCreateInstance(createModal).show();
                }
            @elseif ($errors->any() && $oldFormType === 'edit' && $oldDepartmentId)
                const editModal = document.getElementById('editDepartmentModal{{ $oldDepartmentId }}');

                if (editModal && window.bootstrap) {
                    bootstrap.Modal.getOrCreateInstance(editModal).show();
                }
            @endif
        });
    </script>
</x-app-layout>
