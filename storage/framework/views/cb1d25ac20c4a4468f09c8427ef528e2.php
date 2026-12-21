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
     <?php $__env->slot('header', null, []); ?> Deadline Extension Review <?php $__env->endSlot(); ?>
    <div class="container-fluid"><div class="card section-card mx-auto" style="max-width:950px">
        <div class="d-flex justify-content-between align-items-start gap-3"><div><div class="small text-secondary"><?php echo e($extension->milestone->project->code); ?> · <?php echo e($extension->milestone->project->name); ?></div><h1 class="h5 fw-bold"><?php echo e($extension->milestone->name); ?></h1></div><span class="badge fs-6 text-bg-<?php echo e($extension->status==='approved'?'success':($extension->status==='rejected'?'secondary':'warning')); ?>"><?php echo e(ucfirst($extension->status)); ?></span></div>
        <div class="row g-3 my-2"><div class="col-md-4"><div class="small text-secondary">Original deadline</div><strong><?php echo e($extension->milestone->original_deadline?->format(config('projecttrack.date_format', 'd M Y')) ?? '—'); ?></strong></div><div class="col-md-4"><div class="small text-secondary">Deadline at request</div><strong><?php echo e($extension->previous_deadline->format(config('projecttrack.date_format', 'd M Y'))); ?></strong></div><div class="col-md-4"><div class="small text-secondary">Proposed new deadline</div><strong><?php echo e($extension->proposed_deadline->format(config('projecttrack.date_format', 'd M Y'))); ?></strong></div></div>
        <hr><h2 class="h6 fw-bold">Extension justification</h2><p style="white-space:pre-line"><?php echo e($extension->reason); ?></p>
        <div class="small text-secondary">Requested by <?php echo e($extension->requester->name); ?> on <?php echo e($extension->created_at->format(config('projecttrack.date_format', 'd M Y').', h:i A')); ?></div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($extension->reviewed_at): ?><hr><h2 class="h6 fw-bold">Review decision</h2><p style="white-space:pre-line"><?php echo e($extension->reviewer_note ?: 'No reviewer note provided.'); ?></p><div class="small text-secondary"><?php echo e(ucfirst($extension->status)); ?> by <?php echo e($extension->reviewer?->name ?? 'Unknown'); ?> on <?php echo e($extension->reviewed_at->format(config('projecttrack.date_format', 'd M Y').', h:i A')); ?></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($extension->status==='pending' && auth()->user()->can('deadline_extensions.review')): ?><hr><form method="POST" action="<?php echo e(route('deadline-extensions.approve',$extension)); ?>" class="mb-3"><?php echo csrf_field(); ?><label class="form-label fw-semibold">Approval note (optional)</label><textarea name="reviewer_note" rows="2" class="form-control mb-2"><?php echo e(old('reviewer_note')); ?></textarea><button class="btn btn-success">Approve extension</button></form><form method="POST" action="<?php echo e(route('deadline-extensions.reject',$extension)); ?>"><?php echo csrf_field(); ?><label class="form-label fw-semibold">Rejection reason (required)</label><textarea name="reviewer_note" rows="2" class="form-control mb-2" required><?php echo e(old('reviewer_note')); ?></textarea><button class="btn btn-outline-danger">Reject request</button></form><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <div class="mt-4"><a href="<?php echo e(route('deadline-extensions.index')); ?>" class="btn btn-light border">Back to deadline register</a><a href="<?php echo e(route('projects.milestones.show',[$extension->milestone->project,$extension->milestone])); ?>" class="btn btn-outline-primary">Open milestone</a></div>
    </div></div>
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
<?php /**PATH D:\Herd\bni-project-track\resources\views\deadlines\show.blade.php ENDPATH**/ ?>