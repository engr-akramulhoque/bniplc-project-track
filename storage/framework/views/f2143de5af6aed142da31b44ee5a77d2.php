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
     <?php $__env->slot('header', null, []); ?> Email & Notification Configuration <?php $__env->endSlot(); ?>
    <div class="container-fluid"><div class="row g-3"><div class="col-xl-8"><div class="card section-card"><form method="POST" action="<?php echo e(route('admin.notifications.settings.update')); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <h1 class="h5 fw-bold">Notification events</h1><p class="text-secondary small">Enable or disable event families. SMTP credentials are kept in the server environment, never in the application database.</p>
        <?php ($events=['updates'=>'Project update submitted / reviewed / completed','feedback'=>'Director feedback and replies','deadlines'=>'Upcoming and overdue deadline reminders','extensions'=>'Deadline extension submitted / approved / rejected']); ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="form-check form-switch border-top py-3"><input type="hidden" name="events[<?php echo e($key); ?>]" value="0"><input class="form-check-input" type="checkbox" name="events[<?php echo e($key); ?>]" value="1" id="ev-<?php echo e($key); ?>" <?php if($settings->event_settings[$key] ?? true): echo 'checked'; endif; ?>><label class="form-check-label fw-semibold" for="ev-<?php echo e($key); ?>"><?php echo e($label); ?></label></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <div class="mt-4"><label class="form-label fw-semibold">Director recipient email addresses</label><textarea class="form-control" rows="3" name="director_emails" placeholder="director1@bni.com.bd, director2@bni.com.bd"><?php echo e(implode(', ', $settings->director_emails ?? [])); ?></textarea><div class="form-text">Comma, semicolon or space separated. Addresses must belong to active ProjectTrack user accounts to receive notifications.</div></div>
        <div class="mt-3"><label class="form-label fw-semibold">CC email addresses</label><textarea class="form-control" rows="3" name="cc_emails" placeholder="project.office@bni.com.bd"><?php echo e(implode(', ', $settings->cc_emails ?? [])); ?></textarea><div class="form-text">These addresses are copied on outgoing event emails.</div></div>
        <button class="btn btn-primary mt-4">Save notification settings</button>
    </form></div></div><div class="col-xl-4"><div class="card section-card"><h2 class="h6 fw-bold">SMTP configuration</h2><div class="small text-secondary mb-3">Mail transport currently reads the Laravel environment configuration.</div><dl class="row small"><dt class="col-5">Mailer</dt><dd class="col-7"><?php echo e(config('mail.default')); ?></dd><dt class="col-5">SMTP host</dt><dd class="col-7"><?php echo e(config('mail.mailers.smtp.host') ?: 'Not configured'); ?></dd><dt class="col-5">SMTP port</dt><dd class="col-7"><?php echo e(config('mail.mailers.smtp.port')); ?></dd><dt class="col-5">From address</dt><dd class="col-7"><?php echo e(config('mail.from.address')); ?></dd><dt class="col-5">Queue</dt><dd class="col-7"><?php echo e(config('queue.default')); ?></dd></dl><div class="alert alert-info small mb-0">Set MAIL_MAILER=smtp and SMTP credentials in the server .env file. Then run <code>php artisan config:cache</code>.</div></div><div class="card section-card mt-3"><h2 class="h6 fw-bold">Delivery monitoring</h2><p class="small text-secondary">Review email delivery outcomes and failures.</p><a class="btn btn-outline-primary btn-sm" href="<?php echo e(route('admin.notifications.logs')); ?>">Open email logs</a></div></div></div></div>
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
<?php /**PATH D:\Herd\bni-project-track\resources\views/admin/notifications/settings.blade.php ENDPATH**/ ?>