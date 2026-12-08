<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Bangladesh National Insurance PLC project progress, development milestones and published project updates.">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#0b2542">
    <title>BNI PLC | Project Development & Progress</title>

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

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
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

        /* Header */

        .site-header {
            position: relative;
            z-index: 5;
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
            box-shadow: 0 0 0 42px rgba(255, 255, 255, .025), 0 0 0 86px rgba(255, 255, 255, .02);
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
        }

        /* Hero */

        .hero {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            padding: 30px 34px;
            margin-bottom: 19px;
            border: 1px solid #e4ebf0;
            border-radius: 17px;
            background: linear-gradient(110deg, #fff 0%, #fff 68%, #f0faf7 100%);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            right: 5%;
            top: -115px;
            border: 28px solid rgba(22, 169, 143, .055);
            border-radius: 50%;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 760px;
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

        .hero h1 {
            color: var(--navy);
            font: 800 clamp(23px, 3vw, 32px)/1.2 "Manrope", sans-serif;
            letter-spacing: -.8px;
            margin: 0 0 9px;
        }

        .hero p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
            margin: 0;
            max-width: 690px;
        }

        .hero-mark {
            position: relative;
            z-index: 1;
            flex: none;
            width: 105px;
            height: 105px;
            display: grid;
            place-items: center;
            color: var(--teal-dark);
            background: #eaf7f4;
            border: 1px solid #d7eee8;
            border-radius: 27px;
            font-size: 42px;
            transform: rotate(3deg);
        }

        /* Statistics */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .stat-card {
            position: relative;
            min-width: 0;
            padding: 19px 20px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 13px;
            box-shadow: 0 5px 20px rgba(14, 42, 68, .035);
            overflow: hidden;
        }

        .stat-card::after {
            content: "";
            position: absolute;
            width: 66px;
            height: 66px;
            right: -25px;
            bottom: -33px;
            border-radius: 50%;
            background: var(--accent-soft, #edf2f7);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .stat-label {
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
        }

        .stat-icon {
            width: 37px;
            height: 37px;
            display: grid;
            place-items: center;
            color: var(--accent, var(--navy));
            background: var(--accent-soft, #edf2f7);
            border-radius: 10px;
            font-size: 16px;
            flex: none;
        }

        .stat-value {
            color: var(--navy);
            font: 800 29px/1 "Manrope", sans-serif;
            margin-top: 13px;
        }

        .stat-foot {
            color: #9aa8b5;
            font-size: 10px;
            margin-top: 6px;
        }

        /* Sections */

        .section {
            margin-top: 34px;
        }

        .section-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 15px;
        }

        .section-title {
            color: var(--navy);
            font: 800 20px/1.3 "Manrope", sans-serif;
            letter-spacing: -.35px;
            margin: 0 0 5px;
        }

        .section-subtitle {
            color: var(--muted);
            font-size: 11px;
            margin: 0;
        }

        .average-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 12px;
            border-radius: 30px;
            color: #087d6b;
            background: var(--soft-teal);
            border: 1px solid #d2eee6;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .average-pill i {
            font-size: 13px;
        }

        /* Charts */

        .chart-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(290px, .8fr);
            gap: 15px;
        }

        .surface-card {
            min-width: 0;
            padding: 20px 21px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(14, 42, 68, .035);
        }

        .surface-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            color: var(--navy);
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 13px;
        }

        .surface-heading small {
            color: #9aa8b5;
            font-size: 10px;
            font-weight: 600;
        }

        .chart-box {
            height: 270px;
            position: relative;
        }

        .chart-box.doughnut {
            height: 250px;
            max-width: 340px;
            margin: auto;
        }

        .chart-legend {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            color: var(--muted);
            font-size: 10px;
            margin-top: 7px;
        }

        .legend-dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            margin-right: 5px;
        }

        /* Filters */

        .filter-bar {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            padding: 12px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(14, 42, 68, .025);
        }

        .filter-search {
            flex: 1 1 260px;
            min-width: 0;
            position: relative;
        }

        .filter-search i {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            color: #9aa8b5;
        }

        .filter-search input {
            padding-left: 35px;
        }

        .filter-bar .form-control,
        .filter-bar .form-select {
            min-height: 38px;
            border-color: #e5ebf0;
            border-radius: 8px;
            color: var(--ink);
            font-size: 11px;
            box-shadow: none;
        }

        .filter-bar .form-select {
            flex: 0 1 155px;
        }

        .btn-filter {
            min-height: 38px;
            padding: 8px 14px;
            border: 0;
            border-radius: 8px;
            color: #fff;
            background: var(--navy);
            font-size: 11px;
            font-weight: 700;
        }

        .btn-filter:hover {
            color: #fff;
            background: var(--navy-2);
        }

        .btn-reset {
            min-height: 38px;
            display: inline-flex;
            align-items: center;
            padding: 8px 12px;
            border: 1px solid var(--line);
            border-radius: 8px;
            color: #607386;
            font-size: 11px;
            font-weight: 700;
        }

        .results-line {
            color: #8b9aaa;
            font-size: 10px;
            margin: 12px 2px 0;
        }

        /* Project Cards */

        .project-list {
            display: grid;
            gap: 15px;
            margin-top: 14px;
        }

        .project-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 15px;
            box-shadow: 0 7px 24px rgba(14, 42, 68, .04);
            overflow: hidden;
            transition: box-shadow .2s ease, transform .2s ease;
        }

        .project-card:hover {
            box-shadow: 0 13px 32px rgba(14, 42, 68, .075);
            transform: translateY(-1px);
        }

        .project-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 24px;
            padding: 21px 23px 19px;
            background: linear-gradient(105deg, #fff 0%, #fff 72%, #f7fbfa 100%);
            border-bottom: 1px solid var(--line);
        }

        .project-main {
            min-width: 0;
            flex: 1;
        }

        .project-code {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 8px;
            border-radius: 5px;
            color: #63798d;
            background: #f0f4f7;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .8px;
        }

        .project-head h3 {
            color: var(--navy);
            font: 800 17px/1.35 "Manrope", sans-serif;
            margin: 9px 0 8px;
            overflow-wrap: anywhere;
        }

        .project-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 7px 16px;
            color: #7e8e9e;
            font-size: 10px;
        }

        .project-meta span {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .project-meta i {
            color: #9aabb9;
        }

        .status-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 8px;
            border-radius: 30px;
            background: #f0f4f7;
            color: #617487;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-chip::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .status-active {
            color: #07866f;
            background: #e8f7f3;
        }

        .status-completed {
            color: #2868a6;
            background: #edf4fb;
        }

        .status-on_hold {
            color: #a17d22;
            background: #fbf5e6;
        }

        .project-description {
            color: #718397;
            font-size: 11px;
            line-height: 1.65;
            margin: 10px 0 0;
            max-width: 850px;
        }

        .project-progress {
            flex: 0 0 170px;
            padding-top: 3px;
        }

        .progress-head {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 8px;
        }

        .progress-number {
            color: var(--navy);
            font: 800 25px/1 "Manrope", sans-serif;
        }

        .progress-caption {
            color: #9aa8b5;
            font-size: 9px;
        }

        .progress-track,
        .category-track {
            height: 7px;
            background: #edf1f4;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-track span,
        .category-track span {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, var(--teal), #65cdb5);
        }

        .progress-note {
            color: #98a6b3;
            font-size: 9px;
            margin-top: 7px;
            text-align: right;
        }

        /* Project Details */

        .project-body {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
        }

        .project-column {
            min-width: 0;
            padding: 19px 21px 20px;
            border-right: 1px solid var(--line);
        }

        .project-column:last-child {
            border-right: 0;
        }

        .column-title {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--navy);
            font-size: 11px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .column-title i {
            color: var(--teal);
            font-size: 13px;
        }

        /* Milestones */

        .milestone-list {
            position: relative;
            padding-left: 2px;
        }

        .milestone-list::before {
            content: "";
            position: absolute;
            left: 6px;
            top: 8px;
            bottom: 9px;
            width: 1px;
            background: #e2eaf0;
        }

        .milestone {
            position: relative;
            display: flex;
            gap: 10px;
            padding-bottom: 13px;
        }

        .milestone:last-child {
            padding-bottom: 0;
        }

        .milestone-dot {
            z-index: 1;
            flex: none;
            width: 11px;
            height: 11px;
            margin-top: 2px;
            border: 2px solid #cbd6df;
            border-radius: 50%;
            background: #fff;
        }

        .milestone.completed .milestone-dot {
            border-color: var(--teal);
            background: var(--teal);
        }

        .milestone.in_progress .milestone-dot {
            border: 2px solid var(--teal);
            box-shadow: 0 0 0 3px #e6f6f2;
        }

        .milestone.delayed .milestone-dot {
            border-color: #d97878;
        }

        .milestone-title {
            color: #31495f;
            font-size: 10px;
            font-weight: 700;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .milestone-sub {
            color: #9aa7b3;
            font-size: 9px;
            margin-top: 3px;
        }

        /* Categories */

        .category-row {
            margin-bottom: 13px;
        }

        .category-row:last-child {
            margin-bottom: 0;
        }

        .category-top {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            color: #718397;
            font-size: 10px;
            margin-bottom: 6px;
        }

        .category-top span {
            overflow-wrap: anywhere;
        }

        .category-top strong {
            color: var(--navy);
            white-space: nowrap;
            font-size: 10px;
        }

        .category-track {
            height: 6px;
        }

        /* Live Updates */

        .update-item {
            padding-bottom: 12px;
            margin-bottom: 12px;
            border-bottom: 1px solid #edf1f4;
        }

        .update-item:last-child {
            padding: 0;
            margin: 0;
            border: 0;
        }

        .update-date {
            color: var(--teal-dark);
            font-size: 9px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .update-title {
            color: var(--navy);
            font-size: 10px;
            font-weight: 800;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .update-body {
            color: #718397;
            font-size: 10px;
            line-height: 1.55;
            margin: 4px 0 0;
        }

        /* Project Actions */

        .project-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 8px;
            padding: 12px 20px;
            background: #fbfcfd;
            border-top: 1px solid var(--line);
        }

        .btn-director,
        .btn-archive {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 34px;
            padding: 7px 12px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 800;
            transition: .2s ease;
        }

        .btn-director {
            color: var(--navy);
            background: #fff;
            border: 1px solid #dce5ec;
        }

        .btn-director:hover {
            color: #fff;
            background: var(--navy);
            border-color: var(--navy);
        }

        .btn-archive {
            color: #fff;
            background: var(--teal);
            border: 1px solid var(--teal);
        }

        .btn-archive:hover {
            color: #fff;
            background: var(--teal-dark);
            border-color: var(--teal-dark);
        }

        .secure-note {
            margin-right: auto;
            padding: 8px 10px;
            border: 1px solid #f0e3b9;
            border-radius: 7px;
            color: #8a6d1d;
            background: #fff9e8;
            font-size: 10px;
            line-height: 1.5;
        }

        /* Empty State */

        .empty-state {
            padding: 30px 18px;
            text-align: center;
            color: #8c9baa;
            background: #fff;
            border: 1px dashed #dce5ec;
            border-radius: 11px;
            font-size: 11px;
            line-height: 1.6;
        }

        .empty-state i {
            display: block;
            color: #b4c1cb;
            font-size: 25px;
            margin-bottom: 8px;
        }

        /* Footer */

        .site-footer {
            padding: 23px 16px;
            text-align: center;
            color: #94a2af;
            font-size: 10px;
            border-top: 1px solid #e6edf2;
            background: #fff;
        }

        .site-footer strong {
            color: #62788c;
            font-weight: 800;
        }

        /* Tablet */

        @media (max-width: 1050px) {
            .project-body {
                grid-template-columns: 1fr 1fr;
            }

            .project-column:nth-child(2) {
                border-right: 0;
            }

            .project-column:last-child {
                grid-column: 1 / -1;
                border-top: 1px solid var(--line);
            }

            .chart-grid {
                grid-template-columns: minmax(0, 1.1fr) minmax(260px, .9fr);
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

            .hero {
                padding: 23px 21px;
                border-radius: 13px;
            }

            .hero-mark {
                width: 68px;
                height: 68px;
                border-radius: 19px;
                font-size: 29px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-value {
                font-size: 25px;
                margin-top: 11px;
            }

            .section {
                margin-top: 27px;
            }

            .section-title {
                font-size: 18px;
            }

            .chart-grid {
                grid-template-columns: 1fr;
            }

            .chart-box {
                height: 245px;
            }

            .chart-box.doughnut {
                height: 235px;
            }

            .section-heading {
                align-items: flex-start;
            }

            .project-head {
                padding: 18px;
                gap: 17px;
            }

            .project-progress {
                flex-basis: 145px;
            }

            .project-column {
                padding: 17px;
            }
        }

        /* Mobile */

        @media (max-width: 575.98px) {

            .header-inner,
            .page-shell {
                width: calc(100% - 24px);
            }

            .header-inner {
                min-height: 70px;
            }

            .brand-logo {
                width: 46px;
                height: 43px;
                border-radius: 7px;
            }

            .brand-copy strong {
                font-size: 12px;
            }

            .brand-copy span {
                max-width: 175px;
                font-size: 7px;
                letter-spacing: .75px;
                line-height: 1.4;
            }

            .header-login {
                font-size: 9px;
                padding: 7px 8px;
            }

            .hero {
                padding: 19px 17px;
                margin-bottom: 12px;
            }

            .hero h1 {
                font-size: 21px;
                letter-spacing: -.45px;
            }

            .hero p {
                font-size: 11px;
            }

            .hero-mark {
                display: none;
            }

            .eyebrow {
                font-size: 8px;
                letter-spacing: 1.2px;
            }

            .stat-card {
                padding: 13px;
                border-radius: 10px;
            }

            .stat-label {
                font-size: 10px;
            }

            .stat-icon {
                width: 32px;
                height: 32px;
                font-size: 14px;
            }

            .stat-value {
                font-size: 23px;
            }

            .stat-foot {
                font-size: 9px;
            }

            .section-heading {
                flex-direction: column;
                align-items: flex-start;
                gap: 9px;
            }

            .section-title {
                font-size: 17px;
            }

            .surface-card {
                padding: 16px 14px;
            }

            .chart-box {
                height: 235px;
            }

            .chart-box.doughnut {
                height: 220px;
            }

            .filter-bar {
                padding: 10px;
                gap: 7px;
            }

            .filter-search {
                flex-basis: 100%;
            }

            .filter-bar .form-select {
                flex: 1 1 0;
                min-width: 0;
            }

            .btn-filter,
            .btn-reset {
                flex: 0 0 auto;
            }

            .project-head {
                flex-direction: column;
                padding: 16px;
                gap: 15px;
            }

            .project-head h3 {
                font-size: 15px;
            }

            .project-meta {
                gap: 7px 12px;
                font-size: 9px;
            }

            .project-progress {
                width: 100%;
                flex: auto;
            }

            .progress-head {
                margin-bottom: 7px;
            }

            .progress-number {
                font-size: 22px;
            }

            .progress-note {
                text-align: left;
            }

            .project-body {
                grid-template-columns: 1fr;
            }

            .project-column,
            .project-column:nth-child(2) {
                border-right: 0;
                border-bottom: 1px solid var(--line);
                padding: 16px;
            }

            .project-column:last-child {
                grid-column: auto;
                border-top: 0;
                border-bottom: 0;
            }

            .column-title {
                margin-bottom: 12px;
            }

            .project-actions {
                justify-content: stretch;
                padding: 11px 13px;
            }

            .project-actions>a {
                flex: 1 1 auto;
            }

            .secure-note {
                flex-basis: 100%;
                margin-right: 0;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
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

        
        <section class="hero">

            <div class="hero-content">

                <div class="eyebrow">Development overview</div>

                <h1>Project Progress &amp; Development</h1>

                <p>
                    A clear, consolidated view of development milestones,
                    workstream progress and the latest published project updates
                    of Bangladesh National Insurance PLC.
                </p>

            </div>

            <div class="hero-mark" aria-hidden="true">
                <i class="bi bi-buildings"></i>
            </div>

        </section>


        
        <section class="stats-grid" aria-label="Project statistics">

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [['Total Projects', $statistics['total'], 'bi-buildings', '#153c60', '#edf3f8', 'All non-archived projects'], ['Active Projects', $statistics['active'], 'bi-activity', '#0b967e', '#e8f7f3', 'Currently in progress'], ['Completed Projects', $statistics['completed'], 'bi-check2-circle', '#b08b2d', '#fbf6e8', 'Successfully completed'], ['On-hold Projects', $statistics['on_hold'], 'bi-pause-circle', '#718397', '#eef2f5', 'Temporarily paused']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $metric): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article class="stat-card" style="--accent:<?php echo e($metric[3]); ?>;--accent-soft:<?php echo e($metric[4]); ?>">

                    <div class="stat-top">

                        <span class="stat-label">
                            <?php echo e($metric[0]); ?>

                        </span>

                        <span class="stat-icon">
                            <i class="bi <?php echo e($metric[2]); ?>"></i>
                        </span>

                    </div>

                    <div class="stat-value">
                        <?php echo e(number_format($metric[1])); ?>

                    </div>

                    <div class="stat-foot">
                        <?php echo e($metric[5]); ?>

                    </div>

                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        </section>


        
        <section class="section">

            <div class="section-heading">

                <div>
                    <h2 class="section-title">
                        Project performance at a glance
                    </h2>

                    <p class="section-subtitle">
                        Project-wise completion and current portfolio status.
                    </p>
                </div>

                <span class="average-pill">
                    <i class="bi bi-graph-up-arrow"></i>
                    Average progress: <?php echo e(number_format($averageProgress, 1)); ?>%
                </span>

            </div>


            <div class="chart-grid">

                
                <div class="surface-card">

                    <div class="surface-heading">
                        <span>
                            <i class="bi bi-bar-chart-line me-2"></i>
                            Project-wise completion
                        </span>

                        <small>Top 10 projects</small>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($projectProgress->isNotEmpty()): ?>
                        <div class="chart-box">
                            <canvas id="progressChart" aria-label="Project progress chart" role="img"></canvas>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="bi bi-bar-chart"></i>
                            Project progress will appear here when projects are added.
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </div>


                
                <div class="surface-card">

                    <div class="surface-heading">
                        <span>
                            <i class="bi bi-pie-chart me-2"></i>
                            Project status distribution
                        </span>

                        <small>Portfolio overview</small>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($statistics['total'] > 0): ?>
                        <div class="chart-box doughnut">
                            <canvas id="statusChart" aria-label="Project status chart" role="img"></canvas>
                        </div>

                        <div class="chart-legend">

                            <span>
                                <i class="legend-dot" style="background:#16a98f"></i>
                                Active
                            </span>

                            <span>
                                <i class="legend-dot" style="background:#2868a6"></i>
                                Completed
                            </span>

                            <span>
                                <i class="legend-dot" style="background:#d7b65d"></i>
                                On Hold
                            </span>

                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="bi bi-pie-chart"></i>
                            No project status data available.
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </div>

            </div>

        </section>


        
        <section class="section" id="projects">

            <div class="section-heading">

                <div>
                    <h2 class="section-title">
                        Development milestones &amp; project overview
                    </h2>

                    <p class="section-subtitle">
                        Explore milestones, category-wise progress and the latest live updates.
                    </p>
                </div>

            </div>


            
            <form method="GET" action="<?php echo e(route('home')); ?>" class="filter-bar">

                <div class="filter-search">

                    <i class="bi bi-search"></i>

                    <input class="form-control" type="search" name="search" value="<?php echo e(request('search')); ?>"
                        placeholder="Search project, code or location" aria-label="Search projects">

                </div>


                <select class="form-select" name="status" aria-label="Filter by status">

                    <option value="">All statuses</option>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
        'active' => 'Active',
        'completed' => 'Completed',
        'on_hold' => 'On Hold',
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($key); ?>" <?php if(request('status') === $key): echo 'selected'; endif; ?>>
                            <?php echo e($label); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </select>


                <button class="btn-filter" type="submit">
                    <i class="bi bi-funnel me-1"></i>
                    Apply filters
                </button>


                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request()->filled('search') || request()->filled('status')): ?>
                    <a href="<?php echo e(route('home')); ?>" class="btn-reset">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            </form>


            <div class="results-line">

                Showing <?php echo e($projects->count()); ?>

                <?php echo e(\Illuminate\Support\Str::plural('project', $projects->count())); ?>


                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request()->filled('search') || request()->filled('status')): ?>
                    matching your filters
                <?php else: ?>
                    in the development portfolio
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            </div>


            
            <div class="project-list">

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                    <article class="project-card">


                        
                        <div class="project-head">

                            <div class="project-main">

                                <span class="project-code">
                                    <i class="bi bi-hash"></i>
                                    <?php echo e($project->project_code); ?>

                                </span>

                                <h3>
                                    <?php echo e($project->name); ?>

                                </h3>


                                <div class="project-meta">

                                    <span>
                                        <i class="bi bi-geo-alt"></i>
                                        <?php echo e($project->location ?: 'Location not specified'); ?>

                                    </span>

                                    <span>
                                        <i class="bi bi-person"></i>
                                        <?php echo e($project->director_name ?: 'Project Director'); ?>

                                    </span>

                                    <span>
                                        <i class="bi bi-calendar3"></i>
                                        Target:
                                        <?php echo e($project->expected_completion_date?->format('d M Y') ?? 'Not specified'); ?>

                                    </span>

                                    <span class="status-chip status-<?php echo e($project->status); ?>">
                                        <?php echo e($project->status_label); ?>

                                    </span>

                                </div>


                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($project->description): ?>
                                    <p class="project-description">
                                        <?php echo e(\Illuminate\Support\Str::limit(strip_tags($project->description), 220)); ?>

                                    </p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            </div>


                            
                            <div class="project-progress">

                                <div class="progress-head">

                                    <span class="progress-number">
                                        <?php echo e(number_format($project->progress, 1)); ?>%
                                    </span>

                                    <span class="progress-caption">
                                        complete
                                    </span>

                                </div>

                                <div class="progress-track" role="progressbar" aria-label="Project completion"
                                    aria-valuenow="<?php echo e(min(100, max(0, $project->progress))); ?>" aria-valuemin="0"
                                    aria-valuemax="100">
                                    <span style="width:<?php echo e(min(100, max(0, $project->progress))); ?>%"></span>
                                </div>

                                <div class="progress-note">
                                    Overall weighted progress
                                </div>

                            </div>

                        </div>


                        
                        <div class="project-body">


                            
                            <section class="project-column">

                                <h4 class="column-title">
                                    <i class="bi bi-flag"></i>
                                    Development milestones
                                </h4>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_2 = true; $__currentLoopData = $project->milestones->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $milestone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                    <div class="milestone <?php echo e($milestone->status); ?>">

                                        <span class="milestone-dot"></span>

                                        <div>

                                            <div class="milestone-title">
                                                <?php echo e($milestone->title); ?>

                                            </div>

                                            <div class="milestone-sub">

                                                <?php echo e($milestone->status_label); ?> · <?php echo e(number_format($milestone->progress, 1)); ?>% complete

                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($milestone->target_date): ?>
                                                    · <?php echo e($milestone->target_date->format('d M Y')); ?>

                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                            </div>

                                        </div>

                                    </div>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>

                                    <div class="empty-state">
                                        No milestones have been published.
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            </section>


                            
                            <section class="project-column">

                                <h4 class="column-title">
                                    <i class="bi bi-layers"></i>
                                    Progress by workstream
                                </h4>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_2 = true; $__currentLoopData = $project->categories->take(7); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                    <div class="category-row">

                                        <div class="category-top">

                                            <span>
                                                <?php echo e($category->name); ?>

                                            </span>

                                            <strong>
                                                <?php echo e(number_format($category->progress, 1)); ?>%
                                            </strong>

                                        </div>

                                        <div class="category-track">

                                            <span style="width:<?php echo e(min(100, max(0, $category->progress))); ?>%"></span>

                                        </div>

                                    </div>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>

                                    <div class="empty-state">
                                        Progress categories are not configured.
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            </section>


                            
                            <section class="project-column">

                                <h4 class="column-title">
                                    <i class="bi bi-broadcast"></i>
                                    Latest live updates
                                </h4>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_2 = true; $__currentLoopData = $project->updates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $update): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                    <div class="update-item">

                                        <div class="update-date">
                                            <i class="bi bi-clock me-1"></i>
                                            <?php echo e($update->published_at?->format('d M Y')); ?>

                                        </div>

                                        <div class="update-title">
                                            <?php echo e($update->title); ?>

                                        </div>

                                        <p class="update-body">
                                            <?php echo e(\Illuminate\Support\Str::limit(strip_tags($update->body), 130)); ?>

                                        </p>

                                    </div>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>

                                    <div class="empty-state">
                                        No published updates yet.
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            </section>

                        </div>


                        
                        <div class="project-actions">

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($publicReportLinksEnabled): ?>
                                <a href="<?php echo e(route('reports.show', $project->slug)); ?>" class="btn-director">
                                    <i class="bi bi-file-earmark-text"></i>
                                    Project details
                                </a>

                                <a href="<?php echo e(route('reports.archive', $project->slug)); ?>" class="btn-archive">
                                    <i class="bi bi-archive"></i>
                                    Project archive
                                </a>
                            <?php else: ?>
                                <span class="secure-note">
                                    Secure report links are enabled. Authorized Director links
                                    are distributed privately by the administrator.
                                </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        </div>

                    </article>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                    <div class="empty-state">

                        <i class="bi bi-search"></i>

                        No projects match your search or selected status.

                    </div>

                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            </div>

        </section>

    </main>


    
    <footer class="site-footer">

        © <?php echo e(date('Y')); ?>


        <strong>Bangladesh National Insurance PLC</strong>

        · Project Development Monitoring Portal

    </footer>


    
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            if (!window.Chart) return;


            /*
             * Project Progress Chart
             */

            const progressCanvas = document.getElementById('progressChart');

            if (progressCanvas) {

                const projects = <?php echo json_encode($projectProgress, 15, 512) ?>;

                new Chart(progressCanvas, {

                    type: 'bar',

                    data: {

                        labels: projects.map(item =>
                            (item.code ? item.code + ' · ' : '') + item.name
                        ),

                        datasets: [{

                            data: projects.map(item => item.progress),

                            backgroundColor: '#16a98f',

                            hoverBackgroundColor: '#0c8977',

                            borderRadius: 6,

                            borderSkipped: false,

                            maxBarThickness: 24

                        }]

                    },

                    options: {

                        indexAxis: 'y',

                        responsive: true,

                        maintainAspectRatio: false,

                        interaction: {
                            intersect: false,
                            mode: 'nearest'
                        },

                        scales: {

                            x: {

                                min: 0,

                                max: 100,

                                ticks: {

                                    callback: value => value + '%',

                                    color: '#8b9aaa',

                                    font: {
                                        size: 10
                                    }

                                },

                                grid: {
                                    color: '#edf1f4',
                                    drawBorder: false
                                }

                            },

                            y: {

                                grid: {
                                    display: false
                                },

                                ticks: {

                                    autoSkip: false,

                                    color: '#52677b',

                                    font: {
                                        size: 10
                                    }

                                }

                            }

                        },

                        plugins: {

                            legend: {
                                display: false
                            },

                            tooltip: {

                                callbacks: {

                                    label: context =>
                                        Number(context.parsed.x).toFixed(1) + '% complete'

                                }

                            }

                        }

                    }

                });

            }


            /*
             * Project Status Chart
             */

            const statusCanvas = document.getElementById('statusChart');

            if (statusCanvas) {

                const status = <?php echo json_encode($statusChart, 15, 512) ?>;

                new Chart(statusCanvas, {

                    type: 'doughnut',

                    data: {

                        labels: status.labels,

                        datasets: [{

                            data: status.values,

                            backgroundColor: [
                                '#16a98f',
                                '#2868a6',
                                '#d7b65d'
                            ],

                            hoverOffset: 5,

                            borderWidth: 3,

                            borderColor: '#ffffff'

                        }]

                    },

                    options: {

                        responsive: true,

                        maintainAspectRatio: false,

                        cutout: '72%',

                        plugins: {

                            legend: {
                                display: false
                            },

                            tooltip: {

                                callbacks: {

                                    label: context =>
                                        context.label + ': ' + context.parsed

                                }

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