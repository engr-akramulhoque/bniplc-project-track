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

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <?php echo $__env->yieldPushContent('head'); ?>

    <style>
        :root {
            --bg: #fff;
            --bg-soft: #f7f8fa;
            --bg-muted: #eef1f4;
            --surface: #fff;
            --ink: #101820;
            --ink-soft: #344054;
            --muted: #667085;
            --muted-light: #98a2b3;
            --line: rgba(16, 24, 32, .09);
            --accent: #f36b3f;
            --accent-light: #ff946b;
            --accent-soft: rgba(243, 107, 63, .11);
            --success: #12a875;
            --font-body: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            --font-heading: 'Sora', system-ui, -apple-system, sans-serif;
            --radius-sm: 10px;
            --radius: 16px;
            --radius-lg: 24px;
            --radius-xl: 30px;
            --container: 1320px;
            --gutter: clamp(18px, 3.2vw, 44px);
            --shadow-sm: 0 2px 10px rgba(16, 24, 32, .05);
            --shadow-md: 0 14px 36px rgba(16, 24, 32, .10);
            --shadow-lg: 0 28px 70px rgba(16, 24, 32, .16);
            --ease: cubic-bezier(.2, .7, .2, 1);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
            -webkit-text-size-adjust: 100%
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font: 400 14px/1.65 var(--font-body);
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden
        }

        img,
        video {
            display: block;
            max-width: 100%
        }

        a {
            color: inherit;
            text-decoration: none
        }

        button {
            font: inherit
        }

        ::selection {
            background: var(--accent);
            color: #fff
        }

        .site-container {
            width: min(var(--container), calc(100% - var(--gutter)*2));
            margin-inline: auto
        }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, .88);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-bottom: 1px solid var(--line);
            transition: background .25s, box-shadow .25s
        }

        .site-header.is-scrolled {
            background: rgba(255, 255, 255, .97);
            box-shadow: 0 8px 28px rgba(16, 24, 32, .07)
        }

        .site-nav {
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 22px
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            min-width: 0
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            border-radius: 13px;
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            color: #fff;
            font: 800 12px var(--font-heading);
            box-shadow: 0 7px 18px rgba(243, 107, 63, .25)
        }

        .brand-name {
            display: block;
            color: var(--ink);
            font: 700 15px/1.2 var(--font-heading)
        }

        .brand-caption {
            display: block;
            margin-top: 4px;
            color: var(--muted-light);
            font-size: 8px;
            font-weight: 800;
            letter-spacing: 1.1px;
            text-transform: uppercase
        }

        .site-links {
            display: flex;
            align-items: center;
            gap: 4px;
            margin: 0;
            padding: 0;
            list-style: none
        }

        .site-links a {
            display: block;
            padding: 9px 14px;
            border-radius: 100px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
            transition: background .2s, color .2s
        }

        .site-links a:hover,
        .site-links a.active {
            background: var(--bg-muted);
            color: var(--ink)
        }

        .site-links a.active {
            background: var(--ink);
            color: #fff
        }

        .header-cta {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 11px 17px;
            border-radius: 100px;
            background: var(--ink);
            color: #fff;
            font-size: 11px;
            font-weight: 800;
            transition: transform .2s, background .2s
        }

        .header-cta:hover {
            background: var(--accent);
            color: #fff;
            transform: translateY(-1px)
        }

        .navbar-toggler {
            padding: 6px 10px;
            border: 1px solid var(--line);
            border-radius: 10px;
            color: var(--ink)
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 3px var(--accent-soft)
        }

        .kicker {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--accent);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase
        }

        .kicker:before {
            width: 22px;
            height: 2px;
            border-radius: 2px;
            background: currentColor;
            content: ""
        }

        .kicker.on-dark {
            color: var(--accent-light)
        }

        .display-heading {
            margin: 12px 0 0;
            color: var(--ink);
            font: 800 clamp(30px, 4vw, 52px)/1.1 var(--font-heading);
            letter-spacing: -1.7px
        }

        .display-heading em {
            color: var(--accent);
            font-style: normal
        }

        .display-heading.on-dark {
            color: #fff
        }

        .lede {
            max-width: 590px;
            margin: 15px 0 0;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.85
        }

        .lede.on-dark {
            color: #aab3c0
        }

        .section-space {
            padding: clamp(64px, 8vw, 108px) 0
        }

        .section-soft {
            background: var(--bg-soft)
        }

        .section-dark {
            position: relative;
            overflow: hidden;
            background: #101820;
            color: #fff
        }

        .section-dark:before {
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 12% 10%, rgba(243, 107, 63, .13), transparent 40%), radial-gradient(circle at 90% 90%, rgba(79, 209, 181, .08), transparent 45%);
            content: "";
            pointer-events: none
        }

        .section-dark>.site-container {
            position: relative;
            z-index: 1
        }

        .section-topline {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 28px;
            margin-bottom: 44px
        }

        .section-meta {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 8px 13px;
            border-radius: 100px;
            background: var(--bg-muted);
            color: var(--muted);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.1px;
            text-transform: uppercase;
            white-space: nowrap
        }

        .section-meta.on-dark {
            background: rgba(255, 255, 255, .09);
            color: #aab3c0
        }

        .pulse-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--success);
            box-shadow: 0 0 0 5px rgba(18, 168, 117, .12)
        }

        .btn-primary-bni,
        .btn-ghost-bni {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 20px;
            border-radius: 100px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .07em;
            text-transform: uppercase;
            transition: transform .2s, background .2s, border-color .2s
        }

        .btn-primary-bni {
            background: var(--ink);
            color: #fff;
            box-shadow: var(--shadow-sm)
        }

        .btn-primary-bni:hover {
            background: var(--accent);
            color: #fff;
            transform: translateY(-2px)
        }

        .btn-ghost-bni {
            border: 1px solid var(--line);
            background: #fff;
            color: var(--ink)
        }

        .btn-ghost-bni:hover {
            border-color: var(--ink);
            color: var(--ink);
            transform: translateY(-2px)
        }

        .empty-state {
            grid-column: 1/-1;
            padding: 38px 24px;
            border: 1px dashed var(--line);
            border-radius: var(--radius);
            background: var(--bg-soft);
            color: var(--muted);
            text-align: center
        }

        .site-footer {
            padding: 82px 0 120px;
            border-top: 1px solid var(--line);
            background: var(--bg-soft);
            color: var(--muted)
        }

        .footer-headline {
            max-width: 720px;
            margin: 0;
            color: var(--ink);
            font: 800 clamp(36px, 5vw, 64px)/1.05 var(--font-heading);
            letter-spacing: -2px
        }

        .footer-headline em {
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-style: normal
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 48px;
            margin-top: 52px;
            padding: 44px 0;
            border-top: 1px solid var(--line)
        }

        .footer-heading {
            margin: 0 0 16px;
            color: var(--ink);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase
        }

        .footer-note {
            max-width: 400px;
            margin: 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.9
        }

        .footer-links {
            display: grid;
            gap: 10px;
            margin: 0;
            padding: 0;
            list-style: none
        }

        .footer-links a {
            color: var(--muted);
            font-size: 12px;
            transition: color .2s
        }

        .footer-links a:hover {
            color: var(--accent)
        }

        .footer-bottom {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 12px;
            padding-top: 22px;
            border-top: 1px solid var(--line);
            color: var(--muted-light);
            font-size: 10px
        }

        .app-nav {
            display: none
        }

        [data-reveal] {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity .65s var(--ease), transform .65s var(--ease)
        }

        [data-reveal].is-visible {
            opacity: 1;
            transform: none
        }

        [data-reveal][data-delay="1"] {
            transition-delay: .08s
        }

        [data-reveal][data-delay="2"] {
            transition-delay: .16s
        }

        [data-reveal][data-delay="3"] {
            transition-delay: .24s
        }

        @media(max-width:991.98px) {
            .site-nav {
                min-height: 70px
            }

            .footer-grid {
                grid-template-columns: 1.5fr 1fr;
                gap: 32px
            }

            .footer-grid>div:first-child {
                grid-column: 1/-1
            }
        }

        @media(max-width:767.98px) {
            html {
                scroll-padding-top: 86px
            }

            body {
                padding-bottom: calc(104px + env(safe-area-inset-bottom))
            }

            :root {
                --gutter: 18px
            }

            .site-nav {
                min-height: 78px;
                gap: 10px;
                width: calc(100% - var(--gutter)*2);
                flex-wrap: wrap
            }

            .brand {
                gap: 10px;
                max-width: calc(100% - 62px);
                flex: 1 1 auto
            }

            .brand>span:last-child {
                min-width: 0
            }

            .brand-mark {
                width: 48px;
                height: 48px;
                border-radius: 15px;
                font-size: 13px
            }

            .brand-name {
                font-size: 19px;
                letter-spacing: -.4px
            }

            .brand-caption {
                max-width: min(62vw, 270px);
                margin-top: 5px;
                overflow: hidden;
                font-size: 7px;
                letter-spacing: .8px;
                white-space: nowrap;
                text-overflow: ellipsis
            }

            .navbar-toggler {
                width: 52px;
                height: 44px;
                display: grid;
                place-items: center;
                padding: 0;
                border-radius: 15px;
                font-size: 20px
            }

            .navbar-collapse {
                width: 100%;
                flex-basis: 100%
            }

            .site-links {
                align-items: stretch;
                gap: 2px;
                padding: 12px 0;
                margin-top: 8px;
                border-top: 1px solid var(--line)
            }

            .site-links a {
                padding: 12px 14px;
                border-radius: 10px;
                font-size: 13px
            }

            .header-cta {
                width: 100%;
                justify-content: center;
                margin: 4px 0 14px
            }

            .section-topline {
                align-items: flex-start;
                flex-direction: column;
                gap: 13px;
                margin-bottom: 30px
            }

            .site-footer {
                padding: 58px 0 120px
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 28px;
                margin-top: 36px;
                padding: 34px 0
            }

            .footer-grid>div:first-child {
                grid-column: auto
            }

            .app-nav {
                position: fixed;
                z-index: 1100;
                right: max(12px, env(safe-area-inset-right));
                bottom: calc(10px + env(safe-area-inset-bottom));
                left: max(12px, env(safe-area-inset-left));
                display: block;
                padding: 7px;
                border: 1px solid rgba(16, 24, 32, .07);
                border-radius: 24px;
                background: rgba(255, 255, 255, .96);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                box-shadow: 0 12px 34px rgba(16, 24, 32, .13)
            }

            .app-nav-inner {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 4px
            }

            .app-nav a {
                min-width: 0;
                display: flex;
                align-items: center;
                flex-direction: column;
                gap: 4px;
                padding: 8px 3px;
                border-radius: 14px;
                color: #667085;
                font-size: 8px;
                font-weight: 800;
                letter-spacing: .04em;
                text-transform: uppercase
            }

            .app-nav a i {
                font-size: 19px;
                line-height: 1.2
            }

            .app-nav a.active {
                background: transparent;
                color: #667085
            }

            .app-nav a.active i {
                color: #667085
            }
        }

        @media(max-width:380px) {
            .site-nav {
                min-height: 72px
            }

            .brand {
                gap: 9px;
                max-width: calc(100% - 56px)
            }

            .brand-mark {
                width: 42px;
                height: 42px;
                border-radius: 13px
            }

            .brand-name {
                font-size: 16px
            }

            .brand-caption {
                max-width: 190px;
                font-size: 7px;
                letter-spacing: .55px
            }

            .footer-bottom {
                flex-direction: column
            }
        }

        @media(prefers-reduced-motion:reduce) {

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation: none !important;
                transition: none !important
            }

            [data-reveal] {
                opacity: 1;
                transform: none
            }
        }
    </style>
