<!doctype html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#ffffff">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', 'BNI ProjectTrack | Building with Confidence'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', 'Explore project progress, milestones and verified updates from Bangladesh National Insurance PLC.'); ?>">
    <meta name="robots" content="<?php echo $__env->yieldContent('meta_robots', 'index, follow'); ?>">
    <?php echo $__env->yieldPushContent('meta'); ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <?php echo $__env->yieldPushContent('head'); ?>

    <style>
        :root {
            color-scheme: light;
            --brand-navy: #102b46;
            --brand-blue: #1769aa;
            --brand-blue-dark: #105487;
            --brand-orange: #ef6b3d;
            --brand-orange-soft: #fff0e9;
            --ink: #142536;
            --ink-soft: #34485b;
            --muted: #68798a;
            --muted-light: #8b99a7;
            --surface: #ffffff;
            --surface-soft: #f5f8fb;
            --surface-muted: #edf2f7;
            --line: #e5ebf1;
            --success: #15966b;
            --font-body: "DM Sans", system-ui, -apple-system, sans-serif;
            --font-heading: "Manrope", system-ui, -apple-system, sans-serif;
            --container: 1280px;
            --gutter: clamp(18px, 4vw, 48px);
            --radius-sm: 12px;
            --radius: 18px;
            --radius-lg: 26px;
            --shadow-sm: 0 4px 16px rgba(16, 43, 70, .05);
            --shadow-md: 0 14px 40px rgba(16, 43, 70, .09);
            --shadow-lg: 0 24px 70px rgba(16, 43, 70, .14);
            --ease: cubic-bezier(.2, .7, .2, 1);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 100px;
            -webkit-text-size-adjust: 100%;
        }

        body {
            min-width: 320px;
            margin: 0;
            overflow-x: clip;
            background: var(--surface);
            color: var(--ink);
            font: 400 15px/1.7 var(--font-body);
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }

        img,
        video,
        svg {
            max-width: 100%;
        }

        img {
            height: auto;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font: inherit;
        }

        a:focus-visible,
        button:focus-visible {
            outline: 3px solid rgba(23, 105, 170, .35);
            outline-offset: 3px;
        }

        ::selection {
            color: #fff;
            background: var(--brand-blue);
        }

        .site-container {
            width: min(var(--container), calc(100% - var(--gutter) * 2));
            margin-inline: auto;
        }

        .skip-link {
            position: fixed;
            z-index: 2000;
            top: 12px;
            left: 12px;
            padding: 10px 16px;
            transform: translateY(-160%);
            border-radius: 10px;
            background: var(--brand-navy);
            color: #fff;
        }

        .skip-link:focus {
            transform: translateY(0);
        }

        /* Header and primary navigation */
        .site-header {
            position: sticky;
            z-index: 1030;
            top: 0;
            border-bottom: 1px solid rgba(16, 43, 70, .07);
            background: rgba(255, 255, 255, .9);
            -webkit-backdrop-filter: blur(18px);
            backdrop-filter: blur(18px);
            transition: box-shadow .25s ease, background .25s ease;
        }

        .site-header.is-scrolled {
            background: rgba(255, 255, 255, .97);
            box-shadow: 0 8px 30px rgba(16, 43, 70, .08);
        }

        .site-nav {
            min-height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 26px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            flex: 0 1 auto;
        }

        .brand-mark {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            flex: 0 0 48px;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 15px;
            background: #fff;
            box-shadow: var(--shadow-sm);
        }

        .brand-mark img {
            width: 100%;
            height: 100%;
            padding: 5px;
            object-fit: contain;
        }

        .brand-copy {
            display: block;
            min-width: 0;
        }

        .brand-name {
            display: block;
            color: var(--brand-navy);
            font: 800 17px/1.2 var(--font-heading);
            letter-spacing: -.45px;
        }

        .brand-caption {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .075em;
            line-height: 1.35;
            text-transform: uppercase;
        }

        .site-links {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .site-links a {
            display: inline-flex;
            align-items: center;
            min-height: 42px;
            padding: 9px 14px;
            border-radius: 100px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
            transition: color .2s ease, background .2s ease;
        }

        .site-links a:hover {
            background: var(--surface-soft);
            color: var(--brand-blue);
        }

        .site-links a.active {
            background: #eaf3fb;
            color: var(--brand-blue-dark);
        }

        .header-cta {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 46px;
            padding: 0 19px;
            border: 1px solid var(--brand-navy);
            border-radius: 100px;
            background: var(--brand-navy);
            color: #fff;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
            transition: transform .2s ease, background .2s ease, border-color .2s ease;
        }

        .header-cta:hover {
            transform: translateY(-2px);
            border-color: var(--brand-blue);
            background: var(--brand-blue);
            color: #fff;
        }

        .navbar-toggler {
            width: 46px;
            height: 44px;
            display: none;
            place-items: center;
            border: 1px solid var(--line);
            border-radius: 13px;
            color: var(--brand-navy);
            background: #fff;
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 4px rgba(23, 105, 170, .1);
        }

        /* Reusable content styles */
        .kicker {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--brand-blue);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        .kicker::before {
            width: 22px;
            height: 2px;
            border-radius: 2px;
            background: var(--brand-orange);
            content: "";
        }

        .kicker.on-dark {
            color: #9bc9ed;
        }

        .display-heading {
            margin: 12px 0 0;
            color: var(--brand-navy);
            font: 800 clamp(2rem, 4.4vw, 3.6rem)/1.12 var(--font-heading);
            letter-spacing: -.055em;
            text-wrap: balance;
        }

        .display-heading em {
            color: var(--brand-orange);
            font-style: normal;
        }

        .display-heading.on-dark {
            color: #fff;
        }

        .lede {
            max-width: 650px;
            margin: 17px 0 0;
            color: var(--muted);
            font-size: clamp(.95rem, 1.2vw, 1.05rem);
            line-height: 1.85;
        }

        .lede.on-dark {
            color: #b9c8d6;
        }

        .section-space {
            padding-block: clamp(64px, 8vw, 112px);
        }

        .section-soft {
            background: var(--surface-soft);
        }

        .section-dark {
            position: relative;
            overflow: hidden;
            background: var(--brand-navy);
            color: #fff;
        }

        .section-dark::before {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 8% 8%, rgba(239, 107, 61, .16), transparent 35%),
                radial-gradient(circle at 92% 88%, rgba(75, 160, 220, .16), transparent 40%);
            content: "";
            pointer-events: none;
        }

        .section-dark>.site-container {
            position: relative;
            z-index: 1;
        }

        .section-topline {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 28px;
            margin-bottom: 42px;
        }

        .section-meta {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 9px 14px;
            border: 1px solid var(--line);
            border-radius: 100px;
            background: #fff;
            color: var(--muted);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .section-meta.on-dark {
            border-color: rgba(255, 255, 255, .12);
            background: rgba(255, 255, 255, .08);
            color: #c4d1dc;
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--success);
            box-shadow: 0 0 0 5px rgba(21, 150, 107, .13);
        }

        .btn-primary-bni,
        .btn-ghost-bni {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 48px;
            padding: 0 21px;
            border-radius: 100px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .055em;
            text-transform: uppercase;
            transition: transform .2s ease, color .2s ease, background .2s ease, border-color .2s ease;
        }

        .btn-primary-bni {
            border: 1px solid var(--brand-navy);
            background: var(--brand-navy);
            color: #fff;
            box-shadow: var(--shadow-sm);
        }

        .btn-primary-bni:hover {
            transform: translateY(-2px);
            border-color: var(--brand-blue);
            background: var(--brand-blue);
            color: #fff;
        }

        .btn-ghost-bni {
            border: 1px solid var(--line);
            background: #fff;
            color: var(--brand-navy);
        }

        .btn-ghost-bni:hover {
            transform: translateY(-2px);
            border-color: var(--brand-blue);
            color: var(--brand-blue);
        }

        .empty-state {
            grid-column: 1 / -1;
            padding: 42px 24px;
            border: 1px dashed #cbd6e0;
            border-radius: var(--radius);
            background: var(--surface-soft);
            color: var(--muted);
            text-align: center;
        }

        /* Footer */
        .site-footer {
            padding: clamp(58px, 7vw, 88px) 0 calc(38px + env(safe-area-inset-bottom));
            border-top: 1px solid var(--line);
            background: #f7f9fc;
            color: var(--muted);
        }

        .footer-headline {
            max-width: 760px;
            margin: 0;
            color: var(--brand-navy);
            font: 800 clamp(2.25rem, 5vw, 4.3rem)/1.06 var(--font-heading);
            letter-spacing: -.06em;
            text-wrap: balance;
        }

        .footer-headline em {
            color: var(--brand-orange);
            font-style: normal;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(150px, .8fr) minmax(150px, .8fr);
            gap: clamp(28px, 5vw, 64px);
            margin-top: 50px;
            padding: 40px 0;
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
        }

        .footer-heading {
            margin: 0 0 16px;
            color: var(--brand-navy);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .footer-note {
            max-width: 440px;
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.9;
        }

        .footer-links {
            display: grid;
            gap: 10px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .footer-links a {
            color: var(--muted);
            font-size: 13px;
            transition: color .2s ease;
        }

        .footer-links a:hover {
            color: var(--brand-blue);
        }

        .footer-bottom {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 12px 24px;
            padding-top: 22px;
            color: var(--muted-light);
            font-size: 11px;
        }

        /* Mobile quick navigation */
        .app-nav {
            display: none;
        }

        /* Entrance motion is opt-in through data-reveal */
        [data-reveal] {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity .65s var(--ease), transform .65s var(--ease);
        }

        [data-reveal].is-visible {
            opacity: 1;
            transform: none;
        }

        [data-reveal][data-delay="1"] {
            transition-delay: .08s;
        }

        [data-reveal][data-delay="2"] {
            transition-delay: .16s;
        }

        [data-reveal][data-delay="3"] {
            transition-delay: .24s;
        }

        @media (max-width: 991.98px) {
            .site-nav {
                min-height: 74px;
                gap: 14px;
            }

            .navbar-toggler {
                display: grid;
                flex: 0 0 auto;
            }

            .site-nav>.navbar-collapse {
                position: absolute;
                top: calc(100% + 1px);
                right: 0;
                left: 0;
                width: 100%;
                padding: 0 var(--gutter) 16px;
                border-bottom: 1px solid var(--line);
                background: rgba(255, 255, 255, .98);
                box-shadow: 0 18px 28px rgba(16, 43, 70, .08);
            }

            .site-links {
                display: flex;
                align-items: stretch;
                flex-direction: column;
                gap: 3px;
                padding-top: 14px;
            }

            .site-links a {
                width: 100%;
                justify-content: flex-start;
                min-height: 46px;
                padding-inline: 14px;
                border-radius: 12px;
            }

            .header-cta {
                width: 100%;
                margin-top: 10px;
            }

            .footer-grid {
                grid-template-columns: 1.5fr 1fr;
            }

            .footer-grid>div:first-child {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 767.98px) {
            :root {
                --gutter: 20px;
            }

            html {
                scroll-padding-top: 82px;
            }

            body {
                padding-bottom: calc(88px + env(safe-area-inset-bottom));
            }

            .site-nav {
                min-height: 72px;
            }

            .brand {
                gap: 10px;
                max-width: calc(100% - 58px);
            }

            .brand-mark {
                width: 44px;
                height: 44px;
                flex-basis: 44px;
                border-radius: 13px;
            }

            .brand-name {
                font-size: 16px;
            }

            .brand-caption {
                max-width: min(65vw, 280px);
                overflow: hidden;
                font-size: 8px;
                letter-spacing: .045em;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .navbar-toggler {
                width: 44px;
                height: 42px;
                border-radius: 12px;
            }

            .section-space {
                padding-block: 62px;
            }

            .section-topline {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
                margin-bottom: 28px;
            }

            .section-meta {
                white-space: normal;
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 28px 20px;
                margin-top: 36px;
                padding: 30px 0;
            }

            .footer-grid>div:first-child {
                grid-column: 1 / -1;
            }

            .footer-bottom {
                flex-direction: column;
                gap: 7px;
            }

            .app-nav {
                position: fixed;
                z-index: 1040;
                right: max(12px, env(safe-area-inset-right));
                bottom: calc(10px + env(safe-area-inset-bottom));
                left: max(12px, env(safe-area-inset-left));
                display: block;
                padding: 7px;
                border: 1px solid rgba(16, 43, 70, .09);
                border-radius: 22px;
                background: rgba(255, 255, 255, .94);
                -webkit-backdrop-filter: blur(20px);
                backdrop-filter: blur(20px);
                box-shadow: 0 12px 36px rgba(16, 43, 70, .15);
            }

            .app-nav-inner {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 4px;
            }

            .app-nav a {
                min-width: 0;
                display: flex;
                align-items: center;
                flex-direction: column;
                justify-content: center;
                gap: 3px;
                min-height: 54px;
                padding: 5px 2px;
                border-radius: 14px;
                color: #718092;
                font-size: 9px;
                font-weight: 800;
                line-height: 1.2;
                text-align: center;
                text-transform: uppercase;
                transition: color .2s ease, background .2s ease;
            }

            .app-nav a i {
                font-size: 19px;
                line-height: 1.2;
            }

            .app-nav a.active {
                background: #eaf3fb;
                color: var(--brand-blue-dark);
            }
        }

        @media (max-width: 390px) {
            :root {
                --gutter: 16px;
            }

            .brand {
                gap: 8px;
            }

            .brand-name {
                font-size: 15px;
            }

            .brand-caption {
                max-width: 190px;
                font-size: 7px;
            }

            .footer-grid {
                grid-template-columns: 1fr;
            }

            .footer-grid>div:first-child {
                grid-column: auto;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }

            [data-reveal] {
                opacity: 1;
                transform: none;
            }
        }
    </style>
</head>

<body>
    <a class="skip-link" href="#main-content">Skip to content</a>

    <header class="site-header" id="siteHeader">
        <nav class="site-container site-nav navbar navbar-expand-lg p-0" aria-label="Main navigation">
            <a class="brand" href="<?php echo e(route('public.home')); ?>" aria-label="BNI ProjectTrack home">
                <span class="brand-mark">
                    <img src="https://bniplc.com/website/assets/images/common/bnic_logo.png"
                        alt="Bangladesh National Insurance PLC logo">
                </span>
                <span class="brand-copy">
                    <span class="brand-name">ProjectTrack</span>
                    <span class="brand-caption">Bangladesh National Insurance PLC</span>
                </span>
            </a>

            <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#publicNavigation" aria-controls="publicNavigation" aria-expanded="false"
                aria-label="Toggle navigation">
                <i class="bi bi-list fs-4" aria-hidden="true"></i>
            </button>

            <div class="collapse navbar-collapse flex-grow-0" id="publicNavigation">
                <ul class="site-links navbar-nav">
                    <li><a href="<?php echo e(route('public.home')); ?>" data-nav-link="home">Home</a></li>
                    <li><a href="<?php echo e(route('public.home')); ?>#projects" data-nav-link="projects">Projects</a></li>
                    <li><a href="<?php echo e(route('public.home')); ?>#updates" data-nav-link="updates">Journal</a></li>
                </ul>
                <a class="header-cta ms-lg-3" href="<?php echo e(route('login')); ?>">
                    Staff portal <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                </a>
            </div>
        </nav>
    </header>

    <main id="main-content" tabindex="-1">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="site-footer">
        <div class="site-container">
            <h2 class="footer-headline" data-reveal>Progress,<br>made <em>visible.</em></h2>

            <div class="footer-grid">
                <div>
                    <h3 class="footer-heading">BNI ProjectTrack</h3>
                    <p class="footer-note">
                        A transparent window into the initiatives shaping Bangladesh National Insurance PLC —
                        milestones, verified updates and progress brought together in one place.
                    </p>
                </div>

                <div>
                    <h3 class="footer-heading">Explore</h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo e(route('public.home')); ?>">Home</a></li>
                        <li><a href="<?php echo e(route('public.home')); ?>#projects">Projects</a></li>
                        <li><a href="<?php echo e(route('public.home')); ?>#updates">Progress journal</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="footer-heading">Access</h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo e(route('login')); ?>">Staff portal</a></li>
                        <li><a href="#main-content">Back to top</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <span>© <?php echo e(date('Y')); ?> Bangladesh National Insurance PLC. All rights reserved.</span>
                <span>Public project progress information</span>
            </div>
        </div>
    </footer>

    <nav class="app-nav" aria-label="Quick mobile navigation">
        <div class="app-nav-inner">
            <a href="<?php echo e(route('public.home')); ?>" data-mobile-nav="home">
                <i class="bi bi-house-door" aria-hidden="true"></i><span>Home</span>
            </a>
            <a href="<?php echo e(route('public.home')); ?>#projects" data-mobile-nav="projects">
                <i class="bi bi-buildings" aria-hidden="true"></i><span>Projects</span>
            </a>
            <a href="<?php echo e(route('public.home')); ?>#updates" data-mobile-nav="updates">
                <i class="bi bi-journal-text" aria-hidden="true"></i><span>Journal</span>
            </a>
            <a href="<?php echo e(route('login')); ?>">
                <i class="bi bi-shield-lock" aria-hidden="true"></i><span>Portal</span>
            </a>
        </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const header = document.getElementById('siteHeader');
            const updateHeader = () => header?.classList.toggle('is-scrolled', window.scrollY > 8);
            updateHeader();
            window.addEventListener('scroll', updateHeader, {
                passive: true
            });

            // Reveal elements only when motion is allowed.
            const revealItems = document.querySelectorAll('[data-reveal]');
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            if ('IntersectionObserver' in window && !reduceMotion) {
                const revealObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.08,
                    rootMargin: '0px 0px -24px 0px'
                });

                revealItems.forEach(item => revealObserver.observe(item));
            } else {
                revealItems.forEach(item => item.classList.add('is-visible'));
            }

            // Keep the desktop and mobile section links in sync.
            const navLinks = [...document.querySelectorAll('[data-nav-link], [data-mobile-nav]')];
            const setActive = key => {
                navLinks.forEach(link => {
                    const active = (link.dataset.navLink || link.dataset.mobileNav) === key;
                    link.classList.toggle('active', active);
                    if (active && link.hasAttribute('data-nav-link')) {
                        link.setAttribute('aria-current', 'location');
                    } else if (link.hasAttribute('data-nav-link')) {
                        link.removeAttribute('aria-current');
                    }
                });
            };

            const sections = ['projects', 'updates', 'about']
                .map(id => document.getElementById(id))
                .filter(Boolean);

            if ('IntersectionObserver' in window && sections.length) {
                const sectionObserver = new IntersectionObserver(entries => {
                    const visible = entries
                        .filter(entry => entry.isIntersecting)
                        .sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];

                    if (visible) setActive(visible.target.id);
                }, {
                    rootMargin: '-20% 0px -62% 0px',
                    threshold: [0, .15, .35, .6]
                });

                sections.forEach(section => sectionObserver.observe(section));
            }

            // Home is active when the page is at the top or has no section hash.
            const syncHash = () => {
                const id = window.location.hash.replace('#', '');
                setActive(['projects', 'updates', 'about'].includes(id) ? id : 'home');
            };
            syncHash();
            window.addEventListener('hashchange', syncHash);

            // Close the mobile menu after a navigation item is selected.
            document.querySelectorAll('#publicNavigation a').forEach(link => {
                link.addEventListener('click', () => {
                    const menu = document.getElementById('publicNavigation');
                    if (menu?.classList.contains('show') && window.bootstrap) {
                        window.bootstrap.Collapse.getOrCreateInstance(menu).hide();
                    }
                });
            });
        });
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html>
<?php /**PATH D:\Herd\bni-project-track\resources\views\public-portal\layout.blade.php ENDPATH**/ ?>