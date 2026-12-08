<?php $__env->startSection('title', 'Project Welcome'); ?>
<?php $__env->startSection('page-heading', 'Project Welcome & Monitoring'); ?>

<?php $__env->startSection('content'); ?>
    <section class="welcome-hero mb-4">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
            <div>
                <div class="welcome-eyebrow">Bangladesh National Insurance PLC</div>
                <h1 class="h2 fw-bold mb-2">Project Welcome & Overview</h1>
                <p class="mb-0">A centralized view of project progress, development milestones and the latest published updates.</p>
            </div>
            <a href="<?php echo e(route('admin.projects.create')); ?>" class="btn btn-light fw-semibold px-3 py-2">
                <i class="bi bi-plus-lg me-1"></i> Add New Project
            </a>
        </div>
    </section>

    <div class="row g-3 mb-4">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
            ['label' => 'Total Projects', 'value' => $statistics['total'], 'icon' => 'bi-buildings', 'tone' => 'navy', 'note' => 'All registered projects'],
            ['label' => 'Active Projects', 'value' => $statistics['active'], 'icon' => 'bi-activity', 'tone' => 'teal', 'note' => 'Currently in progress'],
            ['label' => 'Completed Projects', 'value' => $statistics['completed'], 'icon' => 'bi-check2-circle', 'tone' => 'gold', 'note' => 'Successfully completed'],
            ['label' => 'On-hold Projects', 'value' => $statistics['on_hold'], 'icon' => 'bi-pause-circle', 'tone' => 'slate', 'note' => 'Temporarily on hold'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $metric): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-6 col-xl-3">
                <div class="welcome-stat h-100 p-3">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <div class="small text-secondary mb-2"><?php echo e($metric['label']); ?></div>
                            <div class="display-6 fw-bold text-navy mb-1"><?php echo e(number_format($metric['value'])); ?></div>
                        </div>
                        <span class="stat-icon <?php echo e($metric['tone']); ?>"><i class="bi <?php echo e($metric['icon']); ?>"></i></span>
                    </div>
                    <div class="small text-secondary"><?php echo e($metric['note']); ?></div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-xl-8">
            <section class="welcome-panel p-3 p-lg-4 h-100">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h2 class="h5 fw-bold text-navy mb-1">Graphical Project Progress</h2>
                        <p class="small text-secondary mb-0">Project progress overview · Top projects by weighted completion</p>
                    </div>
                    <span class="average-pill">Average progress: <?php echo e(number_format($averageProgress, 1)); ?>%</span>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($projectProgress->isNotEmpty()): ?>
                    <div class="progress-chart-area"><canvas id="projectProgressChart" aria-label="Project progress chart" role="img"></canvas></div>
                <?php else: ?>
                    <div class="empty-welcome py-5 text-center"><i class="bi bi-bar-chart-line fs-2"></i><p class="mb-0 mt-2">Project progress will appear here after projects are added.</p></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </section>
        </div>
        <div class="col-12 col-xl-4">
            <section class="welcome-panel p-3 p-lg-4 h-100">
                <h2 class="h5 fw-bold text-navy mb-1">Project status distribution</h2>
                <p class="small text-secondary mb-2">Current lifecycle distribution</p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($statistics['total'] > 0): ?>
                    <div class="status-chart-area"><canvas id="projectStatusChart" aria-label="Project status distribution chart" role="img"></canvas></div>
                <?php else: ?>
                    <div class="empty-welcome py-5 text-center"><i class="bi bi-pie-chart fs-2"></i><p class="mb-0 mt-2">No project status data available.</p></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="d-flex flex-wrap justify-content-center gap-3 small mt-2">
                    <span><i class="bi bi-circle-fill text-teal me-1"></i>Active</span>
                    <span><i class="bi bi-circle-fill text-primary me-1"></i>Completed</span>
                    <span><i class="bi bi-circle-fill text-warning me-1"></i>On Hold</span>
                </div>
            </section>
        </div>
    </div>

    <section class="mb-3">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-3">
            <div>
                <div class="section-eyebrow">Central project directory</div>
                <h2 class="h4 fw-bold text-navy mb-1">Project Overview</h2>
                <p class="text-secondary small mb-0">Project information, milestones, progress and latest updates in one place.</p>
            </div>
            <form method="GET" action="<?php echo e(route('dashboard')); ?>" class="row g-2 welcome-filter">
                <div class="col-12 col-sm">
                    <label for="dashboardSearch" class="visually-hidden">Search projects</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-secondary"></i></span>
                        <input id="dashboardSearch" type="search" name="search" value="<?php echo e(request('search')); ?>" class="form-control" placeholder="Search project, code, location or Director">
                    </div>
                </div>
                <div class="col-7 col-sm-auto">
                    <label for="dashboardStatus" class="visually-hidden">Filter by status</label>
                    <select id="dashboardStatus" name="status" class="form-select">
                        <option value="">All statuses</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = \App\Models\Project::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($key !== 'archived'): ?>
                                <option value="<?php echo e($key); ?>" <?php if(request('status') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                </div>
                <div class="col-5 col-sm-auto"><button class="btn btn-navy w-100"><i class="bi bi-funnel me-1"></i>Filter</button></div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request()->filled('search') || request()->filled('status')): ?>
                    <div class="col-12 col-sm-auto"><a href="<?php echo e(route('dashboard')); ?>" class="btn btn-outline-secondary w-100">Reset</a></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </form>
        </div>

        <div class="row g-3">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $statusTone = ['active'=>'success', 'completed'=>'primary', 'on_hold'=>'warning'][$project->status] ?? 'secondary';
                    $milestones = $project->milestones->take(5);
                ?>
                <div class="col-12">
                    <article class="project-overview-card">
                        <div class="project-card-head p-3 p-lg-4">
                            <div class="d-flex flex-column flex-lg-row justify-content-between gap-3">
                                <div class="min-w-0">
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                        <span class="project-code"><?php echo e($project->project_code); ?></span>
                                        <span class="badge rounded-pill text-bg-<?php echo e($statusTone); ?>-subtle text-<?php echo e($statusTone); ?>"><?php echo e($project->status_label); ?></span>
                                    </div>
                                    <h3 class="h4 fw-bold text-navy mb-2"><?php echo e($project->name); ?></h3>
                                    <div class="project-meta d-flex flex-wrap gap-3">
                                        <span><i class="bi bi-geo-alt me-1"></i><?php echo e($project->location); ?></span>
                                        <span><i class="bi bi-person me-1"></i><?php echo e($project->director_name); ?></span>
                                        <span><i class="bi bi-calendar-event me-1"></i>Target: <?php echo e($project->expected_completion_date?->format('d M Y') ?? 'Not set'); ?></span>
                                    </div>
                                </div>
                                <div class="project-progress-summary text-lg-end">
                                    <div class="section-eyebrow">Overall Project Progress</div>
                                    <div class="project-progress-number"><?php echo e(number_format($project->progress, 1)); ?><span>%</span></div>
                                    <div class="progress project-main-progress" role="progressbar" aria-valuenow="<?php echo e($project->progress); ?>" aria-valuemin="0" aria-valuemax="100" aria-label="<?php echo e($project->name); ?> completion">
                                        <div class="progress-bar" style="width:<?php echo e(min(100, max(0, $project->progress))); ?>%"></div>
                                    </div>
                                </div>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($project->description): ?>
                                <p class="project-description mt-3 mb-0"><?php echo e(\Illuminate\Support\Str::limit($project->description, 240)); ?></p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="row g-0 project-card-content">
                            <div class="col-12 col-lg-5 p-3 p-lg-4 border-lg-end">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h4 class="h6 fw-bold text-navy mb-0">Development Milestones</h4>
                                    <span class="small text-secondary"><?php echo e($project->milestones->count()); ?> total</span>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($milestones->isNotEmpty()): ?>
                                    <div class="milestone-list">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $milestones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $milestone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php ($milestoneTone = ['completed'=>'done','in_progress'=>'current','delayed'=>'delayed','on_hold'=>'paused','planned'=>'planned'][$milestone->status] ?? 'planned'); ?>
                                            <div class="milestone-list-item <?php echo e($milestoneTone); ?>">
                                                <span class="milestone-marker"><i class="bi <?php echo e($milestone->status === 'completed' ? 'bi-check-lg' : ($milestone->status === 'delayed' ? 'bi-exclamation' : 'bi-circle-fill')); ?>"></i></span>
                                                <div class="min-w-0">
                                                    <div class="small fw-semibold text-dark"><?php echo e($milestone->title); ?></div>
                                                    <div class="milestone-subline"><?php echo e($milestone->status_label); ?> · <?php echo e(number_format($milestone->progress, 1)); ?>% · Target <?php echo e($milestone->target_date?->format('d M Y') ?? 'Not set'); ?></div>
                                                </div>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="empty-inline">No development milestones have been added.</div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="col-12 col-lg-4 p-3 p-lg-4 border-lg-end">
                                <h4 class="h6 fw-bold text-navy mb-3">Progress by Category</h4>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_2 = true; $__currentLoopData = $project->categories->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                    <div class="category-progress-row">
                                        <div class="d-flex justify-content-between gap-2 mb-1">
                                            <span class="small fw-semibold text-dark"><?php echo e($category->name); ?></span>
                                            <span class="small fw-bold text-navy text-nowrap"><?php echo e(number_format($category->progress, 1)); ?>%</span>
                                        </div>
                                        <div class="progress category-progress"><div class="progress-bar" style="width:<?php echo e(min(100, max(0, $category->progress))); ?>%"></div></div>
                                        <div class="category-weight">Weight: <?php echo e(number_format((float)$category->weight, 1)); ?>%</div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                    <div class="empty-inline">Progress categories have not been configured.</div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($project->categories->count() > 5): ?>
                                    <div class="small text-secondary mt-2">And <?php echo e($project->categories->count() - 5); ?> more categories</div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="col-12 col-lg-3 p-3 p-lg-4">
                                <h4 class="h6 fw-bold text-navy mb-3">Latest Live Updates</h4>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_2 = true; $__currentLoopData = $project->updates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $update): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                    <div class="live-update-item">
                                        <div class="live-update-date"><?php echo e($update->published_at?->format('d M Y') ?? ''); ?></div>
                                        <div class="small fw-semibold text-dark mb-1"><?php echo e($update->title); ?></div>
                                        <p class="small text-secondary mb-0"><?php echo e(\Illuminate\Support\Str::limit(strip_tags($update->body), 95)); ?></p>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                    <div class="empty-inline">No published updates yet.</div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        <div class="project-card-actions px-3 px-lg-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <a href="<?php echo e(route('admin.projects.show', $project)); ?>" class="small text-decoration-none fw-semibold text-navy"><i class="bi bi-gear me-1"></i>Manage Project</a>
                            <div class="d-flex flex-wrap gap-2">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($project->director_report_url): ?>
                                    <a href="<?php echo e($project->director_report_url); ?>" target="_blank" rel="noopener" class="btn btn-outline-navy btn-sm"><i class="bi bi-file-earmark-text me-1"></i>Director Details</a>
                                    <a href="<?php echo e($project->director_archive_url); ?>" target="_blank" rel="noopener" class="btn btn-teal btn-sm"><i class="bi bi-archive me-1"></i>Director Archive</a>
                                <?php else: ?>
                                    <span class="small text-secondary align-self-center"><i class="bi bi-link-45deg me-1"></i>Director link unavailable — manage project to generate or rotate it.</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-12">
                    <div class="welcome-panel empty-welcome text-center py-5">
                        <i class="bi bi-buildings fs-1"></i>
                        <h3 class="h5 fw-bold text-navy mt-3">No projects found</h3>
                        <p class="text-secondary mb-3">Add a project or adjust your search and status filters.</p>
                        <a href="<?php echo e(route('admin.projects.create')); ?>" class="btn btn-navy"><i class="bi bi-plus-lg me-1"></i>Add New Project</a>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    :root{--welcome-navy:#0d2b4d;--welcome-teal:#1db79b;--welcome-gold:#d4af37;--welcome-muted:#718096;--welcome-line:#e7edf2}
    .text-navy{color:var(--welcome-navy)!important}.text-teal{color:var(--welcome-teal)!important}
    .welcome-hero{background:linear-gradient(115deg,#0d2b4d,#174b70);color:#fff;border-radius:16px;padding:26px 30px;box-shadow:0 8px 24px #0d2b4d12}
    .welcome-hero p{color:#d5e2ec;font-size:.92rem}.welcome-eyebrow,.section-eyebrow{font-size:.68rem;letter-spacing:.15em;text-transform:uppercase;font-weight:800;color:#1a9d87;margin-bottom:8px}.welcome-eyebrow{color:#8fe4d4}
    .welcome-stat,.welcome-panel,.project-overview-card{background:#fff;border:1px solid var(--welcome-line);border-radius:14px;box-shadow:0 5px 18px #0d2b4d06}
    .stat-icon{width:44px;height:44px;border-radius:12px;display:grid;place-items:center;font-size:1.15rem}.stat-icon.navy{background:#edf2f8;color:#0d2b4d}.stat-icon.teal{background:#e8f8f4;color:#159b84}.stat-icon.gold{background:#fbf5e4;color:#a9871f}.stat-icon.slate{background:#edf1f5;color:#64748b}
    .average-pill{background:#edf8f5;color:#167f70;border:1px solid #d5f0e9;border-radius:30px;padding:6px 12px;font-size:.75rem;font-weight:700}
    .progress-chart-area{height:270px}.status-chart-area{height:210px;max-width:260px;margin:0 auto}.empty-welcome{color:#91a0ae}.empty-welcome i{color:#a9b7c5}
    .welcome-filter{width:min(100%,620px)}.btn-navy{background:var(--welcome-navy);color:#fff;border-color:var(--welcome-navy)}.btn-navy:hover{background:#17466d;color:#fff}.btn-outline-navy{border:1px solid #cbd7e2;color:var(--welcome-navy)}.btn-outline-navy:hover{background:#edf3f8;color:var(--welcome-navy)}.btn-teal{background:var(--welcome-teal);border-color:var(--welcome-teal);color:#fff}.btn-teal:hover{background:#159b84;border-color:#159b84;color:#fff}
    .project-overview-card{overflow:hidden}.project-card-head{background:linear-gradient(180deg,#fff,#fcfdfe);border-bottom:1px solid var(--welcome-line)}.project-code{font-size:.68rem;font-weight:800;letter-spacing:.08em;color:#60758a;background:#f0f4f7;padding:5px 9px;border-radius:5px}.project-meta{font-size:.78rem;color:#718096}.project-progress-summary{min-width:190px}.project-progress-number{font-size:2rem;line-height:1.1;font-weight:800;color:var(--welcome-navy);margin:4px 0 8px}.project-progress-number span{font-size:1.05rem;margin-left:2px}.project-main-progress{height:8px;background:#e9eff3;border-radius:10px}.project-main-progress .progress-bar,.category-progress .progress-bar{background:var(--welcome-teal);border-radius:10px}.project-description{font-size:.82rem;color:#66788a;line-height:1.6;max-width:900px}
    .project-card-content{background:#fff}.border-lg-end{border-right:1px solid var(--welcome-line)}.milestone-list{position:relative;padding-left:4px}.milestone-list:before{content:"";position:absolute;left:11px;top:12px;bottom:12px;width:2px;background:#e5ebf0}.milestone-list-item{position:relative;display:flex;gap:11px;padding-bottom:14px}.milestone-list-item:last-child{padding-bottom:0}.milestone-marker{position:relative;z-index:1;width:17px;height:17px;flex:none;border-radius:50%;display:grid;place-items:center;background:#fff;border:2px solid #d5dde5;color:#9aa8b6;font-size:7px}.milestone-list-item.done .milestone-marker{background:var(--welcome-teal);border-color:var(--welcome-teal);color:#fff}.milestone-list-item.current .milestone-marker{border:3px solid var(--welcome-teal);color:var(--welcome-teal)}.milestone-list-item.delayed .milestone-marker{border-color:#dc7777;color:#dc7777}.milestone-list-item.paused .milestone-marker{border-color:var(--welcome-gold);color:var(--welcome-gold)}.milestone-subline{font-size:.68rem;color:#8794a2;margin-top:3px}.category-progress-row{margin-bottom:14px}.category-progress{height:7px;background:#edf1f4;border-radius:10px}.category-weight{font-size:.65rem;color:#8794a2;margin-top:4px}.live-update-item{padding:0 0 12px;margin-bottom:12px;border-bottom:1px solid #edf1f4}.live-update-item:last-child{border-bottom:0;margin-bottom:0}.live-update-date{font-size:.65rem;color:#159b84;font-weight:800;letter-spacing:.04em;margin-bottom:4px}.empty-inline{font-size:.76rem;color:#91a0ae;background:#f8fafb;border:1px dashed #e1e7ec;padding:12px;border-radius:8px}.project-card-actions{background:#fbfcfd;border-top:1px solid var(--welcome-line)}
    @media(max-width:991.98px){.border-lg-end{border-right:0;border-bottom:1px solid var(--welcome-line)}.welcome-filter{width:100%}}
    @media(max-width:575.98px){.welcome-hero{padding:22px 20px}.project-progress-summary{text-align:left!important}.project-progress-summary .progress{max-width:240px}.project-meta{gap:8px 14px}.progress-chart-area{height:240px}}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const progressCanvas = document.getElementById('projectProgressChart');
    if (progressCanvas && typeof Chart !== 'undefined') {
        const projects = <?php echo json_encode($projectProgress, 15, 512) ?>;
        new Chart(progressCanvas, {
            type: 'bar',
            data: {
                labels: projects.map(project => project.code + ' · ' + project.name),
                datasets: [{label: 'Completion', data: projects.map(project => project.progress), backgroundColor: '#1db79b', borderRadius: 6, maxBarThickness: 28}]
            },
            options: {
                indexAxis: 'y', responsive: true, maintainAspectRatio: false,
                scales: {
                    x: {min: 0, max: 100, ticks: {callback: value => value + '%'}, grid: {color: '#edf1f4'}},
                    y: {grid: {display: false}, ticks: {autoSkip: false}}
                },
                plugins: {legend: {display: false}, tooltip: {callbacks: {label: context => context.parsed.x.toFixed(1) + '% complete'}}}
            }
        });
    }

    const statusCanvas = document.getElementById('projectStatusChart');
    if (statusCanvas && typeof Chart !== 'undefined') {
        const status = <?php echo json_encode($statusChart, 15, 512) ?>;
        new Chart(statusCanvas, {
            type: 'doughnut',
            data: {labels: status.labels, datasets: [{data: status.values, backgroundColor: ['#1db79b', '#2868a6', '#d4af37'], borderWidth: 0, hoverOffset: 5}]},
            options: {responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: {legend: {display: false}}}
        });
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Herd\bni-project-track\resources\views/dashboard.blade.php ENDPATH**/ ?>