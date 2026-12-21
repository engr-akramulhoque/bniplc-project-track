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
     <?php $__env->slot('header', null, []); ?> Project Management <?php $__env->endSlot(); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Projects</h1>
            <p class="text-secondary small mb-0">Create, monitor and administer BNI PLC projects.</p>
        </div>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', App\Models\Project::class)): ?>
            <a href="<?php echo e(route('projects.create')); ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> New project</a>
        <?php endif; ?>
    </div>
    <div class="card section-card mb-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-lg-4"><label class="form-label small">Search projects</label><input class="form-control"
                    name="q" value="<?php echo e(request('q')); ?>" placeholder="Name, project code or reference"></div>
            <div class="col-sm-6 col-lg-2"><label class="form-label small">Status</label><select class="form-select"
                    name="status">
                    <option value="">All statuses</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($status); ?>" <?php if(request('status') === $status): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </select>
            </div>
            <div class="col-sm-6 col-lg-2"><label class="form-label small">Department</label><select class="form-select"
                    name="department_id">
                    <option value="">All departments</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($department->id); ?>" <?php if(request('department_id') == $department->id): echo 'selected'; endif; ?>><?php echo e($department->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </select>
            </div>
            <div class="col-sm-6 col-lg-2"><label class="form-label small">Category</label><select class="form-select"
                    name="category">
                    <option value="">All categories</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category); ?>" <?php if(request('category') === $category): echo 'selected'; endif; ?>><?php echo e($category); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </select></div>
            <div class="col-sm-6 col-lg-2 d-flex gap-2"><button class="btn btn-primary flex-grow-1">Filter</button><a
                    href="<?php echo e(route('projects.index')); ?>" class="btn btn-light border">Reset</a></div>
        </form>
    </div>
    <div class="card section-card">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Project</th>
                        <th>Department</th>
                        <th>Project manager</th>
                        <th>Team</th>
                        <th>Status</th>
                        <th>Target date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><a class="fw-semibold text-decoration-none"
                                    href="<?php echo e(route('projects.show', $project)); ?>"><?php echo e($project->name); ?></a>
                                <div class="text-secondary small"><?php echo e($project->code); ?> ·
                                    <?php echo e($project->reference_number); ?></div>
                            </td>
                            <td><?php echo e($project->department?->name ?? '—'); ?></td>
                            <td><?php echo e($project->manager?->name ?? 'Unassigned'); ?></td>
                            <td><?php echo e($project->team_members_count); ?></td>
                            <td><span
                                    class="badge <?php echo e($project->status === 'completed' ? 'text-bg-success' : ($project->status === 'on_hold' ? 'text-bg-warning' : ($project->status === 'cancelled' ? 'text-bg-secondary' : 'text-bg-primary'))); ?>"><?php echo e(config('projecttrack.project_status_labels.' . $project->status, str_replace('_', ' ', ucfirst($project->status)))); ?></span>
                            </td>
                            <td><?php echo e($project->target_completion_date?->format(config('projecttrack.date_format', 'd M Y')) ?? '—'); ?>

                            </td>
                            <td><a href="<?php echo e(route('projects.show', $project)); ?>"
                                    class="btn btn-sm btn-light border">View</a></td>
                    </tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr>
                            <td colspan="7" class="text-center text-secondary py-5">No projects found. Adjust your
                                filters or create a project.</td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3"><?php echo e($projects->links()); ?></div>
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
<?php /**PATH D:\Herd\bni-project-track\resources\views\projects\index.blade.php ENDPATH**/ ?>