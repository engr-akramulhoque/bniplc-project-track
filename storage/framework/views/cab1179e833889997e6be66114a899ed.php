<?php $__env->startSection('title', 'BNI ProjectTrack | Building with Confidence'); ?>
<?php $__env->startSection('meta_description', 'Explore published projects, milestones and verified progress updates from Bangladesh
    National Insurance PLC.'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $heroSlides = $projects->filter(fn($project) => filled($project->cover_image_path))->take(5);
        if ($heroSlides->isEmpty()) {
            $heroSlides = $projects->take(5);
        }

        // Configure these in the controller when needed. A null YouTube ID enables the project-image slider.
        $heroVideoUrl = $heroVideoUrl ?? null;
        $heroYoutubeId = $heroYoutubeId ?? 'ekXYAtO2A_U';
        $featureProject = $heroSlides->first();
        $featureProgress = $featureProject ? min(100, max(0, (float) $featureProject->progress_percentage)) : 0;
        $hasHeroMedia = filled($heroVideoUrl) || filled($heroYoutubeId) || $heroSlides->isNotEmpty();
        $totalProjects = (int) ($stats['total'] ?? 0);
        $ongoingProjects = (int) ($stats['ongoing'] ?? 0);
        $completedProjects = (int) ($stats['completed'] ?? 0);
        $averageProgress = min(100, max(0, (float) ($stats['progress'] ?? 0)));
    ?>

    <style>
        .hero {
            position: relative;
            overflow: hidden;
            padding: clamp(24px, 3vw, 38px) 0;
            background: #fff
        }

        .hero:before {
            position: absolute;
            top: -390px;
            left: 50%;
            width: 850px;
            height: 850px;
            transform: translateX(-50%);
            border-radius: 50%;
            background: radial-gradient(circle, rgba(243, 107, 63, .075), transparent 65%);
            content: "";
            pointer-events: none
        }

        .hero-wrap {
            position: relative;
            z-index: 1
        }

        .hero-top {
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(260px, .85fr);
            align-items: end;
            gap: 40px;
            margin-bottom: 34px
        }

        .hero-title {
            max-width: 760px;
            margin: 14px 0 16px;
            color: var(--ink);
            font: 800 clamp(38px, 5.5vw, 68px)/1.04 var(--font-heading);
            letter-spacing: -2.7px
        }

        .hero-title em {
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-style: normal
        }

        .hero-copy {
            max-width: 570px;
            margin: 0 0 24px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.9
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px
        }

        .hero-chip-col {
            display: flex;
            align-items: flex-end;
            flex-direction: column;
            gap: 9px
        }

        .hero-chip {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 10px 14px;
            border: 1px solid var(--line);
            border-radius: 100px;
            background: #fff;
            box-shadow: var(--shadow-sm);
            color: var(--ink-soft);
            font-size: 11px;
            font-weight: 700
        }

        .hero-chip i {
            color: var(--accent);
            font-size: 14px
        }

        .hero-stage {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            width: 100%;
            aspect-ratio: 16/7.6;
            max-height: 570px;
            border-radius: var(--radius-xl);
            background: #17212a;
            box-shadow: var(--shadow-lg)
        }

        .hero-stage-media {
            position: absolute;
            inset: 0;
            z-index: 0;
            width: 100%;
            height: 100%;
            overflow: hidden
        }

        .hero-stage-media>.hero-youtube,
        .hero-stage-media>.hero-slider,
        .hero-stage-media>.hero-video {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%
        }

        .hero-video,
        .hero-slide img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center
        }

        .hero-youtube {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            pointer-events: none;
            background: #17212a
        }

        .hero-youtube iframe {
            position: absolute;
            top: 50%;
            left: 50%;
            display: block;
            width: 100%;
            height: 100%;
            min-width: 0;
            min-height: 0;
            max-width: none;
            max-height: none;
            transform: translate3d(-50%, -50%, 0);
            border: 0;
            pointer-events: none
        }

        .hero-slider,
        .hero-slide {
            position: absolute;
            inset: 0
        }

        .hero-slide {
            opacity: 0;
            transition: opacity .9s ease
        }

        .hero-slide.active {
            opacity: 1
        }

        .hero-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover
        }

        .hero-stage-overlay {
            position: absolute;
            inset: 0;
            z-index: 1;
            background: linear-gradient(180deg, rgba(10, 16, 22, .04) 20%, rgba(10, 16, 22, .72) 100%);
            pointer-events: none
        }

        .hero-play-badge,
        .hero-dots {
            position: absolute;
            z-index: 3;
            top: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 100px;
            background: rgba(255, 255, 255, .93);
            backdrop-filter: blur(12px);
            box-shadow: var(--shadow-sm);
            color: var(--ink);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase
        }

        .hero-play-badge {
            left: 20px
        }

        .hero-play-badge .live {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--success)
        }

        .hero-dots {
            right: 20px;
            gap: 6px
        }

        .hero-dots button {
            width: 7px;
            height: 7px;
            padding: 0;
            border: 0;
            border-radius: 20px;
            background: #aeb5bd;
            cursor: pointer;
            transition: width .2s, background .2s
        }

        .hero-dots button.active {
            width: 20px;
            background: var(--accent)
        }

        .hero-feature {
            position: absolute;
            z-index: 2;
            right: 26px;
            bottom: 26px;
            left: 26px;
            display: flex;
            align-items: center;
            gap: 14px;
            width: min(628px, calc(100% - 52px));
            max-width: 628px;
            padding: 14px;
            border: 1px solid rgba(255, 255, 255, .5);
            border-radius: 18px;
            background: rgba(255, 255, 255, .95);
            backdrop-filter: blur(16px);
            box-shadow: var(--shadow-md)
        }

        .hero-feature-thumb {
            width: 76px;
            height: 60px;
            flex: 0 0 auto;
            overflow: hidden;
            border-radius: 11px;
            background: var(--bg-muted)
        }

        .hero-feature-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover
        }

        .hero-feature-info {
            flex: 1;
            min-width: 0
        }

        .hero-feature-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 4px
        }

        .hero-feature-meta .code {
            padding: 3px 7px;
            border-radius: 30px;
            background: var(--ink);
            color: #fff;
            font-size: 8px;
            font-weight: 800;
            letter-spacing: .8px
        }

        .hero-feature-meta .status {
            color: var(--accent);
            font-size: 8px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase
        }

        .hero-feature-name {
            overflow: hidden;
            margin: 0;
            color: var(--ink);
            font: 700 13px/1.4 var(--font-heading);
            text-overflow: ellipsis;
            white-space: nowrap
        }

        .hero-feature-progress {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-top: 7px
        }

        .hero-feature-track,
        .project-track {
            height: 5px;
            overflow: hidden;
            border-radius: 20px;
            background: var(--bg-muted)
        }

        .hero-feature-track {
            flex: 1
        }

        .hero-feature-track span,
        .project-track span {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, var(--accent), var(--accent-light))
        }

        .hero-feature-pct {
            color: var(--ink);
            font: 800 11px var(--font-heading)
        }

        .hero-feature-link {
            display: grid;
            width: 38px;
            height: 38px;
            flex: 0 0 auto;
            place-items: center;
            border-radius: 50%;
            background: var(--ink);
            color: #fff;
            transition: background .2s, transform .2s
        }

        .hero-feature-link:hover {
            transform: translate(2px, -2px);
            background: var(--accent);
            color: #fff
        }

        .stats-band {
            padding: 38px 0 0;
            background: #fff
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px
        }

        .stat-tile {
            padding: 20px;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: var(--bg-soft);
            transition: transform .2s, border-color .2s, box-shadow .2s
        }

        .stat-tile:hover {
            transform: translateY(-3px);
            border-color: rgba(243, 107, 63, .35);
            background: #fff;
            box-shadow: var(--shadow-md)
        }

        .stat-ico {
            display: grid;
            width: 34px;
            height: 34px;
            margin-bottom: 13px;
            place-items: center;
            border-radius: 10px;
            background: var(--accent-soft);
            color: var(--accent);
            font-size: 15px
        }

        .stat-num {
            display: block;
            margin-bottom: 7px;
            color: var(--ink);
            font: 800 clamp(24px, 2.5vw, 32px)/1 var(--font-heading);
            letter-spacing: -1px
        }

        .stat-num .unit {
            margin-left: 2px;
            color: var(--accent);
            font-size: 15px
        }

        .stat-label {
            display: block;
            color: var(--ink);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .06em;
            text-transform: uppercase
        }

        .stat-note {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 10px
        }

        .overview-card {
            height: 100%;
            padding: 24px;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: #fff;
            box-shadow: var(--shadow-sm)
        }

        .card-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 9px;
            padding: 5px 9px;
            border-radius: 30px;
            background: var(--accent-soft);
            color: var(--accent);
            font-size: 8px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase
        }

        .overview-card h3 {
            margin: 0;
            color: var(--ink);
            font: 800 18px var(--font-heading)
        }

        .overview-card .sub {
            margin-top: 4px;
            color: var(--muted);
            font-size: 11px
        }

        .chart-wrap {
            position: relative;
            height: 300px;
            margin-top: 16px
        }

        .project-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px
        }

        .project-card {
            display: flex;
            overflow: hidden;
            flex-direction: column;
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            background: #fff;
            box-shadow: var(--shadow-sm);
            transition: transform .3s var(--ease), box-shadow .3s, border-color .3s
        }

        .project-card:hover {
            transform: translateY(-5px);
            border-color: rgba(243, 107, 63, .32);
            box-shadow: var(--shadow-md)
        }

        .project-cover {
            position: relative;
            overflow: hidden;
            aspect-ratio: 16/10;
            background: var(--bg-muted)
        }

        .project-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .6s var(--ease)
        }

        .project-card:hover .project-cover img {
            transform: scale(1.05)
        }

        .project-cover-empty {
            display: grid;
            width: 100%;
            height: 100%;
            place-items: center;
            color: var(--muted-light);
            font-size: 32px
        }

        .project-code,
        .project-status {
            position: absolute;
            top: 12px;
            padding: 6px 9px;
            border-radius: 30px;
            font-size: 8px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase
        }

        .project-code {
            left: 12px;
            background: rgba(255, 255, 255, .94);
            color: var(--ink)
        }

        .project-status {
            right: 12px;
            background: var(--accent);
            color: #fff
        }

        .project-body {
            display: flex;
            flex: 1;
            flex-direction: column;
            padding: 18px 20px 20px
        }

        .project-name {
            margin: 0 0 16px;
            color: var(--ink);
            font: 700 15px/1.45 var(--font-heading)
        }

        .project-progress {
            margin-top: auto
        }

        .project-progress-top {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            margin-bottom: 8px
        }

        .project-progress-top .lbl {
            color: var(--muted);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase
        }

        .project-progress-top .val {
            color: var(--ink);
            font: 800 15px var(--font-heading)
        }

        .project-track {
            height: 6px
        }

        .journal-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px
        }

        .journal-card {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 18px;
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: var(--radius);
            background: rgba(255, 255, 255, .035);
            transition: background .2s, border-color .2s, transform .2s
        }

        .journal-card:hover {
            transform: translateY(-2px);
            border-color: rgba(243, 107, 63, .5);
            background: rgba(255, 255, 255, .07)
        }

        .journal-date {
            min-width: 52px;
            padding: 9px 6px;
            border-radius: 12px;
            background: rgba(243, 107, 63, .15);
            text-align: center
        }

        .journal-date .day {
            display: block;
            color: var(--accent-light);
            font: 800 20px/1 var(--font-heading)
        }

        .journal-date .month {
            display: block;
            margin-top: 4px;
            color: #aab3c0;
            font-size: 8px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase
        }

        .journal-body {
            flex: 1;
            min-width: 0
        }

        .journal-title {
            margin: 1px 0 7px;
            color: #fff;
            font: 700 13px/1.5 var(--font-heading)
        }

        .journal-meta {
            color: #aab3c0;
            font-size: 10px;
            line-height: 1.7
        }

        .journal-meta strong {
            color: #e5e9ef
        }

        .journal-arrow {
            color: #7f8996;
            transition: color .2s, transform .2s
        }

        .journal-card:hover .journal-arrow {
            transform: translate(2px, -2px);
            color: var(--accent-light)
        }

        .about-block {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 55px
        }

        .about-block h2 {
            margin: 14px 0 18px;
            color: var(--ink);
            font: 800 clamp(30px, 3.7vw, 46px)/1.12 var(--font-heading);
            letter-spacing: -1.4px
        }

        .about-block h2 em {
            color: var(--accent);
            font-style: normal
        }

        .about-block p {
            margin: 0 0 15px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.9
        }

        .about-metrics {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px
        }

        .about-metric {
            padding: 21px;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: #fff;
            box-shadow: var(--shadow-sm)
        }

        .about-metric .number {
            display: block;
            margin-bottom: 7px;
            color: var(--accent);
            font: 800 32px/1 var(--font-heading);
            letter-spacing: -1px
        }

        .about-metric .label {
            color: var(--muted);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase
        }

        @media(max-width:991.98px) {
            .hero-top {
                grid-template-columns: 1fr;
                gap: 20px
            }

            .hero-chip-col {
                align-items: flex-start;
                flex-direction: row;
                flex-wrap: wrap
            }

            .hero-stage {
                aspect-ratio: 16/9
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr))
            }

            .project-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr))
            }

            .about-block {
                grid-template-columns: 1fr;
                gap: 30px
            }
        }

        @media(max-width:767.98px) {
            .hero {
                padding: 28px 0 26px
            }

            .hero-wrap {
                display: flex;
                flex-direction: column
            }

            .hero-stage {
                order: 1;
                display: block;
                width: 100%;
                min-width: 0;
                aspect-ratio: 1/1.02;
                height: auto;
                max-height: none;
                margin: 0 0 22px;
                border-radius: 25px;
                background: #17212a;
                box-shadow: 0 18px 42px rgba(16, 24, 32, .14)
            }

            .hero-stage-media {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                overflow: hidden
            }

            .hero-youtube {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                overflow: hidden
            }

            .hero-video,
            .hero-slide img {
                display: block;
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: center
            }

            .hero-top {
                order: 2;
                gap: 14px;
                margin: 0
            }

            .hero-title {
                margin: 10px 0 12px;
                font-size: clamp(34px, 9.5vw, 48px);
                letter-spacing: -1.8px
            }

            .hero-copy {
                margin-bottom: 18px;
                font-size: 13px
            }

            .hero-actions {
                display: grid;
                grid-template-columns: 1fr 1fr
            }

            .hero-actions a {
                padding: 13px 10px;
                font-size: 9px
            }

            .hero-chip {
                padding: 8px 11px;
                font-size: 9px
            }

            .hero-feature {
                right: 12px;
                bottom: 12px;
                left: 12px;
                width: auto;
                max-width: none;
                min-width: 0;
                gap: 9px;
                padding: 10px;
                border-radius: 16px;
                box-shadow: 0 8px 24px rgba(16, 24, 32, .16)
            }

            .hero-feature-thumb {
                width: 52px;
                height: 48px
            }

            .hero-feature-name {
                font-size: 11px
            }

            .hero-feature-progress {
                gap: 7px
            }

            .hero-feature-pct {
                font-size: 10px
            }

            .hero-feature-link {
                width: 33px;
                height: 33px
            }

            .hero-play-badge,
            .hero-dots {
                top: 11px;
                padding: 7px 9px;
                font-size: 8px
            }

            .hero-play-badge {
                left: 11px
            }

            .hero-dots {
                right: 11px
            }

            .stats-band {
                padding: 20px 0 12px
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                align-items: stretch;
                gap: 10px
            }

            .stat-tile {
                min-height: 132px;
                padding: 15px 13px
            }

            .stat-num {
                font-size: 24px
            }

            .stat-note {
                display: none
            }

            .stat-ico {
                width: 29px;
                height: 29px;
                margin-bottom: 10px;
                font-size: 13px
            }

            .overview-card {
                padding: 17px
            }

            .chart-wrap {
                height: 260px
            }

            .project-grid {
                grid-template-columns: 1fr;
                gap: 13px
            }

            .project-cover {
                aspect-ratio: 16/9
            }

            .journal-grid {
                grid-template-columns: 1fr;
                gap: 10px
            }

            .journal-card {
                padding: 15px
            }

            .about-metrics {
                gap: 9px
            }

            .about-metric {
                padding: 16px
            }

            .about-metric .number {
                font-size: 27px
            }
        }

        @media(max-width:575.98px) {
            .stats-grid {
                gap: 9px
            }

            .stat-tile {
                min-width: 0;
                padding: 14px 11px
            }

            .stat-label {
                font-size: 9px;
                line-height: 1.45
            }

            .project-body {
                padding: 16px
            }

            .overview-card {
                min-width: 0
            }

            .chart-wrap {
                overflow: hidden
            }

            .about-block {
                gap: 24px
            }
        }

        @media(max-width:380px) {
            .hero-actions {
                grid-template-columns: 1fr
            }

            .hero-feature-thumb {
                width: 48px;
                height: 44px
            }

            .hero-feature-meta .status {
                font-size: 7px
            }

            .about-metric .number {
                font-size: 24px
            }

            .about-metric .label {
                font-size: 8px
            }
        }

        @media(prefers-reduced-motion:reduce) {

            .hero-slide,
            .hero-slide img {
                transition: none !important;
                animation: none !important
            }
        }
    </style>

    <section class="hero" aria-labelledby="hero-heading">
        <div class="site-container hero-wrap">
            <div class="hero-stage" data-reveal>
                <div class="hero-stage-media">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($heroVideoUrl)): ?>
                        <video class="hero-video" autoplay muted loop playsinline preload="metadata"
                            <?php if($featureProject?->cover_image_path): ?> poster="<?php echo e(route('public.projects.cover', $featureProject->slug)); ?>" <?php endif; ?>>
                            <source src="<?php echo e($heroVideoUrl); ?>" type="video/mp4">
                        </video>
                    <?php elseif(filled($heroYoutubeId)): ?>
                        <div class="hero-youtube">
                            <iframe
                                src="https://www.youtube-nocookie.com/embed/<?php echo e(rawurlencode($heroYoutubeId)); ?>?autoplay=1&mute=1&controls=0&loop=1&playlist=<?php echo e(rawurlencode($heroYoutubeId)); ?>&rel=0&playsinline=1&modestbranding=1"
                                title="BNI ProjectTrack featured video" loading="lazy"
                                allow="autoplay; encrypted-media; picture-in-picture"
                                referrerpolicy="strict-origin-when-cross-origin"></iframe>
                        </div>
                    <?php elseif($heroSlides->isNotEmpty()): ?>
                        <div class="hero-slider" id="heroSlider">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $heroSlides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="hero-slide <?php echo e($index === 0 ? 'active' : ''); ?>" data-slide="<?php echo e($index); ?>">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($slide->cover_image_path): ?>
                                        <img src="<?php echo e(route('public.projects.cover', $slide->slug)); ?>"
                                            alt="<?php echo e($slide->name); ?>"
                                            <?php if($index > 0): ?> loading="lazy" <?php endif; ?>>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="d-flex h-100 align-items-center justify-content-center text-secondary">
                            <div class="text-center"><i class="bi bi-buildings fs-1"></i>
                                <p class="mb-0 mt-2">Project highlights will appear here.</p>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div class="hero-stage-overlay"></div>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($heroVideoUrl) || filled($heroYoutubeId)): ?>
                    <div class="hero-play-badge"><span class="live"></span> Project highlights</div>
                <?php elseif($heroSlides->count() > 1): ?>
                    <div class="hero-dots" id="heroDots" role="group" aria-label="Choose featured project image">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $heroSlides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button type="button" class="<?php echo e($index === 0 ? 'active' : ''); ?>" data-dot="<?php echo e($index); ?>"
                                aria-label="Show image <?php echo e($index + 1); ?>"
                                aria-pressed="<?php echo e($index === 0 ? 'true' : 'false'); ?>"></button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($featureProject): ?>
                    <div class="hero-feature">
                        <div class="hero-feature-thumb">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($featureProject->cover_image_path): ?>
                                <img src="<?php echo e(route('public.projects.cover', $featureProject->slug)); ?>" alt=""
                                    loading="lazy">
                            <?php else: ?>
                                <div class="d-flex h-100 align-items-center justify-content-center"><i
                                        class="bi bi-buildings text-secondary"></i></div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="hero-feature-info">
                            <div class="hero-feature-meta">
                                <span class="code"><?php echo e($featureProject->code); ?></span>
                                <span class="status"><?php echo e(str($featureProject->status)->replace('_', ' ')); ?></span>
                            </div>
                            <h2 class="hero-feature-name"><?php echo e($featureProject->name); ?></h2>
                            <div class="hero-feature-progress">
                                <div class="hero-feature-track"><span style="width:<?php echo e($featureProgress); ?>%"></span></div>
                                <span class="hero-feature-pct"><?php echo e(number_format($featureProgress, 0)); ?>%</span>
                            </div>
                        </div>
                        <a class="hero-feature-link" href="<?php echo e(route('public.projects.show', $featureProject->slug)); ?>"
                            aria-label="View project: <?php echo e($featureProject->name); ?>"><i class="bi bi-arrow-up-right"
                                aria-hidden="true"></i></a>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>

    <section class="stats-band" aria-label="Project statistics">
        <div class="site-container">
            <div class="stats-grid">
                <div class="stat-tile" data-reveal>
                    <div class="stat-ico"><i class="bi bi-buildings" aria-hidden="true"></i></div>
                    <span class="stat-num"><?php echo e(number_format($totalProjects)); ?></span>
                    <span class="stat-label">Published projects</span><span class="stat-note">Across the organisation</span>
                </div>
                <div class="stat-tile" data-reveal data-delay="1">
                    <div class="stat-ico"><i class="bi bi-hourglass-split" aria-hidden="true"></i></div>
                    <span class="stat-num"><?php echo e(number_format($ongoingProjects)); ?></span>
                    <span class="stat-label">Ongoing</span><span class="stat-note">Currently in progress</span>
                </div>
                <div class="stat-tile" data-reveal data-delay="2">
                    <div class="stat-ico"><i class="bi bi-check2-circle" aria-hidden="true"></i></div>
                    <span class="stat-num"><?php echo e(number_format($completedProjects)); ?></span>
                    <span class="stat-label">Completed</span><span class="stat-note">Successfully delivered</span>
                </div>
                <div class="stat-tile" data-reveal data-delay="3">
                    <div class="stat-ico"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i></div>
                    <span class="stat-num"><?php echo e(number_format($averageProgress, 0)); ?><span class="unit">%</span></span>
                    <span class="stat-label">Average progress</span><span class="stat-note">Across published projects</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space section-soft" id="overview">
        <div class="site-container">
            <div class="section-topline" data-reveal>
                <div>
                    <span class="kicker">The bigger picture</span>
                    <h2 class="display-heading">Progress, in <em>perspective.</em></h2>
                    <p class="lede">Compare project and milestone progress to understand how published initiatives are
                        moving from commitment to completion.</p>
                </div>
                <span class="section-meta"><span class="pulse-dot"></span>Live overview</span>
            </div>
            <div class="row g-4">
                <div class="col-12 col-xl-6" data-reveal>
                    <div class="overview-card">
                        <span class="card-eyebrow"><i class="bi bi-bar-chart-line" aria-hidden="true"></i>
                            Portfolio</span>
                        <h3>Project progress</h3>
                        <p class="sub mb-0">Progress across published projects.</p>
                        <div class="chart-wrap"><canvas id="projectProgressChart" role="img"
                                aria-label="Project progress comparison chart"></canvas></div>
                    </div>
                </div>
                <div class="col-12 col-xl-6" data-reveal data-delay="1">
                    <div class="overview-card">
                        <span class="card-eyebrow"><i class="bi bi-flag" aria-hidden="true"></i> Milestones</span>
                        <h3>Milestone progress</h3>
                        <p class="sub mb-0">Progress across published milestones.</p>
                        <div class="chart-wrap"><canvas id="milestoneProgressChart" role="img"
                                aria-label="Milestone progress comparison chart"></canvas></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space" id="projects">
        <div class="site-container">
            <div class="section-topline" data-reveal>
                <div>
                    <span class="kicker">Selected work</span>
                    <h2 class="display-heading">Projects in <em>focus.</em></h2>
                    <p class="lede">Explore the initiatives shaping our organisation and follow their progress from
                        planning through delivery.</p>
                </div>
                <span class="section-meta"><span class="pulse-dot"></span>Current portfolio</span>
            </div>
            <div class="project-grid">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php ($progress = min(100, max(0, (float) $project->progress_percentage))); ?>
                    <a class="project-card" href="<?php echo e(route('public.projects.show', $project->slug)); ?>" data-reveal
                        data-delay="<?php echo e($loop->index % 3); ?>">
                        <div class="project-cover">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($project->cover_image_path): ?>
                                <img src="<?php echo e(route('public.projects.cover', $project->slug)); ?>"
                                    alt="<?php echo e($project->name); ?>" loading="lazy" decoding="async">
                            <?php else: ?>
                                <div class="project-cover-empty" aria-hidden="true"><i class="bi bi-buildings"></i></div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <span class="project-code"><?php echo e($project->code); ?></span>
                            <span class="project-status"><?php echo e(str($project->status)->replace('_', ' ')); ?></span>
                        </div>
                        <div class="project-body">
                            <h3 class="project-name"><?php echo e($project->name); ?></h3>
                            <div class="project-progress">
                                <div class="project-progress-top"><span class="lbl">Completion</span><span
                                        class="val"><?php echo e(number_format($progress, 0)); ?>%</span></div>
                                <div class="project-track" role="progressbar"
                                    aria-label="<?php echo e($project->name); ?> completion" aria-valuemin="0" aria-valuemax="100"
                                    aria-valuenow="<?php echo e(number_format($progress, 0)); ?>"><span
                                        style="width:<?php echo e($progress); ?>%"></span></div>
                            </div>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty-state">Project information will appear here when it is published.</div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>

    <section class="section-space section-dark" id="updates">
        <div class="site-container">
            <div class="section-topline" data-reveal>
                <div>
                    <span class="kicker on-dark">From the field</span>
                    <h2 class="display-heading on-dark">The progress <em>journal.</em></h2>
                    <p class="lede on-dark">Recent verified reports and developments, bringing the work behind each project
                        into view.</p>
                </div>
                <span class="section-meta on-dark"><span class="pulse-dot"></span>Latest activity</span>
            </div>
            <div class="journal-grid">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $updates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $update): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php ($reportDate = $update->report_date ?? $update->created_at); ?>
                    <a class="journal-card" href="<?php echo e(route('public.updates.show', $update)); ?>" data-reveal>
                        <div class="journal-date">
                            <span class="day"><?php echo e($reportDate?->format('d') ?? '—'); ?></span>
                            <span class="month"><?php echo e($reportDate?->format('M') ?? 'Update'); ?></span>
                        </div>
                        <div class="journal-body">
                            <h3 class="journal-title"><?php echo e($update->title); ?></h3>
                            <div class="journal-meta">
                                <strong><?php echo e($update->project?->name ?? 'Project update'); ?></strong><br>
                                <?php echo e($update->milestone?->name ?? 'Project update'); ?>

                            </div>
                        </div>
                        <i class="bi bi-arrow-up-right journal-arrow" aria-hidden="true"></i>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty-state">Verified progress updates will appear here.</div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>

    <section class="section-space section-soft" id="about">
        <div class="site-container">
            <div class="about-block">
                <div data-reveal>
                    <span class="kicker">Our commitment</span>
                    <h2>Confidence grows when progress is <em>clear.</em></h2>
                    <p>BNI ProjectTrack provides a transparent window into our published initiatives. By bringing project
                        information, milestones and verified updates together, we make progress easier to follow and
                        outcomes easier to understand.</p>
                    <p>Every update is verified before it is published, helping visitors follow genuine and measurable work.
                    </p>
                </div>
                <div class="about-metrics" data-reveal data-delay="1">
                    <div class="about-metric"><span class="number"><?php echo e(number_format($totalProjects)); ?></span><span
                            class="label">Published projects</span></div>
                    <div class="about-metric"><span class="number"><?php echo e(number_format($ongoingProjects)); ?></span><span
                            class="label">In progress now</span></div>
                    <div class="about-metric"><span class="number"><?php echo e(number_format($completedProjects)); ?></span><span
                            class="label">Delivered</span></div>
                    <div class="about-metric"><span class="number"><?php echo e(number_format($averageProgress, 0)); ?>%</span><span
                            class="label">Average progress</span></div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Size the YouTube iframe to cover the complete hero viewport.
            // The iframe itself must remain 16:9; portrait cards therefore crop the sides,
            // rather than exposing the hero background beside the video.
            const heroStage = document.querySelector('.hero-stage');
            const heroFrame = heroStage?.querySelector('.hero-youtube iframe');

            if (heroStage && heroFrame) {
                const fitHeroFrame = () => {
                    const rect = heroStage.getBoundingClientRect();
                    const width = rect.width;
                    const height = rect.height;

                    if (width <= 0 || height <= 0) return;

                    const videoRatio = 16 / 9;
                    const scale = Math.max(width / 16, height / 9);
                    const frameWidth = Math.ceil(16 * scale);
                    const frameHeight = Math.ceil(9 * scale);

                    heroFrame.style.setProperty('position', 'absolute', 'important');
                    heroFrame.style.setProperty('left', '50%', 'important');
                    heroFrame.style.setProperty('top', '50%', 'important');
                    heroFrame.style.setProperty('width', `${frameWidth}px`, 'important');
                    heroFrame.style.setProperty('height', `${frameHeight}px`, 'important');
                    heroFrame.style.setProperty('max-width', 'none', 'important');
                    heroFrame.style.setProperty('max-height', 'none', 'important');
                    heroFrame.style.setProperty('transform', 'translate3d(-50%, -50%, 0)', 'important');
                };

                fitHeroFrame();
                heroFrame.addEventListener('load', fitHeroFrame, {
                    passive: true
                });

                if ('ResizeObserver' in window) {
                    const heroResizeObserver = new ResizeObserver(fitHeroFrame);
                    heroResizeObserver.observe(heroStage);
                } else {
                    window.addEventListener('resize', fitHeroFrame, {
                        passive: true
                    });
                    window.addEventListener('orientationchange', fitHeroFrame, {
                        passive: true
                    });
                }

                window.addEventListener('pageshow', fitHeroFrame, {
                    passive: true
                });
            }

            // Image slider is used only when video and YouTube media are not configured.
            const slider = document.getElementById('heroSlider');
            const dots = document.getElementById('heroDots');
            if (slider && dots) {
                const slides = [...slider.querySelectorAll('.hero-slide')];
                const controls = [...dots.querySelectorAll('button')];
                let current = 0;
                let timer;

                const showSlide = index => {
                    current = (index + slides.length) % slides.length;
                    slides.forEach((slide, i) => slide.classList.toggle('active', i === current));
                    controls.forEach((button, i) => {
                        const active = i === current;
                        button.classList.toggle('active', active);
                        button.setAttribute('aria-pressed', String(active));
                    });
                };
                const stop = () => window.clearInterval(timer);
                const start = () => {
                    stop();
                    if (!document.hidden && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                        timer = window.setInterval(() => showSlide(current + 1), 5500);
                    }
                };
                controls.forEach((button, index) => button.addEventListener('click', () => {
                    showSlide(index);
                    start();
                }));
                document.addEventListener('visibilitychange', () => document.hidden ? stop() : start());
                start();
            }

            const projectLabels = <?php echo json_encode($projectChart->pluck('name')->values(), 15, 512) ?>;
            const projectValues = <?php echo json_encode($projectChart->pluck('progress_percentage')->map(fn($value) => min(100, max(0, (float) $value)))->values()) ?>;
            const milestoneLabels = <?php echo json_encode($milestoneChart->map(fn($milestone) => $milestone->name . ' · ' . ($milestone->project?->code ?? ''))->values(), 15, 512) ?>;
            const milestoneValues = <?php echo json_encode($milestoneChart->pluck('progress_percentage')->map(fn($value) => min(100, max(0, (float) $value)))->values()) ?>;

            const renderChart = (canvasId, labels, values) => {
                const canvas = document.getElementById(canvasId);
                if (!canvas) return;
                if (typeof Chart === 'undefined') {
                    canvas.parentElement.innerHTML =
                        '<div class="h-100 d-flex align-items-center justify-content-center text-secondary small">Chart library is temporarily unavailable.</div>';
                    return;
                }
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
                            backgroundColor: 'rgba(243,107,63,.86)',
                            hoverBackgroundColor: '#101820',
                            borderRadius: 6,
                            borderSkipped: false,
                            maxBarThickness: 22,
                            barPercentage: .72,
                            categoryPercentage: .8
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: {
                            duration: 650
                        },
                        interaction: {
                            intersect: false,
                            mode: 'nearest'
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                displayColors: false,
                                backgroundColor: '#101820',
                                padding: 10,
                                callbacks: {
                                    label: context => `Progress: ${context.parsed.x}%`
                                }
                            }
                        },
                        scales: {
                            x: {
                                min: 0,
                                max: 100,
                                grid: {
                                    color: 'rgba(16,24,32,.07)'
                                },
                                border: {
                                    display: false
                                },
                                ticks: {
                                    stepSize: 20,
                                    color: '#667085',
                                    font: {
                                        family: 'Plus Jakarta Sans',
                                        size: 10
                                    },
                                    callback: value => `${value}%`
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
                                    color: '#344054',
                                    font: {
                                        family: 'Plus Jakarta Sans',
                                        size: 10,
                                        weight: '600'
                                    }
                                }
                            }
                        }
                    }
                });
            };

            // Deferred scripts execute before DOMContentLoaded. If the CDN is unavailable,
            // renderChart displays a graceful fallback instead of retrying indefinitely.
            renderChart('projectProgressChart', projectLabels, projectValues);
            renderChart('milestoneProgressChart', milestoneLabels, milestoneValues);
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('public-portal.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Herd\bni-project-track\resources\views/public-portal/home.blade.php ENDPATH**/ ?>