<?php
    use Illuminate\Support\Carbon;
    use Illuminate\Support\Facades\Route;
    use Illuminate\Support\Str;

    $projects = is_iterable($projects ?? null) ? collect($projects) : collect();
    $progressItems = is_iterable($projectProgress ?? null) ? collect($projectProgress) : collect();

    $statistics = $statistics ?? ['total' => 0, 'active' => 0, 'completed' => 0, 'on_hold' => 0];
    $averageProgress = (float) ($averageProgress ?? 0);

    $date = function ($value, $format = 'd M Y') {
        if (!$value) {
            return null;
        }
        try {
            return Carbon::parse($value)->format($format);
        } catch (\Throwable $e) {
            return null;
        }
    };

    $status = function ($value) {
        return match ($value) {
            'active' => 'In Progress',
            'completed' => 'Completed',
            'on_hold' => 'On Hold',
            'planning' => 'Planning',
            default => Str::headline($value ?: 'Unknown'),
        };
    };

    $statusClass = function ($value) {
        return match ($value) {
            'active' => 'active',
            'completed' => 'completed',
            'on_hold' => 'hold',
            'planning' => 'planning',
            default => 'other',
        };
    };

    $latestUpdates = $projects
        ->flatMap(function ($project) {
            return collect($project->updates ?? [])->map(
                fn($update) => [
                    'project' => $project,
                    'update' => $update,
                ],
            );
        })
        ->sortByDesc(fn($item) => data_get($item, 'update.published_at') ?: data_get($item, 'update.created_at'))
        ->take(5)
        ->values();

    $total = (int) ($statistics['total'] ?? 0);
    $active = (int) ($statistics['active'] ?? 0);
    $completed = (int) ($statistics['completed'] ?? 0);
    $onHold = (int) ($statistics['on_hold'] ?? 0);

    $hasReportRoute = Route::has('reports.show');
?>

