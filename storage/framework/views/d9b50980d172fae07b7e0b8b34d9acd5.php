<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!config('project-reporting.public.allow_indexing')): ?>
        <meta name="robots" content="noindex,nofollow">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <meta name="theme-color" content="#0b2542">

    <title><?php echo $__env->yieldContent('title', $project->name . ' | BNI ProjectTrack'); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #0b2542;
            --navy-2: #12395d;
            --teal: #16a98f;
            --teal-dark: #0c8977;
            --gold: #d7b65d;
            --ink: #182f45;
            --muted: #718397;
            --line: #e7edf2;
            --surface: #ffffff;
            --canvas: #f3f6f9;
            --soft-teal: #e8f7f3;
            --shadow: 0 12px 35px rgba(14, 42, 68, .065);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
            scroll-behavior: smooth;
            -webkit-text-size-adjust: 100%;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            color: var(--ink);
            background:
                radial-gradient(circle at 90% 0%, rgba(22, 169, 143, .055), transparent 26rem),
                var(--canvas);
            font-family: "DM Sans", sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        a {
            text-decoration: none;
        }

        img,
        svg {
            max-width: 100%;
        }

        /* Header */

        .site-header {
            position: relative;
            z-index: 5;
            flex-shrink: 0;
            color: #fff;
            background: linear-gradient(115deg, #081e36 0%, var(--navy) 56%, #123b5e 100%);
            border-bottom: 3px solid var(--gold);
            overflow: hidden;
        }

        .site-header::after {
            content: "";
            position: absolute;
            width: 440px;
            height: 440px;
            right: -130px;
            top: -310px;
            border: 1px solid rgba(255, 255, 255, .09);
            border-radius: 50%;
            box-shadow:
                0 0 0 42px rgba(255, 255, 255, .025),
                0 0 0 86px rgba(255, 255, 255, .02);
            pointer-events: none;
        }

        .header-inner {
            width: min(1280px, calc(100% - 48px));
            min-height: 88px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            position: relative;
            z-index: 1;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
        }

        .brand-logo {
            width: 66px;
            height: 58px;
            object-fit: contain;
            background: #fff;
            border-radius: 10px;
            padding: 6px 9px;
            flex: none;
        }

        .brand-copy {
            min-width: 0;
        }

        .brand-copy strong {
            display: block;
            color: #fff;
            font: 800 17px/1.25 "Manrope", sans-serif;
            letter-spacing: .1px;
        }

        .brand-copy span {
            display: block;
            color: #b9cbd9;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.65px;
            margin-top: 5px;
            text-transform: uppercase;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 18px;
            flex: none;
        }

        .header-kicker {
            color: #c8d5df;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .header-login {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            border: 1px solid rgba(255, 255, 255, .32);
            border-radius: 8px;
            padding: 9px 13px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            transition: .2s ease;
        }

        .header-login:hover {
            color: var(--navy);
            background: #fff;
            border-color: #fff;
        }

        /* Main Layout */

        .page-shell {
            width: min(1280px, calc(100% - 48px));
            margin: 30px auto 58px;
            flex: 1 0 auto;
            min-width: 0;
        }

        .page-shell>* {
            min-width: 0;
        }

        /* Report Hero */

        .report-hero {
            position: relative;
            padding: 30px 34px;
            margin-bottom: 19px;
            border: 1px solid #e4ebf0;
            border-radius: 17px;
            background: linear-gradient(110deg, #fff 0%, #fff 68%, #f0faf7 100%);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .report-hero::after {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            right: 5%;
            top: -115px;
            border: 28px solid rgba(22, 169, 143, .055);
            border-radius: 50%;
            pointer-events: none;
        }

        .report-hero>* {
            position: relative;
            z-index: 1;
        }

        .report-hero h1,
        .report-hero h2,
        .report-hero h3 {
            color: var(--navy);
            font-family: "Manrope", sans-serif;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .report-hero p {
            color: var(--muted);
        }

        .report-hero .opacity-75 {
            color: var(--teal-dark) !important;
            opacity: 1 !important;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.65px;
            text-transform: uppercase;
        }

        .report-hero .display-6 {
            color: var(--navy);
            font-weight: 800;
            letter-spacing: -.8px;
        }

        /* Shared Components */

        .report-card {
            min-width: 0;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(14, 42, 68, .035);
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--teal-dark);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.65px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .eyebrow::before {
            content: "";
            width: 22px;
            height: 2px;
            background: var(--gold);
        }

        .text-navy {
            color: var(--navy) !important;
        }

        .text-teal {
            color: var(--teal-dark) !important;
        }

        .text-muted-custom {
            color: var(--muted) !important;
        }

        .progress {
            height: 8px;
            overflow: hidden;
            background: #edf1f4;
            border-radius: 20px;
        }

        .progress-bar {
            background: linear-gradient(90deg, var(--teal), #65cdb5);
            border-radius: inherit;
        }

        .status-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            min-width: 8px;
            border-radius: 50%;
            background: var(--teal);
        }

        /* Timeline */

        .timeline {
            border-left: 2px solid #e5ebf2;
            margin-left: 8px;
            padding-left: 20px;
        }

        .timeline-item {
            position: relative;
            min-width: 0;
            padding-bottom: 22px;
        }

        .timeline-item:last-child {
            padding-bottom: 0;
        }

        .timeline-item::before {
            content: "";
            position: absolute;
            left: -26px;
            top: 5px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--teal);
            border: 2px solid #fff;
            box-shadow: 0 0 0 2px #ccefe8;
        }

        /* Tables and Dynamic Content */

        .table-responsive {
            border-radius: 10px;
            -webkit-overflow-scrolling: touch;
        }

        .table {
            white-space: nowrap;
        }

        .report-card,
        .row>*,
        [class*="col-"] {
            min-width: 0;
        }

        .report-card img {
            max-width: 100%;
            height: auto;
        }

        .report-card h1,
        .report-card h2,
        .report-card h3,
        .report-card h4,
        .report-card p,
        .report-card div {
            overflow-wrap: anywhere;
        }

        /* Footer */

        .site-footer {
            flex-shrink: 0;
            padding: 23px 16px;
            text-align: center;
            color: #94a2af;
            font-size: 10px;
            line-height: 1.7;
            border-top: 1px solid #e6edf2;
            background: #fff;
        }

        .site-footer strong {
            color: #62788c;
            font-weight: 800;
        }

        /* Tablet */

        @media (max-width: 991.98px) {

            .header-inner,
            .page-shell {
                width: min(100% - 36px, 850px);
            }

            .page-shell {
                margin-top: 24px;
                margin-bottom: 40px;
            }

            .report-hero {
                padding: 25px;
            }
        }

        @media (max-width: 767.98px) {

            .header-inner,
            .page-shell {
                width: min(100% - 30px, 620px);
            }

            .header-inner {
                min-height: 76px;
                gap: 12px;
            }

            .brand {
                gap: 10px;
            }

            .brand-logo {
                width: 54px;
                height: 49px;
                padding: 5px 7px;
            }

            .brand-copy strong {
                font-size: 14px;
            }

            .brand-copy span {
                font-size: 8px;
                letter-spacing: 1px;
            }

            .header-kicker {
                display: none;
            }

            .header-login {
                padding: 8px 10px;
                font-size: 10px;
            }

            .page-shell {
                margin-top: 18px;
                margin-bottom: 35px;
            }

            .report-hero {
                padding: 23px 21px;
                border-radius: 13px;
            }

            .report-card {
                border-radius: 12px;
            }
        }

        /* Mobile */

        @media (max-width: 575.98px) {
            body {
                font-size: 14px;
            }

            .header-inner,
            .page-shell {
                width: calc(100% - 24px);
            }

            .header-inner {
                min-height: 70px;
            }

            .brand {
                gap: 8px;
            }

            .brand-logo {
                width: 44px;
                height: 42px;
                padding: 4px 6px;
                border-radius: 7px;
            }

            .brand-copy strong {
                font-size: 11px;
                line-height: 1.35;
            }

            .brand-copy span {
                max-width: 175px;
                font-size: 7px;
                letter-spacing: .75px;
                line-height: 1.4;
            }

            .header-right {
                gap: 0;
            }

            .header-login {
                padding: 7px 8px;
                font-size: 9px;
                border-radius: 6px;
            }

            .page-shell {
                margin-top: 14px;
                margin-bottom: 28px;
            }

            .report-hero {
                padding: 19px 16px;
                margin-bottom: 13px;
                border-radius: 11px;
            }

            .report-hero .display-1 {
                font-size: 2.5rem;
            }

            .report-hero .display-2 {
                font-size: 2.2rem;
            }

            .report-hero .display-3 {
                font-size: 2rem;
            }

            .report-hero .display-4 {
                font-size: 1.8rem;
            }

            .report-hero .display-5 {
                font-size: 1.6rem;
            }

            .report-hero .display-6 {
                font-size: 1.45rem;
            }

            .report-hero .opacity-75 {
                font-size: 8px;
                letter-spacing: 1.2px;
            }

            .timeline {
                padding-left: 17px;
            }

            .timeline-item::before {
                left: -23px;
            }

            .site-footer {
                padding: 18px 12px;
                font-size: 9px;
            }
        }

        /* Accessibility */

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body>

    
    <header class="site-header">
        <div class="header-inner">

            <a href="<?php echo e(route('home')); ?>" class="brand" aria-label="BNI PLC project progress home">

                <img class="brand-logo" src="https://bniplc.com/website/assets/images/common/bnic_logo.png"
                    alt="Bangladesh National Insurance PLC logo">

                <span class="brand-copy">
                    <strong>Bangladesh National Insurance PLC</strong>
                    <span>Building &amp; Real Estate Development</span>
                </span>

            </a>

            <div class="header-right">

                <span class="header-kicker">Project monitoring portal</span>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('dashboard')); ?>" class="header-login">
                        <i class="bi bi-speedometer2 me-1"></i>
                        Admin Dashboard
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="header-login">
                        <i class="bi bi-lock me-1"></i>
                        Admin Login
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            </div>

        </div>
    </header>

    
    <main class="page-shell">

        
        <?php if (! empty(trim($__env->yieldContent('hero')))): ?>
            <section class="report-hero">
                <?php echo $__env->yieldContent('hero'); ?>
            </section>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        
        <?php echo $__env->yieldContent('content'); ?>

    </main>

    
    <footer class="site-footer">
        © <?php echo e(date('Y')); ?>

        <strong>Bangladesh National Insurance PLC</strong>
        · Project Development Monitoring Portal
    </footer>

    <?php echo $__env->yieldPushContent('scripts'); ?>

</body>

</html>
<?php /**PATH D:\Herd\bni-project-track\resources\views/reports/layout.blade.php ENDPATH**/ ?>