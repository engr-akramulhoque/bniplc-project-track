<?php $__env->startSection('title', $project->name . ' | BNI ProjectTrack'); ?>

<?php $__env->startPush('head'); ?>
    <style>
        /* =========================================
                                   PROJECT DETAILS PAGE
                                ========================================= */

        .project-detail-page {
            --detail-navy: #102b46;
            --detail-blue: #1769aa;
            --detail-orange: #ef6b3d;
            --detail-muted: #68798a;
            --detail-line: #e5ebf1;
            --detail-soft: #f5f8fb;
            --detail-radius: 20px;
        }

        .project-detail-page *,
        .project-detail-page *::before,
        .project-detail-page *::after {
            box-sizing: border-box;
        }

        .project-detail-page .wrap {
            width: min(1280px, calc(100% - 48px));
            margin-inline: auto;
        }

        .project-detail-page .section {
            padding-block: clamp(55px, 7vw, 90px);
        }

        .project-detail-page .section.soft {
            background: var(--detail-soft);
        }

        .project-detail-page .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--detail-blue);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .13em;
            line-height: 1.6;
            text-transform: uppercase;
        }

        .project-detail-page .eyebrow::before {
            width: 21px;
            height: 2px;
            flex: 0 0 21px;
            border-radius: 5px;
            background: var(--detail-orange);
            content: "";
        }

        /* Project hero */

        .project-detail-page .detail-hero {
            position: relative;
            overflow: hidden;
            padding: clamp(35px, 5vw, 65px) 0 clamp(55px, 7vw, 85px);
            background:
                radial-gradient(circle at 90% 10%, rgba(23, 105, 170, .09), transparent 30%),
                linear-gradient(135deg, #f8fbfe 0%, #ffffff 65%);
        }

        .project-detail-page .crumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-bottom: 35px;
            color: var(--detail-muted);
            font-size: 12px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .project-detail-page .crumb a {
            color: var(--detail-blue);
            font-weight: 700;
        }

        .project-detail-page .crumb a:hover {
            color: var(--detail-orange);
        }

        .project-detail-page .detail-hero-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(0, .95fr);
            align-items: center;
            gap: clamp(30px, 5vw, 70px);
        }

        .project-detail-page .detail-hero-grid>div {
            min-width: 0;
        }

        .project-detail-page .page-title {
            margin: 14px 0 0;
            color: var(--detail-navy);
            font-family: var(--font-heading, "Manrope", sans-serif);
            font-size: clamp(2rem, 4.2vw, 3.7rem);
            font-weight: 800;
            letter-spacing: -.055em;
            line-height: 1.13;
            overflow-wrap: anywhere;
        }

        .project-detail-page .detail-summary {
            max-width: 650px;
            margin: 20px 0 0;
            color: var(--detail-muted);
            font-size: clamp(14px, 1.2vw, 16px);
            line-height: 1.9;
            overflow-wrap: anywhere;
        }

        .project-detail-page .detail-facts {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-top: 32px;
        }

        .project-detail-page .detail-facts>div {
            min-width: 0;
            padding: 16px 14px;
            border: 1px solid var(--detail-line);
            border-radius: 14px;
            background: rgba(255, 255, 255, .85);
            color: var(--detail-muted);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .08em;
            line-height: 1.5;
            text-transform: uppercase;
        }

        .project-detail-page .detail-facts strong {
            display: block;
            margin-top: 8px;
            color: var(--detail-navy);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .project-detail-page .progress-large {
            margin-top: 30px;
            padding: 20px;
            border: 1px solid var(--detail-line);
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 8px 25px rgba(16, 43, 70, .04);
        }

        .project-detail-page .progress-copy {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            color: var(--detail-muted);
            font-size: 12px;
            line-height: 1.5;
        }

        .project-detail-page .progress-copy strong {
            color: var(--detail-blue);
            font-size: 16px;
            font-weight: 800;
            white-space: nowrap;
        }

        .project-detail-page .progress-line {
            height: 9px;
            overflow: hidden;
            margin-top: 13px;
            border-radius: 50px;
            background: #eaf0f5;
        }

        .project-detail-page .progress-line>span {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, var(--detail-blue), #42a1d7);
            transition: width .5s ease;
        }

        .project-detail-page .detail-image {
            min-width: 0;
            min-height: 350px;
            height: 100%;
            max-height: 500px;
            overflow: hidden;
            border: 7px solid #fff;
            border-radius: 25px;
            background: #eaf0f5;
            box-shadow: 0 22px 55px rgba(16, 43, 70, .13);
        }

        .project-detail-page .detail-image img {
            display: block;
            width: 100%;
            height: 100%;
            min-height: 350px;
            object-fit: cover;
        }

        .project-detail-page .empty-photo {
            display: grid;
            min-height: 350px;
            place-items: center;
            padding: 25px;
            background:
                linear-gradient(135deg, rgba(16, 43, 70, .92), rgba(23, 105, 170, .82)),
                var(--detail-navy);
            color: #fff;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .15em;
            text-align: center;
        }

        /* Workflow section */

        .project-detail-page .workflow-section {
            padding-block: clamp(55px, 7vw, 85px);
            background: #fff;
        }

        .project-detail-page .workflow-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 30px;
            margin-bottom: 25px;
        }

        .project-detail-page .workflow-heading>div:first-child {
            min-width: 0;
        }

        .project-detail-page .workflow-heading h2,
        .project-detail-page .section-head h2 {
            margin: 12px 0 0;
            color: var(--detail-navy);
            font-family: var(--font-heading, "Manrope", sans-serif);
            font-size: clamp(1.65rem, 3vw, 2.5rem);
            font-weight: 800;
            letter-spacing: -.045em;
            line-height: 1.2;
            overflow-wrap: anywhere;
        }

        .project-detail-page .workflow-heading p {
            max-width: 650px;
            margin: 12px 0 0;
            color: var(--detail-muted);
            font-size: 14px;
            line-height: 1.8;
        }

        .project-detail-page .workflow-total {
            display: flex;
            flex: 0 0 auto;
            flex-direction: column;
            align-items: flex-end;
            gap: 3px;
        }

        .project-detail-page .workflow-total strong {
            color: var(--detail-blue);
            font-family: var(--font-heading, "Manrope", sans-serif);
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            letter-spacing: -.06em;
            line-height: 1;
        }

        .project-detail-page .workflow-total span {
            color: var(--detail-muted);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .project-detail-page .workflow-total-line {
            height: 7px;
            overflow: hidden;
            margin-bottom: 30px;
            border-radius: 50px;
            background: #eaf0f5;
        }

        .project-detail-page .workflow-total-line>span {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, var(--detail-blue), #42a1d7);
        }

        .project-detail-page .workflow-steps {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .project-detail-page .workflow-step {
            min-width: 0;
            padding: 22px;
            border: 1px solid var(--detail-line);
            border-radius: 17px;
            background: #fff;
            box-shadow: 0 5px 18px rgba(16, 43, 70, .035);
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .project-detail-page .workflow-step:hover {
            transform: translateY(-4px);
            border-color: #c9dceb;
            box-shadow: 0 14px 30px rgba(16, 43, 70, .08);
        }

        .project-detail-page .workflow-step-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .project-detail-page .workflow-number {
            display: grid;
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            place-items: center;
            border-radius: 12px;
            background: #edf5fb;
            color: var(--detail-blue);
            font-size: 12px;
            font-weight: 800;
        }

        .project-detail-page .workflow-state {
            color: var(--detail-blue);
            font-size: 13px;
            font-weight: 800;
        }

        .project-detail-page .workflow-step h3 {
            margin: 20px 0 0;
            color: var(--detail-navy);
            font-family: var(--font-heading, "Manrope", sans-serif);
            font-size: 15px;
            font-weight: 800;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .project-detail-page .workflow-step-track {
            height: 6px;
            overflow: hidden;
            margin-top: 18px;
            border-radius: 50px;
            background: #eaf0f5;
        }

        .project-detail-page .workflow-step-track span {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: var(--detail-blue);
        }

        .project-detail-page .workflow-step-caption {
            display: block;
            margin-top: 12px;
            color: var(--detail-muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .07em;
            line-height: 1.5;
            text-transform: uppercase;
            overflow-wrap: anywhere;
        }

        /* Section headings */

        .project-detail-page .section-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 30px;
        }

        /* Milestone timeline */

        .project-detail-page .timeline {
            position: relative;
            padding-left: 29px;
        }

        .project-detail-page .timeline::before {
            position: absolute;
            top: 5px;
            bottom: 5px;
            left: 8px;
            width: 2px;
            background: #dce7ef;
            content: "";
        }

        .project-detail-page .milestone {
            position: relative;
            min-width: 0;
            margin-bottom: 18px;
            padding: 24px;
            border: 1px solid var(--detail-line);
            border-radius: 17px;
            background: #fff;
            box-shadow: 0 5px 18px rgba(16, 43, 70, .035);
        }

        .project-detail-page .milestone:last-child {
            margin-bottom: 0;
        }

        .project-detail-page .milestone::before {
            position: absolute;
            top: 28px;
            left: -27px;
            width: 12px;
            height: 12px;
            border: 3px solid #fff;
            border-radius: 50%;
            background: var(--detail-blue);
            box-shadow: 0 0 0 2px #c9dceb;
            content: "";
        }

        .project-detail-page .milestone h3 {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin: 0;
            color: var(--detail-navy);
            font-family: var(--font-heading, "Manrope", sans-serif);
            font-size: 16px;
            font-weight: 800;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .project-detail-page .pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 5px 10px;
            border-radius: 50px;
            background: #edf5fb;
            color: var(--detail-blue);
            font-family: var(--font-body, "DM Sans", sans-serif);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .06em;
            line-height: 1.4;
            text-transform: uppercase;
        }

        .project-detail-page .milestone p {
            margin: 12px 0 0;
            color: var(--detail-muted);
            font-size: 13px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .project-detail-page .milestone .progress-line {
            max-width: 520px;
            margin-top: 18px;
        }

        .project-detail-page .milestone .progress-copy {
            max-width: 520px;
            margin-top: 9px;
        }

        /* Project gallery */

        .project-detail-page .gallery {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .project-detail-page .gallery a {
            display: block;
            min-width: 0;
            overflow: hidden;
            border-radius: 17px;
            background: #eaf0f5;
            box-shadow: 0 7px 22px rgba(16, 43, 70, .07);
        }

        .project-detail-page .gallery img {
            display: block;
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform .4s ease;
        }

        .project-detail-page .gallery a:hover img {
            transform: scale(1.045);
        }

        /* Updates */

        .project-detail-page .update-list {
            display: grid;
            gap: 12px;
        }

        .project-detail-page .update-card {
            display: flex;
            align-items: center;
            gap: 20px;
            min-width: 0;
            padding: 20px;
            border: 1px solid var(--detail-line);
            border-radius: 16px;
            background: #fff;
            transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease;
        }

        .project-detail-page .update-card:hover {
            transform: translateY(-2px);
            border-color: #c9dceb;
            box-shadow: 0 10px 25px rgba(16, 43, 70, .06);
        }

        .project-detail-page .update-date {
            display: grid;
            width: 62px;
            height: 62px;
            flex: 0 0 62px;
            place-items: center;
            border-radius: 15px;
            background: #edf5fb;
            color: var(--detail-blue);
            font-size: 12px;
            font-weight: 800;
            text-align: center;
        }

        .project-detail-page .update-card>div:last-child {
            min-width: 0;
        }

        .project-detail-page .update-card h3 {
            margin: 0;
            color: var(--detail-navy);
            font-family: var(--font-heading, "Manrope", sans-serif);
            font-size: 15px;
            font-weight: 800;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .project-detail-page .update-card p {
            margin: 6px 0 0;
            color: var(--detail-muted);
            font-size: 12px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .project-detail-page .empty {
            padding: 35px 22px;
            border: 1px dashed #cbd6e0;
            border-radius: 16px;
            background: #fff;
            color: var(--detail-muted);
            font-size: 13px;
            line-height: 1.8;
            text-align: center;
        }

        /* Laravel pagination */

        .project-detail-page .pagination {
            flex-wrap: wrap;
            gap: 6px;
        }

        .project-detail-page .pagination .page-link {
            min-width: 38px;
            min-height: 38px;
            display: grid;
            place-items: center;
            border: 1px solid var(--detail-line);
            border-radius: 9px !important;
            color: var(--detail-navy);
            font-size: 12px;
            box-shadow: none;
        }

        .project-detail-page .pagination .page-item.active .page-link {
            border-color: var(--detail-blue);
            background: var(--detail-blue);
            color: #fff;
        }

        .project-detail-page .pagination .page-item.disabled .page-link {
            color: #aab5bf;
        }

        /* =========================================
                                   TABLET
                                ========================================= */

        @media (max-width: 991.98px) {
            .project-detail-page .detail-hero-grid {
                grid-template-columns: 1fr 1fr;
                gap: 28px;
            }

            .project-detail-page .detail-facts {
                gap: 8px;
            }

            .project-detail-page .detail-facts>div {
                padding: 13px 10px;
            }

            .project-detail-page .workflow-steps {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .project-detail-page .gallery {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .project-detail-page .gallery img {
                height: 230px;
            }
        }

        /* =========================================
                                   MOBILE
                                ========================================= */

        @media (max-width: 767.98px) {
            .project-detail-page .wrap {
                width: calc(100% - 40px);
            }

            .project-detail-page .section {
                padding-block: 55px;
            }

            .project-detail-page .detail-hero {
                padding-block: 30px 55px;
            }

            .project-detail-page .crumb {
                margin-bottom: 25px;
                font-size: 11px;
            }

            .project-detail-page .detail-hero-grid {
                grid-template-columns: 1fr;
                gap: 28px;
            }

            .project-detail-page .page-title {
                font-size: clamp(2rem, 8vw, 2.8rem);
            }

            .project-detail-page .detail-summary {
                margin-top: 15px;
                font-size: 14px;
            }

            .project-detail-page .detail-facts {
                gap: 9px;
                margin-top: 24px;
            }

            .project-detail-page .detail-facts>div {
                padding: 12px 9px;
                font-size: 8px;
            }

            .project-detail-page .detail-facts strong {
                font-size: 10px;
            }

            .project-detail-page .progress-large {
                margin-top: 22px;
                padding: 17px;
            }

            .project-detail-page .detail-image {
                min-height: 230px;
                max-height: 360px;
                border-width: 5px;
                border-radius: 19px;
            }

            .project-detail-page .detail-image img,
            .project-detail-page .empty-photo {
                min-height: 230px;
            }

            .project-detail-page .workflow-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 18px;
            }

            .project-detail-page .workflow-total {
                align-items: flex-start;
            }

            .project-detail-page .workflow-total strong {
                font-size: 2.2rem;
            }

            .project-detail-page .workflow-total-line {
                margin-bottom: 22px;
            }

            .project-detail-page .workflow-steps {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 11px;
            }

            .project-detail-page .workflow-step {
                padding: 16px;
            }

            .project-detail-page .workflow-step h3 {
                margin-top: 14px;
                font-size: 13px;
            }

            .project-detail-page .section-head {
                align-items: flex-start;
                margin-bottom: 23px;
            }

            .project-detail-page .timeline {
                padding-left: 23px;
            }

            .project-detail-page .milestone {
                padding: 18px;
            }

            .project-detail-page .milestone::before {
                left: -21px;
            }

            .project-detail-page .milestone h3 {
                font-size: 14px;
            }

            .project-detail-page .milestone p {
                font-size: 12px;
            }

            .project-detail-page .gallery {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 11px;
            }

            .project-detail-page .gallery a {
                border-radius: 13px;
            }

            .project-detail-page .gallery img {
                height: 170px;
            }

            .project-detail-page .update-card {
                align-items: flex-start;
                gap: 13px;
                padding: 15px;
            }

            .project-detail-page .update-date {
                width: 48px;
                height: 48px;
                flex-basis: 48px;
                border-radius: 12px;
                font-size: 10px;
            }

            .project-detail-page .update-card h3 {
                font-size: 13px;
            }

            .project-detail-page .update-card p {
                font-size: 11px;
            }
        }

        /* =========================================
                                   SMALL MOBILE
                                ========================================= */

        @media (max-width: 420px) {
            .project-detail-page .wrap {
                width: calc(100% - 32px);
            }

            .project-detail-page .detail-facts {
                grid-template-columns: 1fr;
            }

            .project-detail-page .detail-facts>div {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
            }

            .project-detail-page .detail-facts strong {
                margin-top: 0;
                text-align: right;
            }

            .project-detail-page .workflow-steps {
                grid-template-columns: 1fr;
            }

            .project-detail-page .workflow-step {
                padding: 18px;
            }

            .project-detail-page .gallery {
                grid-template-columns: 1fr;
            }

            .project-detail-page .gallery img {
                height: 220px;
            }

            .project-detail-page .progress-copy {
                font-size: 11px;
            }

            .project-detail-page .progress-copy strong {
                font-size: 14px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .project-detail-page *,
            .project-detail-page *::before,
            .project-detail-page *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="project-detail-page">

        
        <section class="detail-hero">
            <div class="wrap">

                <div class="crumb">
                    <a href="<?php echo e(route('public.home')); ?>">Home</a>
                    <span>/</span>
                    <span>Projects</span>
                    <span>/</span>
                    <span><?php echo e($project->name); ?></span>
                </div>

                <div class="detail-hero-grid">

                    <div>
                        <div class="eyebrow">
                            <?php echo e($project->code); ?> · <?php echo e($project->department?->name ?? 'BNI PLC'); ?>

                        </div>

                        <h1 class="page-title"><?php echo e($project->name); ?></h1>

                        <p class="detail-summary">
                            <?php echo e($project->description ?: 'Follow the progress, milestones and latest updates for this project.'); ?>

                        </p>

                        <div class="detail-facts">
                            <div>
                                Status
                                <strong><?php echo e(str_replace('_', ' ', $project->status)); ?></strong>
                            </div>

                            <div>
                                Start date
                                <strong><?php echo e($project->start_date?->format('d M Y') ?? '—'); ?></strong>
                            </div>

                            <div>
                                Target completion
                                <strong><?php echo e($project->target_completion_date?->format('d M Y') ?? '—'); ?></strong>
                            </div>
                        </div>

                        <div class="progress-large">
                            <div class="progress-copy">
                                <span>Overall project progress</span>
                                <strong><?php echo e(number_format((float) $project->progress_percentage, 0)); ?>%</strong>
                            </div>

                            <div class="progress-line">
                                <span style="width: <?php echo e(min(100, max(0, (float) $project->progress_percentage))); ?>%"></span>
                            </div>
                        </div>
                    </div>

                    <div class="detail-image">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($project->cover_image_path): ?>
                            <img src="<?php echo e(route('public.projects.cover', $project->slug)); ?>" alt="<?php echo e($project->name); ?>"
                                fetchpriority="high">
                        <?php else: ?>
                            <div class="empty-photo">
                                PROJECT OVERVIEW
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                </div>
            </div>
        </section>

        
        <?php ($workflowMilestones = $project->milestones->values()); ?>

        <section class="workflow-section">
            <div class="wrap">

                <div class="workflow-heading">
                    <div>
                        <div class="eyebrow">
                            Project delivery workflow · <?php echo e($workflowMilestones->count()); ?> milestones
                        </div>

                        <h2>Overall progress at a glance</h2>

                        <p>
                            Follow each stage of the project journey and see how the milestones
                            contribute to delivery.
                        </p>
                    </div>

                    <div class="workflow-total">
                        <strong><?php echo e(number_format((float) $project->progress_percentage, 0)); ?>%</strong>
                        <span>Overall process</span>
                    </div>
                </div>

                <div class="workflow-total-line">
                    <span style="width: <?php echo e(min(100, max(0, (float) $project->progress_percentage))); ?>%"></span>
                </div>

                <div class="workflow-steps">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $workflowMilestones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $workflowIndex => $workflowMilestone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <article class="workflow-step">

                            <div class="workflow-step-top">
                                <span class="workflow-number">
                                    <?php echo e(str_pad($workflowIndex + 1, 2, '0', STR_PAD_LEFT)); ?>

                                </span>

                                <span class="workflow-state">
                                    <?php echo e(number_format((float) $workflowMilestone->progress_percentage, 0)); ?>%
                                </span>
                            </div>

                            <h3><?php echo e($workflowMilestone->name); ?></h3>

                            <div class="workflow-step-track">
                                <span
                                    style="width: <?php echo e(min(100, max(0, (float) $workflowMilestone->progress_percentage))); ?>%"></span>
                            </div>

                            <span class="workflow-step-caption">
                                <?php echo e(str_replace('_', ' ', $workflowMilestone->status)); ?>

                            </span>

                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="empty">
                            No workflow milestones have been added yet.
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

            </div>
        </section>

        
        <section class="section">
            <div class="wrap">

                <div class="section-head">
                    <div>
                        <div class="eyebrow">Delivery roadmap</div>
                        <h2>Project milestones</h2>
                    </div>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $project->milestones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $milestone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="timeline">
                        <article class="milestone">

                            <h3>
                                <?php echo e($milestone->name); ?>


                                <span class="pill">
                                    <?php echo e(str_replace('_', ' ', $milestone->status)); ?>

                                </span>
                            </h3>

                            <p>
                                <?php echo e($milestone->description); ?>


                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($milestone->current_approved_deadline): ?>
                                    · Target <?php echo e($milestone->current_approved_deadline->format('d M Y')); ?>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>

                            <div class="progress-line">
                                <span
                                    style="width: <?php echo e(min(100, max(0, (float) $milestone->progress_percentage))); ?>%"></span>
                            </div>

                            <div class="progress-copy">
                                <span>Milestone progress</span>
                                <strong><?php echo e(number_format((float) $milestone->progress_percentage, 0)); ?>%</strong>
                            </div>

                        </article>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty">
                        Milestone information is not available yet.
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            </div>
        </section>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($photos->isNotEmpty()): ?>
            <section class="section soft">
                <div class="wrap">

                    <div class="section-head">
                        <div>
                            <div class="eyebrow">Project photography</div>
                            <h2>On-site progress</h2>
                        </div>
                    </div>

                    <div class="gallery">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $photos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('public.updates.photo', $photo)); ?>" target="_blank" rel="noopener noreferrer"
                                aria-label="Open project progress photograph">

                                <img src="<?php echo e(route('public.updates.photo', $photo)); ?>"
                                    alt="Published project progress photograph" loading="lazy">
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                </div>
            </section>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        
        <section class="section soft">
            <div class="wrap">

                <div class="section-head">
                    <div>
                        <div class="eyebrow">Project journal</div>
                        <h2>Progress updates</h2>
                    </div>
                </div>

                <div class="update-list">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $updates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $update): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <a class="update-card" href="<?php echo e(route('public.updates.show', $update)); ?>">

                            <div class="update-date">
                                <?php echo e($update->report_date?->format('d M') ?? $update->created_at->format('d M')); ?>

                            </div>

                            <div>
                                <h3><?php echo e($update->title); ?></h3>

                                <p>
                                    <?php echo e($update->milestone?->name ?? 'Project update'); ?>

                                    · <?php echo e(ucfirst($update->status)); ?>

                                </p>
                            </div>

                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="empty">
                            No reviewed progress updates have been published for this project.
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($updates->hasPages()): ?>
                    <div style="margin-top: 25px;">
                        <?php echo e($updates->links('pagination::bootstrap-5')); ?>

                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            </div>
        </section>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('public-portal.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Herd\bni-project-track\resources\views\public-portal\projects\show.blade.php ENDPATH**/ ?>