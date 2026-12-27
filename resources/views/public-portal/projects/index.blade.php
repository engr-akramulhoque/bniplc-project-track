@extends('public-portal.layout')

@section('title', 'Ongoing Projects | BNI ProjectTrack')

@push('head')
    <style>
        /* =========================================
                   PROJECT DIRECTORY
                ========================================= */

        .project-index-page {
            --project-navy: #102b46;
            --project-blue: #1769aa;
            --project-orange: #ef6b3d;
            --project-muted: #748294;
            --project-line: #e9edf2;
            --project-soft: #f6f8fb;
            overflow: hidden;
        }

        .project-index-page *,
        .project-index-page *::before,
        .project-index-page *::after {
            box-sizing: border-box;
        }

        .project-index-page .wrap {
            width: min(1180px, calc(100% - 48px));
            margin-inline: auto;
        }

        /* HERO */

        .project-index-page .index-hero {
            padding: clamp(42px, 6vw, 70px) 0;
            background: #f6f9fc;
            border-bottom: 1px solid var(--project-line);
        }

        .project-index-page .crumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 9px;
            margin-bottom: 27px;
            color: var(--project-muted);
            font-size: 12px;
        }

        .project-index-page .crumb a {
            color: var(--project-blue);
            font-weight: 700;
            text-decoration: none;
        }

        .project-index-page .crumb a:hover {
            color: var(--project-orange);
        }

        .project-index-page .hero-content {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 35px;
        }

        .project-index-page .hero-main {
            max-width: 720px;
        }

        .project-index-page .eyebrow {
            color: var(--project-blue);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .project-index-page .page-title {
            margin: 12px 0 0;
            color: var(--project-navy);
            font-family: var(--font-heading, "Manrope", sans-serif);
            font-size: clamp(34px, 5vw, 54px);
            font-weight: 800;
            letter-spacing: -2px;
            line-height: 1.13;
        }

        .project-index-page .hero-description {
            max-width: 620px;
            margin: 15px 0 0;
            color: var(--project-muted);
            font-size: 14px;
            line-height: 1.85;
        }

        .project-index-page .hero-total {
            flex: 0 0 auto;
            padding: 18px 25px;
            border: 1px solid #e2eaf2;
            border-radius: 12px;
            background: #fff;
            text-align: center;
        }

        .project-index-page .hero-total strong {
            display: block;
            color: var(--project-navy);
            font-family: var(--font-heading, "Manrope", sans-serif);
            font-size: 31px;
            font-weight: 800;
            line-height: 1.2;
        }

        .project-index-page .hero-total span {
            display: block;
            margin-top: 5px;
            color: var(--project-muted);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        /* PROJECT SECTION */

        .project-index-page .projects-section {
            padding: clamp(45px, 6vw, 72px) 0;
            background: #fff;
        }

        .project-index-page .section-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 25px;
        }

        .project-index-page .section-heading h2 {
            margin: 7px 0 0;
            color: var(--project-navy);
            font-family: var(--font-heading, "Manrope", sans-serif);
            font-size: clamp(23px, 3vw, 30px);
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .project-index-page .result-count {
            color: var(--project-muted);
            font-size: 12px;
            font-weight: 600;
        }

        /* CARDS */

        .project-index-page .project-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .project-index-page .project-card {
            display: flex;
            min-width: 0;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid var(--project-line);
            border-radius: 13px;
            background: #fff;
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .project-index-page .project-card:hover {
            transform: translateY(-4px);
            border-color: #d4e0eb;
            box-shadow: 0 12px 30px rgba(16, 43, 70, .08);
        }

        .project-index-page .project-cover {
            position: relative;
            display: block;
            height: 210px;
            overflow: hidden;
            background: #edf2f7;
            text-decoration: none;
        }

        .project-index-page .project-cover img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }

        .project-index-page .project-card:hover .project-cover img {
            transform: scale(1.04);
        }

        .project-index-page .cover-placeholder {
            display: grid;
            width: 100%;
            height: 100%;
            place-items: center;
            background: linear-gradient(135deg, #102b46, #1769aa);
            color: rgba(255, 255, 255, .85);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .project-index-page .project-status {
            position: absolute;
            top: 13px;
            right: 13px;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 11px;
            border: 1px solid rgba(255, 255, 255, .8);
            border-radius: 30px;
            background: rgba(255, 255, 255, .95);
            color: var(--project-navy);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .project-index-page .status-dot {
            width: 7px;
            height: 7px;
            flex: 0 0 7px;
            border-radius: 50%;
            background: var(--project-blue);
        }

        .project-index-page .status-dot.active {
            background: #21966a;
        }

        .project-index-page .status-dot.on_hold {
            background: #e3a02c;
        }

        .project-index-page .status-dot.completed {
            background: #1769aa;
        }

        /* CARD BODY */

        .project-index-page .project-body {
            display: flex;
            flex: 1;
            flex-direction: column;
            padding: 20px;
        }

        .project-index-page .project-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            color: var(--project-muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .project-index-page .project-meta .separator {
            color: #c2ccd6;
        }

        .project-index-page .project-card h3 {
            margin: 11px 0 0;
            color: var(--project-navy);
            font-family: var(--font-heading, "Manrope", sans-serif);
            font-size: 17px;
            font-weight: 800;
            line-height: 1.45;
            overflow-wrap: anywhere;
        }

        .project-index-page .project-description {
            display: -webkit-box;
            overflow: hidden;
            min-height: 42px;
            margin: 8px 0 0;
            color: var(--project-muted);
            font-size: 12px;
            line-height: 1.75;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        /* PROGRESS */

        .project-index-page .project-progress {
            margin-top: 20px;
        }

        .project-index-page .progress-copy {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            color: var(--project-muted);
            font-size: 11px;
            font-weight: 600;
        }

        .project-index-page .progress-copy strong {
            color: var(--project-blue);
            font-size: 13px;
            font-weight: 800;
        }

        .project-index-page .progress-line {
            height: 6px;
            overflow: hidden;
            margin-top: 8px;
            border-radius: 20px;
            background: #edf1f5;
        }

        .project-index-page .progress-line span {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #1769aa, #48a1d5);
        }

        /* DATES */

        .project-index-page .project-dates {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 19px;
            padding-top: 15px;
            border-top: 1px solid var(--project-line);
        }

        .project-index-page .project-dates span {
            display: block;
            color: var(--project-muted);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .project-index-page .project-dates strong {
            display: block;
            margin-top: 5px;
            color: var(--project-navy);
            font-size: 11px;
            font-weight: 700;
        }

        /* FOOTER */

        .project-index-page .project-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: auto;
            padding-top: 18px;
        }

        .project-index-page .project-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--project-blue);
            font-size: 11px;
            font-weight: 800;
            text-decoration: none;
            transition: color .2s ease, gap .2s ease;
        }

        .project-index-page .project-link:hover {
            gap: 12px;
            color: var(--project-orange);
        }

        .project-index-page .project-link i {
            font-size: 14px;
        }

        /* EMPTY STATE */

        .project-index-page .empty-state {
            padding: 60px 25px;
            border: 1px dashed #d5dee7;
            border-radius: 13px;
            background: var(--project-soft);
            text-align: center;
        }

        .project-index-page .empty-state i {
            display: block;
            margin-bottom: 15px;
            color: var(--project-blue);
            font-size: 34px;
        }

        .project-index-page .empty-state h3 {
            margin: 0;
            color: var(--project-navy);
            font-size: 20px;
            font-weight: 800;
        }

        .project-index-page .empty-state p {
            max-width: 450px;
            margin: 10px auto 0;
            color: var(--project-muted);
            font-size: 13px;
            line-height: 1.8;
        }

        /* PAGINATION */

        .project-index-page .pagination {
            flex-wrap: wrap;
            gap: 6px;
        }

        .project-index-page .pagination .page-link {
            display: grid;
            min-width: 38px;
            min-height: 38px;
            place-items: center;
            border: 1px solid var(--project-line);
            border-radius: 8px !important;
            color: var(--project-navy);
            font-size: 12px;
            box-shadow: none;
        }

        .project-index-page .pagination .page-item.active .page-link {
            border-color: var(--project-blue);
            background: var(--project-blue);
            color: #fff;
        }

        .project-index-page .pagination .page-item.disabled .page-link {
            color: #aab5bf;
        }

        /* TABLET */

        @media (max-width: 991.98px) {
            .project-index-page .project-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 17px;
            }

            .project-index-page .project-cover {
                height: 190px;
            }

            .project-index-page .hero-content {
                align-items: flex-start;
            }
        }

        /* MOBILE */

        @media (max-width: 767.98px) {
            .project-index-page .wrap {
                width: calc(100% - 36px);
            }

            .project-index-page .index-hero {
                padding: 35px 0 42px;
            }

            .project-index-page .hero-content {
                flex-direction: column;
                gap: 22px;
            }

            .project-index-page .hero-total {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 12px 17px;
            }

            .project-index-page .hero-total strong {
                font-size: 24px;
            }

            .project-index-page .hero-total span {
                margin-top: 0;
            }

            .project-index-page .page-title {
                font-size: clamp(32px, 8vw, 43px);
                letter-spacing: -1.3px;
            }

            .project-index-page .hero-description {
                font-size: 13px;
            }

            .project-index-page .projects-section {
                padding: 42px 0;
            }

            .project-index-page .section-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 9px;
                margin-bottom: 20px;
            }

            .project-index-page .project-cover {
                height: 175px;
            }

            .project-index-page .project-body {
                padding: 16px;
            }

            .project-index-page .project-card h3 {
                font-size: 15px;
            }
        }

        @media (max-width: 520px) {
            .project-index-page .wrap {
                width: calc(100% - 30px);
            }

            .project-index-page .project-grid {
                grid-template-columns: 1fr;
                gap: 17px;
            }

            .project-index-page .project-cover {
                height: 215px;
            }

            .project-index-page .project-body {
                padding: 19px;
            }

            .project-index-page .project-card h3 {
                font-size: 17px;
            }

            .project-index-page .project-description {
                font-size: 12px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .project-index-page *,
            .project-index-page *::before,
            .project-index-page *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
@endpush

@section('content')
    <div class="project-index-page">

        {{-- PAGE HERO --}}
        <section class="index-hero">
            <div class="wrap">

                <div class="crumb">
                    <a href="{{ route('public.home') }}">Home</a>
                    <span>/</span>
                    <span>Projects</span>
                </div>

                <div class="hero-content">
                    <div class="hero-main">
                        <div class="eyebrow">BNI PLC · ProjectTrack</div>

                        <h1 class="page-title">Ongoing Projects</h1>

                        <p class="hero-description">
                            Explore the projects of Bangladesh National Insurance PLC.
                            Follow project progress, review key milestones and stay
                            informed through published project updates.
                        </p>
                    </div>

                    <div class="hero-total">
                        <strong>{{ $projects->total() }}</strong>
                        <span>Published projects</span>
                    </div>
                </div>

            </div>
        </section>

        {{-- PROJECT DIRECTORY --}}
        <section class="projects-section">
            <div class="wrap">

                <div class="section-heading">
                    <div>
                        <div class="eyebrow">Explore our work</div>
                        <h2>Project directory</h2>
                    </div>

                    <div class="result-count">
                        Showing {{ $projects->firstItem() ?? 0 }}–{{ $projects->lastItem() ?? 0 }}
                        of {{ $projects->total() }} projects
                    </div>
                </div>

                @if ($projects->isNotEmpty())

                    <div class="project-grid">

                        @foreach ($projects as $project)
                            @php
                                $progress = min(100, max(0, (float) ($project->progress_percentage ?? 0)));
                                $status = strtolower($project->status);
                            @endphp

                            <article class="project-card">

                                {{-- PROJECT IMAGE --}}
                                <a href="{{ route('public.projects.show', $project->slug) }}" class="project-cover"
                                    aria-label="View {{ $project->name }}">

                                    @if ($project->cover_image_path)
                                        <img src="{{ route('public.projects.cover', $project->slug) }}"
                                            alt="{{ $project->name }}" loading="lazy">
                                    @else
                                        <div class="cover-placeholder">
                                            PROJECT OVERVIEW
                                        </div>
                                    @endif

                                    <span class="project-status">
                                        <span class="status-dot {{ $status }}"></span>
                                        {{ str_replace('_', ' ', $project->status) }}
                                    </span>
                                </a>

                                {{-- PROJECT INFORMATION --}}
                                <div class="project-body">

                                    <div class="project-meta">
                                        <span>{{ $project->code ?: 'PROJECT' }}</span>
                                        <span class="separator">·</span>
                                        <span>{{ $project->department?->name ?? 'BNI PLC' }}</span>
                                    </div>

                                    <h3>{{ $project->name }}</h3>

                                    <p class="project-description">
                                        {{ $project->description ?: 'Project details and progress information are available here.' }}
                                    </p>

                                    {{-- PROGRESS --}}
                                    <div class="project-progress">
                                        <div class="progress-copy">
                                            <span>Overall progress</span>
                                            <strong>{{ number_format($progress, 0) }}%</strong>
                                        </div>

                                        <div class="progress-line">
                                            <span style="width: {{ $progress }}%"></span>
                                        </div>
                                    </div>

                                    {{-- PROJECT DATES --}}
                                    <div class="project-dates">
                                        <div>
                                            <span>Start date</span>
                                            <strong>
                                                {{ $project->start_date?->format('d M Y') ?? 'Not specified' }}
                                            </strong>
                                        </div>

                                        <div>
                                            <span>Target completion</span>
                                            <strong>
                                                {{ $project->target_completion_date?->format('d M Y') ?? 'Not specified' }}
                                            </strong>
                                        </div>
                                    </div>

                                    {{-- DETAILS LINK --}}
                                    <div class="project-footer">
                                        <a href="{{ route('public.projects.show', $project->slug) }}" class="project-link">
                                            View project details
                                            <i class="bi bi-arrow-right"></i>
                                        </a>
                                    </div>

                                </div>
                            </article>
                        @endforeach

                    </div>

                    {{-- PAGINATION --}}
                    @if ($projects->hasPages())
                        <div class="d-flex justify-content-center mt-5">
                            {{ $projects->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                @else
                    {{-- EMPTY STATE --}}
                    <div class="empty-state">
                        <i class="bi bi-folder2-open"></i>
                        <h3>No projects available</h3>
                        <p>
                            There are currently no projects available for public viewing.
                            Please check back later for new project information.
                        </p>
                    </div>

                @endif

            </div>
        </section>

    </div>
@endsection
