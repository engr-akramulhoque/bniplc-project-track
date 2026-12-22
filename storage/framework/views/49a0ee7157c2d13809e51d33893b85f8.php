<?php $__env->startSection('title', 'BNI ProjectTrack | Building with Confidence'); ?>
<?php $__env->startSection('meta_description',
    'Explore published projects, milestones and verified progress updates from Bangladesh
    National Insurance PLC.'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $heroSlides = $projects->filter(fn($project) => filled($project->cover_image_path))->take(5);

        if ($heroSlides->isEmpty()) {
            $heroSlides = $projects->take(5);
        }

        // Set $heroVideoUrl or $heroYoutubeId in the controller when a video is required.
        // Leave both null to use the project-image slider.
        $heroVideoUrl = $heroVideoUrl ?? null;
        $heroYoutubeId = $heroYoutubeId ?? null;

        $featureProject = $heroSlides->first();
        $featureProgress = $featureProject ? min(100, max(0, (float) $featureProject->progress_percentage)) : 0;

        $totalProjects = (int) ($stats['total'] ?? 0);
        $ongoingProjects = (int) ($stats['ongoing'] ?? 0);
        $completedProjects = (int) ($stats['completed'] ?? 0);
        $averageProgress = min(100, max(0, (float) ($stats['progress'] ?? 0)));
    ?>

    <style>
        /* Home page styles use the shared public layout design tokens. */
        .home-page {
            --home-blue: var(--brand-blue, #1769aa);
            --home-navy: var(--brand-navy, #102b46);
            --home-orange: var(--brand-orange, #ef6b3d);
            --home-soft: var(--surface-soft, #f5f8fb);
            --home-line: var(--line, #e5ebf1);
            color: var(--ink, #142536);
        }

        .home-page section[id] {
            scroll-margin-top: 104px;
        }

        .home-hero {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            padding: clamp(38px, 5vw, 70px) 0 clamp(34px, 4vw, 54px);
            background:
                radial-gradient(ellipse at 78% 8%, rgba(23, 105, 170, .09), transparent 34%),
                radial-gradient(ellipse at 5% 5%, rgba(239, 107, 61, .09), transparent 30%),
                #fff;
        }

        .home-hero::after {
            position: absolute;
            z-index: -1;
            right: -140px;
            bottom: -240px;
            width: 520px;
            height: 520px;
            border: 1px solid rgba(23, 105, 170, .08);
            border-radius: 50%;
            box-shadow: 0 0 0 55px rgba(23, 105, 170, .025), 0 0 0 110px rgba(23, 105, 170, .018);
            content: "";
            pointer-events: none;
        }

        .home-hero-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(300px, .95fr);
            align-items: center;
            gap: clamp(30px, 5vw, 72px);
        }

        .home-hero-copy {
            min-width: 0;
        }

        .home-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 8px 12px;
            border: 1px solid rgba(23, 105, 170, .13);
            border-radius: 100px;
            background: rgba(255, 255, 255, .8);
            color: var(--home-blue);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .11em;
            text-transform: uppercase;
        }

        .home-eyebrow i {
            color: var(--home-orange);
            font-size: 13px;
        }

        .home-hero-title {
            max-width: 720px;
            margin: 22px 0 18px;
            color: var(--home-navy);
            font: 800 clamp(2.55rem, 5.2vw, 4.65rem)/1.04 var(--font-heading, "Manrope", sans-serif);
            letter-spacing: -.065em;
            text-wrap: balance;
        }

        .home-hero-title em {
            color: var(--home-orange);
            font-style: normal;
        }

        .home-hero-description {
            max-width: 590px;
            margin: 0;
            color: var(--muted, #68798a);
            font-size: clamp(.95rem, 1.15vw, 1.06rem);
            line-height: 1.9;
        }

        .home-hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 11px;
            margin-top: 27px;
        }

        .home-trust-points {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 18px;
            margin-top: 25px;
        }

        .home-trust-point {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--muted, #68798a);
            font-size: 11px;
            font-weight: 700;
        }

        .home-trust-point i {
            color: var(--success, #15966b);
            font-size: 14px;
        }

        .home-media-card {
            position: relative;
            min-width: 0;
            aspect-ratio: 5 / 4;
            overflow: hidden;
            border: 7px solid #fff;
            border-radius: clamp(20px, 2.4vw, 32px);
            background: #172b3d;
            box-shadow: var(--shadow-lg, 0 24px 70px rgba(16, 43, 70, .14));
        }

        .home-media,
        .home-media-slider,
        .home-media-slide,
        .home-media-video,
        .home-media-youtube {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
        }

        .home-media-slide {
            opacity: 0;
            transition: opacity .7s ease;
        }

        .home-media-slide.is-active {
            opacity: 1;
        }

        .home-media-slide img,
        .home-media-video {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .home-media-youtube {
            overflow: hidden;
            pointer-events: none;
        }

        .home-media-youtube iframe {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100%;
            height: 100%;
            max-width: none;
            border: 0;
            transform: translate(-50%, -50%);
            pointer-events: none;
        }

        .home-media-shade {
            position: absolute;
            inset: 0;
            z-index: 1;
            background: linear-gradient(180deg, rgba(8, 20, 32, .02) 25%, rgba(8, 20, 32, .58) 100%);
            pointer-events: none;
        }

        .home-media-label {
            position: absolute;
            z-index: 2;
            top: 18px;
            left: 18px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 12px;
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: 100px;
            background: rgba(255, 255, 255, .92);
            color: var(--home-navy);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
            backdrop-filter: blur(12px);
        }

        .home-media-label::before {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--success, #15966b);
            content: "";
        }

        .home-media-dots {
            position: absolute;
            z-index: 3;
            top: 20px;
            right: 18px;
            display: flex;
            gap: 6px;
            padding: 8px 10px;
            border-radius: 100px;
            background: rgba(255, 255, 255, .9);
        }

        .home-media-dots button {
            width: 7px;
            height: 7px;
            padding: 0;
            border: 0;
            border-radius: 100px;
            background: #a8b3bf;
            cursor: pointer;
            transition: width .2s ease, background .2s ease;
        }

        .home-media-dots button[aria-pressed="true"] {
            width: 20px;
            background: var(--home-blue);
        }

        .home-featured-project {
            position: absolute;
            z-index: 2;
            right: 18px;
            bottom: 18px;
            left: 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            padding: 13px;
            border: 1px solid rgba(255, 255, 255, .55);
            border-radius: 17px;
            background: rgba(255, 255, 255, .96);
            box-shadow: 0 12px 32px rgba(7, 20, 34, .18);
            backdrop-filter: blur(16px);
        }

        .home-featured-thumb {
            width: 58px;
            height: 54px;
            flex: 0 0 58px;
            overflow: hidden;
            border-radius: 11px;
            background: var(--home-soft);
        }

        .home-featured-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .home-featured-info {
            flex: 1;
            min-width: 0;
        }

        .home-featured-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            margin-bottom: 4px;
        }

        .home-featured-code {
            padding: 3px 7px;
            border-radius: 5px;
            background: var(--home-navy);
            color: #fff;
            font-size: 8px;
            font-weight: 800;
            letter-spacing: .06em;
        }

        .home-featured-status {
            color: var(--home-blue);
            font-size: 8px;
            font-weight: 800;
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .home-featured-name {
            overflow: hidden;
            margin: 0;
            color: var(--home-navy);
            font: 800 12px/1.4 var(--font-heading, sans-serif);
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .home-featured-progress {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 7px;
        }

        .home-progress-track {
            height: 5px;
            flex: 1;
            overflow: hidden;
            border-radius: 20px;
            background: #e8edf2;
        }

        .home-progress-track span {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, var(--home-blue), var(--home-orange));
        }

        .home-featured-percent {
            color: var(--home-navy);
            font-size: 10px;
            font-weight: 800;
        }

        .home-featured-link {
            display: grid;
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            place-items: center;
            border-radius: 50%;
            background: var(--home-navy);
            color: #fff;
            transition: transform .2s ease, background .2s ease;
        }

        .home-featured-link:hover {
            transform: translate(2px, -2px);
            background: var(--home-blue);
            color: #fff;
        }

        .home-media-placeholder {
            position: absolute;
            inset: 0;
            display: grid;
            place-content: center;
            justify-items: center;
            gap: 8px;
            color: rgba(255, 255, 255, .8);
            text-align: center;
        }

        .home-media-placeholder i {
            font-size: 42px;
        }

        .home-stats {
            padding: 8px 0 clamp(54px, 7vw, 88px);
            background: #fff;
        }

        .home-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px;
        }

        .home-stat {
            min-width: 0;
            padding: 21px;
            border: 1px solid var(--home-line);
            border-radius: var(--radius, 18px);
            background: #fff;
            box-shadow: var(--shadow-sm, 0 4px 16px rgba(16, 43, 70, .05));
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .home-stat:hover {
            transform: translateY(-4px);
            border-color: rgba(23, 105, 170, .25);
            box-shadow: var(--shadow-md);
        }

        .home-stat-icon {
            display: grid;
            width: 38px;
            height: 38px;
            margin-bottom: 17px;
            place-items: center;
            border-radius: 12px;
            background: #eaf3fb;
            color: var(--home-blue);
            font-size: 17px;
        }

        .home-stat-number {
            display: block;
            color: var(--home-navy);
            font: 800 clamp(1.65rem, 2.5vw, 2.2rem)/1.1 var(--font-heading, sans-serif);
            letter-spacing: -.05em;
        }

        .home-stat-number small {
            color: var(--home-orange);
            font-size: .58em;
        }

        .home-stat-label {
            display: block;
            margin-top: 7px;
            color: var(--ink-soft, #34485b);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .home-stat-note {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 10px;
        }

        .home-overview-card {
            height: 100%;
            min-width: 0;
            padding: clamp(17px, 2vw, 25px);
            border: 1px solid var(--home-line);
            border-radius: var(--radius, 18px);
            background: #fff;
            box-shadow: var(--shadow-sm);
        }

        .home-card-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 10px;
            padding: 6px 9px;
            border-radius: 100px;
            background: #eaf3fb;
            color: var(--home-blue);
            font-size: 8px;
            font-weight: 800;
            letter-spacing: .09em;
            text-transform: uppercase;
        }

        .home-overview-card h3 {
            margin: 0;
            color: var(--home-navy);
            font: 800 17px/1.4 var(--font-heading, sans-serif);
        }

        .home-overview-card .home-sub {
            margin: 5px 0 0;
            color: var(--muted);
            font-size: 11px;
        }

        .home-chart-wrap {
            position: relative;
            width: 100%;
            height: 310px;
            margin-top: 17px;
        }

        .home-project-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .home-project-card {
            display: flex;
            min-width: 0;
            overflow: hidden;
            flex-direction: column;
            border: 1px solid var(--home-line);
            border-radius: var(--radius-lg, 26px);
            background: #fff;
            color: inherit;
            box-shadow: var(--shadow-sm);
            transition: transform .28s ease, box-shadow .28s ease, border-color .28s ease;
        }

        .home-project-card:hover {
            transform: translateY(-5px);
            border-color: rgba(23, 105, 170, .25);
            color: inherit;
            box-shadow: var(--shadow-md);
        }

        .home-project-cover {
            position: relative;
            overflow: hidden;
            aspect-ratio: 16 / 10;
            background: #edf2f7;
        }

        .home-project-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .5s ease;
        }

        .home-project-card:hover .home-project-cover img {
            transform: scale(1.045);
        }

        .home-project-placeholder {
            display: grid;
            width: 100%;
            height: 100%;
            place-items: center;
            color: #91a0ae;
            font-size: 34px;
        }

        .home-project-code,
        .home-project-status {
            position: absolute;
            top: 12px;
            max-width: calc(50% - 18px);
            overflow: hidden;
            padding: 6px 9px;
            border-radius: 100px;
            font-size: 8px;
            font-weight: 800;
            letter-spacing: .05em;
            text-overflow: ellipsis;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .home-project-code {
            left: 12px;
            background: rgba(255, 255, 255, .95);
            color: var(--home-navy);
        }

        .home-project-status {
            right: 12px;
            background: var(--home-blue);
            color: #fff;
        }

        .home-project-body {
            display: flex;
            flex: 1;
            flex-direction: column;
            padding: 19px;
        }

        .home-project-name {
            margin: 0 0 19px;
            color: var(--home-navy);
            font: 800 14px/1.55 var(--font-heading, sans-serif);
            overflow-wrap: anywhere;
        }

        .home-project-progress {
            margin-top: auto;
        }

        .home-project-progress-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 8px;
        }

        .home-project-progress-top span:first-child {
            color: var(--muted);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .home-project-progress-top span:last-child {
            color: var(--home-navy);
            font-size: 13px;
            font-weight: 800;
        }

        .home-project-track {
            height: 6px;
            overflow: hidden;
            border-radius: 20px;
            background: #e9eef3;
        }

        .home-project-track span {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, var(--home-blue), var(--home-orange));
        }

        .home-journal-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .home-journal-card {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            min-width: 0;
            padding: 17px;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: var(--radius, 18px);
            background: rgba(255, 255, 255, .045);
            color: #fff;
            transition: transform .2s ease, border-color .2s ease, background .2s ease;
        }

        .home-journal-card:hover {
            transform: translateY(-3px);
            border-color: rgba(239, 107, 61, .5);
            background: rgba(255, 255, 255, .08);
            color: #fff;
        }

        .home-journal-date {
            min-width: 51px;
            padding: 9px 5px;
            border-radius: 12px;
            background: rgba(239, 107, 61, .15);
            text-align: center;
        }

        .home-journal-day {
            display: block;
            color: #ffad8f;
            font: 800 20px/1 var(--font-heading, sans-serif);
        }

        .home-journal-month {
            display: block;
            margin-top: 5px;
            color: #b9c8d6;
            font-size: 8px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .home-journal-body {
            flex: 1;
            min-width: 0;
        }

        .home-journal-title {
            margin: 1px 0 7px;
            color: #fff;
            font: 800 12px/1.55 var(--font-heading, sans-serif);
            overflow-wrap: anywhere;
        }

        .home-journal-meta {
            color: #b9c8d6;
            font-size: 10px;
            line-height: 1.7;
        }

        .home-journal-meta strong {
            color: #fff;
        }

        .home-journal-arrow {
            flex: 0 0 auto;
            color: #a9b9c8;
            transition: transform .2s ease, color .2s ease;
        }

        .home-journal-card:hover .home-journal-arrow {
            transform: translate(2px, -2px);
            color: #ffad8f;
        }

        .home-empty {
            grid-column: 1 / -1;
            padding: 32px 20px;
            border: 1px dashed #cbd6e0;
            border-radius: var(--radius, 18px);
            background: var(--surface-soft, #f5f8fb);
            color: var(--muted);
            font-size: 13px;
            text-align: center;
        }

        @media (max-width: 991.98px) {
            .home-hero-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 30px;
            }

            .home-hero-copy {
                max-width: 760px;
            }

            .home-media-card {
                width: min(100%, 760px);
                margin-inline: auto;
                aspect-ratio: 16 / 9;
            }

            .home-stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .home-project-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 767.98px) {
            .home-page section[id] {
                scroll-margin-top: 88px;
            }

            .home-hero {
                padding: 30px 0 27px;
            }

            .home-hero-grid {
                gap: 23px;
            }

            .home-hero-title {
                margin-top: 16px;
                font-size: clamp(2.35rem, 9vw, 3.4rem);
                letter-spacing: -.06em;
            }

            .home-hero-description {
                font-size: 13px;
            }

            .home-hero-actions {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 9px;
                margin-top: 20px;
            }

            .home-hero-actions a {
                min-height: 46px;
                padding-inline: 11px;
                font-size: 9px;
            }

            .home-trust-points {
                gap: 9px 13px;
                margin-top: 18px;
            }

            .home-trust-point {
                font-size: 10px;
            }

            .home-media-card {
                aspect-ratio: 4 / 3;
                border-width: 5px;
                border-radius: 22px;
            }

            .home-media-label {
                top: 11px;
                left: 11px;
                padding: 7px 9px;
                font-size: 8px;
            }

            .home-media-dots {
                top: 11px;
                right: 11px;
            }

            .home-featured-project {
                right: 10px;
                bottom: 10px;
                left: 10px;
                gap: 9px;
                padding: 9px;
                border-radius: 13px;
            }

            .home-featured-thumb {
                width: 46px;
                height: 44px;
                flex-basis: 46px;
            }

            .home-featured-name {
                font-size: 10px;
            }

            .home-featured-link {
                width: 31px;
                height: 31px;
                flex-basis: 31px;
            }

            .home-stats {
                padding-bottom: 60px;
            }

            .home-stat {
                min-height: 130px;
                padding: 15px 13px;
            }

            .home-stat-icon {
                width: 32px;
                height: 32px;
                margin-bottom: 12px;
                font-size: 14px;
            }

            .home-stat-note {
                display: none;
            }

            .home-stat-number {
                font-size: 1.7rem;
            }

            .home-project-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .home-project-cover {
                aspect-ratio: 16 / 9;
            }

            .home-project-body {
                padding: 16px;
            }

            .home-journal-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .home-journal-card {
                padding: 14px;
            }

            .home-chart-wrap {
                height: 270px;
            }
        }

        @media (max-width: 420px) {
            .home-hero-actions {
                grid-template-columns: 1fr;
            }

            .home-media-card {
                aspect-ratio: 1 / 1;
            }

            .home-featured-thumb {
                width: 40px;
                height: 40px;
                flex-basis: 40px;
            }

            .home-featured-meta {
                gap: 5px;
            }

            .home-featured-status {
                font-size: 7px;
            }

            .home-featured-name {
                font-size: 9px;
            }

            .home-featured-progress {
                margin-top: 5px;
            }

            .home-stats-grid {
                gap: 9px;
            }

            .home-stat {
                min-height: 120px;
                padding: 13px 10px;
            }

            .home-stat-label {
                font-size: 9px;
                line-height: 1.45;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .home-media-slide,
            .home-media-slide img,
            .home-project-card,
            .home-project-cover img,
            .home-journal-card {
                transition: none !important;
            }
        }
    </style>

    <div class="home-page">
        
        <section class="home-hero" aria-labelledby="home-hero-heading">
            <div class="site-container">
                <div class="home-hero-grid">
                    <div class="home-hero-copy" data-reveal>
                        <span class="home-eyebrow"><i class="bi bi-buildings" aria-hidden="true"></i> Building with
                            confidence</span>
                        <h1 class="home-hero-title" id="home-hero-heading">Making every milestone <em>visible.</em></h1>
                        <p class="home-hero-description">
                            Follow the projects shaping Bangladesh National Insurance PLC. Explore published initiatives,
                            track progress and stay informed through verified project updates.
                        </p>
                        <div class="home-hero-actions">
                            <a class="btn-primary-bni" href="#projects">Explore projects <i class="bi bi-arrow-up-right"
                                    aria-hidden="true"></i></a>
                            <a class="btn-ghost-bni" href="#updates">Latest updates <i class="bi bi-journal-text"
                                    aria-hidden="true"></i></a>
                        </div>
                        <div class="home-trust-points">
                            <span class="home-trust-point"><i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                                Verified updates</span>
                            <span class="home-trust-point"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i>
                                Measurable progress</span>
                        </div>
                    </div>

                    <div class="home-media-card" data-reveal data-delay="1">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($heroVideoUrl)): ?>
                            <video class="home-media-video" autoplay muted loop playsinline preload="metadata"
                                <?php if($featureProject?->cover_image_path): ?> poster="<?php echo e(route('public.projects.cover', $featureProject->slug)); ?>" <?php endif; ?>>
                                <source src="<?php echo e($heroVideoUrl); ?>" type="video/mp4">
                            </video>
                        <?php elseif(filled($heroYoutubeId)): ?>
                            <div class="home-media-youtube">
                                <iframe
                                    src="https://www.youtube-nocookie.com/embed/<?php echo e(rawurlencode($heroYoutubeId)); ?>?autoplay=1&mute=1&controls=0&loop=1&playlist=<?php echo e(rawurlencode($heroYoutubeId)); ?>&rel=0&playsinline=1&modestbranding=1"
                                    title="BNI ProjectTrack featured video" loading="lazy"
                                    allow="autoplay; encrypted-media; picture-in-picture"
                                    referrerpolicy="strict-origin-when-cross-origin"></iframe>
                            </div>
                        <?php elseif($heroSlides->isNotEmpty()): ?>
                            <div class="home-media-slider" id="homeMediaSlider">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $heroSlides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="home-media-slide <?php echo e($index === 0 ? 'is-active' : ''); ?>"
                                        data-slide="<?php echo e($index); ?>">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($slide->cover_image_path): ?>
                                            <img src="<?php echo e(route('public.projects.cover', $slide->slug)); ?>"
                                                alt="<?php echo e($slide->name); ?>"
                                                <?php if($index > 0): ?> loading="lazy" <?php endif; ?> decoding="async">
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="home-media-placeholder">
                                <i class="bi bi-buildings" aria-hidden="true"></i>
                                <span>Project highlights will appear here.</span>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <div class="home-media-shade"></div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($heroVideoUrl) || filled($heroYoutubeId)): ?>
                            <span class="home-media-label">Project highlights</span>
                        <?php elseif($heroSlides->count() > 1): ?>
                            <div class="home-media-dots" id="homeMediaDots" role="group"
                                aria-label="Choose featured project image">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $heroSlides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <button type="button" data-dot="<?php echo e($index); ?>"
                                        aria-label="Show project image <?php echo e($index + 1); ?>"
                                        aria-pressed="<?php echo e($index === 0 ? 'true' : 'false'); ?>"></button>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($featureProject): ?>
                            <div class="home-featured-project">
                                <div class="home-featured-thumb">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($featureProject->cover_image_path): ?>
                                        <img src="<?php echo e(route('public.projects.cover', $featureProject->slug)); ?>"
                                            alt="" loading="lazy">
                                    <?php else: ?>
                                        <div class="h-100 d-grid place-items-center text-secondary">
                                            <i class="bi bi-buildings" aria-hidden="true"></i>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <div class="home-featured-info">
                                    <div class="home-featured-meta">
                                        <span class="home-featured-code"><?php echo e($featureProject->code); ?></span>
                                        <span
                                            class="home-featured-status"><?php echo e(str($featureProject->status)->replace('_', ' ')); ?></span>
                                    </div>
                                    <h2 class="home-featured-name"><?php echo e($featureProject->name); ?></h2>
                                    <div class="home-featured-progress">
                                        <div class="home-progress-track"><span
                                                style="width: <?php echo e($featureProgress); ?>%"></span></div>
                                        <span
                                            class="home-featured-percent"><?php echo e(number_format($featureProgress, 0)); ?>%</span>
                                    </div>
                                </div>
                                <a class="home-featured-link"
                                    href="<?php echo e(route('public.projects.show', $featureProject->slug)); ?>"
                                    aria-label="View project: <?php echo e($featureProject->name); ?>">
                                    <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                </a>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        
        <section class="home-stats" aria-label="Project statistics">
            <div class="site-container">
                <div class="home-stats-grid">
                    <div class="home-stat" data-reveal>
                        <span class="home-stat-icon"><i class="bi bi-buildings" aria-hidden="true"></i></span>
                        <strong class="home-stat-number"><?php echo e(number_format($totalProjects)); ?></strong>
                        <span class="home-stat-label">Published projects</span>
                        <span class="home-stat-note">Across the organisation</span>
                    </div>
                    <div class="home-stat" data-reveal data-delay="1">
                        <span class="home-stat-icon"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span>
                        <strong class="home-stat-number"><?php echo e(number_format($ongoingProjects)); ?></strong>
                        <span class="home-stat-label">Ongoing projects</span>
                        <span class="home-stat-note">Currently in progress</span>
                    </div>
                    <div class="home-stat" data-reveal data-delay="2">
                        <span class="home-stat-icon"><i class="bi bi-check2-circle" aria-hidden="true"></i></span>
                        <strong class="home-stat-number"><?php echo e(number_format($completedProjects)); ?></strong>
                        <span class="home-stat-label">Completed projects</span>
                        <span class="home-stat-note">Successfully delivered</span>
                    </div>
                    <div class="home-stat" data-reveal data-delay="3">
                        <span class="home-stat-icon"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i></span>
                        <strong class="home-stat-number"><?php echo e(number_format($averageProgress, 0)); ?><small>%</small></strong>
                        <span class="home-stat-label">Average progress</span>
                        <span class="home-stat-note">Across published projects</span>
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
                        <p class="lede">Compare project and milestone progress to understand how published initiatives
                            are moving from commitment to completion.</p>
                    </div>
                    <span class="section-meta"><span class="pulse-dot"></span> Live overview</span>
                </div>

                <div class="row g-3 g-lg-4">
                    <div class="col-12 col-xl-6" data-reveal>
                        <div class="home-overview-card">
                            <span class="home-card-eyebrow"><i class="bi bi-bar-chart-line" aria-hidden="true"></i>
                                Portfolio</span>
                            <h3>Project progress</h3>
                            <p class="home-sub">Progress across published projects.</p>
                            <div class="home-chart-wrap"><canvas id="projectProgressChart" role="img"
                                    aria-label="Project progress comparison chart"></canvas></div>
                        </div>
                    </div>
                    <div class="col-12 col-xl-6" data-reveal data-delay="1">
                        <div class="home-overview-card">
                            <span class="home-card-eyebrow"><i class="bi bi-flag" aria-hidden="true"></i>
                                Milestones</span>
                            <h3>Milestone progress</h3>
                            <p class="home-sub">Progress across published milestones.</p>
                            <div class="home-chart-wrap"><canvas id="milestoneProgressChart" role="img"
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
                    <span class="section-meta"><span class="pulse-dot"></span> Current portfolio</span>
                </div>

                <div class="home-project-grid">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php ($progress = min(100, max(0, (float) $project->progress_percentage))); ?>
                        <a class="home-project-card" href="<?php echo e(route('public.projects.show', $project->slug)); ?>"
                            data-reveal data-delay="<?php echo e($loop->index % 3); ?>">
                            <div class="home-project-cover">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($project->cover_image_path): ?>
                                    <img src="<?php echo e(route('public.projects.cover', $project->slug)); ?>"
                                        alt="<?php echo e($project->name); ?>" loading="lazy" decoding="async">
                                <?php else: ?>
                                    <div class="home-project-placeholder" aria-hidden="true"><i
                                            class="bi bi-buildings"></i></div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <span class="home-project-code"><?php echo e($project->code); ?></span>
                                <span class="home-project-status"><?php echo e(str($project->status)->replace('_', ' ')); ?></span>
                            </div>
                            <div class="home-project-body">
                                <h3 class="home-project-name"><?php echo e($project->name); ?></h3>
                                <div class="home-project-progress">
                                    <div class="home-project-progress-top">
                                        <span>Completion</span>
                                        <span><?php echo e(number_format($progress, 0)); ?>%</span>
                                    </div>
                                    <div class="home-project-track" role="progressbar"
                                        aria-label="<?php echo e($project->name); ?> completion" aria-valuemin="0"
                                        aria-valuemax="100" aria-valuenow="<?php echo e(number_format($progress, 0)); ?>">
                                        <span style="width: <?php echo e($progress); ?>%"></span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="home-empty">Project information will appear here when it is published.</div>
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
                        <p class="lede on-dark">Recent verified reports and developments, bringing the work behind each
                            project into view.</p>
                    </div>
                    <span class="section-meta on-dark"><span class="pulse-dot"></span> Latest activity</span>
                </div>

                <div class="home-journal-grid">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $updates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $update): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php ($reportDate = $update->report_date ?? $update->created_at); ?>
                        <a class="home-journal-card" href="<?php echo e(route('public.updates.show', $update)); ?>" data-reveal>
                            <div class="home-journal-date">
                                <span class="home-journal-day"><?php echo e($reportDate?->format('d') ?? '—'); ?></span>
                                <span class="home-journal-month"><?php echo e($reportDate?->format('M') ?? 'Update'); ?></span>
                            </div>
                            <div class="home-journal-body">
                                <h3 class="home-journal-title"><?php echo e($update->title); ?></h3>
                                <div class="home-journal-meta">
                                    <strong><?php echo e($update->project?->name ?? 'Project update'); ?></strong><br>
                                    <?php echo e($update->milestone?->name ?? 'Project update'); ?>

                                </div>
                            </div>
                            <i class="bi bi-arrow-up-right home-journal-arrow" aria-hidden="true"></i>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="home-empty">Verified progress updates will appear here.</div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </section>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Cover the hero area with a 16:9 YouTube iframe without horizontal overflow.
            const mediaCard = document.querySelector('.home-media-card');
            const youtubeFrame = mediaCard?.querySelector('.home-media-youtube iframe');

            if (mediaCard && youtubeFrame) {
                const fitYoutubeFrame = () => {
                    const width = mediaCard.clientWidth;
                    const height = mediaCard.clientHeight;
                    if (!width || !height) return;

                    const scale = Math.max(width / 16, height / 9);
                    youtubeFrame.style.width = `${Math.ceil(16 * scale)}px`;
                    youtubeFrame.style.height = `${Math.ceil(9 * scale)}px`;
                };

                fitYoutubeFrame();

                if ('ResizeObserver' in window) {
                    const observer = new ResizeObserver(fitYoutubeFrame);
                    observer.observe(mediaCard);
                } else {
                    window.addEventListener('resize', fitYoutubeFrame, {
                        passive: true
                    });
                }
            }

            // Accessible project image slider. It pauses when the tab is hidden.
            const slider = document.getElementById('homeMediaSlider');
            const dots = document.getElementById('homeMediaDots');

            if (slider && dots) {
                const slides = [...slider.querySelectorAll('.home-media-slide')];
                const buttons = [...dots.querySelectorAll('button')];
                let activeIndex = 0;
                let intervalId = null;

                const showSlide = (index) => {
                    if (!slides.length) return;
                    activeIndex = (index + slides.length) % slides.length;

                    slides.forEach((slide, i) => {
                        slide.classList.toggle('is-active', i === activeIndex);
                    });

                    buttons.forEach((button, i) => {
                        button.setAttribute('aria-pressed', String(i === activeIndex));
                    });
                };

                const stopSlider = () => {
                    if (intervalId) window.clearInterval(intervalId);
                    intervalId = null;
                };

                const startSlider = () => {
                    stopSlider();
                    if (document.hidden || window.matchMedia('(prefers-reduced-motion: reduce)').matches)
                        return;
                    intervalId = window.setInterval(() => showSlide(activeIndex + 1), 5500);
                };

                buttons.forEach((button, index) => {
                    button.addEventListener('click', () => {
                        showSlide(index);
                        startSlider();
                    });
                });

                document.addEventListener('visibilitychange', () => {
                    document.hidden ? stopSlider() : startSlider();
                });

                startSlider();
            }

            // Chart data is supplied by the existing controller.
            const projectLabels = <?php echo json_encode($projectChart->pluck('name')->values(), 15, 512) ?>;
            const projectValues = <?php echo json_encode($projectChart->pluck('progress_percentage')->map(fn($value) => min(100, max(0, (float) $value)))->values()) ?>;
            const milestoneLabels = <?php echo json_encode($milestoneChart->map(fn($milestone) => $milestone->name . ' · ' . ($milestone->project?->code ?? ''))->values(), 15, 512) ?>;
            const milestoneValues = <?php echo json_encode($milestoneChart->pluck('progress_percentage')->map(fn($value) => min(100, max(0, (float) $value)))->values()) ?>;

            const renderProgressChart = (canvasId, labels, values) => {
                const canvas = document.getElementById(canvasId);
                if (!canvas) return;

                if (typeof window.Chart === 'undefined') {
                    canvas.parentElement.innerHTML =
                        '<div class="h-100 d-flex align-items-center justify-content-center text-secondary small text-center">Chart library is temporarily unavailable.</div>';
                    return;
                }

                if (!labels.length) {
                    canvas.parentElement.innerHTML =
                        '<div class="h-100 d-flex align-items-center justify-content-center text-secondary small text-center">Progress data is not available yet.</div>';
                    return;
                }

                new window.Chart(canvas, {
                    type: 'bar',
                    data: {
                        labels,
                        datasets: [{
                            data: values,
                            backgroundColor: 'rgba(23, 105, 170, .82)',
                            hoverBackgroundColor: '#ef6b3d',
                            borderRadius: 6,
                            borderSkipped: false,
                            maxBarThickness: 24,
                            barPercentage: .72,
                            categoryPercentage: .8
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: {
                            duration: 550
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
                                backgroundColor: '#102b46',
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
                                    color: 'rgba(16, 43, 70, .07)'
                                },
                                border: {
                                    display: false
                                },
                                ticks: {
                                    stepSize: 20,
                                    color: '#68798a',
                                    font: {
                                        family: 'DM Sans',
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
                                    color: '#34485b',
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
            };

            renderProgressChart('projectProgressChart', projectLabels, projectValues);
            renderProgressChart('milestoneProgressChart', milestoneLabels, milestoneValues);
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('public-portal.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Herd\bni-project-track\resources\views\public-portal\home.blade.php ENDPATH**/ ?>