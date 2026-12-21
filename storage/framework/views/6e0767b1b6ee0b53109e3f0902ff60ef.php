<div class="card section-card">
    <div class="mb-3"><label class="form-label fw-semibold">Update title <span class="text-danger">*</span></label><input name="title" class="form-control" required maxlength="255" value="<?php echo e(old('title',$update->title ?? '')); ?>"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
    <div class="mb-3"><label class="form-label fw-semibold">Progress details / remarks</label><textarea name="details" rows="6" class="form-control"><?php echo e(old('details',$update->details ?? '')); ?></textarea><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['details'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
    <div class="row g-3"><div class="col-md-6"><label class="form-label fw-semibold">Report date</label><input type="date" name="report_date" class="form-control" value="<?php echo e(old('report_date',isset($update)&&$update->report_date?$update->report_date->format('Y-m-d'):today()->format('Y-m-d'))); ?>"></div><div class="col-md-6"><label class="form-label fw-semibold">Responsible user</label><select name="responsible_user_id" class="form-select"><option value="">Use creator / unassigned</option><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($employee->id); ?>" <?php if(old('responsible_user_id',isset($update)?($update->responsible_user_id ?? ''):auth()->id())==$employee->id): echo 'selected'; endif; ?>><?php echo e($employee->name); ?><?php echo e($employee->employee_id?' · '.$employee->employee_id:''); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></select></div></div>
    <div class="d-flex justify-content-end gap-2 mt-4"><a href="<?php echo e(isset($update)?route('projects.milestones.updates.show',[$project,$milestone,$update]):route('projects.milestones.show',[$project,$milestone])); ?>" class="btn btn-light border">Cancel</a><button class="btn btn-primary">Save draft</button></div>
</div>
<?php /**PATH D:\Herd\bni-project-track\resources\views\updates\_form.blade.php ENDPATH**/ ?>