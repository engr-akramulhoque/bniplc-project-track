<?php
    $selectedProject = old('project_id', $report->project_id ?? request('project_id'));
    $selectedMilestone = old('milestone_id', $report->milestone_id ?? '');
    $selectedUpdate = old('update_id', $report->update_id ?? '');
    $allMilestones = $projects->flatMap(fn ($project) => $project->milestones)->values();
    $allUpdates = \App\Models\Update::whereIn('project_id', $projects->pluck('id'))->active()->orderBy('reference_number')->get(['id','project_id','milestone_id','reference_number','title']);
?>
<div class="card section-card">
    <div class="row g-3 mb-3">
        <div class="col-md-4"><label class="form-label fw-semibold">Project <span class="text-danger">*</span></label><select name="project_id" id="dailyProject" class="form-select" required><option value="">Select project</option><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($project->id); ?>" <?php if($selectedProject==$project->id): echo 'selected'; endif; ?>><?php echo e($project->code); ?> · <?php echo e($project->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></select><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['project_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
        <div class="col-md-4"><label class="form-label fw-semibold">Milestone</label><select name="milestone_id" id="dailyMilestone" class="form-select"><option value="">Project-level report (no milestone)</option><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $allMilestones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $milestone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($milestone->id); ?>" data-project="<?php echo e($milestone->project_id); ?>" <?php if($selectedMilestone==$milestone->id): echo 'selected'; endif; ?>><?php echo e($milestone->code); ?> · <?php echo e($milestone->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></select><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['milestone_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
        <div class="col-md-4"><label class="form-label fw-semibold">Related update</label><select name="update_id" id="dailyUpdate" class="form-select"><option value="">No specific update</option><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $allUpdates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $update): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($update->id); ?>" data-project="<?php echo e($update->project_id); ?>" data-milestone="<?php echo e($update->milestone_id); ?>" <?php if($selectedUpdate==$update->id): echo 'selected'; endif; ?>><?php echo e($update->reference_number); ?> · <?php echo e($update->title); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></select><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['update_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
    </div>
    <div class="row g-3 mb-3"><div class="col-md-4"><label class="form-label fw-semibold">Report date <span class="text-danger">*</span></label><input type="date" name="report_date" class="form-control" max="<?php echo e(today()->format('Y-m-d')); ?>" value="<?php echo e(old('report_date',isset($report)?$report->report_date->format('Y-m-d'):today()->format('Y-m-d'))); ?>" required><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['report_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div></div>
    <div class="mb-3"><label class="form-label fw-semibold">Progress description <span class="text-danger">*</span></label><textarea name="description" rows="7" class="form-control" maxlength="30000" required placeholder="Describe today's activities, achievements, blockers and next steps..."><?php echo e(old('description',$report->description ?? '')); ?></textarea><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
    <div class="row g-3"><div class="col-md-6"><label class="form-label fw-semibold">Photograph</label><input type="file" name="photograph" class="form-control" accept="image/jpeg,image/png,image/webp"> <div class="form-text">JPG, PNG or WebP; maximum 5 MB.</div><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['photograph'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($report)&&$report->photograph_path): ?><div class="mt-2"><a href="<?php echo e(route('daily-reports.photograph',$report)); ?>" target="_blank">View current photograph</a></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div><div class="col-12"><?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('projects.manage')): ?><label class="form-check border rounded p-3"><input class="form-check-input" type="checkbox" name="is_public" value="1" <?php if(old('is_public',$report->is_public ?? false)): echo 'checked'; endif; ?>><span class="form-check-label fw-semibold">Publish this photograph on the public project website</span><div class="form-text">Only the photograph is public; the report description and documents remain internal.</div></label><?php else: ?><small class="text-muted">Photographs are private unless a Project Administrator explicitly publishes them.</small><?php endif; ?></div>
    <div class="col-md-6"><label class="form-label fw-semibold">Supporting documents</label><input type="file" name="documents[]" class="form-control" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.csv,.txt,.jpg,.jpeg,.png"><div class="form-text">Up to 5 files, maximum 10 MB each.</div><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['documents'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['documents.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div></div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($report)&&$report->documents->isNotEmpty()): ?><div class="mt-3"><div class="fw-semibold small mb-2">Existing supporting documents</div><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $report->documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="d-flex justify-content-between align-items-center border rounded p-2 mb-1"><a href="<?php echo e(route('daily-reports.documents.download',[$report,$document])); ?>"><?php echo e($document->original_name); ?></a><?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update',$report)): ?><form method="POST" action="<?php echo e(route('daily-reports.documents.destroy',[$report,$document])); ?>" onsubmit="return confirm('Remove this document?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm btn-outline-danger">Remove</button></form><?php endif; ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <div class="d-flex justify-content-end gap-2 mt-4"><a href="<?php echo e(isset($report)?route('daily-reports.show',$report):route('daily-reports.index')); ?>" class="btn btn-light border">Cancel</a><button class="btn btn-primary">Save daily report</button></div>
</div>
<script>
(() => {
    const project = document.getElementById('dailyProject'), milestone = document.getElementById('dailyMilestone'), update = document.getElementById('dailyUpdate');
    const filter = () => {
        [...milestone.options].forEach(o => { if (o.value) o.hidden = o.dataset.project !== project.value; });
        if (milestone.selectedOptions[0]?.hidden) milestone.value = '';
        [...update.options].forEach(o => { if (o.value) o.hidden = o.dataset.project !== project.value || (milestone.value && o.dataset.milestone !== milestone.value); });
        if (update.selectedOptions[0]?.hidden) update.value = '';
    };
    project.addEventListener('change', filter); milestone.addEventListener('change', filter); filter();
})();
</script>
<?php /**PATH D:\Herd\bni-project-track\resources\views\daily-reports\_form.blade.php ENDPATH**/ ?>