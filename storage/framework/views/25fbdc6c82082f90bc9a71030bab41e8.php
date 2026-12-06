<?php $__env->startSection('title', 'Create project'); ?>
<?php $__env->startSection('page-heading', 'Project Management'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mb-4">
        <a href="<?php echo e(route('admin.projects.index')); ?>" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Back to projects</a>
        <h1 class="h4 fw-bold mt-2 mb-1">Create project</h1>
        <p class="text-secondary mb-0">Add a new real estate project and assign its Director contact.</p>
    </div>
    <section class="section-card p-3 p-lg-4">
        <form method="POST" action="<?php echo e(route('admin.projects.store')); ?>">
            <?php echo csrf_field(); ?>
            
            <?php echo $__env->make('admin.projects._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </form>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Herd\bni-project-track\resources\views\admin\projects\create.blade.php ENDPATH**/ ?>