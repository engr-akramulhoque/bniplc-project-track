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
     <?php $__env->slot('header', null, []); ?> Audit Trail <?php $__env->endSlot(); ?>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="h4 mb-1">System Audit Trail</h1>
            <p class="text-muted mb-0">Review authentication, project, workflow, document and administration activity.</p>
        </div>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('audit_logs.export')): ?>
            <a class="btn btn-outline-primary" href="<?php echo e(route('audit-logs.export', request()->query())); ?>"><i class="bi bi-download me-1"></i>Export CSV</a>
        <?php endif; ?>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-muted small">Total recorded events</div><div class="fs-3 fw-semibold"><?php echo e(number_format($total)); ?></div></div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-muted small">Matching records</div><div class="fs-3 fw-semibold"><?php echo e(number_format($logs->total())); ?></div></div></div></div>
    </div>

    <div class="card border-0 shadow-sm mb-4"><div class="card-body">
        <form method="GET" action="<?php echo e(route('audit-logs.index')); ?>" class="row g-3 align-items-end">
            <div class="col-lg-3"><label class="form-label" for="q">Search</label><input id="q" name="q" value="<?php echo e($filters['q'] ?? ''); ?>" class="form-control" placeholder="Subject, description, event or IP"></div>
            <div class="col-md-6 col-lg-2"><label class="form-label" for="event">Event</label><select id="event" name="event" class="form-select"><option value="">All events</option><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($event); ?>" <?php if(($filters['event'] ?? '') === $event): echo 'selected'; endif; ?>><?php echo e(str($event)->replace('_',' ')->title()); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></select></div>
            <div class="col-md-6 col-lg-2"><label class="form-label" for="user_id">User</label><select id="user_id" name="user_id" class="form-select"><option value="">All users</option><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($user->id); ?>" <?php if((string)($filters['user_id'] ?? '') === (string)$user->id): echo 'selected'; endif; ?>><?php echo e($user->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></select></div>
            <div class="col-md-6 col-lg-2"><label class="form-label" for="from">From</label><input type="date" id="from" name="from" value="<?php echo e($filters['from'] ?? ''); ?>" class="form-control"></div>
            <div class="col-md-6 col-lg-2"><label class="form-label" for="to">To</label><input type="date" id="to" name="to" value="<?php echo e($filters['to'] ?? ''); ?>" class="form-control"></div>
            <div class="col-lg-1 d-flex gap-2"><button class="btn btn-primary flex-grow-1" type="submit" title="Filter"><i class="bi bi-search"></i></button><a class="btn btn-outline-secondary" href="<?php echo e(route('audit-logs.index')); ?>" title="Clear"><i class="bi bi-x-lg"></i></a></div>
        </form>
    </div></div>

    <div class="card border-0 shadow-sm"><div class="card-body p-0">
        <div class="table-responsive"><table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th class="ps-3">Timestamp</th><th>User / IP</th><th>Event</th><th>Subject & Description</th><th>Changes</th></tr></thead>
            <tbody>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="ps-3 text-nowrap"><div class="fw-semibold"><?php echo e($log->created_at?->format(config('projecttrack.date_format', 'd M Y'))); ?></div><small class="text-muted"><?php echo e($log->created_at?->format('H:i:s')); ?></small></td>
                    <td><div class="fw-semibold"><?php echo e($log->user?->name ?? 'System / Deleted user'); ?></div><small class="text-muted"><?php echo e($log->ip_address ?? 'IP unavailable'); ?></small></td>
                    <td><span class="badge text-bg-light border"><?php echo e(str($log->event)->replace('_',' ')->title()); ?></span></td>
                    <td><div class="fw-semibold"><?php echo e($log->subject ?? 'System'); ?></div><small class="text-muted"><?php echo e($log->description); ?></small></td>
                    <td style="min-width:220px">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($log->old_values || $log->new_values): ?>
                            <details><summary class="small text-primary">View previous / new values</summary>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($log->old_values): ?><div class="small mt-2"><strong>Previous</strong><pre class="small bg-light rounded p-2 mb-2 text-wrap"><?php echo e(json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)); ?></pre></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($log->new_values): ?><div class="small"><strong>New</strong><pre class="small bg-light rounded p-2 mb-0 text-wrap"><?php echo e(json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)); ?></pre></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </details>
                        <?php else: ?><span class="text-muted small">—</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5" class="text-center text-muted py-5">No audit records match the selected filters.</td></tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table></div>
    </div><div class="card-footer bg-white"><?php echo e($logs->links()); ?></div></div>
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
<?php /**PATH D:\Herd\bni-project-track\resources\views/audit/index.blade.php ENDPATH**/ ?>