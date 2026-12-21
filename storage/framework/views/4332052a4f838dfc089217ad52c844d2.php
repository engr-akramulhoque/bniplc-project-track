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
     <?php $__env->slot('header', null, []); ?> Notification Centre <?php $__env->endSlot(); ?>
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div><h1 class="h4 fw-bold mb-1">Your notifications</h1><div class="text-secondary small"><?php echo e($unreadCount); ?> unread notification(s)</div></div>
            <div class="d-flex gap-2"><a href="<?php echo e(route('notifications.preferences')); ?>" class="btn btn-outline-secondary">Preferences</a><form method="POST" action="<?php echo e(route('notifications.read-all')); ?>"><?php echo csrf_field(); ?><button class="btn btn-primary">Mark all as read</button></form></div>
        </div>
        <div class="card section-card"><div class="list-group list-group-flush">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="list-group-item py-3 <?php echo e($notification->read_at ? '' : 'bg-light'); ?>"><div class="d-flex justify-content-between gap-3"><div class="flex-grow-1"><div class="d-flex align-items-center gap-2"><strong><?php echo e($notification->data['subject'] ?? ucfirst(str_replace('_',' ',$notification->data['type'] ?? 'Notification'))); ?></strong><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$notification->read_at): ?><span class="badge text-bg-primary">New</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div><div class="text-secondary mt-1"><?php echo e($notification->data['message'] ?? 'You have a new ProjectTrack notification.'); ?></div><div class="small text-secondary mt-2"><?php echo e($notification->created_at->format(config('projecttrack.date_format', 'd M Y').', h:i A')); ?></div></div><form method="POST" action="<?php echo e(route('notifications.read',$notification->id)); ?>"><?php echo csrf_field(); ?><button class="btn btn-sm btn-outline-primary"><?php echo e($notification->read_at ? 'Open' : 'View'); ?></button></form></div></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="text-center text-secondary py-5">You are all caught up. No notifications yet.</div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div><div class="p-3"><?php echo e($notifications->links()); ?></div></div>
    </div>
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
<?php /**PATH D:\Herd\bni-project-track\resources\views\notifications\index.blade.php ENDPATH**/ ?>