<?php $__env->startSection('title', 'Edit Progress Category'); ?>
<?php $__env->startSection('page-heading', 'Edit Progress Category'); ?>
<?php $__env->startSection('content'); ?>
    <div class="mb-4">
        <a href="<?php echo e(route('admin.projects.categories.index', $project)); ?>" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Back to categories</a>
        <h1 class="h4 fw-bold mt-2 mb-1">Edit category</h1>
        <p class="text-secondary mb-0"><?php echo e($project->name); ?></p>
    </div>
    <section class="section-card p-3 p-lg-4">
        <form method="POST" action="<?php echo e(route('admin.projects.categories.update', [$project, $category->id])); ?>">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <?php echo $__env->make('admin.categories._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </form>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Herd\bni-project-track\resources\views\admin\categories\edit.blade.php ENDPATH**/ ?>