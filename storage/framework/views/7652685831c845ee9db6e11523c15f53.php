<?php $__env->startSection('title', $project->name); ?>
<?php $__env->startSection('page-heading', 'Project Details'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 mb-4">
        <div>
            <a href="<?php echo e(route('admin.projects.index')); ?>" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Back to projects</a>
            <h1 class="h4 fw-bold mt-2 mb-1"><?php echo e($project->name); ?></h1>
            <div class="text-secondary"><?php echo e($project->project_code); ?> · <?php echo e($project->location); ?></div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?php echo e(route('admin.projects.milestones.index', $project)); ?>" class="btn btn-outline-primary"><i class="bi bi-flag me-1"></i>Milestones</a>
            <a href="<?php echo e(route('admin.projects.updates.index', $project)); ?>" class="btn btn-outline-primary"><i class="bi bi-journal-text me-1"></i>Project Updates</a>
            <a href="<?php echo e(route('admin.projects.categories.index', $project)); ?>" class="btn btn-outline-primary"><i class="bi bi-diagram-3 me-1"></i>Categories & Activities</a>
            <a href="<?php echo e(route('admin.projects.edit', $project)); ?>" class="btn btn-outline-primary"><i class="bi bi-pencil me-1"></i>Edit project</a>
            <form method="POST" action="<?php echo e(route('admin.projects.destroy', $project)); ?>"
                  onsubmit="return confirm('Archive this project? It will be removed from the active project list.');">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button class="btn btn-outline-danger"><i class="bi bi-archive me-1"></i>Archive</button>
            </form>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?><div class="alert alert-success"><?php echo e(session('success')); ?></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?><div class="alert alert-warning"><?php echo e(session('error')); ?></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('new_report_url')): ?>
        <div class="alert alert-info">
            <div class="fw-semibold mb-1"><i class="bi bi-link-45deg me-1"></i>Director report URL</div>
            <div class="input-group">
                <input id="newReportUrl" class="form-control" value="<?php echo e(session('new_report_url')); ?>" readonly>
                <button class="btn btn-outline-primary" type="button" onclick="navigator.clipboard.writeText(document.getElementById('newReportUrl').value)">
                    <i class="bi bi-copy me-1"></i>Copy
                </button>
            </div>
            <div class="small mt-2">Keep secure URLs private and share them only with the intended Director.</div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="row g-3">
        <div class="col-12 col-xl-8">
            <section class="section-card p-3 p-lg-4 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 class="h6 fw-bold mb-0">Overall project progress</h2>
                    <span class="fs-4 fw-bold"><?php echo e(number_format($project->progress, 2)); ?>%</span>
                </div>
                <div class="progress mb-3" role="progressbar" aria-valuenow="<?php echo e($project->progress); ?>" aria-valuemin="0" aria-valuemax="100" style="height:9px"><div class="progress-bar" style="width:<?php echo e($project->progress); ?>%"></div></div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">Project information</h2>
                    <?php ($badge = ['active'=>'success','on_hold'=>'warning','completed'=>'primary','archived'=>'secondary'][$project->status] ?? 'secondary'); ?>
                    <span class="badge text-bg-<?php echo e($badge); ?>"><?php echo e($project->status_label); ?></span>
                </div>
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-secondary fw-normal">Project code</dt><dd class="col-sm-8 fw-semibold"><?php echo e($project->project_code); ?></dd>
                    <dt class="col-sm-4 text-secondary fw-normal">Project name</dt><dd class="col-sm-8"><?php echo e($project->name); ?></dd>
                    <dt class="col-sm-4 text-secondary fw-normal">Location</dt><dd class="col-sm-8"><?php echo e($project->location); ?></dd>
                    <dt class="col-sm-4 text-secondary fw-normal">Start date</dt><dd class="col-sm-8"><?php echo e($project->start_date?->format('d M Y') ?? 'Not set'); ?></dd>
                    <dt class="col-sm-4 text-secondary fw-normal">Expected completion</dt><dd class="col-sm-8"><?php echo e($project->expected_completion_date?->format('d M Y') ?? 'Not set'); ?></dd>
                    <dt class="col-sm-4 text-secondary fw-normal">Description</dt><dd class="col-sm-8 text-break"><?php echo e($project->description ?: 'No description added.'); ?></dd>
                </dl>
            </section>
            <section class="section-card p-3 p-lg-4 mt-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h2 class="h6 fw-bold mb-1">Category-wise progress</h2>
                        <p class="small text-secondary mb-0">Weighted progress calculated from active activities</p>
                    </div>
                    <a href="<?php echo e(route('admin.projects.categories.index', $project)); ?>" class="btn btn-sm btn-outline-primary">Manage categories & activities</a>
                </div>
                <?php ($activeCategories = $project->categories->where('is_active', true)); ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $activeCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                            <div class="fw-semibold small"><?php echo e($category->name); ?> <span class="text-secondary fw-normal">(<?php echo e(number_format((float) $category->weight, 1)); ?>% weight)</span></div>
                            <span class="small fw-semibold"><?php echo e(number_format($category->progress, 1)); ?>%</span>
                        </div>
                        <div class="progress mb-2" style="height:7px">
                            <div class="progress-bar" role="progressbar" style="width:<?php echo e(min(100, max(0, $category->progress))); ?>%" aria-valuenow="<?php echo e($category->progress); ?>" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="d-flex justify-content-between small text-secondary">
                            <span><?php echo e($category->activities->where('is_active', true)->count()); ?> active activities</span>
                            <a href="<?php echo e(route('admin.projects.categories.activities.index', [$project, $category])); ?>" class="text-decoration-none">View activities</a>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center text-secondary py-4">
                        <i class="bi bi-diagram-3 fs-3 d-block mb-2"></i>
                        No active progress categories configured yet.
                        <div><a href="<?php echo e(route('admin.projects.categories.create', $project)); ?>" class="btn btn-sm btn-primary mt-2">Add first category</a></div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </section>

            <section class="section-card p-3 p-lg-4 mt-3">
                <h2 class="h6 fw-bold mb-3">Director contact</h2>
                <div class="d-flex align-items-center gap-3">
                    <div class="metric-icon"><i class="bi bi-person-badge"></i></div>
                    <div>
                        <div class="fw-semibold"><?php echo e($project->director_name); ?></div>
                        <a href="mailto:<?php echo e($project->director_email); ?>" class="text-decoration-none"><?php echo e($project->director_email); ?></a>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-12 col-xl-4">
            <section class="section-card p-3 p-lg-4">
                <h2 class="h6 fw-bold mb-2">Director report link</h2>
                <p class="text-secondary small">Global URL mode: <strong><?php echo e(config('project-reporting.secure_url') ? 'Secure token' : 'Public project slug'); ?></strong></p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!config('project-reporting.secure_url')): ?>
                    <label class="form-label small fw-semibold">Project URL</label>
                    <div class="input-group mb-2">
                        <input id="reportUrl" class="form-control form-control-sm" value="<?php echo e($reportUrl); ?>" readonly>
                        <button class="btn btn-outline-secondary btn-sm" type="button" onclick="navigator.clipboard.writeText(document.getElementById('reportUrl').value)"><i class="bi bi-copy"></i></button>
                    </div>
                    <div class="small text-secondary">Public mode means anyone with the URL can view this read-only report.</div>
                    <a href="<?php echo e($reportUrl); ?>" target="_blank" rel="noopener" class="btn btn-primary btn-sm w-100 mt-2"><i class="bi bi-box-arrow-up-right me-1"></i>Open Director report</a>
                <?php else: ?>
                    <div class="alert alert-warning small">Secure tokens cannot be retrieved after generation. Generate a new link to display it once; the previous token will stop working.</div>
                    <form method="POST" action="<?php echo e(route('admin.projects.rotate-report-link', $project)); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="btn btn-primary btn-sm w-100"><i class="bi bi-arrow-repeat me-1"></i>Generate / rotate secure link</button>
                    </form>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <hr>
                <div class="small text-secondary">Director portal is read-only. Published updates and attachments are visible according to the selected global URL mode.</div>
            </section>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Herd\bni-project-track\resources\views/admin/projects/show.blade.php ENDPATH**/ ?>