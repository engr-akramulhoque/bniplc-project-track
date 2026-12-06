<?php $__env->startSection('title', 'Project Milestones'); ?>
<?php $__env->startSection('page-heading', 'Project Milestones'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div><a href="<?php echo e(route('admin.projects.show', $project)); ?>" class="small text-decoration-none"><?php echo e($project->name); ?></a><h1 class="h4 fw-bold mb-0 mt-1">Milestones</h1></div>
    <a href="<?php echo e(route('admin.projects.milestones.create', $project)); ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add milestone</a>
</div>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?><div class="alert alert-success"><?php echo e(session('success')); ?></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<div class="section-card p-3 p-lg-4">
    <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Milestone</th><th>Target date</th><th>Completed date</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $milestones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $milestone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php ($colors=['planned'=>'secondary','in_progress'=>'info','completed'=>'success','delayed'=>'danger','on_hold'=>'warning']); ?>
        <tr><td><div class="fw-semibold"><?php echo e($milestone->title); ?></div><div class="small text-secondary"><?php echo e($milestone->description); ?></div></td><td><?php echo e($milestone->target_date->format('d M Y')); ?></td><td><?php echo e($milestone->completed_at?->format('d M Y') ?? '—'); ?></td><td><span class="badge text-bg-<?php echo e($colors[$milestone->status] ?? 'secondary'); ?>"><?php echo e($milestone->status_label); ?></span></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?php echo e(route('admin.projects.milestones.edit', [$project,$milestone])); ?>">Edit</a> <form class="d-inline" method="POST" action="<?php echo e(route('admin.projects.milestones.destroy', [$project,$milestone])); ?>" onsubmit="return confirm('Delete this milestone?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="5" class="text-center text-secondary py-5">No milestones have been added.</td></tr><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </tbody></table></div><?php echo e($milestones->links()); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Herd\bni-project-track\resources\views\admin\milestones\index.blade.php ENDPATH**/ ?>