<?php $__env->startSection('title', 'Progress Categories'); ?>
<?php $__env->startSection('page-heading', 'Progress Category Management'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <a href="<?php echo e(route('admin.projects.show', $project)); ?>" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i><?php echo e($project->name); ?></a>
            <h1 class="h4 fw-bold mt-2 mb-1">Progress categories</h1>
            <p class="text-secondary mb-0">Define the weighted progress structure for this project.</p>
        </div>
        <a href="<?php echo e(route('admin.projects.categories.create', $project)); ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add category</a>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?><div class="alert alert-success alert-dismissible fade show"><?php echo e(session('success')); ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?><div class="alert alert-warning alert-dismissible fade show"><?php echo e(session('error')); ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="metric-card p-3">
                <div class="text-secondary small">Total categories</div>
                <div class="fs-3 fw-bold"><?php echo e($categories->count()); ?></div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="metric-card p-3">
                <div class="text-secondary small">Active categories</div>
                <div class="fs-3 fw-bold"><?php echo e($activeCount); ?></div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="metric-card p-3">
                <div class="text-secondary small">Active weight allocation</div>
                <div class="d-flex align-items-baseline gap-2">
                    <div class="fs-3 fw-bold"><?php echo e(number_format($activeWeight, 2)); ?>%</div>
                    <span class="badge text-bg-<?php echo e(abs($activeWeight - 100) < 0.001 ? 'success' : 'warning'); ?>"><?php echo e(abs($activeWeight - 100) < 0.001 ? 'Valid' : 'Needs allocation'); ?></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="metric-card p-3">
                <div class="text-secondary small">Overall project progress</div>
                <div class="fs-3 fw-bold"><?php echo e(number_format($project->progress, 2)); ?>%</div>
            </div>
        </div>
    </div>

    <section class="section-card overflow-hidden mb-3">
        <div class="p-3 p-lg-4 border-bottom d-flex flex-column flex-sm-row justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-bold mb-1">Category directory</h2>
                <p class="small text-secondary mb-0">Categories are unique to this project. New categories are created inactive.</p>
            </div>
            <span class="small text-secondary align-self-sm-center"><?php echo e($categories->count()); ?> record(s)</span>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($categories->isEmpty()): ?>
            <div class="text-center py-5 px-3">
                <div class="metric-icon mx-auto mb-3"><i class="bi bi-diagram-3"></i></div>
                <h3 class="h6 fw-bold">No progress categories yet</h3>
                <p class="small text-secondary">Add categories such as Structural Work, Architectural Work or Electrical Work.</p>
                <a href="<?php echo e(route('admin.projects.categories.create', $project)); ?>" class="btn btn-primary btn-sm">Create first category</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light"><tr><th class="ps-3">Order</th><th>Category</th><th>Weight</th><th>Progress</th><th>Status</th><th class="text-end pe-3">Actions</th></tr></thead>
                    <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="ps-3 text-secondary"><?php echo e($category->sort_order); ?></td>
                            <td>
                                <div class="fw-semibold"><?php echo e($category->name); ?></div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($category->description): ?><div class="small text-secondary"><?php echo e(Str::limit($category->description, 100)); ?></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td class="fw-semibold"><?php echo e(number_format((float) $category->weight, 2)); ?>%</td>
                            <td><?php echo e(number_format($category->progress, 2)); ?>%</td>
                            <td><span class="badge text-bg-<?php echo e($category->is_active ? 'success' : 'secondary'); ?>"><?php echo e($category->is_active ? 'Active' : 'Inactive'); ?></span></td>
                            <td class="text-end pe-3 text-nowrap">
                                <a href="<?php echo e(route('admin.projects.categories.activities.index', [$project, $category->id])); ?>" class="btn btn-sm btn-outline-primary" title="Manage activities"><i class="bi bi-list-task me-1"></i>Activities</a>
                                <a href="<?php echo e(route('admin.projects.categories.edit', [$project, $category->id])); ?>" class="btn btn-sm btn-light border" title="Edit"><i class="bi bi-pencil"></i></a>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$category->is_active): ?>
                                    <form method="POST" action="<?php echo e(route('admin.projects.categories.destroy', [$project, $category->id])); ?>" class="d-inline" onsubmit="return confirm('Delete this inactive category?');">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-light border" disabled title="Active categories cannot be deleted"><i class="bi bi-lock"></i></button>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </section>

    <section class="section-card p-3 p-lg-4">
        <div class="d-flex flex-column flex-md-row justify-content-between gap-2 mb-3">
            <div>
                <h2 class="h6 fw-bold mb-1">Weight allocation</h2>
                <p class="small text-secondary mb-0">Set all weights and activation states together. Only active categories count toward 100%.</p>
            </div>
            <span class="badge text-bg-light border align-self-start">No auto redistribution</span>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($categories->isEmpty()): ?>
            <div class="alert alert-info mb-0">Create at least one category before configuring allocation.</div>
        <?php else: ?>
            <form method="POST" action="<?php echo e(route('admin.projects.categories.allocation', $project)); ?>">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['categories'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="alert alert-danger"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="row g-2 align-items-center py-3 border-bottom">
                        <div class="col-12 col-md-5">
                            <div class="fw-semibold"><?php echo e($category->name); ?></div>
                            <div class="small text-secondary">Display order: <?php echo e($category->sort_order); ?></div>
                        </div>
                        <div class="col-7 col-md-3">
                            <label class="form-label small mb-1" for="weight-<?php echo e($category->id); ?>">Weight (%)</label>
                            <input id="weight-<?php echo e($category->id); ?>" type="number" name="categories[<?php echo e($category->id); ?>][weight]"
                                   value="<?php echo e(old("categories.{$category->id}.weight", number_format((float) $category->weight, 2, '.', ''))); ?>"
                                   min="0" max="100" step="0.01" class="form-control <?php $__errorArgs = ["categories.{$category->id}.weight"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ["categories.{$category->id}.weight"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="col-5 col-md-4">
                            <input type="hidden" name="categories[<?php echo e($category->id); ?>][is_active]" value="0">
                            <div class="form-check mt-3 mt-md-4">
                                <input class="form-check-input" type="checkbox" id="active-<?php echo e($category->id); ?>"
                                       name="categories[<?php echo e($category->id); ?>][is_active]" value="1"
                                       <?php if(old("categories.{$category->id}.is_active", $category->is_active ? '1' : '0') == '1'): echo 'checked'; endif; ?>>
                                <label class="form-check-label fw-semibold" for="active-<?php echo e($category->id); ?>">Active</label>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mt-3">
                    <p class="small text-secondary mb-0">The save will be rejected unless active category weights total exactly 100.00%.</p>
                    <button class="btn btn-primary px-4"><i class="bi bi-check2-circle me-1"></i>Save allocation</button>
                </div>
            </form>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Herd\bni-project-track\resources\views/admin/categories/index.blade.php ENDPATH**/ ?>