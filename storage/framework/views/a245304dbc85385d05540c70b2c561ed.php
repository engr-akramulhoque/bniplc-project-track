<?php $__env->startSection('title', 'Create project update'); ?>
<?php $__env->startSection('page-heading', 'Project Updates'); ?>
<?php $__env->startSection('content'); ?>
    <div class="mb-4"><a href="<?php echo e(route('admin.projects.updates.index', $project)); ?>" class="small text-decoration-none"><i
                class="bi bi-arrow-left me-1"></i><?php echo e($project->name); ?> / Project Updates</a>
        <h1 class="h4 fw-bold mt-2 mb-1">Create project update</h1>
        <p class="text-secondary mb-0">Drafts do not change official progress. Progress changes take effect only after
            publication.</p>
    </div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
        <div class="alert alert-danger">Please review the highlighted fields and try again.</div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <section class="section-card p-3 p-lg-4">
        <form method="POST" action="<?php echo e(route('admin.projects.updates.store', $project)); ?>" enctype="multipart/form-data">
            <?php echo csrf_field(); ?> <?php echo $__env->make('admin.updates._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top"><a
                    href="<?php echo e(route('admin.projects.updates.index', $project)); ?>"
                    class="btn btn-light border">Cancel</a><button class="btn btn-primary"><i
                        class="bi bi-save me-1"></i>Save draft</button></div>
        </form>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Herd\bni-project-track\resources\views/admin/updates/create.blade.php ENDPATH**/ ?>