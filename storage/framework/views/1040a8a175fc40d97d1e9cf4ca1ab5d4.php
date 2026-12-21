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
     <?php $__env->slot('header', null, []); ?> Management Dashboard <?php $__env->endSlot(); ?>
    <style>
        .dash-card {
            border: 1px solid #e8edf3;
            border-radius: 14px;
            background: #fff;
            padding: 18px;
            height: 100%;
            box-shadow: 0 2px 8px rgba(20, 40, 70, .035)
        }

        .dash-label {
            font-size: .76rem;
            color: #6b7788;
            font-weight: 600
        }

        .dash-value {
            font-size: 1.8rem;
            font-weight: 750;
            letter-spacing: -.04em;
            color: #172b4d;
            line-height: 1.2
        }

        .dash-icon {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            background: #edf4ff;
            color: #245da8;
            font-size: 1.1rem
        }

        .dash-sub {
            font-size: .72rem;
            color: #7b8794;
            margin-top: 7px
        }

        .dash-heading {
            font-size: .96rem;
            font-weight: 700;
            color: #1d3557;
            margin: 0
        }

        .dash-muted {
            font-size: .75rem;
            color: #788596
        }

        .dash-table td,
        .dash-table th {
            padding: .7rem .55rem;
            vertical-align: middle;
            font-size: .79rem
        }

        .dash-table th {
            color: #718096;
            font-weight: 650;
            white-space: nowrap
        }

        .dash-pill {
            font-size: .68rem;
            padding: .32rem .55rem;
            border-radius: 99px;
            background: #f1f4f8;
            color: #536273
        }

        .chart-wrap {
            height: 245px;
            position: relative
        }

        .progress {
            height: 7px;
            background: #edf1f5
        }

        .progress-bar {
            border-radius: 10px
        }

        .dash-section {
            margin-bottom: 1rem
        }
    </style>

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <div class="dash-muted">BNI PLC · PROJECTTRACK</div>
            <h1 class="h4 fw-bold mb-1">Good day, <?php echo e(auth()->user()->name); ?></h1>
            <div class="dash-muted">Project delivery, milestone performance and management attention.</div>
        </div>
        <div class="d-flex flex-wrap gap-2"><span class="dash-pill"><i
                    class="bi bi-calendar3 me-1"></i><?php echo e(now()->format(config('projecttrack.date_format', 'd M Y'))); ?></span>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('reports.view')): ?>
                <a href="<?php echo e(route('reports.index')); ?>" class="btn btn-sm btn-outline-primary"><i
                        class="bi bi-file-earmark-bar-graph me-1"></i>Reports</a>
                <?php endif; ?> <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('projects.create')): ?>
                <a href="<?php echo e(route('projects.create')); ?>" class="btn btn-sm btn-primary"><i
                        class="bi bi-plus-lg me-1"></i>New project</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('projects.view')): ?>
        <div class="row g-3 dash-section">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [['Total projects', $projectCounts['total'], 'bi-buildings', 'blue', 'All visible projects'], ['Active projects', $projectCounts['active'], 'bi-activity', 'green', 'Currently in progress'], ['Completed projects', $projectCounts['completed'], 'bi-check2-circle', 'purple', 'Successfully delivered'], ['On hold', $projectCounts['on_hold'], 'bi-pause-circle', 'orange', 'Temporarily paused'], ['Cancelled', $projectCounts['cancelled'], 'bi-x-circle', 'red', 'Cancelled projects']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $metric): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-6 col-md-4 col-xl">
                    <div class="dash-card">
                        <div class="d-flex justify-content-between align-items-center mb-3"><span
                                class="dash-label"><?php echo e($metric[0]); ?></span><span class="dash-icon"><i
                                    class="bi <?php echo e($metric[2]); ?>"></i></span></div>
                        <div class="dash-value"><?php echo e(number_format($metric[1])); ?></div>
                        <div class="dash-sub"><?php echo e($metric[4]); ?></div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="row g-3 dash-section">
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('projects.view')): ?>
            <div class="col-12 col-md-6 col-xl-3">
                <div class="dash-card">
                    <div class="dash-label mb-2">Overall project progress</div>
                    <div class="d-flex align-items-end gap-2">
                        <div class="dash-value"><?php echo e(number_format($overallProgress, 1)); ?>%</div><span
                            class="dash-muted mb-1">average progress</span>
                    </div>
                    <div class="progress mt-3">
                        <div class="progress-bar bg-primary" style="width:<?php echo e(min(100, max(0, $overallProgress))); ?>%"></div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('milestones.view')): ?>
            <div class="col-6 col-md-3 col-xl-2">
                <div class="dash-card">
                    <div class="dash-label mb-2">Milestones</div>
                    <div class="dash-value"><?php echo e(number_format($milestoneCounts['total'])); ?></div>
                    <div class="dash-sub"><?php echo e(number_format($milestoneCounts['completed'])); ?> completed</div>
                </div>
            </div>
            <div class="col-6 col-md-3 col-xl-2">
                <div class="dash-card">
                    <div class="dash-label mb-2">Overdue milestones</div>
                    <div class="dash-value text-danger"><?php echo e(number_format($milestoneCounts['overdue'])); ?></div>
                    <div class="dash-sub">Past approved deadline</div>
                </div>
            </div>
        <?php endif; ?>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('updates.view')): ?>
            <div class="col-6 col-md-3 col-xl-2">
                <div class="dash-card">
                    <div class="dash-label mb-2">Pending updates</div>
                    <div class="dash-value"><?php echo e(number_format($pendingUpdateCount)); ?></div>
                    <div class="dash-sub">Awaiting review or action</div>
                </div>
            </div>
        <?php endif; ?>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('director_feedback.view')): ?>
            <div class="col-6 col-md-3 col-xl-2">
                <div class="dash-card">
                    <div class="dash-label mb-2">Pending feedback</div>
                    <div class="dash-value"><?php echo e(number_format($pendingFeedbackCount)); ?></div>
                    <div class="dash-sub">Open feedback threads</div>
                </div>
            </div>
        <?php endif; ?>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['milestones.view', 'updates.view', 'director_feedback.view'])): ?>
            <div class="col-6 col-md-3 col-xl-2">
                <div class="dash-card">
                    <div class="dash-label mb-2">Attention required</div>
                    <div class="dash-value <?php echo e($attention ? 'text-danger' : 'text-success'); ?>">
                        <?php echo e(number_format($attention)); ?></div>
                    <div class="dash-sub">Overdue + pending actions</div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('projects.view')): ?>
        <div class="dash-card dash-section">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h2 class="dash-heading">Project register overview</h2>
                    <div class="dash-muted">Search and filter the projects you are authorized to view.</div>
                </div><a href="<?php echo e(route('projects.index')); ?>" class="small text-decoration-none">Full project register <i
                        class="bi bi-arrow-right"></i></a>
            </div>
            <form method="GET" action="<?php echo e(route('dashboard')); ?>" class="row g-2 mb-3">
                <div class="col-12 col-md-5"><input type="search" name="q" value="<?php echo e(request('q')); ?>"
                        class="form-control form-control-sm" placeholder="Search project name, code or reference"></div>
                <div class="col-6 col-md-3"><select name="status" class="form-select form-select-sm">
                        <option value="">All statuses</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = config('projecttrack.project_status_labels', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($status); ?>" <?php if(request('status') === $status): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                </div>
                <div class="col-6 col-md-3"><select name="department_id" class="form-select form-select-sm">
                        <option value="">All departments</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($department->id); ?>" <?php if((string) request('department_id') === (string) $department->id): echo 'selected'; endif; ?>><?php echo e($department->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                </div>
                <div class="col-12 col-md-1 d-grid"><button class="btn btn-sm btn-primary">Apply</button></div>
            </form>
            <div class="table-responsive">
                <table class="table dash-table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Project</th>
                            <th>Department</th>
                            <th>Manager</th>
                            <th>Status</th>
                            <th style="min-width:140px">Progress</th>
                            <th>Target date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><a class="fw-semibold text-decoration-none"
                                        href="<?php echo e(route('projects.show', $project)); ?>"><?php echo e($project->name); ?></a>
                                    <div class="dash-muted"><?php echo e($project->code); ?></div>
                                </td>
                                <td><?php echo e($project->department?->name ?? '—'); ?></td>
                                <td><?php echo e($project->manager?->name ?? '—'); ?></td>
                                <td><span
                                        class="dash-pill"><?php echo e(config('projecttrack.project_status_labels.' . $project->status, str($project->status)->replace('_', ' ')->title())); ?></span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span><?php echo e(number_format((float) $project->progress_percentage, 1)); ?>%</span></div>
                                    <div class="progress">
                                        <div class="progress-bar bg-primary"
                                            style="width:<?php echo e(min(100, max(0, (float) $project->progress_percentage))); ?>%">
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo e($project->target_completion_date?->format(config('projecttrack.date_format', 'd M Y')) ?? '—'); ?>

                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr>
                                <td colspan="6" class="text-center text-secondary py-4">No projects match the selected
                                    filters.</td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-3"><?php echo e($projects->links()); ?></div>
        </div>
    <?php endif; ?>

    <div class="row g-3 dash-section">
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('projects.view')): ?>
            <div class="col-12 col-xl-6">
                <div class="dash-card">
                    <div class="mb-3">
                        <h2 class="dash-heading">Project progress comparison</h2>
                        <div class="dash-muted">Highest progress among visible projects.</div>
                    </div>
                    <div class="chart-wrap"><canvas id="projectProgressChart"
                            aria-label="Project progress chart"></canvas></div>
                </div>
            </div>
        <?php endif; ?>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('milestones.view')): ?>
            <div class="col-12 col-xl-6">
                <div class="dash-card">
                    <div class="mb-3">
                        <h2 class="dash-heading">Milestone progress comparison</h2>
                        <div class="dash-muted">Progress across active milestones.</div>
                    </div>
                    <div class="chart-wrap"><canvas id="milestoneProgressChart"
                            aria-label="Milestone progress chart"></canvas></div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="row g-3 dash-section">
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('updates.view')): ?><div class="col-12 col-xl-6">
                <div class="dash-card">
                    <div class="d-flex justify-content-between mb-3">
                        <div>
                            <h2 class="dash-heading">Pending update submissions</h2>
                            <div class="dash-muted">Submitted updates requiring management action.</div>
                        </div><a href="<?php echo e(route('updates.index')); ?>" class="small text-decoration-none">View all</a>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $pendingUpdates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $update): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2 gap-2">
                            <div><a href="<?php echo e(route('projects.milestones.updates.show', [$update->project_id, $update->milestone_id, $update->id])); ?>"
                                    class="small fw-semibold text-decoration-none"><?php echo e($update->title); ?></a>
                                <div class="dash-muted"><?php echo e($update->project?->code); ?> · <?php echo e($update->milestone?->name); ?>

                                </div>
                            </div><span
                                class="dash-pill"><?php echo e(config('projecttrack.update_statuses.' . $update->status . '.label', ucfirst($update->status))); ?></span>
                    </div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="dash-muted py-3">No pending updates.</div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
        </div><?php endif; ?>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('milestones.view')): ?><div class="col-12 col-xl-6">
                <div class="dash-card">
                    <div class="d-flex justify-content-between mb-3">
                        <div>
                            <h2 class="dash-heading">Upcoming deadlines</h2>
                            <div class="dash-muted">Milestones due within the next 30 days.</div>
                        </div><a href="<?php echo e(route('milestones.index')); ?>" class="small text-decoration-none">Milestones</a>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $upcomingDeadlines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $milestone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2 gap-2">
                            <div><a href="<?php echo e(route('projects.milestones.show', [$milestone->project_id, $milestone->id])); ?>"
                                    class="small fw-semibold text-decoration-none"><?php echo e($milestone->name); ?></a>
                                <div class="dash-muted"><?php echo e($milestone->project?->code); ?> ·
                                    <?php echo e($milestone->responsible?->name ?? 'Unassigned'); ?></div>
                            </div><span
                                class="dash-pill"><?php echo e($milestone->current_approved_deadline?->format(config('projecttrack.date_format', 'd M Y'))); ?></span>
                    </div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="dash-muted py-3">No upcoming deadlines in the next 30 days.</div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
        </div><?php endif; ?>
    </div>

    <div class="row g-3 dash-section">
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('milestones.view')): ?><div class="col-12 col-xl-6">
                <div class="dash-card">
                    <h2 class="dash-heading mb-3">Recently completed milestones</h2>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentlyCompleted; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $milestone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <div>
                                <div class="small fw-semibold"><?php echo e($milestone->name); ?></div>
                                <div class="dash-muted"><?php echo e($milestone->project?->code); ?></div>
                            </div><span
                                class="dash-muted"><?php echo e($milestone->actual_completion_date?->format(config('projecttrack.date_format', 'd M Y')) ?? 'Completed'); ?></span>
                    </div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="dash-muted py-3">No completed milestones recorded yet.</div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
        </div><?php endif; ?>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('director_feedback.view')): ?><div class="col-12 col-xl-6">
                <div class="dash-card">
                    <div class="d-flex justify-content-between mb-3">
                        <h2 class="dash-heading">Pending director feedback</h2><a
                            href="<?php echo e(route('director-feedback.index')); ?>" class="small text-decoration-none">Open
                            register</a>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $pendingFeedback; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feedback): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="border-bottom py-2"><a href="<?php echo e(route('director-feedback.show', $feedback)); ?>"
                                class="small fw-semibold text-decoration-none"><?php echo e($feedback->subject ?: 'Project feedback'); ?></a>
                            <div class="dash-muted"><?php echo e($feedback->project?->code); ?> · <?php echo e($feedback->user?->name); ?> ·
                                <?php echo e(str($feedback->status)->replace('_', ' ')->title()); ?></div>
                    </div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="dash-muted py-3">No pending feedback threads.</div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
        </div><?php endif; ?>
    </div>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('projects.view')): ?><div class="dash-card">
            <h2 class="dash-heading mb-3">Recent project activities</h2>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="d-flex gap-3 border-bottom py-2">
                    <div class="dash-icon flex-shrink-0"><i class="bi bi-clock-history"></i></div>
                    <div class="flex-grow-1">
                        <div class="small fw-semibold">
                            <?php echo e($activity->description ?: str($activity->action)->replace('_', ' ')->title()); ?></div>
                        <div class="dash-muted"><?php echo e($activity->project?->code); ?> ·
                            <?php echo e($activity->user?->name ?? 'System'); ?> · <?php echo e($activity->created_at?->diffForHumans()); ?></div>
                    </div>
            </div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="dash-muted py-3">No recent project activities available.</div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div><?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const projectLabels = <?php echo json_encode($projectChart->pluck('name')->values(), 15, 512) ?>;
            const projectValues = <?php echo json_encode($projectChart->pluck('progress_percentage')->map(fn($v) => (float) $v)->values(), 15, 512) ?>;
            const milestoneLabels = <?php echo json_encode($milestoneChart->map(fn($m) => $m->name . ' · ' . ($m->project?->code ?? ''))->values(), 15, 512) ?>;
            const milestoneValues = <?php echo json_encode($milestoneChart->pluck('progress_percentage')->map(fn($v) => (float) $v)->values(), 15, 512) ?>;
            const makeChart = (id, labels, values) => {
                const el = document.getElementById(id);
                if (!el || typeof Chart === 'undefined') return;
                new Chart(el, {
                    type: 'bar',
                    data: {
                        labels,
                        datasets: [{
                            label: 'Progress (%)',
                            data: values,
                            borderRadius: 6,
                            backgroundColor: '#3978c6'
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                max: 100,
                                ticks: {
                                    callback: v => v + '%'
                                }
                            },
                            y: {
                                ticks: {
                                    autoSkip: false
                                }
                            }
                        }
                    }
                });
            };
            makeChart('projectProgressChart', projectLabels, projectValues);
            makeChart('milestoneProgressChart', milestoneLabels, milestoneValues);
        });
    </script>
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
<?php /**PATH D:\Herd\bni-project-track\resources\views\dashboard.blade.php ENDPATH**/ ?>