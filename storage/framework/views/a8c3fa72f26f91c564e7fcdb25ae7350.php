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
     <?php $__env->slot('header', null, []); ?> Roles & Permissions <?php $__env->endSlot(); ?>
    <div class="mb-3"><h1 class="h4 mb-1">Role permission matrix</h1><p class="text-muted mb-0">Assign granular permissions to operational roles. Super Administrator and System Administrator roles are protected from modification here.</p></div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <form method="POST" action="<?php echo e(route('admin.settings.roles.update',$role)); ?>" class="card border-0 shadow-sm mb-3">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center"><strong><?php echo e(str($role->name)->replace('-',' ')->title()); ?></strong><?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('roles.update')): ?><button class="btn btn-sm btn-primary">Save permissions</button><?php endif; ?></div>
            <div class="card-body"><div class="row g-2"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="col-12 col-md-6 col-xl-4"><label class="form-check border rounded p-2 ps-5 h-100"><input class="form-check-input" type="checkbox" name="permissions[]" value="<?php echo e($permission->name); ?>" <?php if($role->permissions->contains('name',$permission->name)): echo 'checked'; endif; ?> <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('roles.update')): ?> disabled <?php endif; ?>><span class="form-check-label"><strong class="d-block small"><?php echo e($permission->name); ?></strong><small class="text-muted"><?php echo e($permission->description ?? ''); ?></small></span></label></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div></div>
        </form>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
<?php /**PATH D:\Herd\bni-project-track\resources\views\admin\settings\roles.blade.php ENDPATH**/ ?>