<?php $__env->startSection('title', 'Add Activity'); ?>
<?php $__env->startSection('page-heading', 'Create Activity'); ?>
<?php $__env->startSection('content'); ?>
<div class="mb-4"><a href="<?php echo e(route('admin.projects.categories.activities.index', [$project, $category->id])); ?>" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i><?php echo e($category->name); ?></a><h1 class="h4 fw-bold mt-2 mb-1">Add activity</h1><p class="text-secondary mb-0"><?php echo e($project->name); ?></p></div>
<section class="section-card p-3 p-lg-4"><form method="POST" action="<?php echo e(route('admin.projects.categories.activities.store', [$project, $category->id])); ?>"><?php echo csrf_field(); ?> <?php echo $__env->make('admin.activities._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></form></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Herd\bni-project-track\resources\views\admin\activities\create.blade.php ENDPATH**/ ?>