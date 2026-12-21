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
     <?php $__env->slot('header', null, []); ?> Notification Preferences <?php $__env->endSlot(); ?>
    <div class="container-fluid"><div class="card section-card" style="max-width:760px"><form method="POST" action="<?php echo e(route('notifications.preferences.update')); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <h1 class="h5 fw-bold">Delivery preferences</h1><p class="text-secondary">Choose which notification channels you want to receive. Critical project events remain available in the notification centre when in-app delivery is enabled.</p>
        <div class="form-check form-switch border-top py-3"><input class="form-check-input" type="checkbox" name="in_app_enabled" value="1" id="inApp" <?php if($preference->in_app_enabled): echo 'checked'; endif; ?>><label class="form-check-label fw-semibold" for="inApp">In-app notifications</label><div class="small text-secondary">Show alerts in your ProjectTrack notification centre.</div></div>
        <div class="form-check form-switch border-top py-3"><input class="form-check-input" type="checkbox" name="email_enabled" value="1" id="email" <?php if($preference->email_enabled): echo 'checked'; endif; ?>><label class="form-check-label fw-semibold" for="email">Email notifications</label><div class="small text-secondary">Receive update, feedback, deadline and extension emails at <?php echo e(auth()->user()->email); ?>.</div></div>
        <button class="btn btn-primary mt-3">Save preferences</button>
    </form></div></div>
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
<?php /**PATH D:\Herd\bni-project-track\resources\views\notifications\preferences.blade.php ENDPATH**/ ?>