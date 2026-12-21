<?php $__env->startSection('title', 'BNI ProjectTrack | Building with Confidence'); ?>
<?php $__env->startSection('content'); ?>
    <?php
        $heroProject = $projects->first(fn($p) => filled($p->cover_image_path)) ?? $projects->first();
    ?>
    <style>
        .hero-section {
            position: relative;
            overflow: hidden;
            padding: 76px 0 86px;
            background: #eae7df
        }

        .hero-section:before {
            content: "";
            position: absolute;
            inset: 0 0 0 54%;
            background: linear-gradient(135deg, #d9ded7, #c7d2cc);
            clip-path: polygon(12% 0, 100% 0, 100% 100%, 0 100%)
        }

        .hero-grid {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: .88fr 1.12fr;
            align-items: center;
            gap: 65px
        }

        .hero-kicker {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--teal);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase
        }

        .hero-kicker:before {
            content: "";
            width: 29px;
            height: 1px;
            background: var(--copper)
        }

        .hero-title {
            max-width: 570px;
            margin: 21px 0 18px;
            color: var(--forest);
            font: 800 clamp(43px, 5.5vw, 72px)/1.04 var(--head);
            letter-spacing: -4px
        }

        .hero-title em {
            color: var(--teal);
            font-style: normal
        }

        .hero-copy {
            max-width: 470px;
            margin-bottom: 28px;
            color: #687777;
            font-size: 13px;
            line-height: 2
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 23px;
            flex-wrap: wrap
        }

        .btn-bni {
            display: inline-flex;
            align-items: center;
            gap: 25px;
            padding: 16px 19px;
            background: var(--forest);
            color: white;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: .22s
        }

        .btn-bni:hover {
            background: var(--teal);
            color: white;
            transform: translateY(-2px)
        }

        .hero-secondary {
            color: var(--forest);
            font-size: 10px;
            font-weight: 800
        }

        .hero-visual {
            height: 480px;
            position: relative;
            background: #c7d0cc;
            box-shadow: 20px 20px 0 rgba(20, 44, 53, .07)
        }

        .hero-visual img {
            width: 100%;
            height: 100%;
            object-fit: cover
        }

        .hero-visual:after {
            content: "";
            position: absolute;
            inset: 38% 0 0;
            background: linear-gradient(transparent, rgba(9, 27, 32, .7))
        }

        .hero-image-label {
            position: absolute;
            z-index: 2;
            left: 28px;
            right: 28px;
            bottom: 25px;
            color: white
        }

        .hero-image-label small {
            display: block;
            font-size: 8px;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            opacity: .8
        }

        .hero-image-label strong {
            display: block;
            max-width: 80%;
            margin-top: 6px;
            font: 700 18px/1.4 var(--head)
        }

        .hero-index {
            position: absolute;
            right: -18px;
            top: 26px;
            z-index: 3;
            padding: 14px 17px;
            background: var(--copper);
            color: white;
            font: 800 9px var(--head);
            letter-spacing: 1.2px
        }

        .hero-no-image {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: #75837e
        }

        .hero-no-image i {
            font-size: 65px
        }

        .stats-band {
            background: white;
            border-bottom: 1px solid var(--line)
        }

        .stat-item {
            padding: 29px 30px;
            border-right: 1px solid var(--line)
        }

        .stat-item:first-child {
            padding-left: 0
        }

        .stat-item:last-child {
            border: 0
        }

        .stat-value {
            display: block;
            color: var(--forest);
            font: 800 34px/1.1 var(--head);
            letter-spacing: -1.5px
        }

        .stat-label {
            display: block;
            margin-top: 8px;
            color: #8a9692;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.1px;
            text-transform: uppercase
        }

        .stat-note {
            display: block;
            margin-top: 5px;
            color: #a0aaa6;
            font-size: 9px
        }

        .overview-card {
            height: 100%;
            padding: 26px;
            background: white;
            border: 1px solid var(--line)
        }

        .overview-card h3 {
            margin: 0 0 6px;
            color: var(--forest);
            font: 800 15px var(--head)
        }

        .overview-card .sub {
            color: var(--muted);
            font-size: 10px
        }

        .chart-wrap {
            height: 300px;
            position: relative;
            margin-top: 18px
        }

        .project-card {
            height: 100%;
            display: block;
            overflow: hidden;
            background: white;
            border: 1px solid var(--line);
            transition: transform .25s, box-shadow .25s
        }

        .project-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 45px rgba(20, 44, 53, .11)
        }

        .project-image {
            height: 225px;
            position: relative;
            overflow: hidden;
            background: #dce2dd
        }

        .project-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .5s
        }

        .project-card:hover .project-image img {
            transform: scale(1.05)
        }

        .project-code {
            position: absolute;
            z-index: 1;
            left: 16px;
            top: 16px;
            padding: 7px 10px;
            background: rgba(20, 44, 53, .9);
            color: white;
            font-size: 8px;
            font-weight: 800;
            letter-spacing: 1px
        }

        .project-content {
            padding: 22px
        }

        .project-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            color: #87928f;
            font-size: 8px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase
        }

        .status-pill {
            display: inline-flex;
            padding: 6px 8px;
            background: #edf3ef;
            color: var(--teal);
            font-size: 8px;
            font-weight: 800;
            text-transform: uppercase
        }

        .project-name {
            min-height: 49px;
            margin: 14px 0 16px;
            color: var(--forest);
            font: 800 16px/1.5 var(--head)
        }

        .progress-track {
            height: 5px;
            overflow: hidden;
            background: #edf0ec
        }

        .progress-track span {
            display: block;
            height: 100%;
            background: linear-gradient(90deg, var(--teal), #a6b9a9)
        }

        .progress-caption {
            display: flex;
            justify-content: space-between;
            margin-top: 9px;
            color: #929d98;
            font-size: 9px
        }

        .progress-caption strong {
            color: var(--forest)
        }

        .journal-card {
            height: 100%;
            display: flex;
            align-items: flex-start;
            gap: 18px;
            padding: 22px;
            background: white;
            border: 1px solid var(--line);
            transition: border-color .2s, transform .2s
        }

        .journal-card:hover {
            border-color: #b9c9bf;
            transform: translateY(-3px)
        }

        .journal-date {
            width: 53px;
            min-width: 53px;
            height: 59px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #eef1eb;
            color: var(--forest)
        }

        .journal-date strong {
            font: 800 20px/1 var(--head)
        }

        .journal-date span {
            margin-top: 5px;
            color: var(--teal);
            font-size: 8px;
            font-weight: 800;
            text-transform: uppercase
        }

        .journal-title {
            margin: 1px 0 7px;
            color: var(--forest);
            font: 800 13px/1.55 var(--head)
        }

        .journal-meta {
            color: var(--muted);
            font-size: 9px;
            line-height: 1.8
        }

        .journal-arrow {
            margin-left: auto;
            color: #8b9992
        }

        .about-panel {
            position: relative;
            overflow: hidden;
            padding: 60px 30px;
            background: var(--forest);
            color: white;
            text-align: center
        }

        .about-panel:after {
            content: "BNI";
            position: absolute;
            right: 20px;
            bottom: -75px;
            color: rgba(255, 255, 255, .04);
            font: 800 220px var(--head);
            pointer-events: none
        }

        .about-panel .eyebrow {
            justify-content: center;
            color: #d8bd96
        }

        .about-panel h2 {
            position: relative;
            z-index: 1;
            max-width: 680px;
            margin: 18px auto;
            color: white;
            font: 800 clamp(28px, 3vw, 40px)/1.25 var(--head);
            letter-spacing: -1.3px
        }

        .about-panel p {
            position: relative;
            z-index: 1;
            max-width: 730px;
            margin: auto;
            color: #c0ceca;
            font-size: 12px;
            line-height: 2
        }

        .about-rule {
            width: 45px;
            height: 2px;
            margin: 25px auto 0;
            background: var(--copper)
        }

        @media(max-width:991.98px) {
            .hero-grid {
                grid-template-columns: 1fr 1fr;
                gap: 32px
            }

            .hero-visual {
                height: 390px
            }

            .hero-title {
                font-size: 49px;
                letter-spacing: -2.5px
            }

            .stat-item {
                padding: 23px 17px
            }
        }

        @media(max-width:767.98px) {
            .hero-section {
                padding: 54px 0 58px
            }

            .hero-section:before {
                inset: 0;
                opacity: .5;
                clip-path: none
            }

            .hero-grid {
                grid-template-columns: 1fr;
                gap: 34px
            }

            .hero-title {
                font-size: 46px;
                letter-spacing: -2.5px
            }

            .hero-visual {
                height: 315px;
                margin-right: 12px
            }

            .hero-index {
                right: -12px
            }

            .stat-item {
                padding: 20px 12px;
                border-right: 0;
                border-bottom: 1px solid var(--line)
            }

            .stat-value {
                font-size: 28px
            }

            .stat-label {
                font-size: 8px;
                letter-spacing: .6px
            }

            .overview-card {
                padding: 19px
            }

            .chart-wrap {
                height: 275px
            }

            .project-image {
                height: 205px
            }

            .about-panel {
                padding: 44px 22px
            }
        }
    </style>

    <section class="hero-section">
        <div class="site-container hero-grid">
            <div>
                <div class="hero-kicker">Bangladesh National Insurance PLC</div>
                <h1 class="hero-title">Built on vision.<br><em>Measured by progress.</em></h1>
                <p class="hero-copy">A considered view of the work moving us forward. Explore our projects, follow key
                    milestones and see verified progress as plans become meaningful results.</p>
                <div class="hero-actions"><a class="btn-bni" href="#projects">Explore projects <i
                            class="bi bi-arrow-up-right"></i></a><a class="hero-secondary" href="#updates">Follow the journal
                        <i class="bi bi-arrow-right ms-1"></i></a></div>
            </div>
            <div class="hero-visual">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($heroProject?->cover_image_path): ?>
                    <img src="<?php echo e(route('public.projects.cover', $heroProject->slug)); ?>" alt="<?php echo e($heroProject->name); ?>">
                    <div class="hero-image-label"><small>Featured project · BNI
                            ProjectTrack</small><strong><?php echo e($heroProject->name); ?></strong></div>
                <?php else: ?><div class="hero-no-image"><i class="bi bi-buildings"></i><span class="mt-3 fw-bold small">BNI ·
                            PROJECTTRACK</span></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="hero-index">PROJECTS / <?php echo e(date('Y')); ?></div>
            </div>
        </div>
    </section>

    <section class="stats-band">
        <div class="site-container">
            <div class="row g-0">
                <div class="col-6 col-lg-3 stat-item"><span
                        class="stat-value"><?php echo e(number_format($stats['total'])); ?></span><span class="stat-label">Published
                        projects</span><span class="stat-note">Across the organisation</span></div>
                <div class="col-6 col-lg-3 stat-item"><span
                        class="stat-value"><?php echo e(number_format($stats['ongoing'])); ?></span><span class="stat-label">Ongoing
                        projects</span><span class="stat-note">Currently in progress</span></div>
                <div class="col-6 col-lg-3 stat-item"><span
                        class="stat-value"><?php echo e(number_format($stats['completed'])); ?></span><span class="stat-label">Completed
                        projects</span><span class="stat-note">Successfully delivered</span></div>
                <div class="col-6 col-lg-3 stat-item"><span
                        class="stat-value"><?php echo e(number_format($stats['progress'])); ?>%</span><span class="stat-label">Average
                        progress</span><span class="stat-note">Across published projects</span></div>
            </div>
        </div>
    </section>

    <section class="section-space section-paper" id="overview">
        <div class="site-container">
            <div class="section-topline">
                <div>
                    <div class="eyebrow">The bigger picture</div>
                    <h2 class="section-heading">Progress, in perspective.</h2>
                    <p class="section-description">Compare project and milestone progress to understand how our published
                        initiatives are moving from commitment to completion.</p>
                </div><span class="section-link"><i class="bi bi-bar-chart-line"></i> Live progress overview</span>
            </div>
            <div class="row g-4">
                <div class="col-12 col-xl-6">
                    <div class="overview-card">
                        <h3>Project progress</h3>
                        <div class="sub">Highest progress across published projects.</div>
                        <div class="chart-wrap"><canvas id="projectProgressChart"
                                aria-label="Project progress comparison chart"></canvas></div>
                    </div>
                </div>
                <div class="col-12 col-xl-6">
                    <div class="overview-card">
                        <h3>Milestone progress</h3>
                        <div class="sub">Progress across active milestones.</div>
                        <div class="chart-wrap"><canvas id="milestoneProgressChart"
                                aria-label="Milestone progress comparison chart"></canvas></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space section-white" id="projects">
        <div class="site-container">
            <div class="section-topline">
                <div>
                    <div class="eyebrow">Selected work</div>
                    <h2 class="section-heading">Projects in focus.</h2>
                    <p class="section-description">Explore the initiatives shaping our organisation and follow their
                        progress from planning through delivery.</p>
                </div><span class="section-link">Discover what is underway <i class="bi bi-arrow-up-right"></i></span>
            </div>
            <div class="row g-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php ($progress = min(100, max(0, (float) $project->progress_percentage))); ?>
                    <div class="col-md-6 col-xl-4"><a class="project-card"
                            href="<?php echo e(route('public.projects.show', $project->slug)); ?>">
                            <div class="project-image">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($project->cover_image_path): ?>
                                    <img src="<?php echo e(route('public.projects.cover', $project->slug)); ?>"
                                    alt="<?php echo e($project->name); ?>" loading="lazy"><?php else: ?><div
                                        class="empty-state h-100 d-flex flex-column align-items-center justify-content-center border-0">
                                        <i class="bi bi-buildings fs-1 mb-2"></i><span>Project overview</span></div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <span class="project-code"><?php echo e($project->code); ?></span>
                            </div>
                            <div class="project-content">
                                <div class="project-meta"><span>Project overview</span><span
                                        class="status-pill"><?php echo e(str_replace('_', ' ', $project->status)); ?></span></div>
                                <h3 class="project-name"><?php echo e($project->name); ?></h3>
                                <div class="progress-track"><span style="width:<?php echo e($progress); ?>%"></span></div>
                                <div class="progress-caption"><span>Completion
                                        progress</span><strong><?php echo e(number_format($progress, 0)); ?>%</strong></div>
                            </div>
                        </a></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="col-12">
                        <div class="empty-state">Project information will appear here when it is published.</div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>

    <section class="section-space section-paper" id="updates">
        <div class="site-container">
            <div class="section-topline">
                <div>
                    <div class="eyebrow">From the field</div>
                    <h2 class="section-heading">The progress journal.</h2>
                    <p class="section-description">Recent verified reports and developments, bringing the work behind each
                        project into view.</p>
                </div><span class="section-link"><i class="bi bi-journal-check"></i> Latest project activity</span>
            </div>
            <div class="row g-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $updates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $update): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php ($reportDate = $update->report_date ?? $update->created_at); ?>
                    <div class="col-12 col-lg-6"><a class="journal-card"
                            href="<?php echo e(route('public.updates.show', $update)); ?>">
                            <div class="journal-date">
                                <strong><?php echo e($reportDate?->format('d')); ?></strong><span><?php echo e($reportDate?->format('M')); ?></span>
                            </div>
                            <div class="flex-grow-1">
                                <h3 class="journal-title"><?php echo e($update->title); ?></h3>
                                <div class="journal-meta">
                                    <?php echo e($update->project->name); ?><br><?php echo e($update->milestone?->name ?? 'Project update'); ?>

                                </div>
                            </div><i class="bi bi-arrow-up-right journal-arrow"></i>
                        </a></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="col-12">
                        <div class="empty-state">Verified progress updates will appear here.</div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>

    <section class="section-space section-white" id="about">
        <div class="site-container">
            <div class="about-panel">
                <div class="eyebrow">Our commitment</div>
                <h2>Confidence grows when progress is clear.</h2>
                <p>BNI ProjectTrack provides a transparent window into our published initiatives. By bringing project
                    information, milestones and verified updates together, we make progress easier to follow and outcomes
                    easier to understand.</p>
                <div class="about-rule"></div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const projectLabels = <?php echo json_encode($projectChart->pluck('name')->values(), 15, 512) ?>;
            const projectValues = <?php echo json_encode($projectChart->pluck('progress_percentage')->map(fn($v) => (float) $v)->values(), 15, 512) ?>;
            const milestoneLabels = <?php echo json_encode($milestoneChart->map(fn($m) => $m->name . ' · ' . ($m->project?->code ?? ''))->values(), 15, 512) ?>;
            const milestoneValues = <?php echo json_encode($milestoneChart->pluck('progress_percentage')->map(fn($v) => (float) $v)->values(), 15, 512) ?>;

            function makeProgressChart(id, labels, values) {
                const canvas = document.getElementById(id);
                if (!canvas || typeof Chart === 'undefined') return;
                if (!labels.length) {
                    canvas.parentElement.innerHTML =
                        '<div class="h-100 d-flex align-items-center justify-content-center text-secondary small">Progress data is not available yet.</div>';
                    return;
                }
                new Chart(canvas, {
                    type: 'bar',
                    data: {
                        labels,
                        datasets: [{
                            data: values,
                            backgroundColor: '#6f9385',
                            hoverBackgroundColor: '#bd8b5b',
                            borderRadius: 3,
                            borderSkipped: false,
                            maxBarThickness: 24,
                            barPercentage: .72,
                            categoryPercentage: .78
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: {
                            duration: 800
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: '#142c35',
                                padding: 11,
                                displayColors: false,
                                callbacks: {
                                    label: c => 'Progress: ' + c.parsed.x + '%'
                                }
                            }
                        },
                        scales: {
                            x: {
                                min: 0,
                                max: 100,
                                grid: {
                                    color: '#edf0ec',
                                    drawBorder: false
                                },
                                border: {
                                    display: false
                                },
                                ticks: {
                                    stepSize: 20,
                                    color: '#899590',
                                    font: {
                                        family: 'DM Sans',
                                        size: 10
                                    },
                                    callback: v => v + '%'
                                }
                            },
                            y: {
                                grid: {
                                    display: false
                                },
                                border: {
                                    display: false
                                },
                                ticks: {
                                    autoSkip: false,
                                    color: '#53645e',
                                    font: {
                                        family: 'DM Sans',
                                        size: 10,
                                        weight: '600'
                                    }
                                }
                            }
                        }
                    }
                });
            }
            makeProgressChart('projectProgressChart', projectLabels, projectValues);
            makeProgressChart('milestoneProgressChart', milestoneLabels, milestoneValues);
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('public-portal.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Herd\bni-project-track\resources\views/public-portal/home.blade.php ENDPATH**/ ?>