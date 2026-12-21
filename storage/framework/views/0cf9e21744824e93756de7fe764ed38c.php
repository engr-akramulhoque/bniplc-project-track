<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'BNI ProjectTrack | Building with Confidence'); ?></title>
    <meta name="description"
        content="Explore project progress, milestones and verified updates from Bangladesh National Insurance PLC.">
    <meta name="theme-color" content="#142c35">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <?php echo $__env->yieldPushContent('head'); ?>
    <style>
        :root {
            --forest: #142c35;
            --forest2: #1d3d46;
            --teal: #47766f;
            --copper: #bd8b5b;
            --paper: #f7f5f0;
            --ink: #25363a;
            --muted: #788487;
            --line: #e6e5df;
            --body: 'DM Sans', sans-serif;
            --head: 'Manrope', sans-serif
        }

        * {
            box-sizing: border-box
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 100px
        }

        body {
            margin: 0;
            background: var(--paper);
            color: var(--ink);
            font-family: var(--body);
            -webkit-font-smoothing: antialiased
        }

        a {
            color: inherit;
            text-decoration: none
        }

        .site-container {
            width: min(1240px, calc(100% - 64px));
            margin: auto
        }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(247, 245, 240, .95);
            border-bottom: 1px solid rgba(20, 44, 53, .09);
            backdrop-filter: blur(16px)
        }

        .site-nav {
            min-height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: var(--forest)
        }

        .brand-mark {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            background: var(--forest);
            color: white;
            font: 800 14px var(--head);
            border-radius: 50%
        }

        .brand-name {
            display: block;
            font: 800 16px/1.15 var(--head);
            letter-spacing: -.5px
        }

        .brand-caption {
            display: block;
            margin-top: 5px;
            color: #7c8988;
            font-size: 8px;
            font-weight: 700;
            letter-spacing: 1.1px;
            text-transform: uppercase
        }

        .site-links {
            display: flex;
            align-items: center;
            gap: 32px;
            margin: 0;
            padding: 0;
            list-style: none
        }

        .site-links a {
            color: #657174;
            font-size: 11px;
            font-weight: 700;
            transition: color .2s
        }

        .site-links a:hover,
        .site-links a.active {
            color: var(--forest)
        }

        .header-cta {
            display: inline-flex;
            align-items: center;
            gap: 18px;
            padding: 13px 17px;
            background: var(--forest);
            color: white;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: .2s
        }

        .header-cta:hover {
            background: var(--teal);
            color: white;
            transform: translateY(-1px)
        }

        .navbar-toggler {
            border: 1px solid var(--line);
            border-radius: 0;
            color: var(--forest)
        }

        .eyebrow {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--teal);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase
        }

        .eyebrow:before {
            content: "";
            width: 27px;
            height: 1px;
            background: var(--copper)
        }

        .section-space {
            padding: 94px 0
        }

        .section-paper {
            background: var(--paper)
        }

        .section-white {
            background: white
        }

        .section-heading {
            margin: 12px 0 0;
            color: var(--forest);
            font: 800 clamp(29px, 3.2vw, 42px)/1.16 var(--head);
            letter-spacing: -1.7px
        }

        .section-description {
            max-width: 610px;
            margin: 14px 0 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.9
        }

        .section-topline {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 38px
        }

        .section-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--teal);
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap
        }

        .site-footer {
            padding: 55px 0 25px;
            background: #10242b;
            color: #dce4e1
        }

        .footer-rule {
            margin-top: 38px;
            padding-top: 22px;
            border-top: 1px solid rgba(255, 255, 255, .12)
        }

        .footer-muted {
            color: #9aaba8;
            font-size: 10px;
            line-height: 1.8
        }

        .footer-links {
            display: flex;
            gap: 23px;
            flex-wrap: wrap
        }

        .footer-links a {
            color: #c0ceca;
            font-size: 10px
        }

        .footer-links a:hover {
            color: white
        }

        .empty-state {
            padding: 34px;
            background: white;
            border: 1px dashed #d8ddd8;
            color: var(--muted);
            font-size: 12px;
            text-align: center
        }

        @media(max-width:991.98px) {
            .site-container {
                width: min(100% - 42px, 1240px)
            }

            .site-nav {
                min-height: 74px
            }

            .site-links {
                gap: 18px
            }

            .site-links a {
                font-size: 10px
            }

            .header-cta {
                padding: 11px 12px
            }
        }

        @media(max-width:767.98px) {
            .site-container {
                width: calc(100% - 34px)
            }

            .site-nav {
                gap: 12px
            }

            .brand-mark {
                width: 39px;
                height: 39px
            }

            .brand-name {
                font-size: 15px
            }

            .brand-caption {
                font-size: 7px;
                letter-spacing: .7px
            }

            .site-links {
                align-items: stretch;
                gap: 0;
                padding: 10px 0 13px
            }

            .site-links a {
                display: block;
                padding: 12px 0;
                font-size: 12px
            }

            .header-cta {
                margin: 4px 0 14px;
                justify-content: center
            }

            .section-space {
                padding: 65px 0
            }

            .section-topline {
                align-items: start;
                flex-direction: column;
                margin-bottom: 27px
            }

            .footer-links {
                gap: 15px
            }
        }

        @media(prefers-reduced-motion:reduce) {

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition: none !important
            }
        }
    </style>
