<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Bangladesh National Insurance PLC project progress, development milestones and published project updates.">
    <meta name="robots" content="noindex, nofollow">
    <title>BNI PLC | Project Progress & Development</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --navy: #0D2B4D;
            --teal: #1DB79B;
            --gold: #D4AF37;
            --ink: #18324B;
            --muted: #718096;
            --line: #E7EDF2;
            --bg: #F4F7FA
        }

        * {
            box-sizing: border-box
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font-family: Arial, Helvetica, sans-serif
        }

        .topbar {
            background: var(--navy);
            color: #fff;
            padding: 18px max(22px, calc((100% - 1230px)/2));
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px
        }

        .brand-mark {
            width: 48px;
            height: 48px;
            border: 2px solid var(--gold);
            border-radius: 9px;
            display: grid;
            place-items: center;
            font-weight: 800;
            letter-spacing: 1px
        }

        .brand strong {
            display: block;
            font-size: 17px
        }

        .brand small {
            display: block;
            color: #c5d4e1;
            margin-top: 4px;
            font-size: 10px;
            letter-spacing: 1.4px
        }

        .top-label {
            font-size: 11px;
            color: #d4e1eb;
            letter-spacing: 1.4px;
            text-transform: uppercase
        }

        main {
            max-width: 1230px;
            margin: 30px auto 55px;
            padding: 0 22px
        }

        .intro,
        .panel,
        .project-card,
        .stat {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 14px;
            box-shadow: 0 5px 18px rgba(13, 43, 77, .035)
        }

        .intro {
            padding: 27px 30px;
            margin-bottom: 22px
        }

        .eyebrow {
            color: #159b84;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            margin-bottom: 9px
        }

        .intro h1 {
            font-size: 26px;
            color: var(--navy);
            font-weight: 800;
            margin: 0 0 8px
        }

        .intro p {
            color: var(--muted);
            font-size: 14px;
            margin: 0;
            line-height: 1.6
        }

        .section {
            margin-top: 30px
        }

        .section-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 15px
        }

        .section-heading h2 {
            font-size: 21px;
            color: var(--navy);
            font-weight: 750;
            margin: 0 0 5px
        }

        .section-heading p {
            font-size: 12px;
            color: var(--muted);
            margin: 0
        }

        .stat {
            padding: 17px;
            height: 100%
        }

        .stat-label {
            font-size: 12px;
            color: var(--muted)
        }

        .stat-value {
            font-size: 29px;
            font-weight: 800;
            color: var(--navy);
            margin-top: 4px
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            font-size: 17px
        }

        .tone-navy {
            background: #edf2f8;
            color: var(--navy)
        }

        .tone-teal {
            background: #e8f8f4;
            color: #159b84
        }

        .tone-gold {
            background: #fbf5e4;
            color: #a9871f
        }

        .tone-slate {
            background: #edf1f5;
            color: #64748b
        }

        .panel {
            padding: 22px
        }

        .graph-grid {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 16px
        }

        .chart-area {
            height: 250px
        }

        .chart-area.small {
            height: 220px;
            max-width: 270px;
            margin: auto
        }

        .average-pill {
            background: #edf8f5;
            color: #167f70;
            border: 1px solid #d5f0e9;
            border-radius: 30px;
            padding: 6px 11px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap
        }

        .project-card {
            overflow: hidden
        }

        .project-head {
            padding: 20px 22px;
            background: #fff;
            border-bottom: 1px solid var(--line);
            display: flex;
            justify-content: space-between;
            gap: 18px
        }

        .project-code {
            display: inline-block;
            background: #f0f4f7;
            color: #60758a;
            border-radius: 5px;
            padding: 4px 8px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .7px
        }

        .project-head h3 {
            font-size: 18px;
            color: var(--navy);
            font-weight: 800;
            margin: 9px 0 6px
        }

        .meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 15px;
            color: var(--muted);
            font-size: 11px
        }

        .project-progress {
            min-width: 165px;
            text-align: right
        }

        .progress-number {
            font-size: 29px;
            color: var(--navy);
            font-weight: 800
        }

        .progress-track {
            height: 8px;
            background: #e9eff3;
            border-radius: 20px;
            overflow: hidden
        }

        .progress-track>span {
            display: block;
            height: 100%;
            background: var(--teal);
            border-radius: 20px
        }

        .project-body {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr
        }

        .project-column {
            padding: 19px 21px;
            border-right: 1px solid var(--line)
        }

        .project-column:last-child {
            border-right: 0
        }

        .column-title {
            font-size: 12px;
            color: var(--navy);
            font-weight: 800;
            margin-bottom: 14px
        }

        .milestone-list {
            position: relative;
            padding-left: 3px
        }

        .milestone-list:before {
            content: "";
            position: absolute;
            left: 8px;
            top: 9px;
            bottom: 9px;
            width: 2px;
            background: #e5ebf0
        }

        .milestone {
            position: relative;
            display: flex;
            gap: 10px;
            padding-bottom: 13px
        }

        .milestone:last-child {
            padding-bottom: 0
        }

        .milestone-dot {
            z-index: 1;
            flex: none;
            width: 14px;
            height: 14px;
            border: 2px solid #cbd5df;
            border-radius: 50%;
            background: white;
            margin-top: 2px
        }

        .milestone.completed .milestone-dot {
            background: var(--teal);
            border-color: var(--teal)
        }

        .milestone.in_progress .milestone-dot {
            border: 3px solid var(--teal)
        }

        .milestone.delayed .milestone-dot {
            border-color: #dc7777
        }

        .milestone-title {
            font-size: 11px;
            font-weight: 700;
            color: var(--ink)
        }

        .milestone-sub {
            font-size: 10px;
            color: #8794a2;
            margin-top: 3px
        }

        .category-row {
            margin-bottom: 13px
        }

        .category-top {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            font-size: 11px;
            color: #607386;
            margin-bottom: 5px
        }

        .category-top strong {
            color: var(--navy)
        }

        .category-track {
            height: 7px;
            background: #edf1f4;
            border-radius: 10px;
            overflow: hidden
        }

        .category-track span {
            display: block;
            height: 100%;
            background: var(--teal);
            border-radius: 10px
        }

        .update-item {
            padding: 0 0 12px;
            margin-bottom: 12px;
            border-bottom: 1px solid #edf1f4
        }

        .update-item:last-child {
            border: 0;
            margin: 0;
            padding: 0
        }

        .update-date {
            font-size: 10px;
            color: #159b84;
            font-weight: 800;
            margin-bottom: 4px
        }

        .update-title {
            font-size: 11px;
            font-weight: 800;
            color: var(--navy);
            margin-bottom: 4px
        }

        .update-body {
            font-size: 11px;
            color: #627487;
            line-height: 1.5;
            margin: 0
        }

        .project-actions {
            background: #fbfcfd;
            border-top: 1px solid var(--line);
            padding: 12px 20px;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            flex-wrap: wrap
        }

        .btn-navy {
            background: var(--navy);
            border-color: var(--navy);
            color: #fff
        }

        .btn-navy:hover {
            background: #17466d;
            color: #fff
        }

        .btn-teal {
            background: var(--teal);
            border-color: var(--teal);
            color: #fff
        }

        .btn-teal:hover {
            background: #159b84;
            color: #fff
        }

        .empty {
            padding: 32px 15px;
            text-align: center;
            color: #91a0ae;
            background: #fff;
            border: 1px dashed var(--line);
            border-radius: 12px;
            font-size: 13px
        }

        .filters {
            display: flex;
            gap: 8px;
            flex-wrap: wrap
        }

        .filters .form-control {
            min-width: 230px
        }

        .secure-note {
            font-size: 11px;
            color: #8a6d1d;
            background: #fff9e8;
            border: 1px solid #f0e3b9;
            border-radius: 8px;
            padding: 9px 12px
        }

        footer {
            text-align: center;
            color: #91a0ae;
            font-size: 11px;
            padding: 22px
        }

        @media(max-width:900px) {
            .project-body {
                grid-template-columns: 1fr 1fr
            }

            .project-column:nth-child(2) {
                border-right: 0
            }

            .project-column:last-child {
                grid-column: 1/-1;
                border-top: 1px solid var(--line)
            }

            .graph-grid {
                grid-template-columns: 1fr
            }
        }

        @media(max-width:620px) {
            .topbar {
                padding: 15px 18px
            }

            .top-label {
                display: none
            }

            main {
                padding: 0 14px;
                margin-top: 18px
            }

            .intro {
                padding: 21px
            }

            .intro h1 {
                font-size: 21px
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column
            }

            .project-head {
                flex-direction: column;
                padding: 17px
            }

            .project-progress {
                text-align: left;
                min-width: 0
            }

            .project-progress .progress-track {
                max-width: 260px
            }

            .project-body {
                grid-template-columns: 1fr
            }

            .project-column,
            .project-column:nth-child(2) {
                border-right: 0;
                border-bottom: 1px solid var(--line)
            }

            .project-column:last-child {
                grid-column: auto;
                border-top: 0;
                border-bottom: 0
            }

            .panel {
                padding: 17px
            }

            .chart-area {
                height: 230px
            }

            .filters {
                width: 100%
            }

            .filters .form-control {
                min-width: 0;
                flex: 1
            }

            .filters select {
                flex: 1
            }
        }
    </style>
