<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?> <?php $__env->slot('header', null, []); ?> <h2 class="h4 mb-0">Review Update — <?php echo e($update->reference_number); ?></h2> <?php $__env->endSlot(); ?><div class="container py-4"><div class="card"><div class="card-body"><form method="POST" action="<?php echo e(route('director-feedback.store',$update)); ?>"><?php echo csrf_field(); ?><div class="mb-3"><label class="form-label">Entry type</label><select name="type" class="form-select"><option value="feedback">Feedback</option><option value="information_request">Request additional information</option></select></div><div class="mb-3"><label class="form-label">Subject</label><input name="subject" class="form-control" maxlength="255"></div><div class="mb-3"><label class="form-label">Feedback / request</label><textarea name="message" rows="6" required class="form-control"><?php echo e(old('message')); ?></textarea></div><button class="btn btn-primary">Send feedback</button> <a class="btn btn-light" href="<?php echo e(route('updates.index')); ?>">Cancel</a></form></div></div></div> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH D:\Herd\bni-project-track\resources\views\feedback\create.blade.php ENDPATH**/ ?>