<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101f2d">
    <title>Development Portfolio | Bangladesh National Insurance PLC</title>
    <meta name="description"
        content="Explore the development portfolio, construction milestones and project progress of Bangladesh National Insurance PLC.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --ink: #101f2d;
            --ink-2: #1b3447;
            --paper: #f7f7f4;
            --white: #fff;
            --teal: #168d7b;
            --teal-light: #dff1eb;
            --gold: #c7a45a;
            --muted: #79858d;
            --line: #e6e8e5;
            --green: #238c71;
            --shadow: 0 18px 55px rgba(16, 31, 45, .07);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 85px;
        }

        body {
            background: var(--paper);
            color: var(--ink);
            font-family: 'DM Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        select {
            font: inherit;
        }

        .container {
            width: min(1200px, calc(100% - 48px));
            margin: auto;
        }

        /* Navigation */

        .nav {
            height: 82px;
            background: #fff;
            display: flex;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 1px solid var(--line);
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand img {
            width: 51px;
            height: 51px;
            object-fit: contain;
        }

        .brand-name {
            font-family: Manrope, sans-serif;
            font-weight: 800;
            font-size: 13px;
            line-height: 1.35;
            color: var(--ink);
        }

        .brand-name small {
            display: block;
            margin-top: 4px;
            color: var(--teal);
            font-size: 9px;
            letter-spacing: 1.6px;
            text-transform: uppercase;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-links a {
            font-size: 11px;
            color: #64717a;
            font-weight: 700;
            transition: color .2s;
        }

        .nav-links a:hover {
            color: var(--teal);
        }

        .nav-admin {
            padding: 12px 19px;
            background: var(--ink);
            color: #fff;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
            transition: .2s;
        }

        .nav-admin:hover {
            background: var(--teal);
        }

        /* Hero */

        .hero {
            background: var(--ink);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero-grid {
            min-height: 570px;
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            align-items: center;
            gap: 55px;
            padding-top: 65px;
            padding-bottom: 65px;
        }

        .hero-copy {
            position: relative;
            z-index: 2;
        }

        .hero-kicker {
            color: #83c8b8;
            text-transform: uppercase;
            letter-spacing: 2.5px;
            font-size: 10px;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
        }

        .hero-kicker:before {
            content: "";
            height: 1px;
            width: 32px;
            background: var(--gold);
        }

        .hero h1 {
            font-family: Manrope, sans-serif;
            font-size: clamp(42px, 5.3vw, 70px);
            line-height: 1.12;
            letter-spacing: -3px;
            font-weight: 800;
            max-width: 650px;
        }

        .hero h1 em {
            color: #83c8b8;
            font-style: normal;
        }

        .hero-description {
            max-width: 480px;
            color: rgba(255, 255, 255, .63);
            line-height: 1.9;
            font-size: 13px;
            margin-top: 25px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 32px;
        }

        .hero-button {
            padding: 14px 22px;
            background: var(--teal);
            color: #fff;
            font-size: 11px;
            font-weight: 800;
            border-radius: 3px;
            transition: .2s;
        }

        .hero-button:hover {
            background: #20a48f;
        }

        .hero-secondary {
            padding: 14px 20px;
            border: 1px solid rgba(255, 255, 255, .25);
            color: white;
            font-size: 11px;
            font-weight: 700;
            border-radius: 3px;
        }

        .hero-secondary:hover {
            background: rgba(255, 255, 255, .08);
        }

        .hero-visual {
            min-height: 380px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-visual::before {
            content: "";
            position: absolute;
            width: 330px;
            height: 330px;
            border: 1px solid rgba(255, 255, 255, .12);
            transform: rotate(45deg);
        }

        .hero-visual::after {
            content: "";
            position: absolute;
            width: 245px;
            height: 245px;
            border: 1px solid rgba(199, 164, 90, .35);
            transform: rotate(45deg);
        }

        .architecture-art {
            width: 260px;
            height: 330px;
            position: relative;
            z-index: 1;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            gap: 9px;
            padding: 0 25px;
        }

        .tower {
            width: 58px;
            position: relative;
            background: linear-gradient(100deg, #34556a, #7793a0 45%, #29485b);
            border: 1px solid rgba(255, 255, 255, .22);
        }

        .tower:before {
            content: "";
            position: absolute;
            inset: 12px 8px;
            background: repeating-linear-gradient(to bottom,
                    rgba(192, 229, 225, .6) 0 3px,
                    transparent 3px 17px);
        }

        .tower.one {
            height: 170px;
        }

        .tower.two {
            height: 265px;
            width: 68px;
        }

        .tower.three {
            height: 215px;
        }

        .hero-visual-label {
            position: absolute;
            bottom: 8px;
            right: 0;
            z-index: 2;
            color: rgba(255, 255, 255, .48);
            font-size: 9px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .hero-bottom {
            border-top: 1px solid rgba(255, 255, 255, .13);
            display: grid;
            grid-template-columns: repeat(4, 1fr);
        }

        .hero-metric {
            padding: 25px 20px 26px 0;
            border-right: 1px solid rgba(255, 255, 255, .13);
        }

        .hero-metric:not(:first-child) {
            padding-left: 25px;
        }

        .hero-metric:last-child {
            border-right: 0;
        }

        .hero-metric strong {
            display: block;
            font-family: Manrope, sans-serif;
            font-size: 27px;
            font-weight: 800;
        }

        .hero-metric span {
            display: block;
            margin-top: 5px;
            color: rgba(255, 255, 255, .52);
            font-size: 10px;
        }

        /* Section titles */

        .section {
            padding: 90px 0;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 25px;
            margin-bottom: 38px;
        }

        .overline {
            color: var(--teal);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .section-title {
            font-family: Manrope, sans-serif;
            font-size: clamp(27px, 3.5vw, 39px);
            line-height: 1.25;
            letter-spacing: -1.4px;
            font-weight: 800;
        }

        .section-intro {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.9;
            max-width: 480px;
            margin-top: 12px;
        }

        .section-number {
            color: #d9dfdb;
            font-family: Manrope, sans-serif;
            font-size: 52px;
            font-weight: 800;
            line-height: 1;
        }

        /* Latest update feature */

        .latest-feature {
            background: #e9eeea;
            padding: 30px 0;
        }

        .latest-inner {
            display: grid;
            grid-template-columns: 175px 1fr auto;
            gap: 25px;
            align-items: center;
        }

        .latest-tag {
            color: var(--teal);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .latest-tag span {
            display: block;
            color: #8a9690;
            font-size: 9px;
            letter-spacing: .5px;
            margin-top: 8px;
        }

        .latest-content h3 {
            font-family: Manrope, sans-serif;
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .latest-content p {
            font-size: 11px;
            color: #68766f;
            line-height: 1.7;
        }

        .latest-content small {
            display: block;
            color: var(--teal);
            font-size: 10px;
            font-weight: 700;
            margin-top: 7px;
        }

        .latest-date {
            color: #65736d;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* Portfolio */

        .portfolio-section {
            background: var(--paper);
        }

        .portfolio-tools {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
        }

        .portfolio-count {
            font-size: 11px;
            color: var(--muted);
        }

        .filter-form {
            display: flex;
            gap: 8px;
        }

        .filter-form input,
        .filter-form select {
            height: 42px;
            background: white;
            border: 1px solid var(--line);
            border-radius: 3px;
            padding: 0 13px;
            outline: none;
            color: var(--ink);
            font-size: 11px;
        }

        .filter-form input {
            width: 230px;
        }

        .filter-form input:focus,
        .filter-form select:focus {
            border-color: var(--teal);
        }

        .filter-form button {
            border: 0;
            background: var(--ink);
            color: white;
            padding: 0 17px;
            font-size: 10px;
            font-weight: 800;
            cursor: pointer;
        }

        .project-list {
            display: grid;
            gap: 18px;
        }

        .project {
            display: grid;
            grid-template-columns: 72px minmax(0, 1fr) 190px;
            gap: 25px;
            align-items: center;
            padding: 28px;
            background: white;
            border: 1px solid var(--line);
            transition: .25s;
        }

        .project:hover {
            border-color: #c7ded7;
            box-shadow: var(--shadow);
            transform: translateY(-2px);
        }

        .project-index {
            align-self: stretch;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding-top: 4px;
            color: #d6ded9;
            font-family: Manrope, sans-serif;
            font-size: 28px;
            font-weight: 800;
        }

        .project-main {
            min-width: 0;
        }

        .project-code {
            color: var(--teal);
            font-size: 9px;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .project-name {
            font-family: Manrope, sans-serif;
            font-size: 20px;
            line-height: 1.35;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .project-location {
            color: #84918c;
            font-size: 10px;
            margin-top: 7px;
        }

        .project-location span {
            color: var(--teal);
            margin-right: 5px;
        }

        .project-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 18px;
            margin-top: 16px;
        }

        .project-meta span {
            color: #7c8982;
            font-size: 10px;
        }

        .project-meta strong {
            color: #3c4c45;
        }

        .project-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 9px;
            border-radius: 2px;
            font-size: 9px;
            font-weight: 800;
            margin-top: 15px;
        }

        .project-status:before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .project-status.active {
            color: #16836e;
            background: #e5f3ee;
        }

        .project-status.completed {
            color: #3477a5;
            background: #eaf2f8;
        }

        .project-status.hold {
            color: #a47a35;
            background: #f8f0df;
        }

        .project-status.planning {
            color: #7561a5;
            background: #f0ecf8;
        }

        .project-status.other {
            color: #6d7880;
            background: #eef0f1;
        }

        .project-progress {
            padding-left: 23px;
            border-left: 1px solid var(--line);
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            align-items: center;
            margin-bottom: 10px;
        }

        .progress-label span {
            font-size: 9px;
            color: #89948e;
            font-weight: 700;
        }

        .progress-label strong {
            font-family: Manrope, sans-serif;
            font-size: 21px;
            font-weight: 800;
        }

        .progress-track {
            height: 5px;
            background: #e9eeeb;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: var(--teal);
        }

        .project-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--teal);
            font-size: 10px;
            font-weight: 800;
            margin-top: 17px;
        }

        .project-link:hover {
            color: var(--ink);
        }

        .project-extra {
            grid-column: 2 / -1;
            border-top: 1px solid var(--line);
            padding-top: 18px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .extra-title {
            color: #64736b;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .tag-list {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .tag {
            background: #f0f5f2;
            color: #5e7468;
            font-size: 9px;
            padding: 6px 9px;
        }

        .timeline-mini {
            display: grid;
            gap: 9px;
        }

        .timeline-line {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            color: #67766e;
            font-size: 10px;
            line-height: 1.5;
        }

        .timeline-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            flex-shrink: 0;
            margin-top: 4px;
            background: var(--teal);
        }

        .timeline-dot.pending {
            background: #bdc7c0;
        }

        .timeline-line small {
            display: block;
            color: #a1aaa4;
            font-size: 9px;
            margin-top: 2px;
        }

        .updates-mini {
            grid-column: 2 / -1;
            border-top: 1px solid var(--line);
            padding-top: 16px;
        }

        .update-mini-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 7px 0;
            color: #59685f;
            font-size: 10px;
        }

        .update-mini-row time {
            color: #9ba59f;
            white-space: nowrap;
            font-size: 9px;
        }

        /* Progress and analytics */

        .performance {
            background: var(--ink);
            color: white;
        }

        .performance .section-title {
            color: white;
        }

        .performance .section-intro {
            color: rgba(255, 255, 255, .55);
        }

        .performance .overline {
            color: #83c8b8;
        }

        .performance-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 55px;
        }

        .performance-card {
            border-top: 1px solid rgba(255, 255, 255, .18);
            padding-top: 25px;
        }

        .performance-heading {
            font-family: Manrope, sans-serif;
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .performance-subtitle {
            color: rgba(255, 255, 255, .48);
            font-size: 10px;
            margin-bottom: 28px;
            line-height: 1.7;
        }

        .average-box {
            padding: 24px;
            background: #193548;
            border-left: 3px solid var(--gold);
            margin-bottom: 28px;
        }

        .average-box span {
            display: block;
            color: rgba(255, 255, 255, .5);
            font-size: 10px;
        }

        .average-box strong {
            display: block;
            font-family: Manrope, sans-serif;
            font-size: 39px;
            margin-top: 4px;
        }

        .rank-list {
            display: grid;
            gap: 19px;
        }

        .rank-top {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 8px;
            font-size: 10px;
        }

        .rank-top span:first-child {
            color: rgba(255, 255, 255, .75);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .rank-top strong {
            color: #83c8b8;
            white-space: nowrap;
        }

        .rank-track {
            height: 4px;
            background: rgba(255, 255, 255, .12);
        }

        .rank-fill {
            height: 100%;
            background: #83c8b8;
        }

        .status-list {
            display: grid;
            gap: 24px;
        }

        .status-item {
            display: grid;
            grid-template-columns: 105px 1fr 30px;
            align-items: center;
            gap: 12px;
        }

        .status-item label {
            color: rgba(255, 255, 255, .65);
            font-size: 10px;
        }

        .status-track {
            height: 6px;
            background: rgba(255, 255, 255, .12);
        }

        .status-fill {
            height: 100%;
        }

        .status-item strong {
            text-align: right;
            font-size: 11px;
        }

        .performance-note {
            color: rgba(255, 255, 255, .42);
            font-size: 10px;
            line-height: 1.8;
            margin-top: 30px;
        }

        /* Updates feed */

        .updates-section {
            background: #fff;
        }

        .updates-layout {
            display: grid;
            grid-template-columns: .65fr 1.35fr;
            gap: 70px;
        }

        .updates-intro {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.9;
            margin-top: 15px;
        }

        .updates-feed {
            border-top: 1px solid var(--line);
        }

        .feed-item {
            display: grid;
            grid-template-columns: 95px 1fr;
            gap: 20px;
            padding: 20px 0;
            border-bottom: 1px solid var(--line);
        }

        .feed-date {
            color: var(--teal);
            font-size: 10px;
            font-weight: 800;
        }

        .feed-date small {
            display: block;
            color: #a0aaa4;
            font-size: 9px;
            font-weight: 500;
            margin-top: 4px;
        }

        .feed-title {
            font-family: Manrope, sans-serif;
            font-size: 14px;
            font-weight: 800;
            line-height: 1.5;
        }

        .feed-project {
            color: #84918a;
            font-size: 10px;
            margin-top: 5px;
        }

        /* Footer */

        .footer {
            background: #0b1721;
            color: white;
            padding: 48px 0 22px;
        }

        .footer-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 35px;
            padding-bottom: 32px;
        }

        .footer-description {
            color: rgba(255, 255, 255, .45);
            font-size: 10px;
            line-height: 1.9;
            max-width: 390px;
            margin-top: 15px;
        }

        .footer-links {
            display: flex;
            flex-wrap: wrap;
            gap: 22px;
        }

        .footer-links a {
            color: rgba(255, 255, 255, .65);
            font-size: 10px;
        }

        .footer-links a:hover {
            color: #83c8b8;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, .1);
            padding-top: 18px;
            display: flex;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            color: rgba(255, 255, 255, .36);
            font-size: 9px;
        }

        .empty-state {
            background: white;
            border: 1px solid var(--line);
            padding: 55px 20px;
            text-align: center;
        }

        .empty-state h3 {
            font-family: Manrope, sans-serif;
            font-size: 18px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 8px;
        }

        /* Responsive */

        @media (max-width: 950px) {
            .hero-grid {
                gap: 20px;
            }

            .hero-visual {
                transform: scale(.85);
            }

            .nav-links {
                gap: 16px;
            }

            .project {
                grid-template-columns: 48px minmax(0, 1fr) 155px;
                gap: 18px;
            }

            .performance-grid {
                gap: 30px;
            }

            .updates-layout {
                gap: 35px;
            }
        }

        @media (max-width: 720px) {
            .container {
                width: calc(100% - 34px);
            }

            .nav {
                height: 70px;
            }

            .brand img {
                width: 43px;
                height: 43px;
            }

            .brand-name {
                font-size: 11px;
            }

            .nav-links {
                display: none;
            }

            .nav-admin {
                padding: 10px 13px;
                font-size: 10px;
            }

            .hero-grid {
                min-height: auto;
                grid-template-columns: 1fr;
                padding-top: 65px;
                padding-bottom: 0;
            }

            .hero h1 {
                font-size: clamp(40px, 10vw, 58px);
                letter-spacing: -2px;
            }

            .hero-description {
                font-size: 12px;
            }

            .hero-visual {
                min-height: 300px;
                transform: scale(.85);
                margin-top: -15px;
            }

            .hero-bottom {
                grid-template-columns: repeat(2, 1fr);
            }

            .hero-metric {
                padding: 17px 12px 17px 0;
            }

            .hero-metric:not(:first-child) {
                padding-left: 15px;
            }

            .hero-metric:nth-child(2) {
                border-right: 0;
            }

            .hero-metric:nth-child(3) {
                padding-left: 0;
                border-top: 1px solid rgba(255, 255, 255, .13);
            }

            .hero-metric:nth-child(4) {
                border-top: 1px solid rgba(255, 255, 255, .13);
            }

            .hero-metric strong {
                font-size: 23px;
            }

            .latest-inner {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .latest-date {
                padding-top: 10px;
                border-top: 1px solid #dce3dd;
            }

            .section {
                padding: 65px 0;
            }

            .section-heading {
                align-items: flex-start;
            }

            .section-number {
                font-size: 36px;
            }

            .portfolio-tools {
                align-items: stretch;
                flex-direction: column;
            }

            .filter-form {
                display: grid;
                grid-template-columns: 1fr 1fr auto;
            }

            .filter-form input {
                width: 100%;
                grid-column: 1 / -1;
            }

            .filter-form select {
                min-width: 0;
                width: 100%;
            }

            .filter-form button {
                min-height: 42px;
            }

            .project {
                grid-template-columns: 35px minmax(0, 1fr);
                padding: 20px 16px;
                gap: 12px;
            }

            .project-index {
                font-size: 22px;
            }

            .project-name {
                font-size: 17px;
            }

            .project-progress {
                grid-column: 2;
                border-left: 0;
                padding: 0;
                margin-top: 3px;
            }

            .project-extra {
                grid-column: 1 / -1;
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .updates-mini {
                grid-column: 1 / -1;
            }

            .performance-grid {
                grid-template-columns: 1fr;
                gap: 45px;
            }

            .updates-layout {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .footer-top {
                flex-direction: column;
            }
        }

        @media (max-width: 420px) {
            .container {
                width: calc(100% - 26px);
            }

            .hero h1 {
                font-size: 39px;
            }

            .hero-visual {
                min-height: 250px;
                transform: scale(.72);
                margin: -25px 0;
            }

            .hero-button,
            .hero-secondary {
                padding: 13px 14px;
            }

            .hero-metric strong {
                font-size: 21px;
            }

            .section-title {
                font-size: 27px;
            }

            .project-meta {
                gap: 8px 12px;
            }

            .feed-item {
                grid-template-columns: 75px 1fr;
                gap: 12px;
            }

            .status-item {
                grid-template-columns: 82px 1fr 25px;
                gap: 8px;
            }

            .footer-links {
                gap: 14px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            *,
            *::before,
            *::after {
                transition: none !important;
            }
        }
    </style>
</head>

<body>

    
    <header class="nav">
        <div class="container nav-inner">
            <a href="<?php echo e(url('/')); ?>" class="brand">
                <img src="https://bniplc.com/website/assets/images/common/bnic_logo.png" alt="BNI PLC">
                <span class="brand-name">
                    Bangladesh National<br>Insurance PLC
                    <small>Development Portfolio</small>
                </span>
            </a>

            <nav class="nav-links">
                <a href="#home">Overview</a>
                <a href="#portfolio">Projects</a>
                <a href="#performance">Performance</a>
                <a href="#updates">Latest Updates</a>
            </nav>

            <a href="<?php echo e(url('/login')); ?>" class="nav-admin">Admin Login ↗</a>
        </div>
    </header>


    
    <section class="hero" id="home">
        <div class="container">

            <div class="hero-grid">
                <div class="hero-copy">
                    <div class="hero-kicker">Bangladesh National Insurance PLC</div>

                    <h1>
                        Building<br>
                        Tomorrow.<br>
                        <em>Progress Today.</em>
                    </h1>

                    <p class="hero-description">
                        A transparent view of our real estate development journey.
                        Explore our projects, follow construction milestones and
                        discover the progress behind every development.
                    </p>

                    <div class="hero-actions">
                        <a href="#portfolio" class="hero-button">Explore Our Projects ↗</a>
                        <a href="#performance" class="hero-secondary">Portfolio Performance</a>
                    </div>
                </div>

                <div class="hero-visual" aria-hidden="true">
                    <div class="architecture-art">
                        <div class="tower one"></div>
                        <div class="tower two"></div>
                        <div class="tower three"></div>
                    </div>
                    <span class="hero-visual-label">Development · Progress · Excellence</span>
                </div>
            </div>

            <div class="hero-bottom">
                <div class="hero-metric">
                    <strong><?php echo e(number_format($total)); ?></strong>
                    <span>Total Development Projects</span>
                </div>
                <div class="hero-metric">
                    <strong><?php echo e(number_format($active)); ?></strong>
                    <span>Ongoing Projects</span>
                </div>
                <div class="hero-metric">
                    <strong><?php echo e(number_format($completed)); ?></strong>
                    <span>Completed Projects</span>
                </div>
                <div class="hero-metric">
                    <strong><?php echo e(number_format($averageProgress, 1)); ?>%</strong>
                    <span>Average Portfolio Progress</span>
                </div>
            </div>

        </div>
    </section>


    
    <section class="latest-feature">
        <div class="container">

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($latestUpdates->isNotEmpty()): ?>
                <?php
                    $featured = $latestUpdates->first();
                    $featuredUpdate = $featured['update'];
                    $featuredProject = $featured['project'];
                ?>

                <div class="latest-inner">
                    <div class="latest-tag">
                        Latest Development
                        <span>Recently published update</span>
                    </div>

                    <div class="latest-content">
                        <h3><?php echo e(data_get($featuredUpdate, 'title', 'Project Development Update')); ?></h3>
                        <p>
                            <?php echo e(Str::limit(strip_tags(data_get($featuredUpdate, 'body', 'A new project update has been published.')), 200)); ?>

                        </p>
                        <small><?php echo e($featuredProject->name); ?></small>
                    </div>

                    <div class="latest-date">
                        <?php echo e($date(data_get($featuredUpdate, 'published_at') ?: data_get($featuredUpdate, 'created_at')) ?: 'Recently'); ?>

                    </div>
                </div>
            <?php else: ?>
                <div class="latest-inner">
                    <div class="latest-tag">Development Updates</div>
                    <div class="latest-content">
                        <h3>Our development journey continues.</h3>
                        <p>Published project updates will appear here.</p>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        </div>
    </section>


    
    <section class="section portfolio-section" id="portfolio">
        <div class="container">

            <div class="section-heading">
                <div>
                    <div class="overline">01 / Our Portfolio</div>
                    <h2 class="section-title">Projects That Shape<br>Our Future.</h2>
                    <p class="section-intro">
                        Explore our development portfolio and follow the progress
                        of each project, from planning through completion.
                    </p>
                </div>
                <div class="section-number">01</div>
            </div>

            <div class="portfolio-tools">
                <div class="portfolio-count">
                    <?php echo e($projects->count()); ?> projects currently displayed
                </div>

                <form action="<?php echo e(url('/')); ?>" method="GET" class="filter-form">
                    <input type="search" name="search" value="<?php echo e(request('search')); ?>"
                        placeholder="Search projects..." aria-label="Search projects">

                    <select name="status" aria-label="Filter by status">
                        <option value="">All Statuses</option>
                        <option value="active" <?php if(request('status') === 'active'): echo 'selected'; endif; ?>>In Progress</option>
                        <option value="completed" <?php if(request('status') === 'completed'): echo 'selected'; endif; ?>>Completed</option>
                        <option value="on_hold" <?php if(request('status') === 'on_hold'): echo 'selected'; endif; ?>>On Hold</option>
                        <option value="planning" <?php if(request('status') === 'planning'): echo 'selected'; endif; ?>>Planning</option>
                    </select>

                    <button type="submit">FILTER ↗</button>
                </form>
            </div>


            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($projects->isNotEmpty()): ?>

                <div class="project-list">

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $progress = max(0, min(100, (float) ($project->progress ?? 0)));
                            $categories = collect($project->categories ?? []);
                            $milestones = collect($project->milestones ?? []);
                            $updates = collect($project->updates ?? []);

                            $slug = $project->slug ?? null;
                            $showReport = ($publicReportLinksEnabled ?? false) && $hasReportRoute && $slug;
                        ?>

                        <article class="project">

                            <div class="project-index">
                                <?php echo e(str_pad($index + 1, 2, '0', STR_PAD_LEFT)); ?>

                            </div>

                            <div class="project-main">

                                <div class="project-code">
                                    <?php echo e($project->project_code ?: 'Development Project'); ?>

                                </div>

                                <h3 class="project-name"><?php echo e($project->name); ?></h3>

                                <div class="project-location">
                                    <span>⌖</span><?php echo e($project->location ?: 'Location not specified'); ?>

                                </div>

                                <div class="project-meta">
                                    <span>Categories: <strong><?php echo e($categories->count()); ?></strong></span>
                                    <span>Milestones: <strong><?php echo e($milestones->count()); ?></strong></span>
                                    <span>Expected:
                                        <strong><?php echo e($date($project->expected_completion_date ?? null) ?: 'Not specified'); ?></strong></span>
                                </div>

                                <span class="project-status <?php echo e($statusClass($project->status ?? null)); ?>">
                                    <?php echo e($status($project->status ?? null)); ?>

                                </span>

                            </div>

                            <div class="project-progress">
                                <div class="progress-label">
                                    <span>PROJECT PROGRESS</span>
                                    <strong><?php echo e(number_format($progress, 1)); ?>%</strong>
                                </div>

                                <div class="progress-track" role="progressbar"
                                    aria-label="<?php echo e($project->name); ?> progress" aria-valuenow="<?php echo e($progress); ?>"
                                    aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-fill" style="width: <?php echo e($progress); ?>%"></div>
                                </div>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showReport): ?>
                                    <a href="<?php echo e(route('reports.show', $slug)); ?>" class="project-link">
                                        Explore Project ↗
                                    </a>
                                <?php else: ?>
                                    <a href="#performance" class="project-link">
                                        View Progress ↗
                                    </a>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>


                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($categories->isNotEmpty() || $milestones->isNotEmpty()): ?>
                                <div class="project-extra">

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($categories->isNotEmpty()): ?>
                                        <div>
                                            <div class="extra-title">Development Areas</div>
                                            <div class="tag-list">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <span class="tag"><?php echo e($category->name); ?></span>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($milestones->isNotEmpty()): ?>
                                        <div>
                                            <div class="extra-title">Recent Milestones</div>
                                            <div class="timeline-mini">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $milestones->sortByDesc('created_at')->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $milestone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php
                                                        $milestoneStatus = strtolower(
                                                            (string) ($milestone->status ?? ''),
                                                        );
                                                        $done = in_array(
                                                            $milestoneStatus,
                                                            ['completed', 'approved', 'done'],
                                                            true,
                                                        );
                                                    ?>

                                                    <div class="timeline-line">
                                                        <span
                                                            class="timeline-dot <?php echo e($done ? '' : 'pending'); ?>"></span>
                                                        <span>
                                                            <?php echo e($milestone->title ?? ($milestone->name ?? 'Development milestone')); ?>

                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($milestone->target_date): ?>
                                                                <small>Target:
                                                                    <?php echo e($date($milestone->target_date)); ?></small>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </span>
                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($updates->isNotEmpty()): ?>
                                <div class="updates-mini">
                                    <div class="extra-title">Latest Published Updates</div>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $updates->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $update): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="update-mini-row">
                                            <span><?php echo e($update->title ?? 'Development update'); ?></span>
                                            <time>
                                                <?php echo e($date($update->published_at ?? $update->created_at) ?: 'Recently'); ?>

                                            </time>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </div>
            <?php else: ?>
                <div class="empty-state">
                    <h3>No Projects Available</h3>
                    <p>There are currently no projects matching your search criteria.</p>
                </div>

            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        </div>
    </section>


    
    <section class="section performance" id="performance">
        <div class="container">

            <div class="section-heading">
                <div>
                    <div class="overline">02 / Performance</div>
                    <h2 class="section-title">Progress in Perspective.</h2>
                    <p class="section-intro">
                        A closer look at the progress of our development portfolio
                        and the current status of each project.
                    </p>
                </div>
                <div class="section-number" style="color:rgba(255,255,255,.13)">02</div>
            </div>

            <div class="performance-grid">

                <div class="performance-card">
                    <h3 class="performance-heading">Project Progress</h3>
                    <p class="performance-subtitle">
                        Top projects ranked by recorded completion percentage.
                    </p>

                    <div class="average-box">
                        <span>AVERAGE PORTFOLIO PROGRESS</span>
                        <strong><?php echo e(number_format($averageProgress, 1)); ?>%</strong>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($progressItems->isNotEmpty()): ?>
                        <div class="rank-list">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $progressItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $itemProgress = max(0, min(100, (float) data_get($item, 'progress', 0)));
                                ?>

                                <div>
                                    <div class="rank-top">
                                        <span>
                                            <?php echo e(data_get($item, 'name', 'Unnamed Project')); ?>

                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(data_get($item, 'code')): ?>
                                                · <?php echo e(data_get($item, 'code')); ?>

                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </span>
                                        <strong><?php echo e(number_format($itemProgress, 1)); ?>%</strong>
                                    </div>

                                    <div class="rank-track">
                                        <div class="rank-fill" style="width: <?php echo e($itemProgress); ?>%"></div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php else: ?>
                        <p class="performance-subtitle">Project progress information is not currently available.</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>


                <div class="performance-card">
                    <h3 class="performance-heading">Portfolio Status</h3>
                    <p class="performance-subtitle">
                        Distribution of projects by their current status.
                    </p>

                    <?php
                        $statusData = [
                            ['label' => 'In Progress', 'value' => $active, 'color' => '#83c8b8'],
                            ['label' => 'Completed', 'value' => $completed, 'color' => '#669bc4'],
                            ['label' => 'On Hold', 'value' => $onHold, 'color' => '#c7a45a'],
                        ];
                    ?>

                    <div class="status-list">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $statusData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $percentage = $total > 0 ? min(100, ($item['value'] / $total) * 100) : 0;
                            ?>

                            <div class="status-item">
                                <label><?php echo e($item['label']); ?></label>
                                <div class="status-track">
                                    <div class="status-fill"
                                        style="width: <?php echo e($percentage); ?>%; background: <?php echo e($item['color']); ?>"></div>
                                </div>
                                <strong><?php echo e($item['value']); ?></strong>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <p class="performance-note">
                        Statistics reflect the project records currently available in the development monitoring
                        platform.
                    </p>
                </div>

            </div>
        </div>
    </section>


    
    <section class="section updates-section" id="updates">
        <div class="container">

            <div class="updates-layout">

                <div>
                    <div class="overline">03 / Development Journal</div>
                    <h2 class="section-title">The Latest<br>From Our Sites.</h2>
                    <p class="updates-intro">
                        Follow the latest published developments, decisions and
                        progress updates across our project portfolio.
                    </p>
                </div>

                <div class="updates-feed">

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $latestUpdates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $update = $entry['update'];
                            $project = $entry['project'];
                            $updateDate = $date(data_get($update, 'published_at') ?: data_get($update, 'created_at'));
                        ?>

                        <article class="feed-item">

                            <div class="feed-date">
                                <?php echo e($updateDate ?: 'Recently'); ?>

                                <small>Published</small>
                            </div>

                            <div>
                                <h3 class="feed-title">
                                    <?php echo e(data_get($update, 'title', 'Project Development Update')); ?>

                                </h3>

                                <div class="feed-project">
                                    <?php echo e($project->name); ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($project->project_code): ?>
                                        · <?php echo e($project->project_code); ?>

                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>

                        </article>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="empty-state">
                            <h3>No Published Updates Yet</h3>
                            <p>New development updates will appear here when published.</p>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </div>

            </div>

        </div>
    </section>


    
    <footer class="footer">
        <div class="container">

            <div class="footer-top">

                <div>
                    <a href="<?php echo e(url('/')); ?>" class="brand">
                        <img src="https://bniplc.com/website/assets/images/common/bnic_logo.png" alt="BNI PLC">
                        <span class="brand-name" style="color:#fff">
                            Bangladesh National<br>Insurance PLC
                            <small style="color:#83c8b8">Development Portfolio</small>
                        </span>
                    </a>

                    <p class="footer-description">
                        A commitment to responsible development, transparent project monitoring
                        and continuous progress.
                    </p>
                </div>

                <nav class="footer-links">
                    <a href="#home">Overview</a>
                    <a href="#portfolio">Projects</a>
                    <a href="#performance">Performance</a>
                    <a href="#updates">Latest Updates</a>
                    <a href="https://www.bniplc.com" target="_blank" rel="noopener noreferrer">Corporate Website
                        ↗</a>
                </nav>

            </div>

            <div class="footer-bottom">
                <span>© <?php echo e(date('Y')); ?> Bangladesh National Insurance PLC. All rights reserved.</span>
                <span>Project Development Monitoring Platform</span>
            </div>

        </div>
    </footer>

</body>

</html>
<?php /**PATH D:\Herd\bni-project-track\resources\views/welcome-v2.blade.php ENDPATH**/ ?>