</head>

<body>
    <header class="topbar">
        <div class="brand">
            <div class="brand-mark">BNI</div>
            <div><strong>BNI PLC</strong><small>BUILDING &amp; REAL ESTATE DEVELOPMENT</small></div>
        </div>
        <div class="d-flex align-items-center gap-3"><span class="top-label">Project Progress Update</span><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?><a
                href="<?php echo e(route('dashboard')); ?>" class="btn btn-sm btn-outline-light">Admin Dashboard</a><?php else: ?><a
                href="<?php echo e(route('login')); ?>" class="btn btn-sm btn-outline-light">Admin Login</a><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </header>
    <main>
        <section class="intro">
            <div class="eyebrow">Bangladesh National Insurance PLC</div>
            <h1>Project Progress &amp; Development Overview</h1>
            <p>A consolidated view of development milestones, project progress and the latest published updates.</p>
        </section>

        <div class="row g-3">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [['Total Projects', $statistics['total'], 'bi-buildings', 'tone-navy'], ['Active Projects', $statistics['active'], 'bi-activity', 'tone-teal'], ['Completed Projects', $statistics['completed'], 'bi-check2-circle', 'tone-gold'], ['On-hold Projects', $statistics['on_hold'], 'bi-pause-circle', 'tone-slate']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $metric): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-6 col-xl-3">
                    <div class="stat">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="stat-label"><?php echo e($metric[0]); ?></div>
                                <div class="stat-value"><?php echo e(number_format($metric[1])); ?></div>
                            </div><span class="stat-icon <?php echo e($metric[3]); ?>"><i
                                    class="bi <?php echo e($metric[2]); ?>"></i></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <section class="section">
            <div class="section-heading">
                <div>
                    <h2>Graphical Project Progress</h2>
                    <p>Weighted project completion and current project status.</p>
                </div><span class="average-pill">Average progress: <?php echo e(number_format($averageProgress, 1)); ?>%</span>
            </div>
            <div class="graph-grid">
                <div class="panel">
                    <div class="column-title">Project-wise completion</div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($projectProgress->isNotEmpty()): ?>
                        <div class="chart-area"><canvas id="progressChart" aria-label="Project progress chart"></canvas>
                    </div><?php else: ?><div class="empty">Project progress will appear here when projects are added.</div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="panel">
                    <div class="column-title">Project status distribution</div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($statistics['total'] > 0): ?>
                        <div class="chart-area small"><canvas id="statusChart"
                            aria-label="Project status chart"></canvas></div><?php else: ?><div class="empty">No project
                            status data available.</div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div class="d-flex justify-content-center flex-wrap gap-3 small mt-2 text-secondary">
                        <span>● Active</span><span>● Completed</span><span>● On Hold</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="section-heading">
                <div>
                    <h2>Development Milestones &amp; Project Overview</h2>
                    <p>Milestones, category-wise progress and latest live updates for each project.</p>
                </div>
                <form method="GET" action="<?php echo e(route('home')); ?>" class="filters"><input
                        class="form-control form-control-sm" type="search" name="search"
                        value="<?php echo e(request('search')); ?>" placeholder="Search project, code or location"
                        aria-label="Search projects"><select class="form-select form-select-sm" name="status"
                        aria-label="Filter by status">
                        <option value="">All statuses</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['active' => 'Active', 'completed' => 'Completed', 'on_hold' => 'On Hold']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($key); ?>" <?php if(request('status') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                    <button class="btn btn-navy btn-sm" type="submit"><i class="bi bi-funnel me-1"></i>Filter</button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request()->filled('search') || request()->filled('status')): ?>
                        <a href="<?php echo e(route('home')); ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </form>
            </div>
            <div class="d-grid gap-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <article class="project-card">
                        <div class="project-head">
                            <div class="flex-grow-1"><span class="project-code"><?php echo e($project->project_code); ?></span>
                                <h3><?php echo e($project->name); ?></h3>
                                <div class="meta"><span><i
                                            class="bi bi-geo-alt me-1"></i><?php echo e($project->location ?: 'Location not specified'); ?></span><span><i
                                            class="bi bi-person me-1"></i><?php echo e($project->director_name ?: 'Project Director'); ?></span><span><i
                                            class="bi bi-calendar3 me-1"></i>Target:
                                        <?php echo e($project->expected_completion_date?->format('d M Y') ?? 'Not specified'); ?></span><span><i
                                            class="bi bi-circle-fill me-1"></i><?php echo e($project->status_label); ?></span>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($project->description): ?>
                                    <p class="small text-secondary mt-2 mb-0">
                                        <?php echo e(\Illuminate\Support\Str::limit(strip_tags($project->description), 220)); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="project-progress">
                                <div class="progress-number"><?php echo e(number_format($project->progress, 1)); ?>%</div>
                                <div class="progress-track"><span
                                        style="width:<?php echo e(min(100, max(0, $project->progress))); ?>%"></span></div>
                                <div class="small text-secondary mt-1">Overall weighted progress</div>
                            </div>
                        </div>
                        <div class="project-body">
                            <div class="project-column">
                                <div class="column-title">Development Milestones</div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_2 = true; $__currentLoopData = $project->milestones->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $milestone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                    <div class="milestone <?php echo e($milestone->status); ?>"><span class="milestone-dot"></span>
                                        <div>
                                            <div class="milestone-title"><?php echo e($milestone->title); ?></div>
                                            <div class="milestone-sub"><?php echo e($milestone->status_label); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($milestone->target_date): ?>
                                                    · <?php echo e($milestone->target_date->format('d M Y')); ?>

                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        </div>
                                </div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?><div class="empty">No milestones have been published.</div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="project-column">
                                <div class="column-title">Progress by Workstream</div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_2 = true; $__currentLoopData = $project->categories->take(7); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                    <div class="category-row">
                                        <div class="category-top">
                                            <span><?php echo e($category->name); ?></span><strong><?php echo e(number_format($category->progress, 1)); ?>%</strong>
                                        </div>
                                        <div class="category-track"><span
                                                style="width:<?php echo e(min(100, max(0, $category->progress))); ?>%"></span></div>
                                </div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?><div class="empty">Progress categories are not configured.</div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="project-column">
                                <div class="column-title">Latest Live Updates</div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_2 = true; $__currentLoopData = $project->updates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $update): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                    <div class="update-item">
                                        <div class="update-date"><?php echo e($update->published_at?->format('d M Y')); ?></div>
                                        <div class="update-title"><?php echo e($update->title); ?></div>
                                        <p class="update-body">
                                            <?php echo e(\Illuminate\Support\Str::limit(strip_tags($update->body), 130)); ?></p>
                                </div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?><div class="empty">No published updates yet.</div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                        <div class="project-actions">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($publicReportLinksEnabled): ?>
                                <a href="<?php echo e(route('reports.show', $project->slug)); ?>"
                                    class="btn btn-outline-secondary btn-sm"><i
                                        class="bi bi-file-earmark-text me-1"></i>Director Details</a><a
                                    href="<?php echo e(route('reports.archive', $project->slug)); ?>"
                                    class="btn btn-teal btn-sm"><i class="bi bi-archive me-1"></i>Director
                                Archive</a><?php else: ?><span class="secure-note me-auto">Secure report links are enabled.
                                    Authorized Director links are distributed privately by the administrator.</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="empty">No projects match your search or selected status.</div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </section>
    </main>
    <footer>© <?php echo e(date('Y')); ?> Bangladesh National Insurance PLC · Project Progress &amp; Development</footer>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const p = document.getElementById('progressChart');
            if (p && window.Chart) {
                const projects = <?php echo json_encode($projectProgress, 15, 512) ?>;
                new Chart(p, {
                    type: 'bar',
                    data: {
                        labels: projects.map(x => x.code + ' · ' + x.name),
                        datasets: [{
                            data: projects.map(x => x.progress),
                            backgroundColor: '#1DB79B',
                            borderRadius: 6,
                            maxBarThickness: 28
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: {
                                min: 0,
                                max: 100,
                                ticks: {
                                    callback: v => v + '%'
                                },
                                grid: {
                                    color: '#edf1f4'
                                }
                            },
                            y: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    autoSkip: false
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: c => c.parsed.x.toFixed(1) + '% complete'
                                }
                            }
                        }
                    }
                });
            }
            const s = document.getElementById('statusChart');
            if (s && window.Chart) {
                const status = <?php echo json_encode($statusChart, 15, 512) ?>;
                new Chart(s, {
                    type: 'doughnut',
                    data: {
                        labels: status.labels,
                        datasets: [{
                            data: status.values,
                            backgroundColor: ['#1DB79B', '#2868A6', '#D4AF37'],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '70%',
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            }
        });
    </script>
</body>

</html>
<?php /**PATH D:\Herd\bni-project-track\resources\views/welcome.blade.php ENDPATH**/ ?>