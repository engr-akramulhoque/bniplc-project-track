@extends('public-portal.layout')

@section('title', 'Recent Progress Updates | BNI ProjectTrack')

@push('head')
    <style>
        /* =========================================
                           PUBLIC UPDATES & PROJECT DIRECTORY
                        ========================================= */

        .updates-page {
            --updates-navy: #102b46;
            --updates-blue: #1769aa;
            --updates-orange: #ef6b3d;
            --updates-muted: #748294;
            --updates-line: #e9edf2;
            --updates-soft: #f6f9fc;
            overflow: hidden;
        }

        .updates-page *,
        .updates-page *::before,
        .updates-page *::after {
            box-sizing: border-box;
        }

        .updates-page .wrap {
            width: min(1180px, calc(100% - 48px));
            margin-inline: auto;
        }

        .updates-page .eyebrow {
            color: var(--updates-blue);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.4px;
            line-height: 1.7;
            text-transform: uppercase;
        }

        /* HERO */

        .updates-hero {
            padding: clamp(42px, 6vw, 70px) 0;
            background: #f6f9fc;
            border-bottom: 1px solid var(--updates-line);
        }

        .updates-page .crumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 9px;
            margin-bottom: 27px;
            color: var(--updates-muted);
            font-size: 12px;
        }

        .updates-page .crumb a {
            color: var(--updates-blue);
            font-weight: 700;
            text-decoration: none;
        }

        .updates-page .crumb a:hover {
            color: var(--updates-orange);
        }

        .updates-hero-content {
            max-width: 760px;
        }

        .updates-hero h1 {
            margin: 10px 0 0;
            color: var(--updates-navy);
            font-family: var(--font-heading, "Manrope", sans-serif);
            font-size: clamp(34px, 5vw, 54px);
            font-weight: 800;
            letter-spacing: -2px;
            line-height: 1.13;
            overflow-wrap: anywhere;
        }

        .updates-hero-description {
            max-width: 650px;
            margin: 16px 0 0;
            color: var(--updates-muted);
            font-size: 14px;
            line-height: 1.9;
        }

        /* SHARED SECTION HEADINGS */

        .updates-section-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 25px;
        }

        .updates-section-heading h2 {
            margin: 7px 0 0;
            color: var(--updates-navy);
            font-family: var(--font-heading, "Manrope", sans-serif);
            font-size: clamp(23px, 3vw, 30px);
            font-weight: 800;
            letter-spacing: -.8px;
            line-height: 1.3;
        }

        .updates-count {
            flex-shrink: 0;
            color: var(--updates-muted);
            font-size: 12px;
            font-weight: 600;
        }

        /* UPDATES SECTION */

        .updates-directory {
            padding: clamp(45px, 6vw, 70px) 0;
            background: #fff;
        }

        .updates-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .updates-card {
            display: flex;
            align-items: flex-start;
            gap: 17px;
            min-width: 0;
            padding: 21px;
            border: 1px solid var(--updates-line);
            border-radius: 12px;
            background: #fff;
            text-decoration: none;
            transition: border-color .25s ease, transform .25s ease, box-shadow .25s ease;
        }

        .updates-card:hover {
            transform: translateY(-3px);
            border-color: #cbdce9;
            box-shadow: 0 10px 28px rgba(16, 43, 70, .07);
        }

        .updates-card-date {
            display: flex;
            flex: 0 0 55px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 62px;
            padding: 6px;
            border-radius: 9px;
            background: #edf3fa;
            color: var(--updates-navy);
            text-align: center;
        }

        .updates-card-date strong {
            font-family: var(--font-heading, "Manrope", sans-serif);
            font-size: 21px;
            font-weight: 800;
            line-height: 1.2;
        }

        .updates-card-date span {
            margin-top: 3px;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .updates-card-content {
            flex: 1;
            min-width: 0;
        }

        .updates-card-top {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-bottom: 9px;
        }

        .updates-card-project {
            color: var(--updates-muted);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .updates-card-status {
            display: inline-flex;
            align-items: center;
            padding: 4px 8px;
            border-radius: 30px;
            background: #edf3fa;
            color: var(--updates-blue);
            font-size: 9px;
            font-weight: 800;
            text-transform: capitalize;
        }

        .updates-card h3 {
            margin: 0 0 8px;
            color: var(--updates-navy);
            font-family: var(--font-heading, "Manrope", sans-serif);
            font-size: 16px;
            font-weight: 800;
            line-height: 1.45;
            overflow-wrap: anywhere;
            transition: color .2s ease;
        }

        .updates-card:hover h3 {
            color: var(--updates-blue);
        }

        .updates-card-description {
            display: -webkit-box;
            overflow: hidden;
            margin: 0;
            color: var(--updates-muted);
            font-size: 12px;
            line-height: 1.75;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        .updates-card-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px 14px;
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px solid var(--updates-line);
        }

        .updates-card-info {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--updates-muted);
            font-size: 10px;
            line-height: 1.5;
        }

        .updates-card-info i {
            color: var(--updates-blue);
        }

        .updates-card-arrow {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-left: auto;
            color: var(--updates-blue);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .5px;
            white-space: nowrap;
        }

        .updates-card-arrow i {
            transition: transform .2s ease;
        }

        .updates-card:hover .updates-card-arrow i {
            transform: translateX(4px);
        }

        /* EMPTY UPDATES */

        .updates-empty {
            padding: 55px 25px;
            border: 1px dashed #d5dee7;
            border-radius: 13px;
            background: var(--updates-soft);
            text-align: center;
        }

        .updates-empty i {
            display: block;
            margin-bottom: 14px;
            color: var(--updates-blue);
            font-size: 32px;
        }

        .updates-empty h3 {
            margin: 0;
            color: var(--updates-navy);
            font-size: 19px;
            font-weight: 800;
        }

        .updates-empty p {
            max-width: 440px;
            margin: 9px auto 0;
            color: var(--updates-muted);
            font-size: 12px;
            line-height: 1.8;
        }

        /* PAGINATION */

        .updates-pagination {
            margin-top: 32px;
        }

        .updates-pagination nav {
            display: flex;
            justify-content: center;
        }

        .updates-pagination svg {
            width: 18px;
            height: 18px;
        }

        /* PROJECTS SECTION */

        .featured-projects {
            padding: clamp(45px, 6vw, 72px) 0;
            background: var(--updates-soft);
            border-top: 1px solid var(--updates-line);
        }

        .featured-projects .updates-section-heading {
            margin-bottom: 27px;
        }

        .view-all-projects {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
            color: var(--updates-blue);
            font-size: 11px;
            font-weight: 800;
            text-decoration: none;
            transition: gap .2s ease, color .2s ease;
        }

        .view-all-projects:hover {
            gap: 12px;
            color: var(--updates-orange);
        }

        .featured-projects-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .featured-project-card {
            display: flex;
            min-width: 0;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid var(--updates-line);
            border-radius: 12px;
            background: #fff;
            text-decoration: none;
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .featured-project-card:hover {
            transform: translateY(-4px);
            border-color: #cfdeea;
            box-shadow: 0 12px 28px rgba(16, 43, 70, .08);
        }

        .featured-project-cover {
            position: relative;
            height: 190px;
            overflow: hidden;
            background: #eaf0f5;
        }

        .featured-project-cover img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }

        .featured-project-card:hover .featured-project-cover img {
            transform: scale(1.045);
        }

        .featured-project-placeholder {
            display: grid;
            width: 100%;
            height: 100%;
            place-items: center;
            background: linear-gradient(135deg, #102b46, #1769aa);
            color: rgba(255, 255, 255, .85);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.3px;
        }

        .featured-project-status {
            position: absolute;
            top: 12px;
            right: 12px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            border-radius: 30px;
            background: rgba(255, 255, 255, .96);
            color: var(--updates-navy);
            font-size: 9px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .featured-project-status i {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--updates-blue);
        }

        .featured-project-status .status-active {
            background: #21966a;
        }

        .featured-project-status .status-on_hold {
            background: #e3a02c;
        }

        .featured-project-status .status-completed {
            background: var(--updates-blue);
        }

        .featured-project-body {
            display: flex;
            flex: 1;
            flex-direction: column;
            padding: 19px;
        }

        .featured-project-meta {
            color: var(--updates-muted);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .7px;
            line-height: 1.6;
            text-transform: uppercase;
        }

        .featured-project-body h3 {
            margin: 9px 0 0;
            color: var(--updates-navy);
            font-family: var(--font-heading, "Manrope", sans-serif);
            font-size: 16px;
            font-weight: 800;
            line-height: 1.45;
            overflow-wrap: anywhere;
            transition: color .2s ease;
        }

        .featured-project-card:hover h3 {
            color: var(--updates-blue);
        }

        .featured-project-description {
            display: -webkit-box;
            overflow: hidden;
            min-height: 40px;
            margin: 8px 0 0;
            color: var(--updates-muted);
            font-size: 11px;
            line-height: 1.8;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        .featured-project-progress {
            margin-top: 17px;
        }

        .featured-project-progress-copy {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            color: var(--updates-muted);
            font-size: 10px;
            font-weight: 700;
        }

        .featured-project-progress-copy strong {
            color: var(--updates-blue);
        }

        .featured-project-progress-line {
            height: 5px;
            overflow: hidden;
            margin-top: 7px;
            border-radius: 20px;
            background: #edf1f5;
        }

        .featured-project-progress-line span {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #1769aa, #48a1d5);
        }

        .featured-project-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid var(--updates-line);
        }

        .featured-project-department {
            overflow: hidden;
            color: var(--updates-muted);
            font-size: 10px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .featured-project-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
            color: var(--updates-blue);
            font-size: 10px;
            font-weight: 800;
        }

        /* RESPONSIVE */

        @media (max-width: 991.98px) {
            .updates-page .wrap {
                width: min(100% - 40px, 850px);
            }

            .updates-grid {
                grid-template-columns: 1fr;
            }

            .featured-projects-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 767.98px) {
            .updates-page .wrap {
                width: calc(100% - 36px);
            }

            .updates-hero {
                padding: 35px 0 42px;
            }

            .updates-page .crumb {
                margin-bottom: 23px;
                font-size: 11px;
            }

            .updates-hero h1 {
                font-size: clamp(32px, 8vw, 43px);
                letter-spacing: -1.3px;
            }

            .updates-hero-description {
                font-size: 13px;
            }

            .updates-directory,
            .featured-projects {
                padding: 43px 0;
            }

            .updates-section-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 10px;
                margin-bottom: 21px;
            }

            .updates-card {
                gap: 13px;
                padding: 17px;
            }

            .updates-card h3 {
                font-size: 15px;
            }

            .featured-projects-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .featured-project-cover {
                height: 210px;
            }
        }

        @media (max-width: 420px) {
            .updates-page .wrap {
                width: calc(100% - 28px);
            }

            .updates-card {
                gap: 11px;
                padding: 14px;
            }

            .updates-card-date {
                flex-basis: 47px;
                min-height: 56px;
            }

            .updates-card-date strong {
                font-size: 19px;
            }

            .updates-card-footer {
                gap: 8px 11px;
            }

            .updates-card-arrow {
                margin-left: 0;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .updates-page *,
            .updates-page *::before,
            .updates-page *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
    </style>
@endpush

@section('content')
    <div class="updates-page">

        {{-- PAGE HERO --}}
        <section class="updates-hero">
            <div class="wrap">

                <div class="crumb">
                    <a href="{{ route('public.home') }}">Home</a>
                    <span>/</span>
                    <span>Recent updates</span>
                </div>

                <div class="updates-hero-content">
                    <div class="eyebrow">BNI PLC · ProjectTrack</div>

                    <h1>Recent Progress Updates</h1>

                    <p class="updates-hero-description">
                        Follow the latest published progress reports and developments
                        across Bangladesh National Insurance PLC projects.
                    </p>
                </div>

            </div>
        </section>

        {{-- RECENT UPDATES --}}
        <section class="updates-directory">
            <div class="wrap">

                <div class="updates-section-heading">
                    <div>
                        <div class="eyebrow">Project activities</div>
                        <h2>Latest updates</h2>
                    </div>

                    <div class="updates-count">
                        {{ $updates->total() }}
                        published {{ \Illuminate\Support\Str::plural('update', $updates->total()) }}
                    </div>
                </div>

                @if ($updates->isNotEmpty())

                    <div class="updates-grid">

                        @foreach ($updates as $update)
                            @php
                                $updateDate = $update->report_date ?? $update->created_at;
                                $project = $update->project;
                            @endphp

                            <a class="updates-card" href="{{ route('public.updates.show', $update) }}">

                                <div class="updates-card-date">
                                    <strong>{{ $updateDate?->format('d') }}</strong>
                                    <span>{{ $updateDate?->format('M') }}</span>
                                </div>

                                <div class="updates-card-content">

                                    <div class="updates-card-top">
                                        <span class="updates-card-project">
                                            {{ $project?->code ?? 'PROJECT UPDATE' }}
                                        </span>

                                        <span class="updates-card-status">
                                            {{ ucfirst(str_replace('_', ' ', $update->status)) }}
                                        </span>
                                    </div>

                                    <h3>{{ $update->title }}</h3>

                                    <p class="updates-card-description">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($update->details), 145) }}
                                    </p>

                                    <div class="updates-card-footer">

                                        @if ($project)
                                            <span class="updates-card-info">
                                                <i class="bi bi-building"></i>
                                                {{ $project->name }}
                                            </span>
                                        @endif

                                        <span class="updates-card-info">
                                            <i class="bi bi-diagram-3"></i>
                                            {{ $update->milestone?->name ?? 'Project-wide update' }}
                                        </span>

                                        <span class="updates-card-arrow">
                                            VIEW UPDATE
                                            <i class="bi bi-arrow-right"></i>
                                        </span>

                                    </div>
                                </div>

                            </a>
                        @endforeach

                    </div>

                    {{-- UPDATE PAGINATION --}}
                    @if ($updates->hasPages())
                        <div class="updates-pagination">
                            {{ $updates->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                @else
                    <div class="updates-empty">
                        <i class="bi bi-journal-text"></i>
                        <h3>No progress updates available</h3>
                        <p>
                            Published project progress updates will appear here
                            when they become available.
                        </p>
                    </div>

                @endif

            </div>
        </section>

        {{-- FEATURED PROJECTS --}}
        @if (isset($projects) && $projects->isNotEmpty())
            <section class="featured-projects">
                <div class="wrap">

                    <div class="updates-section-heading">
                        <div>
                            <div class="eyebrow">Discover our work</div>
                            <h2>Explore Projects</h2>
                        </div>

                        <a href="{{ route('public.projects.index') }}" class="view-all-projects">
                            View All Projects
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                    <div class="featured-projects-grid">

                        @foreach ($projects as $project)
                            @php
                                $progress = min(100, max(0, (float) ($project->progress_percentage ?? 0)));
                                $status = strtolower($project->status);
                            @endphp

                            <a href="{{ route('public.projects.show', $project->slug) }}" class="featured-project-card">

                                {{-- PROJECT COVER --}}
                                <div class="featured-project-cover">

                                    @if ($project->cover_image_path)
                                        <img src="{{ route('public.projects.cover', $project->slug) }}"
                                            alt="{{ $project->name }}" loading="lazy">
                                    @else
                                        <div class="featured-project-placeholder">
                                            PROJECT OVERVIEW
                                        </div>
                                    @endif

                                    <span class="featured-project-status">
                                        <i class="status-{{ $status }}"></i>
                                        {{ str_replace('_', ' ', $project->status) }}
                                    </span>

                                </div>

                                {{-- PROJECT DETAILS --}}
                                <div class="featured-project-body">

                                    <div class="featured-project-meta">
                                        {{ $project->code ?: 'BNI PLC PROJECT' }}
                                    </div>

                                    <h3>{{ $project->name }}</h3>

                                    <p class="featured-project-description">
                                        {{ $project->description ?: 'Explore project details, milestones and progress information.' }}
                                    </p>

                                    <div class="featured-project-progress">
                                        <div class="featured-project-progress-copy">
                                            <span>Overall progress</span>
                                            <strong>{{ number_format($progress, 0) }}%</strong>
                                        </div>

                                        <div class="featured-project-progress-line">
                                            <span style="width: {{ $progress }}%"></span>
                                        </div>
                                    </div>

                                    <div class="featured-project-footer">
                                        <span class="featured-project-department">
                                            <i class="bi bi-building"></i>
                                            {{ $project->department?->name ?? 'BNI PLC' }}
                                        </span>

                                        <span class="featured-project-link">
                                            Explore <i class="bi bi-arrow-right"></i>
                                        </span>
                                    </div>

                                </div>

                            </a>
                        @endforeach

                    </div>

                </div>
            </section>
        @endif

    </div>
@endsection
