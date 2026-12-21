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
     <?php $__env->slot('header', null, []); ?> Milestone Management <?php $__env->endSlot(); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4"><div><h1 class="h4 fw-bold mb-1">Milestones</h1><p class="text-secondary small mb-0">Track project deliverables, owners and approved deadlines.</p></div></div>
    <div class="card section-card mb-3"><form method="GET" class="row g-2 align-items-end">
        <div class="col-lg-4"><label class="form-label small">Search milestones</label><input name="q" class="form-control" value="<?php echo e(request('q')); ?>" placeholder="Milestone name or code"></div>
        <div class="col-md-3"><label class="form-label small">Project</label><select name="project_id" class="form-select"><option value="">All accessible projects</option><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($item->id); ?>" <?php if(request('project_id')==$item->id): echo 'selected'; endif; ?>><?php echo e($item->name); ?> · <?php echo e($item->code); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></select></div>
        <div class="col-md-2"><label class="form-label small">Status</label><select name="status" class="form-select"><option value="">All statuses</option><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status=>$label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($status); ?>" <?php if(request('status')===$status): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></select></div>
        <div class="col-md-1"><div class="form-check mb-2"><input type="checkbox" class="form-check-input" name="overdue" value="1" id="overdue" <?php if(request()->boolean('overdue')): echo 'checked'; endif; ?>><label for="overdue" class="form-check-label small">Overdue</label></div></div>
        <div class="col-md-2 d-flex gap-2"><button class="btn btn-primary flex-grow-1">Filter</button><a href="<?php echo e(route('milestones.index')); ?>" class="btn btn-light border">Reset</a></div>
    </form></div>
    <div class="card section-card"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Milestone</th><th>Project</th><th>Responsible</th><th>Status</th><th>Approved deadline</th><th>Deadline flag</th><th></th></tr></thead><tbody>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $milestones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $milestone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr>
        <td><a class="fw-semibold text-decoration-none" href="<?php echo e(route('projects.milestones.show', [$milestone->project, $milestone])); ?>"><?php echo e($milestone->name); ?></a><div class="text-secondary small"><?php echo e($milestone->code); ?></div></td>
        <td><?php echo e($milestone->project?->name); ?><div class="text-secondary small"><?php echo e($milestone->project?->code); ?></div></td>
        <td><?php echo e($milestone->responsible?->name ?? 'Unassigned'); ?></td>
        <td><span class="badge <?php echo e($milestone->status==='completed'?'text-bg-success':($milestone->status==='on_hold'?'text-bg-warning':($milestone->status==='cancelled'?'text-bg-secondary':'text-bg-primary'))); ?>"><?php echo e(config('projecttrack.milestone_status_labels.'.$milestone->status, str_replace('_',' ',ucfirst($milestone->status)))); ?></span></td>
        <td><?php echo e($milestone->current_approved_deadline?->format(config('projecttrack.date_format', 'd M Y')) ?? '—'); ?></td>
        <td><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($milestone->isOverdue()): ?><span class="badge text-bg-danger">Overdue</span><?php else: ?><span class="text-secondary small">On track</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></td>
        <td><a href="<?php echo e(route('projects.milestones.show', [$milestone->project, $milestone])); ?>" class="btn btn-sm btn-light border">View</a></td>
    </tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="7" class="text-center text-secondary py-5">No milestones found for the selected filters.</td></tr><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </tbody></table></div><div class="d-flex justify-content-end mt-3"><?php echo e($milestones->links()); ?></div></div>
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
<?php /**PATH D:\Herd\bni-project-track\resources\views\milestones\index.blade.php ENDPATH**/ ?>