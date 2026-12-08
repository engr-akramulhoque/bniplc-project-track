@extends('reports.layout')

@section('title', $project->name . ' | Project Progress Report')

@section('hero')
    {{-- The reports.layout already provides the .report-hero wrapper --}}
    <div class="report-hero-content">
        <div class="report-eyebrow">
            <span></span>
            Director Project Report
        </div>

        <h1>{{ $project->name }}</h1>

        <div class="report-hero-meta">
            <span>
                <i class="bi bi-geo-alt"></i>
                {{ $project->location ?: 'Location not specified' }}
            </span>

            @if (config('project-reporting.public.show_project_code'))
                <span>
                    <i class="bi bi-hash"></i>
                    {{ $project->project_code }}
                </span>
            @endif
        </div>
    </div>

    <div class="report-hero-status">
        <span class="report-status status-{{ $project->status }}">
            {{ $project->status_label }}
        </span>
    </div>

    <div class="report-hero-icon">
        <i class="bi bi-buildings"></i>
    </div>
@endsection

@section('content')

    @php
        $key = request()->segment(2);
        $progress = min(100, max(0, (float) $project->progress));

        $statusColors = [
            'planned' => 'secondary',
            'in_progress' => 'info',
            'completed' => 'success',
            'delayed' => 'danger',
            'on_hold' => 'warning',
        ];
    @endphp

    <style>
        /* =====================================================
               BNI PLC | PROJECT PROGRESS REPORT
            ===================================================== */

        .project-report-page {
            --rp-navy: #0b2542;
            --rp-navy-light: #12395d;
            --rp-teal: #16a98f;
            --rp-teal-dark: #0c8977;
            --rp-gold: #d7b65d;
            --rp-ink: #182f45;
            --rp-muted: #718397;
            --rp-line: #e7edf2;
            --rp-soft: #f3f6f9;
            --rp-soft-teal: #e8f7f3;

            color: var(--rp-ink);
            font-family: "DM Sans", sans-serif;
            min-width: 0;
            width: 100%;
        }

        .project-report-page *,
        .project-report-page *::before,
        .project-report-page *::after {
            box-sizing: border-box;
        }

        /* =====================================================
               HERO - USES THE WRAPPER FROM reports.layout
            ===================================================== */

        .report-hero {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            width: 100%;
            min-width: 0;
            padding: 30px 34px;
            margin-bottom: 20px;
            overflow: hidden;
            background: linear-gradient(110deg, #fff 0%, #fff 68%, #f0faf7 100%);
            border: 1px solid #e4ebf0;
            border-radius: 16px;
            box-shadow: 0 12px 35px rgba(14, 42, 68, .055);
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

        .report-hero-content {
            position: relative;
            z-index: 1;
            flex: 1;
            min-width: 0;
        }

        .report-eyebrow {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--rp-teal-dark);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .report-eyebrow span {
            width: 22px;
            height: 2px;
            flex: none;
            background: var(--rp-gold);
        }

        .report-hero h1 {
            color: var(--rp-navy);
            font: 800 clamp(23px, 3vw, 32px)/1.25 "Manrope", sans-serif;
            letter-spacing: -.7px;
            margin: 0 0 10px;
            overflow-wrap: anywhere;
        }

        .report-hero-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px 18px;
            color: var(--rp-muted);
            font-size: 11px;
        }

        .report-hero-meta span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .report-hero-meta i {
            color: var(--rp-teal);
        }

        .report-hero-status,
        .report-hero-icon {
            position: relative;
            z-index: 1;
            flex: none;
        }

        .report-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 14px;
            border-radius: 30px;
            background: #e8f7f3;
            color: #07866f;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .report-status::before {
            content: "";
            width: 7px;
            height: 7px;
            background: currentColor;
            border-radius: 50%;
        }

        .report-status.status-completed {
            color: #2868a6;
            background: #edf4fb;
        }

        .report-status.status-on_hold {
            color: #a17d22;
            background: #fbf5e6;
        }

        .report-status.status-delayed {
            color: #c44d4d;
            background: #fff0f0;
        }

        .report-status.status-active,
        .report-status.status-in_progress {
            color: #07866f;
            background: #e8f7f3;
        }

        .report-hero-icon {
            width: 78px;
            height: 78px;
            display: grid;
            place-items: center;
            color: var(--rp-teal-dark);
            background: #eaf7f4;
            border: 1px solid #d7eee8;
            border-radius: 21px;
            font-size: 32px;
            transform: rotate(3deg);
        }

        /* =====================================================
               COMMON CARDS AND TYPOGRAPHY
            ===================================================== */

        .rp-card {
            height: 100%;
            min-width: 0;
            padding: 23px;
            background: #fff;
            border: 1px solid var(--rp-line);
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(14, 42, 68, .035);
        }

        .rp-eyebrow {
            color: var(--rp-teal-dark);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .rp-title {
            color: var(--rp-navy);
            font: 800 17px/1.4 "Manrope", sans-serif;
            margin: 0;
            overflow-wrap: anywhere;
        }

        .rp-subtitle {
            color: var(--rp-muted);
            font-size: 11px;
            line-height: 1.6;
            margin: 5px 0 0;
        }

        /* =====================================================
               OVERALL PROGRESS
            ===================================================== */

        .rp-progress-card {
            position: relative;
            overflow: hidden;
        }

        .rp-progress-card::after {
            content: "";
            position: absolute;
            width: 130px;
            height: 130px;
            right: -55px;
            bottom: -65px;
            background: rgba(22, 169, 143, .045);
            border-radius: 50%;
            pointer-events: none;
        }

        .rp-progress-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;
        }

        .rp-progress-number {
            color: var(--rp-navy);
            font: 800 43px/1.1 "Manrope", sans-serif;
            letter-spacing: -2px;
        }

        .rp-progress-number span {
            font-size: 22px;
            letter-spacing: 0;
        }

        .rp-date-range {
            color: var(--rp-muted);
            font-size: 10px;
            line-height: 1.9;
            text-align: right;
        }

        .rp-progress-track {
            width: 100%;
            height: 11px;
            background: #edf1f4;
            border-radius: 30px;
            overflow: hidden;
        }

        .rp-progress-track span {
            display: block;
            height: 100%;
            background: linear-gradient(90deg, var(--rp-teal), #65cdb5);
            border-radius: inherit;
            transition: width .5s ease;
        }

        .rp-progress-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            color: var(--rp-muted);
            font-size: 10px;
            margin-top: 9px;
        }

        .rp-progress-footer strong {
            color: var(--rp-teal-dark);
        }

        /* =====================================================
               PROJECT INFORMATION
            ===================================================== */

        .rp-info-item {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-bottom: 19px;
        }

        .rp-info-item:last-child {
            margin-bottom: 0;
        }

        .rp-info-icon {
            flex: none;
            width: 35px;
            height: 35px;
            display: grid;
            place-items: center;
            color: var(--rp-teal-dark);
            background: var(--rp-soft-teal);
            border-radius: 10px;
            font-size: 14px;
        }

        .rp-info-label {
            color: #94a2af;
            font-size: 9px;
            margin-bottom: 3px;
        }

        .rp-info-value {
            color: var(--rp-navy);
            font-size: 11px;
            font-weight: 700;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .rp-description {
            color: var(--rp-muted);
            font-size: 12px;
            line-height: 1.85;
            margin: 10px 0 0;
            overflow-wrap: anywhere;
        }

        /* =====================================================
               SECTION HEADINGS
            ===================================================== */

        .rp-section {
            margin-top: 30px;
            min-width: 0;
        }

        .rp-section-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 15px;
        }

        .rp-section-heading h2 {
            color: var(--rp-navy);
            font: 800 20px/1.35 "Manrope", sans-serif;
            letter-spacing: -.4px;
            margin: 0;
            overflow-wrap: anywhere;
        }

        .rp-section-heading p {
            color: var(--rp-muted);
            font-size: 11px;
            line-height: 1.6;
            margin: 5px 0 0;
        }

        .rp-count {
            flex: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 11px;
            border-radius: 30px;
            color: #087d6b;
            background: var(--rp-soft-teal);
            border: 1px solid #d2eee6;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* =====================================================
               DEVELOPMENT MILESTONE TIMELINE
            ===================================================== */

        .rp-timeline {
            position: relative;
            padding: 7px 0 0 4px;
        }

        .rp-timeline::before {
            content: "";
            position: absolute;
            left: 9px;
            top: 17px;
            bottom: 17px;
            width: 2px;
            background: #e7edf2;
        }

        .rp-timeline-item {
            position: relative;
            display: flex;
            gap: 17px;
            padding-bottom: 25px;
        }

        .rp-timeline-item:last-child {
            padding-bottom: 0;
        }

        .rp-timeline-marker {
            position: relative;
            z-index: 1;
            flex: none;
            width: 12px;
            height: 12px;
            margin-top: 4px;
            border: 2px solid #cbd6df;
            background: #fff;
            border-radius: 50%;
        }

        .rp-timeline-item.completed .rp-timeline-marker {
            border-color: var(--rp-teal);
            background: var(--rp-teal);
            box-shadow: 0 0 0 4px #e8f7f3;
        }

        .rp-timeline-item.in_progress .rp-timeline-marker {
            border-color: var(--rp-teal);
            box-shadow: 0 0 0 4px #e8f7f3;
        }

        .rp-timeline-item.delayed .rp-timeline-marker {
            border-color: #d97878;
            box-shadow: 0 0 0 4px #fff0f0;
        }

        .rp-timeline-content {
            min-width: 0;
            flex: 1;
        }

        .rp-timeline-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .rp-timeline-title {
            color: #31495f;
            font-size: 12px;
            font-weight: 800;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .rp-timeline-description {
            color: var(--rp-muted);
            font-size: 10px;
            line-height: 1.7;
            margin-top: 5px;
            overflow-wrap: anywhere;
        }

        .rp-timeline-meta {
            color: #94a2af;
            font-size: 10px;
            line-height: 1.7;
            margin-top: 7px;
        }

        .rp-status-badge {
            flex: none;
            padding: 5px 9px;
            border-radius: 30px;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* =====================================================
               CATEGORY AND ACTIVITY PROGRESS
            ===================================================== */

        .rp-category {
            margin-bottom: 23px;
        }

        .rp-category:last-child {
            margin-bottom: 0;
        }

        .rp-category-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 9px;
        }

        .rp-category-name {
            color: #31495f;
            font-size: 12px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .rp-category-weight {
            color: #94a2af;
            font-size: 9px;
            margin-top: 3px;
        }

        .rp-category-value {
            color: var(--rp-navy);
            font: 800 16px "Manrope", sans-serif;
            white-space: nowrap;
        }

        .rp-category-track {
            height: 8px;
            background: #edf1f4;
            border-radius: 30px;
            overflow: hidden;
        }

        .rp-category-track span {
            display: block;
            height: 100%;
            background: linear-gradient(90deg, var(--rp-teal), #65cdb5);
            border-radius: inherit;
        }

        .rp-activities {
            margin: 13px 0 0 8px;
            padding-left: 14px;
            border-left: 2px solid #e8eff3;
        }

        .rp-activity {
            margin-bottom: 13px;
        }

        .rp-activity:last-child {
            margin-bottom: 0;
        }

        .rp-activity-head {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            color: var(--rp-muted);
            font-size: 10px;
            line-height: 1.6;
            margin-bottom: 6px;
        }

        .rp-activity-head span:first-child {
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .rp-activity-head strong {
            color: var(--rp-navy);
            white-space: nowrap;
        }

        .rp-activity-track {
            height: 5px;
            background: #edf1f4;
            border-radius: 20px;
            overflow: hidden;
        }

        .rp-activity-track span {
            display: block;
            height: 100%;
            background: #6f9eb8;
            border-radius: inherit;
        }

        /* =====================================================
               RECENT PROJECT UPDATES
            ===================================================== */

        .rp-update {
            position: relative;
            padding: 17px 0;
            border-bottom: 1px solid #edf1f4;
        }

        .rp-update:first-child {
            padding-top: 0;
        }

        .rp-update:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .rp-update-date {
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--rp-teal-dark);
            font-size: 9px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .rp-update-title {
            color: var(--rp-navy);
            font-size: 12px;
            font-weight: 800;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .rp-update-category {
            color: #94a2af;
            font-size: 9px;
            line-height: 1.6;
            margin-top: 4px;
            overflow-wrap: anywhere;
        }

        .rp-update-body {
            color: var(--rp-muted);
            font-size: 10px;
            line-height: 1.75;
            margin: 7px 0 0;
            overflow-wrap: anywhere;
        }

        .rp-update-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--rp-teal-dark);
            font-size: 10px;
            font-weight: 800;
            margin-top: 9px;
            text-decoration: none;
            transition: color .2s ease;
        }

        .rp-update-link:hover {
            color: var(--rp-navy);
        }

        .rp-archive-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 13px;
            color: var(--rp-navy);
            background: #fff;
            border: 1px solid #dce5ec;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 800;
            text-decoration: none;
            transition: .2s ease;
        }

        .rp-archive-btn:hover {
            color: #fff;
            background: var(--rp-navy);
            border-color: var(--rp-navy);
        }

        /* =====================================================
               EMPTY STATES
            ===================================================== */

        .rp-empty {
            padding: 30px 15px;
            text-align: center;
            color: #8c9baa;
            background: #fbfcfd;
            border: 1px dashed #dce5ec;
            border-radius: 10px;
            font-size: 11px;
            line-height: 1.7;
        }

        .rp-empty i {
            display: block;
            color: #b4c1cb;
            font-size: 26px;
            margin-bottom: 8px;
        }

        /* =====================================================
               RESPONSIVE - TABLET
            ===================================================== */

        @media (max-width: 991.98px) {
            .report-hero {
                padding: 25px;
            }

            .rp-card {
                padding: 20px;
            }
        }

        /* =====================================================
               RESPONSIVE - MOBILE
            ===================================================== */

        @media (max-width: 767.98px) {
            .report-hero {
                padding: 22px;
                border-radius: 13px;
                gap: 14px;
            }

            .report-hero-icon {
                width: 62px;
                height: 62px;
                font-size: 25px;
            }

            .report-hero h1 {
                font-size: 24px;
            }

            .rp-section {
                margin-top: 25px;
            }

            .rp-section-heading h2 {
                font-size: 18px;
            }

            .rp-card {
                padding: 18px;
            }
        }

        @media (max-width: 575.98px) {
            .report-hero {
                padding: 19px 16px;
                flex-wrap: wrap;
                gap: 12px;
            }

            .report-hero-content {
                width: 100%;
                flex-basis: 100%;
            }

            .report-hero h1 {
                font-size: 21px;
                letter-spacing: -.4px;
            }

            .report-hero-icon {
                display: none;
            }

            .report-hero-status {
                margin-top: 2px;
            }

            .report-hero-meta {
                font-size: 10px;
                gap: 8px 12px;
            }

            .rp-card {
                padding: 16px;
                border-radius: 11px;
            }

            .rp-progress-number {
                font-size: 35px;
            }

            .rp-progress-number span {
                font-size: 19px;
            }

            .rp-date-range {
                font-size: 9px;
            }

            .rp-section-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 10px;
            }

            .rp-section-heading h2 {
                font-size: 17px;
            }

            .rp-timeline-head {
                flex-wrap: wrap;
                gap: 7px;
            }

            .rp-timeline-title {
                font-size: 11px;
            }

            .rp-status-badge {
                font-size: 8px;
            }

            .rp-count {
                font-size: 9px;
            }

            .rp-archive-btn {
                width: 100%;
            }

            .rp-progress-top {
                gap: 8px;
            }

            .rp-progress-footer {
                font-size: 9px;
            }
        }

        @media (max-width: 359px) {
            .rp-progress-top {
                flex-direction: column;
            }

            .rp-date-range {
                text-align: left;
            }

            .rp-info-item {
                gap: 8px;
            }

            .rp-category-value {
                font-size: 14px;
            }

            .rp-activity-head {
                font-size: 9px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .project-report-page *,
            .project-report-page *::before,
            .project-report-page *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>

    <div class="project-report-page">

        {{-- OVERALL PROGRESS AND PROJECT INFORMATION --}}

        <div class="row g-3 mb-4">

            <div class="col-12 col-lg-8">
                <section class="rp-card rp-progress-card">

                    <div class="rp-eyebrow">Overall project performance</div>

                    <div class="rp-progress-top">
                        <div>
                            <div class="rp-progress-number">
                                {{ number_format($progress, 1) }}<span>%</span>
                            </div>

                            <div class="rp-subtitle">
                                Overall project completion
                            </div>
                        </div>

                        <div class="rp-date-range">
                            <i class="bi bi-calendar-event me-1"></i>
                            {{ $project->start_date?->format('d M Y') ?? 'Start date not set' }}
                            <br>
                            <span>to</span>
                            <br>
                            <i class="bi bi-calendar-check me-1"></i>
                            {{ $project->expected_completion_date?->format('d M Y') ?? 'Target date not set' }}
                        </div>
                    </div>

                    <div class="rp-progress-track mt-4" role="progressbar" aria-label="Overall project completion"
                        aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100">

                        <span style="width: {{ $progress }}%"></span>
                    </div>

                    <div class="rp-progress-footer">
                        <span>Project completion</span>
                        <strong>{{ number_format($progress, 1) }}% completed</strong>
                    </div>

                </section>
            </div>

            <div class="col-12 col-lg-4">
                <section class="rp-card">

                    <div class="rp-eyebrow">Project information</div>
                    <h2 class="rp-title mb-4">Project details</h2>

                    <div class="rp-info-item">
                        <div class="rp-info-icon">
                            <i class="bi bi-person-badge"></i>
                        </div>

                        <div>
                            <div class="rp-info-label">Project Director</div>
                            <div class="rp-info-value">
                                {{ $project->director_name ?: 'Not specified' }}
                            </div>
                        </div>
                    </div>

                    <div class="rp-info-item">
                        <div class="rp-info-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>

                        <div>
                            <div class="rp-info-label">Project location</div>
                            <div class="rp-info-value">
                                {{ $project->location ?: 'Not specified' }}
                            </div>
                        </div>
                    </div>

                    <div class="rp-info-item">
                        <div class="rp-info-icon">
                            <i class="bi bi-calendar-check"></i>
                        </div>

                        <div>
                            <div class="rp-info-label">Expected completion</div>
                            <div class="rp-info-value">
                                {{ $project->expected_completion_date?->format('d M Y') ?? 'Not specified' }}
                            </div>
                        </div>
                    </div>

                </section>
            </div>

        </div>

        {{-- PROJECT OVERVIEW --}}

        @if ($project->description)
            <section class="rp-card mb-4">
                <div class="rp-eyebrow">About this development</div>
                <h2 class="rp-title">Project overview</h2>

                <p class="rp-description">
                    {{ $project->description }}
                </p>
            </section>
        @endif

        {{-- DEVELOPMENT MILESTONES --}}

        <section class="rp-section">

            <div class="rp-section-heading">
                <div>
                    <div class="rp-eyebrow">Development roadmap</div>
                    <h2>Development milestones</h2>
                    <p>Track key project stages and their completion status.</p>
                </div>

                <span class="rp-count">
                    <i class="bi bi-flag"></i>
                    {{ $project->milestones->count() }} Milestones
                </span>
            </div>

            <section class="rp-card">

                @if ($project->milestones->isNotEmpty())

                    <div class="rp-timeline">

                        @foreach ($project->milestones as $milestone)
                            <article class="rp-timeline-item {{ $milestone->status }}">

                                <div class="rp-timeline-marker"></div>

                                <div class="rp-timeline-content">

                                    <div class="rp-timeline-head">

                                        <div class="rp-timeline-title">
                                            {{ $milestone->title }}
                                        </div>

                                        <span
                                            class="rp-status-badge text-bg-{{ $statusColors[$milestone->status] ?? 'secondary' }}">
                                            {{ $milestone->status_label }}
                                        </span>

                                    </div>

                                    @if ($milestone->description)
                                        <div class="rp-timeline-description">
                                            {{ $milestone->description }}
                                        </div>
                                    @endif

                                    <div class="small text-secondary mt-2">Approved completion: {{ number_format($milestone->progress, 2) }}%</div>
                                    <div class="progress mt-1" style="height:6px;max-width:320px"><div class="progress-bar" role="progressbar" style="width:{{ min(100, max(0, $milestone->progress)) }}%" aria-valuenow="{{ $milestone->progress }}" aria-valuemin="0" aria-valuemax="100"></div></div>

                                    <div class="rp-timeline-meta">

                                        <i class="bi bi-calendar3 me-1"></i>

                                        Target:
                                        {{ $milestone->target_date?->format('d M Y') ?? 'Not specified' }}

                                        @if ($milestone->completed_at)
                                            <span class="mx-1">·</span>

                                            <span class="text-success">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Completed: {{ $milestone->completed_at->format('d M Y') }}
                                            </span>
                                        @elseif($milestone->status !== 'completed' && $milestone->target_date?->isPast())
                                            <span class="mx-1">·</span>

                                            <span class="text-danger fw-bold">
                                                Past target date
                                            </span>
                                        @endif

                                    </div>

                                </div>

                            </article>
                        @endforeach

                    </div>
                @else
                    <div class="rp-empty">
                        <i class="bi bi-flag"></i>
                        No development milestones have been published for this project yet.
                    </div>

                @endif

            </section>

        </section>

        {{-- CATEGORY-WISE PROJECT PROGRESS --}}

        <section class="rp-section">

            <div class="rp-section-heading">
                <div>
                    <div class="rp-eyebrow">Workstream performance</div>
                    <h2>Project progress</h2>
                    <p>Graphical overview of category-wise and activity-wise completion.</p>
                </div>

                <span class="rp-count">
                    <i class="bi bi-graph-up-arrow"></i>
                    {{ $project->categories->count() }} Categories
                </span>
            </div>

            <section class="rp-card">

                @forelse($project->categories as $category)

                    <div class="rp-category">

                        <div class="rp-category-head">

                            <div>
                                <div class="rp-category-name">
                                    {{ $category->name }}
                                </div>

                                <div class="rp-category-weight">
                                    Category weight:
                                    {{ number_format((float) $category->weight, 2) }}%
                                </div>
                            </div>

                            <div class="rp-category-value">
                                {{ number_format($category->progress, 1) }}%
                            </div>

                        </div>

                        <div class="rp-category-track" role="progressbar" aria-label="{{ $category->name }} completion"
                            aria-valuenow="{{ min(100, max(0, (float) $category->progress)) }}" aria-valuemin="0"
                            aria-valuemax="100">

                            <span style="width: {{ min(100, max(0, (float) $category->progress)) }}%"></span>
                        </div>

                        {{-- CATEGORY ACTIVITIES --}}

                        @if ($category->activities->isNotEmpty())
                            <div class="rp-activities">

                                @foreach ($category->activities as $activity)
                                    @php
                                        $activityProgress = min(100, max(0, (float) $activity->completion_percentage));
                                    @endphp

                                    <div class="rp-activity">

                                        <div class="rp-activity-head">

                                            <span>
                                                {{ $activity->name }}

                                                <span class="text-secondary">
                                                    ({{ number_format((float) $activity->weight, 1) }}% weight)
                                                </span>
                                            </span>

                                            <strong>
                                                {{ number_format($activityProgress, 1) }}%
                                            </strong>

                                        </div>

                                        <div class="rp-activity-track">
                                            <span style="width: {{ $activityProgress }}%"></span>
                                        </div>

                                    </div>
                                @endforeach

                            </div>
                        @endif

                    </div>

                    @if (!$loop->last)
                        <hr style="border-color:#edf1f4; opacity:1; margin:20px 0;">
                    @endif

                @empty

                    <div class="rp-empty">
                        <i class="bi bi-bar-chart-line"></i>
                        Project progress categories have not been configured yet.
                    </div>
                @endforelse

            </section>

        </section>

        {{-- RECENT PROJECT UPDATES --}}

        <section class="rp-section mb-4">

            <div class="rp-section-heading">

                <div>
                    <div class="rp-eyebrow">Project communication</div>
                    <h2>Recent project updates</h2>
                    <p>Latest published development activities and progress reports.</p>
                </div>

                <a href="{{ url('project-report/' . $key . '/updates') }}" class="rp-archive-btn">

                    <i class="bi bi-archive"></i>
                    Update archive
                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>

            <section class="rp-card">

                @forelse($updates as $update)
                    <article class="rp-update">

                        <div class="rp-update-date">
                            <i class="bi bi-clock-history"></i>
                            {{ $update->published_at?->format('d M Y') ?? 'Publication date unavailable' }}
                        </div>

                        <div class="rp-update-title">
                            {{ $update->title }}
                        </div>

                        <div class="rp-update-category">
                            <i class="bi bi-layers me-1"></i>

                            {{ $update->category?->name ?? 'General update' }}

                            @if ($update->activity)
                                <span class="mx-1">·</span>
                                {{ $update->activity->name }}
                            @endif
                        </div>

                        <p class="rp-update-body">
                            {{ \Illuminate\Support\Str::limit(strip_tags($update->body), 220) }}
                        </p>

                        <a class="rp-update-link" href="{{ url('project-report/' . $key . '/updates/' . $update->id) }}">

                            Read full update
                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </article>

                @empty

                    <div class="rp-empty">
                        <i class="bi bi-broadcast"></i>
                        No published project updates are available yet.
                    </div>
                @endforelse

            </section>

        </section>

    </div>

@endsection
