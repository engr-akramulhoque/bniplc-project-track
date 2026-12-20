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
     <?php $__env->slot('header', null, []); ?> Department Administration <?php $__env->endSlot(); ?>
    <div class="mb-4"><h1 class="h4 fw-bold mb-1">Departments</h1><p class="text-secondary small mb-0">Maintain organizational departments and employee assignments.</p></div>
    <div class="row g-3">
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', App\Models\Department::class)): ?>
        <div class="col-xl-4"><div class="card section-card"><h2 class="section-title mb-3">Add department</h2><form method="POST" action="<?php echo e(route('admin.departments.store')); ?>"><?php echo csrf_field(); ?><div class="mb-3"><label class="form-label">Department name</label><input name="name" class="form-control" required></div><div class="mb-3"><label class="form-label">Department code</label><input name="code" class="form-control" required placeholder="e.g. FIN"></div><div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"></textarea></div><button class="btn btn-primary btn-sm w-100">Create department</button></form></div></div>
        <?php endif; ?>
        <div class="<?php echo e(auth()->user()->can('departments.manage') ? 'col-xl-8' : 'col-12'); ?>"><div class="card section-card"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Department</th><th>Code</th><th>Employees</th><th>Status</th><?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('departments.manage')): ?><th>Update</th><?php endif; ?></tr></thead><tbody><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr><td><strong><?php echo e($department->name); ?></strong><div class="text-secondary small"><?php echo e($department->description); ?></div></td><td><?php echo e($department->code); ?></td><td><?php echo e($department->employees_count); ?></td><td><span class="badge <?php echo e($department->is_active ? 'text-bg-success' : 'text-bg-secondary'); ?>"><?php echo e($department->is_active ? 'Active' : 'Inactive'); ?></span></td><?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('departments.manage')): ?><td><form method="POST" action="<?php echo e(route('admin.departments.update', $department)); ?>" class="d-flex flex-wrap gap-1"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?><input type="hidden" name="name" value="<?php echo e($department->name); ?>"><input type="hidden" name="code" value="<?php echo e($department->code); ?>"><input type="hidden" name="description" value="<?php echo e($department->description); ?>"><input type="hidden" name="is_active" value="<?php echo e($department->is_active ? 0 : 1); ?>"><button class="btn btn-sm btn-light border"><?php echo e($department->is_active ? 'Deactivate' : 'Activate'); ?></button></form></td><?php endif; ?></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="5" class="text-center text-secondary py-4">No departments have been configured.</td></tr><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></tbody></table></div><?php echo e($departments->links()); ?></div></div>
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
<?php /**PATH D:\Herd\bni-project-track\resources\views/admin/departments/index.blade.php ENDPATH**/ ?>