</head>

<body>
    <header class="site-header">
        <nav class="site-container site-nav navbar navbar-expand-md p-0">
            <a class="brand" href="<?php echo e(route('public.home')); ?>" aria-label="BNI ProjectTrack home"><span
                    class="brand-mark">BNI</span><span><span class="brand-name">ProjectTrack</span><span
                        class="brand-caption">Bangladesh National Insurance PLC</span></span></a>
            <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#publicNavigation" aria-controls="publicNavigation" aria-expanded="false"
                aria-label="Toggle navigation"><i class="bi bi-list fs-4"></i></button>
            <div class="collapse navbar-collapse flex-grow-0" id="publicNavigation">
                <ul class="site-links navbar-nav">
                    <li><a class="active" href="<?php echo e(route('public.home')); ?>">Home</a></li>
                    <li><a href="<?php echo e(route('public.home')); ?>#projects">Projects</a></li>
                    <li><a href="<?php echo e(route('public.home')); ?>#updates">Progress journal</a></li>
                    <li><a href="<?php echo e(route('public.home')); ?>#about">About BNI</a></li>
                </ul><a class="header-cta ms-md-4" href="<?php echo e(route('login')); ?>">Staff portal <i
                        class="bi bi-arrow-up-right"></i></a>
            </div>
        </nav>
    </header>
    <main><?php echo $__env->yieldContent('content'); ?></main>
    <footer class="site-footer">
        <div class="site-container">
            <div class="row align-items-center gy-4">
                <div class="col-lg-5"><a class="brand text-white" href="<?php echo e(route('public.home')); ?>"><span
                            class="brand-mark" style="background:#f7f5f0;color:#142c35">BNI</span><span><span
                                class="brand-name text-white">ProjectTrack</span><span class="brand-caption"
                                style="color:#9aaba8">A clearer view of progress</span></span></a></div>
                <div class="col-lg-7">
                    <div class="footer-links justify-content-lg-end"><a href="<?php echo e(route('public.home')); ?>">Home</a><a
                            href="<?php echo e(route('public.home')); ?>#projects">Projects</a><a
                            href="<?php echo e(route('public.home')); ?>#updates">Progress journal</a><a
                            href="<?php echo e(route('login')); ?>">Staff portal</a></div>
                </div>
            </div>
            <div class="footer-rule d-flex flex-column flex-md-row justify-content-between gap-2"><span
                    class="footer-muted">© <?php echo e(date('Y')); ?> Bangladesh National Insurance PLC. All rights
                    reserved.</span><span class="footer-muted">Public project progress information · BNI
                    ProjectTrack</span></div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html>
<?php /**PATH D:\Herd\bni-project-track\resources\views/public-portal/layout.blade.php ENDPATH**/ ?>