<?php $__env->startSection('title', 'Activities - '.$category->name); ?>
<?php $__env->startSection('page-heading', 'Activity Management'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <a href="<?php echo e(route('admin.projects.categories.index', $project)); ?>" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i><?php echo e($project->name); ?> / Categories</a>
            <h1 class="h4 fw-bold mt-2 mb-1"><?php echo e($category->name); ?></h1>
            <p class="text-secondary mb-0">Manage activities and their weighted completion for this category.</p>
        </div>
        <a href="<?php echo e(route('admin.projects.categories.activities.create', [$project, $category->id])); ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add activity</a>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?><div class="alert alert-success alert-dismissible fade show"><?php echo e(session('success')); ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?><div class="alert alert-warning alert-dismissible fade show"><?php echo e(session('error')); ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-lg-3"><div class="metric-card p-3"><div class="text-secondary small">Activities</div><div class="fs-3 fw-bold"><?php echo e($activities->count()); ?></div></div></div>
        <div class="col-12 col-sm-6 col-lg-3"><div class="metric-card p-3"><div class="text-secondary small">Active activities</div><div class="fs-3 fw-bold"><?php echo e($activeCount); ?></div></div></div>
        <div class="col-12 col-sm-6 col-lg-3"><div class="metric-card p-3"><div class="text-secondary small">Category progress</div><div class="fs-3 fw-bold"><?php echo e(number_format($categoryProgress, 2)); ?>%</div></div></div>
        <div class="col-12 col-sm-6 col-lg-3"><div class="metric-card p-3"><div class="text-secondary small">Overall project progress</div><div class="fs-3 fw-bold"><?php echo e(number_format($projectProgress, 2)); ?>%</div></div></div>
    </div>

    <section class="section-card overflow-hidden mb-3">
        <div class="p-3 p-lg-4 border-bottom d-flex flex-column flex-sm-row justify-content-between gap-2">
            <div><h2 class="h6 fw-bold mb-1">Activity directory</h2><p class="small text-secondary mb-0">New activities start inactive with 0% completion. Activate them through allocation.</p></div>
            <span class="small text-secondary align-self-sm-center"><?php echo e($activities->count()); ?> record(s)</span>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activities->isEmpty()): ?>
            <div class="text-center py-5 px-3"><div class="metric-icon mx-auto mb-3"><i class="bi bi-list-task"></i></div><h3 class="h6 fw-bold">No activities yet</h3><p class="small text-secondary">Add activities such as Foundation Work, Column Construction or Slab Construction.</p><a href="<?php echo e(route('admin.projects.categories.activities.create', [$project, $category->id])); ?>" class="btn btn-primary btn-sm">Create first activity</a></div>
        <?php else: ?>
            <div class="table-responsive"><table class="table align-middle mb-0">
                <thead class="table-light"><tr><th class="ps-3">Order</th><th>Activity</th><th>Weight</th><th>Completion</th><th>Status</th><th>State</th><th class="text-end pe-3">Actions</th></tr></thead>
                <tbody><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php ($statusBadge = ['not_started'=>'secondary','in_progress'=>'primary','completed'=>'success','on_hold'=>'warning'][$activity->status] ?? 'secondary'); ?>
                    <tr><td class="ps-3 text-secondary"><?php echo e($activity->sort_order); ?></td><td><div class="fw-semibold"><?php echo e($activity->name); ?></div><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activity->description): ?><div class="small text-secondary"><?php echo e(Str::limit($activity->description, 90)); ?></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></td><td class="fw-semibold"><?php echo e(number_format((float)$activity->weight, 2)); ?>%</td><td style="min-width:130px"><div class="d-flex justify-content-between small mb-1"><span><?php echo e(number_format((float)$activity->completion_percentage, 2)); ?>%</span></div><div class="progress" role="progressbar" aria-valuenow="<?php echo e($activity->completion_percentage); ?>" aria-valuemin="0" aria-valuemax="100" style="height:7px"><div class="progress-bar" style="width:<?php echo e($activity->completion_percentage); ?>%"></div></div></td><td><span class="badge text-bg-<?php echo e($statusBadge); ?>"><?php echo e($activity->status_label); ?></span></td><td><span class="badge text-bg-<?php echo e($activity->is_active ? 'success' : 'secondary'); ?>"><?php echo e($activity->is_active ? 'Active' : 'Inactive'); ?></span></td><td class="text-end pe-3 text-nowrap"><a href="<?php echo e(route('admin.projects.categories.activities.edit', [$project, $category->id, $activity->id])); ?>" class="btn btn-sm btn-light border" title="Edit"><i class="bi bi-pencil"></i></a><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$activity->is_active): ?><form method="POST" action="<?php echo e(route('admin.projects.categories.activities.destroy', [$project, $category->id, $activity->id])); ?>" class="d-inline" onsubmit="return confirm('Delete this inactive activity?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button></form><?php else: ?><button class="btn btn-sm btn-light border" disabled title="Deactivate before deleting"><i class="bi bi-lock"></i></button><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></tbody>
            </table></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </section>

    <section class="section-card p-3 p-lg-4">
        <div class="d-flex flex-column flex-md-row justify-content-between gap-2 mb-3"><div><h2 class="h6 fw-bold mb-1">Activity weight allocation</h2><p class="small text-secondary mb-0">Only active activities count toward the 100% total in this category.</p></div><span class="badge text-bg-light border align-self-start">No auto redistribution</span></div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activities->isEmpty()): ?><div class="alert alert-info mb-0">Create activities before configuring their weights.</div>
        <?php else: ?>
            <form method="POST" action="<?php echo e(route('admin.projects.categories.activities.allocation', [$project, $category->id])); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['activities'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="alert alert-danger"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="row g-2 align-items-center py-3 border-bottom"><div class="col-12 col-md-5"><div class="fw-semibold"><?php echo e($activity->name); ?></div><div class="small text-secondary">Display order: <?php echo e($activity->sort_order); ?></div></div><div class="col-7 col-md-3"><label class="form-label small mb-1" for="weight-<?php echo e($activity->id); ?>">Weight (%)</label><input id="weight-<?php echo e($activity->id); ?>" type="number" name="activities[<?php echo e($activity->id); ?>][weight]" value="<?php echo e(old("activities.{$activity->id}.weight", number_format((float)$activity->weight, 2, '.', ''))); ?>" min="0" max="100" step="0.01" class="form-control <?php $__errorArgs = ["activities.{$activity->id}.weight"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ["activities.{$activity->id}.weight"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div><div class="col-5 col-md-4"><input type="hidden" name="activities[<?php echo e($activity->id); ?>][is_active]" value="0"><div class="form-check mt-3 mt-md-4"><input class="form-check-input" type="checkbox" id="active-<?php echo e($activity->id); ?>" name="activities[<?php echo e($activity->id); ?>][is_active]" value="1" <?php if(old("activities.{$activity->id}.is_active", $activity->is_active ? '1' : '0') == '1'): echo 'checked'; endif; ?>><label class="form-check-label fw-semibold" for="active-<?php echo e($activity->id); ?>">Active</label></div></div></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mt-3"><p class="small text-secondary mb-0">Active activities must total exactly 100.00%. Active categories cannot be left without a complete activity allocation.</p><button class="btn btn-primary px-4"><i class="bi bi-check2-circle me-1"></i>Save allocation</button></div>
            </form>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Herd\bni-project-track\resources\views/admin/activities/index.blade.php ENDPATH**/ ?>