</head>

<body>
    <header class="site-header" id="siteHeader">
        <nav class="site-container site-nav navbar navbar-expand-md p-0" aria-label="Main navigation">
            <a class="brand" href="<?php echo e(route('public.home')); ?>" aria-label="BNI ProjectTrack home">
                <span class="brand-mark">BNI</span>
                <span><span class="brand-name">ProjectTrack</span><span class="brand-caption">Bangladesh National
                        Insurance PLC</span></span>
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
                    <li><a href="<?php echo e(route('public.home')); ?>#about" data-nav-link="about">About</a></li>
                </ul>
                <a class="header-cta ms-md-3" href="<?php echo e(route('login')); ?>">Staff portal <i class="bi bi-arrow-up-right"
                        aria-hidden="true"></i></a>
            </div>
        </nav>
    </header>

    <main id="main-content"><?php echo $__env->yieldContent('content'); ?></main>

    <footer class="site-footer">
        <div class="site-container">
            <h2 class="footer-headline" data-reveal>Progress,<br>made <em>visible.</em></h2>
            <div class="footer-grid">
                <div>
                    <h3 class="footer-heading">BNI ProjectTrack</h3>
                    <p class="footer-note">A transparent window into the initiatives shaping Bangladesh National
                        Insurance PLC — milestones, verified updates and progress brought together in one place.</p>
                </div>
                <div>
                    <h3 class="footer-heading">Explore</h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo e(route('public.home')); ?>">Home</a></li>
                        <li><a href="<?php echo e(route('public.home')); ?>#projects">Projects</a></li>
                        <li><a href="<?php echo e(route('public.home')); ?>#updates">Progress journal</a></li>
                        <li><a href="<?php echo e(route('public.home')); ?>#about">About BNI</a></li>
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

    <nav class="app-nav" aria-label="Mobile navigation">
        <div class="app-nav-inner">
            <a href="<?php echo e(route('public.home')); ?>" data-mobile-nav="home"><i class="bi bi-house-door-fill"
                    aria-hidden="true"></i><span>Home</span></a>
            <a href="<?php echo e(route('public.home')); ?>#projects" data-mobile-nav="projects"><i class="bi bi-buildings-fill"
                    aria-hidden="true"></i><span>Projects</span></a>
            <a href="<?php echo e(route('public.home')); ?>#updates" data-mobile-nav="updates"><i class="bi bi-journal-text"
                    aria-hidden="true"></i><span>Journal</span></a>
            <a href="<?php echo e(route('login')); ?>"><i class="bi bi-shield-lock-fill"
                    aria-hidden="true"></i><span>Portal</span></a>
        </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const header = document.getElementById('siteHeader');
            const updateHeader = () => header?.classList.toggle('is-scrolled', window.scrollY > 12);
            updateHeader();
            window.addEventListener('scroll', updateHeader, {
                passive: true
            });

            const revealItems = document.querySelectorAll('[data-reveal]');
            if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)')
                .matches) {
                const observer = new IntersectionObserver(entries => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.08,
                    rootMargin: '0px 0px -30px 0px'
                });
                revealItems.forEach(item => observer.observe(item));
            } else {
                revealItems.forEach(item => item.classList.add('is-visible'));
            }

            const sections = ['projects', 'updates', 'about'].map(id => document.getElementById(id)).filter(
            Boolean);
            if ('IntersectionObserver' in window && sections.length) {
                const links = document.querySelectorAll('[data-nav-link], [data-mobile-nav]');
                const sectionObserver = new IntersectionObserver(entries => {
                    entries.forEach(entry => {
                        if (!entry.isIntersecting) return;
                        const id = entry.target.id;
                        links.forEach(link => {
                            const active = (link.dataset.navLink || link.dataset
                                .mobileNav) === id;
                            link.classList.toggle('active', active);
                            if (active && link.hasAttribute('data-nav-link')) link
                                .setAttribute('aria-current', 'location');
                            else if (link.hasAttribute('data-nav-link')) link
                                .removeAttribute('aria-current');
                        });
                    });
                }, {
                    rootMargin: '-25% 0px -60% 0px'
                });
                sections.forEach(section => sectionObserver.observe(section));
            }
        });
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html>
<?php /**PATH D:\Herd\bni-project-track\resources\views/public-portal/layout.blade.php ENDPATH**/ ?>