<?php $__env->startSection('title', $update->title . ' | BNI ProjectTrack'); ?>

<?php $__env->startPush('head'); ?>
    <style>
        /* =========================================
                   PROGRESS UPDATE DETAIL PAGE
                ========================================= */

        .update-detail-page {
            --update-primary: var(--primary, #173b67);
            --update-muted: var(--muted, #718096);
            --update-line: var(--line, #e5eaf0);
            overflow: hidden;
        }

        .update-detail-hero {
            padding: clamp(48px, 7vw, 88px) 0 55px;
            background: linear-gradient(180deg, #f5f8fc 0%, #ffffff 100%);
            border-bottom: 1px solid var(--update-line);
        }

        .update-detail-page .wrap {
            width: min(1120px, calc(100% - 48px));
            margin-inline: auto;
        }

        .update-detail {
            max-width: 900px;
            margin: 0 auto;
        }

        .update-detail-page .crumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            margin-bottom: 32px;
            color: var(--update-muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .update-detail-page .crumb a {
            color: var(--update-primary);
            text-decoration: none;
            transition: color .2s ease;
        }

        .update-detail-page .crumb a:hover {
            color: #2675c7;
        }

        .update-detail-page .eyebrow {
            margin-bottom: 14px;
            color: var(--update-primary);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.7px;
            line-height: 1.7;
            text-transform: uppercase;
        }

        .update-detail-header {
            max-width: 820px;
        }

        .update-detail-header h1 {
            margin: 0;
            color: var(--update-primary);
            font-family: 'Manrope', sans-serif;
            font-size: clamp(32px, 5vw, 58px);
            font-weight: 800;
            letter-spacing: -2px;
            line-height: 1.12;
            overflow-wrap: anywhere;
        }

        .update-detail-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            margin-top: 25px;
        }

        .update-detail-meta .pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 30px;
            padding: 6px 13px;
            border: 1px solid rgba(23, 59, 103, .13);
            border-radius: 30px;
            background: #edf3fa;
            color: var(--update-primary);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .5px;
            line-height: 1.4;
            text-transform: capitalize;
        }

        .update-detail-meta-item {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--update-muted);
            font-size: 12px;
            line-height: 1.6;
        }

        .update-detail-meta-item i {
            color: var(--update-primary);
            font-size: 13px;
        }

        .update-detail-body {
            padding: clamp(42px, 7vw, 75px) 0;
        }

        .update-copy {
            color: #344256;
            font-size: 16px;
            line-height: 1.95;
            overflow-wrap: anywhere;
        }

        .update-copy p {
            margin: 0 0 20px;
        }

        .update-copy p:last-child {
            margin-bottom: 0;
        }

        .update-copy h2,
        .update-copy h3,
        .update-copy h4 {
            margin: 32px 0 14px;
            color: var(--update-primary);
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            line-height: 1.3;
        }

        .update-copy h2 {
            font-size: clamp(23px, 3vw, 30px);
        }

        .update-copy h3 {
            font-size: 22px;
        }

        .update-copy h4 {
            font-size: 18px;
        }

        .update-copy ul,
        .update-copy ol {
            margin: 0 0 22px;
            padding-left: 24px;
        }

        .update-copy li {
            margin-bottom: 8px;
            padding-left: 4px;
        }

        .update-copy blockquote {
            margin: 28px 0;
            padding: 18px 24px;
            border-left: 3px solid var(--update-primary);
            background: #f5f8fc;
            color: #43536a;
        }

        .update-copy img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
        }

        .update-copy a {
            color: #2675c7;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        /* PHOTOGRAPH GALLERY */

        .update-photos {
            margin-top: 55px;
            padding-top: 38px;
            border-top: 1px solid var(--update-line);
        }

        .update-photos-heading {
            margin-bottom: 22px;
        }

        .update-photos-heading .eyebrow {
            margin-bottom: 8px;
        }

        .update-photos-heading h2 {
            margin: 0;
            color: var(--update-primary);
            font-family: 'Manrope', sans-serif;
            font-size: clamp(23px, 3vw, 30px);
            font-weight: 800;
            letter-spacing: -.8px;
            line-height: 1.3;
        }

        .update-detail-page .gallery {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        .update-detail-page .gallery a {
            display: block;
            position: relative;
            overflow: hidden;
            aspect-ratio: 4 / 3;
            border-radius: 10px;
            background: #edf1f6;
        }

        .update-detail-page .gallery img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }

        .update-detail-page .gallery a:hover img {
            transform: scale(1.05);
        }

        /* BACK TO PROJECT */

        .update-detail-back {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-top: 55px;
            padding-top: 25px;
            border-top: 1px solid var(--update-line);
        }

        .update-detail-back .text-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--update-primary);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            text-decoration: none;
            transition: gap .2s ease;
        }

        .update-detail-back .text-link:hover {
            gap: 14px;
        }

        /* RELATED UPDATES */

        .related-updates {
            padding: clamp(48px, 7vw, 75px) 0;
            background: #f5f8fc;
            border-top: 1px solid var(--update-line);
        }

        .related-updates .section-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
        }

        .related-updates .section-head .eyebrow {
            margin-bottom: 9px;
        }

        .related-updates .section-head h2 {
            margin: 0;
            color: var(--update-primary);
            font-family: 'Manrope', sans-serif;
            font-size: clamp(25px, 3.5vw, 36px);
            font-weight: 800;
            letter-spacing: -1px;
            line-height: 1.2;
        }

        .related-updates .update-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .related-updates .update-card {
            display: flex;
            align-items: flex-start;
            gap: 18px;
            min-width: 0;
            padding: 22px;
            border: 1px solid var(--update-line);
            border-radius: 10px;
            background: #fff;
            text-decoration: none;
            transition: border-color .25s ease, transform .25s ease, box-shadow .25s ease;
        }

        .related-updates .update-card:hover {
            transform: translateY(-3px);
            border-color: rgba(23, 59, 103, .3);
            box-shadow: 0 12px 30px rgba(23, 59, 103, .07);
        }

        .related-updates .update-date {
            display: flex;
            flex: 0 0 52px;
            align-items: center;
            justify-content: center;
            min-height: 52px;
            padding: 5px;
            border-radius: 8px;
            background: #edf3fa;
            color: var(--update-primary);
            font-size: 12px;
            font-weight: 800;
            text-align: center;
        }

        .related-updates .update-card>div:last-child {
            min-width: 0;
        }

        .related-updates .update-card h3 {
            margin: 1px 0 8px;
            color: var(--update-primary);
            font-family: 'Manrope', sans-serif;
            font-size: 16px;
            font-weight: 800;
            line-height: 1.45;
            overflow-wrap: anywhere;
            transition: color .2s ease;
        }

        .related-updates .update-card:hover h3 {
            color: #2675c7;
        }

        .related-updates .update-card p {
            margin: 0;
            color: var(--update-muted);
            font-size: 12px;
            line-height: 1.6;
        }

        /* TABLET */

        @media (max-width: 991px) {
            .update-detail-page .wrap {
                width: min(100% - 40px, 850px);
            }

            .update-detail-page .gallery {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .related-updates .update-list {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        /* MOBILE */

        @media (max-width: 767px) {
            .update-detail-hero {
                padding: 38px 0 42px;
            }

            .update-detail-page .wrap {
                width: calc(100% - 36px);
            }

            .update-detail-page .crumb {
                margin-bottom: 24px;
                font-size: 11px;
            }

            .update-detail-header h1 {
                font-size: clamp(30px, 8vw, 43px);
                letter-spacing: -1.3px;
            }

            .update-detail-meta {
                gap: 10px;
                margin-top: 20px;
            }

            .update-detail-body {
                padding: 40px 0;
            }

            .update-copy {
                font-size: 15px;
                line-height: 1.85;
            }

            .update-photos {
                margin-top: 42px;
                padding-top: 30px;
            }

            .update-detail-page .gallery {
                gap: 10px;
            }

            .update-detail-back {
                margin-top: 42px;
            }

            .related-updates {
                padding: 45px 0;
            }

            .related-updates .update-list {
                grid-template-columns: 1fr;
            }

            .related-updates .update-card {
                padding: 18px;
            }
        }

        @media (max-width: 420px) {
            .update-detail-page .wrap {
                width: calc(100% - 28px);
            }

            .update-detail-page .gallery {
                grid-template-columns: 1fr;
            }

            .update-detail-page .gallery a {
                aspect-ratio: 16 / 10;
            }

            .update-detail-meta {
                align-items: flex-start;
            }

            .related-updates .update-card {
                gap: 13px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .update-detail-page *,
            .related-updates * {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="update-detail-page">

        
        <section class="update-detail-hero">
            <div class="wrap">
                <div class="update-detail">

                    <div class="crumb">
                        <a href="<?php echo e(route('public.home')); ?>">Home</a>
                        <span>/</span>
                        <a href="<?php echo e(route('public.projects.show', $update->project->slug)); ?>">
                            <?php echo e($update->project->name); ?>

                        </a>
                        <span>/</span>
                        <span>Progress update</span>
                    </div>

                    <div class="update-detail-header">
                        <div class="eyebrow">
                            <?php echo e($update->project->code); ?>

                            ·
                            <?php echo e($update->report_date?->format('d F Y') ?? $update->created_at->format('d F Y')); ?>

                        </div>

                        <h1><?php echo e($update->title); ?></h1>

                        <div class="update-detail-meta">
                            <span class="pill"><?php echo e(ucfirst($update->status)); ?></span>

                            <span class="update-detail-meta-item">
                                <i class="bi bi-diagram-3"></i>
                                <?php echo e($update->milestone?->name ?? 'Project-wide update'); ?>

                            </span>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        
        <section class="update-detail-body">
            <div class="wrap">
                <div class="update-detail">

                    <article class="update-copy">
                        <?php echo nl2br(e($update->details)); ?>

                    </article>

                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($photos->isNotEmpty()): ?>
                        <div class="update-photos">
                            <div class="update-photos-heading">
                                <div class="eyebrow">Project photography</div>
                                <h2>On-site progress</h2>
                            </div>

                            <div class="gallery">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $photos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <a href="<?php echo e(route('public.updates.photo', $photo)); ?>" target="_blank"
                                        rel="noopener noreferrer">
                                        <img src="<?php echo e(route('public.updates.photo', $photo)); ?>"
                                            alt="Published project progress photograph" loading="lazy">
                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    
                    <div class="update-detail-back">
                        <a class="text-link" href="<?php echo e(route('public.projects.show', $update->project->slug)); ?>">
                            <i class="bi bi-arrow-left"></i>
                            BACK TO PROJECT
                        </a>
                    </div>

                </div>
            </div>
        </section>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($related->isNotEmpty()): ?>
            <section class="related-updates">
                <div class="wrap">

                    <div class="section-head">
                        <div>
                            <div class="eyebrow">More from this project</div>
                            <h2>Related updates</h2>
                        </div>
                    </div>

                    <div class="update-list">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a class="update-card" href="<?php echo e(route('public.updates.show', $item)); ?>">

                                <div class="update-date">
                                    <?php echo e($item->report_date?->format('d M') ?? $item->created_at->format('d M')); ?>

                                </div>

                                <div>
                                    <h3><?php echo e($item->title); ?></h3>
                                    <p>
                                        <?php echo e($item->milestone?->name ?? 'Project update'); ?>

                                    </p>
                                </div>

                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                </div>
            </section>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('public-portal.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Herd\bni-project-track\resources\views\public-portal\updates\show.blade.php ENDPATH**/ ?>