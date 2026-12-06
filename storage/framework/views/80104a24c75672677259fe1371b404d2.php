<?php $__env->startSection('title', 'Projects'); ?>
<?php $__env->startSection('page-heading', 'Project Management'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Projects</h1>
            <p class="text-secondary mb-0">Manage BNI PLC real estate and building projects.</p>
        </div>
        <a href="<?php echo e(route('admin.projects.create')); ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add project</a>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?><div class="alert alert-success"><?php echo e(session('success')); ?></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?><div class="alert alert-warning"><?php echo e(session('error')); ?></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <section class="section-card p-3 mb-3">
        <form method="GET" action="<?php echo e(route('admin.projects.index')); ?>" class="row g-2">
            <div class="col-12 col-md-7">
                <input name="search" value="<?php echo e(request('search')); ?>" class="form-control"
                       placeholder="Search project name, code, location or Director">
            </div>
            <div class="col-8 col-md-3">
                <select name="status" class="form-select">
                    <option value="">All statuses</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = \App\Models\Project::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($value); ?>" <?php if(request('status') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </select>
            </div>
            <div class="col-4 col-md-2 d-flex gap-2">
                <button class="btn btn-outline-primary flex-grow-1">Filter</button>
                <a href="<?php echo e(route('admin.projects.index')); ?>" class="btn btn-light border" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </section>

    <section class="section-card overflow-hidden">
        <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
            <h2 class="h6 fw-bold mb-0">Project directory</h2>
            <span class="text-secondary small"><?php echo e($projects->total()); ?> project(s)</span>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($projects->count()): ?>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Project</th>
                            <th>Location</th>
                            <th>Director</th>
                            <th>Status</th>
                            <th class="text-end pe-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="ps-3">
                                <a href="<?php echo e(route('admin.projects.show', $project)); ?>" class="fw-semibold text-decoration-none"><?php echo e($project->name); ?></a>
                                <div class="text-secondary small"><?php echo e($project->project_code); ?></div>
                            </td>
                            <td><?php echo e($project->location); ?></td>
                            <td>
                                <div><?php echo e($project->director_name); ?></div>
                                <div class="text-secondary small"><?php echo e($project->director_email); ?></div>
                            </td>
                            <td>
                                <?php ($badge = ['active'=>'success','on_hold'=>'warning','completed'=>'primary','archived'=>'secondary'][$project->status] ?? 'secondary'); ?>
                                <span class="badge text-bg-<?php echo e($badge); ?>"><?php echo e($project->status_label); ?></span>
                            </td>
                            <td class="text-end pe-3">
                                <a href="<?php echo e(route('admin.projects.show', $project)); ?>" class="btn btn-sm btn-light border" title="View"><i class="bi bi-eye"></i></a>
                                <a href="<?php echo e(route('admin.projects.edit', $project)); ?>" class="btn btn-sm btn-light border" title="Edit"><i class="bi bi-pencil"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="p-3 border-top"><?php echo e($projects->links()); ?></div>
        <?php else: ?>
            <div class="text-center py-5 px-3">
                <div class="metric-icon mx-auto mb-3"><i class="bi bi-buildings"></i></div>
                <h3 class="h6 fw-bold">No projects found</h3>
                <p class="text-secondary small">Create your first project to start managing project information.</p>
                <a href="<?php echo e(route('admin.projects.create')); ?>" class="btn btn-primary btn-sm">Create first project</a>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Herd\bni-project-track\resources\views/admin/projects/index.blade.php ENDPATH**/ ?>