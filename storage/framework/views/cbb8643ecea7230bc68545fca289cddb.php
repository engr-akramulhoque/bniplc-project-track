<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> Employee & User Administration <?php $__env->endSlot(); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div><h1 class="h4 fw-bold mb-1">Employees & user accounts</h1><p class="text-secondary small mb-0">Manage employee profiles, departments, access roles and account status.</p></div>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('users.create')): ?><a href="<?php echo e(route('admin.users.create')); ?>" class="btn btn-primary btn-sm px-3"><i class="bi bi-person-plus me-1"></i> Add employee</a><?php endif; ?>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3"><div class="card metric-card"><div class="metric-label">Total employees</div><div class="metric-value"><?php echo e($users->total()); ?></div><div class="metric-foot">Matching current filters</div></div></div>
        <div class="col-6 col-xl-3"><div class="card metric-card"><div class="metric-label">Departments</div><div class="metric-value"><?php echo e($departments->count()); ?></div><div class="metric-foot">Active departments</div></div></div>
        <div class="col-6 col-xl-3"><div class="card metric-card"><div class="metric-label">Available roles</div><div class="metric-value"><?php echo e($roles->count()); ?></div><div class="metric-foot">Organizational access profiles</div></div></div>
        <div class="col-6 col-xl-3"><div class="card metric-card"><div class="metric-label">Current page</div><div class="metric-value"><?php echo e($users->currentPage()); ?></div><div class="metric-foot">Of <?php echo e($users->lastPage()); ?> pages</div></div></div>
    </div>
    <div class="card section-card">
        <form method="GET" class="row g-2 align-items-end mb-3">
            <div class="col-12 col-lg-4"><label class="form-label">Search employees</label><input class="form-control" name="q" value="<?php echo e(request('q')); ?>" placeholder="Name, employee ID, email or phone"></div>
            <div class="col-6 col-lg-2"><label class="form-label">Department</label><select class="form-select" name="department"><option value="">All departments</option><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($department->id); ?>" <?php if(request('department') == $department->id): echo 'selected'; endif; ?>><?php echo e($department->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></select></div>
            <div class="col-6 col-lg-2"><label class="form-label">Role</label><select class="form-select" name="role"><option value="">All roles</option><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($role->name); ?>" <?php if(request('role') === $role->name): echo 'selected'; endif; ?>><?php echo e(str($role->name)->replace('-', ' ')->title()); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></select></div>
            <div class="col-6 col-lg-2"><label class="form-label">Account status</label><select class="form-select" name="status"><option value="">All statuses</option><option value="active" <?php if(request('status') === 'active'): echo 'selected'; endif; ?>>Active</option><option value="inactive" <?php if(request('status') === 'inactive'): echo 'selected'; endif; ?>>Inactive</option></select></div>
            <div class="col-6 col-lg-2 d-flex gap-2"><button class="btn btn-primary btn-sm flex-fill">Filter</button><a href="<?php echo e(route('admin.users.index')); ?>" class="btn btn-light border btn-sm">Reset</a></div>
        </form>
        <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Employee</th><th>Employee ID</th><th>Department / Designation</th><th>Role</th><th>Status</th><th>Last login</th><th></th></tr></thead><tbody>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><div class="d-flex align-items-center gap-2"><img src="<?php echo e($user->profile_photo_url); ?>" class="rounded-circle" width="36" height="36" alt=""><div><a href="<?php echo e(route('admin.users.show', $user)); ?>" class="fw-semibold text-decoration-none text-dark"><?php echo e($user->name); ?></a><div class="text-secondary small"><?php echo e($user->email); ?></div></div></div></td>
                <td><?php echo e($user->employee_id ?: '—'); ?></td>
                <td><div><?php echo e($user->department?->name ?? 'Unassigned'); ?></div><small class="text-secondary"><?php echo e($user->designation ?: '—'); ?></small></td>
                <td><?php echo e($user->roles->pluck('name')->map(fn($role) => str($role)->replace('-', ' ')->title())->join(', ') ?: 'Unassigned'); ?></td>
                <td><span class="badge <?php echo e($user->is_active ? 'text-bg-success' : 'text-bg-secondary'); ?>"><?php echo e($user->is_active ? 'Active' : 'Inactive'); ?></span></td>
                <td><?php echo e($user->last_login_at?->format(config('projecttrack.date_format', 'd M Y').', h:i A') ?? 'Never'); ?></td>
                <td class="text-end"><a href="<?php echo e(route('admin.users.show', $user)); ?>" class="btn btn-sm btn-light border">View</a></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="7" class="text-center text-secondary py-5">No employee accounts match your search.</td></tr><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody></table></div>
        <div class="mt-3"><?php echo e($users->links()); ?></div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH D:\Herd\bni-project-track\resources\views\admin\users\index.blade.php ENDPATH**/ ?>