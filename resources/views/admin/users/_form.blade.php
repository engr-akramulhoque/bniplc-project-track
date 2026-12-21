<div class="row g-3">
    <div class="col-md-6"><label class="form-label">Full name <span class="text-danger">*</span></label><input name="name" class="form-control" value="{{ old('name', $user->name ?? '') }}" required></div>
    <div class="col-md-6"><label class="form-label">Employee ID</label><input name="employee_id" class="form-control" value="{{ old('employee_id', $user->employee_id ?? '') }}" placeholder="e.g. BNI-EMP-001"></div>
    <div class="col-md-6"><label class="form-label">Email address <span class="text-danger">*</span></label><input type="email" name="email" class="form-control" value="{{ old('email', $user->email ?? '') }}" required></div>
    <div class="col-md-6"><label class="form-label">Phone number</label><input name="phone" class="form-control" value="{{ old('phone', $user->phone ?? '') }}"></div>
    <div class="col-md-6"><label class="form-label">Designation</label><input name="designation" class="form-control" value="{{ old('designation', $user->designation ?? '') }}" placeholder="Job title / designation"></div>
    <div class="col-md-6"><label class="form-label">Department</label><select name="department_id" class="form-select"><option value="">Select department</option>@foreach($departments as $department)<option value="{{ $department->id }}" @selected(old('department_id', $user->department_id ?? '') == $department->id)>{{ $department->name }}</option>@endforeach</select></div>
    @can('users.assign_roles')
    <div class="col-md-6"><label class="form-label">Organizational role <span class="text-danger">*</span></label><select name="role" class="form-select" required><option value="">Select role</option>@foreach($roles as $role)<option value="{{ $role->name }}" @selected(old('role', isset($user) ? $user->roles->first()?->name : 'employee') === $role->name)>{{ str($role->name)->replace('-', ' ')->title() }}</option>@endforeach</select></div>
    @else
    <input type="hidden" name="role" value="{{ isset($user) ? ($user->roles->first()?->name ?? 'employee') : 'employee' }}">
    @endcan
    @can('permissions.assign_direct')
    <div class="col-12"><label class="form-label">Additional direct permissions <span class="text-secondary fw-normal">(optional; supplements role permissions)</span></label><div class="row g-2 border rounded-3 p-3 mx-0">@foreach($permissions as $permission)<div class="col-6 col-lg-4"><label class="form-check small"><input class="form-check-input" type="checkbox" name="direct_permissions[]" value="{{ $permission->name }}" @checked(in_array($permission->name, old('direct_permissions', isset($user) ? $user->getDirectPermissions()->pluck('name')->all() : []))) @disabled(!auth()->user()->hasRole('super-admin') && !auth()->user()->can($permission->name))><span class="form-check-label">{{ $permission->name }}</span></label></div>@endforeach</div></div>
    @endcan
</div>
