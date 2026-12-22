<x-app-layout>
    <x-slot name="header">Management Dashboard</x-slot>

    <style>
        .dashboard {
            --dash-primary: #245da8;
            --dash-primary-light: #edf4ff;
            --dash-text: #172b4d;
            --dash-muted: #788596;
            --dash-border: #e8edf3;
            --dash-surface: #ffffff;
            --dash-radius: 16px;
        }

        .dashboard,
        .dashboard * {
            box-sizing: border-box;
        }

        .dashboard {
            color: var(--dash-text);
            min-width: 0;
        }

        .dash-section {
            margin-bottom: 1.25rem;
        }

        /* Header */
        .dash-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 1.5rem;
        }

        .dash-header h1 {
            font-size: clamp(1.25rem, 2vw, 1.65rem);
            font-weight: 750;
            letter-spacing: -.04em;
            color: var(--dash-text);
            margin: 5px 0;
        }

        .dash-eyebrow {
            font-size: .7rem;
            font-weight: 750;
            letter-spacing: .09em;
            color: var(--dash-muted);
        }

        .dash-muted {
            font-size: .78rem;
            color: var(--dash-muted);
            line-height: 1.5;
        }

        .dash-header-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        /* Cards */
        .dash-card {
            border: 1px solid var(--dash-border);
            border-radius: var(--dash-radius);
            background: var(--dash-surface);
            padding: 20px;
            height: 100%;
            min-width: 0;
            box-shadow: 0 3px 12px rgba(20, 40, 70, .035);
            transition: box-shadow .2s ease, transform .2s ease;
        }

        .dash-card:hover {
            box-shadow: 0 6px 20px rgba(20, 40, 70, .065);
        }

        .dash-label {
            font-size: .76rem;
            color: #6b7788;
            font-weight: 650;
        }

        .dash-value {
            font-size: clamp(1.5rem, 2.5vw, 1.95rem);
            font-weight: 800;
            letter-spacing: -.045em;
            color: var(--dash-text);
            line-height: 1.2;
            overflow-wrap: anywhere;
        }

        .dash-icon {
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: var(--dash-primary-light);
            color: var(--dash-primary);
            font-size: 1.15rem;
        }

        .dash-sub {
            font-size: .73rem;
            color: var(--dash-muted);
            margin-top: 8px;
            line-height: 1.45;
        }

        .dash-heading {
            font-size: .98rem;
            font-weight: 750;
            color: #1d3557;
            margin: 0;
            line-height: 1.4;
        }

        .dash-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 18px;
        }

        .dash-card-header>div {
            min-width: 0;
        }

        /* KPI cards */
        .dash-kpi {
            position: relative;
            overflow: hidden;
        }

        .dash-kpi::after {
            content: '';
            position: absolute;
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: rgba(36, 93, 168, .035);
            right: -25px;
            bottom: -30px;
            pointer-events: none;
        }

        /* Tables */
        .dash-table {
            min-width: 760px;
            margin-bottom: 0;
        }

        .dash-table td,
        .dash-table th {
            padding: .85rem .75rem;
            vertical-align: middle;
            font-size: .8rem;
        }

        .dash-table th {
            color: #718096;
            font-weight: 700;
            white-space: nowrap;
            background: #f8fafc;
            border-bottom: 1px solid var(--dash-border);
        }

        .dash-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .dash-table tbody tr:hover {
            background: #f9fbfe;
        }

        .dash-table td {
            color: #46566b;
        }

        .dash-table a,
        .dash-list a {
            color: #245da8;
        }

        .dash-table a:hover,
        .dash-list a:hover {
            color: #17467f;
        }

        /* Badges */
        .dash-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            font-size: .7rem;
            font-weight: 650;
            padding: .38rem .7rem;
            border-radius: 99px;
            background: #f1f4f8;
            color: #536273;
            white-space: nowrap;
        }

        /* Progress */
        .dashboard .progress {
            height: 8px;
            background: #edf1f5;
            border-radius: 20px;
            overflow: hidden;
        }

        .dashboard .progress-bar {
            border-radius: 20px;
            transition: width .3s ease;
        }

        /* Charts */
        .chart-wrap {
            height: 280px;
            min-height: 220px;
            position: relative;
            width: 100%;
        }

        /* Filters */
        .dash-filter {
            background: #f8fafc;
            border: 1px solid var(--dash-border);
            border-radius: 12px;
            padding: 12px;
        }

        .dashboard .form-control,
        .dashboard .form-select {
            min-height: 38px;
            border-color: #dfe6ee;
            border-radius: 8px;
            font-size: .8rem;
            box-shadow: none;
        }

        .dashboard .form-control:focus,
        .dashboard .form-select:focus {
            border-color: #80a9df;
            box-shadow: 0 0 0 .2rem rgba(36, 93, 168, .1);
        }

        /* Activity and lists */
        .dash-list-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            padding: 13px 0;
            border-bottom: 1px solid #edf0f4;
            min-width: 0;
        }

        .dash-list-item:last-child {
            border-bottom: 0;
        }

        .dash-list-content {
            min-width: 0;
            flex: 1;
        }

        .dash-list-content a,
        .dash-list-title {
            display: inline-block;
            font-size: .82rem;
            font-weight: 700;
            line-height: 1.45;
            overflow-wrap: anywhere;
        }

        .dash-list-meta {
            font-size: .73rem;
            color: var(--dash-muted);
            margin-top: 4px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .dash-empty {
            padding: 22px 10px;
            text-align: center;
            color: var(--dash-muted);
            font-size: .8rem;
        }

        .dash-activity {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 13px 0;
            border-bottom: 1px solid #edf0f4;
        }

        .dash-activity:last-child {
            border-bottom: 0;
        }

        .dash-activity .dash-icon {
            width: 38px;
            height: 38px;
            min-width: 38px;
            font-size: 1rem;
        }

        .dash-activity-content {
            flex: 1;
            min-width: 0;
        }

        /* Responsive */
        @media (max-width: 767.98px) {
            .dash-header {
                align-items: flex-start;
                flex-direction: column;
                margin-bottom: 1.2rem;
            }

            .dash-header-actions {
                width: 100%;
            }

            .dash-header-actions .btn {
                flex: 1;
                text-align: center;
            }

            .dash-card {
                padding: 16px;
                border-radius: 13px;
            }

            .dash-section {
                margin-bottom: 1rem;
            }

            .dash-card-header {
                margin-bottom: 14px;
            }

            .chart-wrap {
                height: 250px;
            }

            .dash-table td,
            .dash-table th {
                padding: .75rem .65rem;
            }

            .dash-filter {
                padding: 10px;
            }
        }

        @media (max-width: 575.98px) {
            .dash-value {
                font-size: 1.55rem;
            }

            .dash-label {
                font-size: .72rem;
            }

            .dash-icon {
                width: 36px;
                height: 36px;
                min-width: 36px;
                font-size: 1rem;
            }

            .dash-sub {
                font-size: .69rem;
            }

            .dash-heading {
                font-size: .91rem;
            }

            .chart-wrap {
                height: 230px;
            }

            .dash-list-item {
                align-items: flex-start;
            }

            .dash-header-actions .dash-pill {
                font-size: .67rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .dash-card,
            .dashboard .progress-bar {
                transition: none;
            }
        }
    </style>

    <div class="dashboard">

        {{-- Dashboard Header --}}
        <div class="dash-header">
            <div>
                <div class="dash-eyebrow">BNI PLC · PROJECTTRACK</div>
                <h1>Good day, {{ auth()->user()->name }}</h1>
                <div class="dash-muted">
                    Project delivery, milestone performance and management attention.
                </div>
            </div>

            <div class="dash-header-actions">
                <span class="dash-pill">
                    <i class="bi bi-calendar3"></i>
                    {{ now()->format(config('projecttrack.date_format', 'd M Y')) }}
                </span>

                @can('reports.view')
                    <a href="{{ route('reports.index') }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-file-earmark-bar-graph me-1"></i>Reports
                    </a>
                @endcan

                @can('projects.create')
                    <a href="{{ route('projects.create') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>New project
                    </a>
                @endcan
            </div>
        </div>

        {{-- Project Statistics --}}
        @can('projects.view')
            <div class="row g-3 dash-section">
                @foreach ([['Total projects', $projectCounts['total'], 'bi-buildings', 'All visible projects'], ['Active projects', $projectCounts['active'], 'bi-activity', 'Currently in progress'], ['Completed projects', $projectCounts['completed'], 'bi-check2-circle', 'Successfully delivered'], ['On hold', $projectCounts['on_hold'], 'bi-pause-circle', 'Temporarily paused'], ['Cancelled', $projectCounts['cancelled'], 'bi-x-circle', 'Cancelled projects']] as $metric)
                    <div class="col-6 col-md-4 col-xl">
                        <div class="dash-card dash-kpi">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                                <span class="dash-label">{{ $metric[0] }}</span>
                                <span class="dash-icon">
                                    <i class="bi {{ $metric[2] }}"></i>
                                </span>
                            </div>
                            <div class="dash-value">{{ number_format($metric[1]) }}</div>
                            <div class="dash-sub">{{ $metric[3] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endcan

        {{-- Performance Statistics --}}
        <div class="row g-3 dash-section">

            @can('projects.view')
                <div class="col-12 col-md-6 col-xl-3">
                    <div class="dash-card">
                        <div class="dash-label mb-2">Overall project progress</div>

                        <div class="d-flex align-items-end flex-wrap gap-2">
                            <div class="dash-value">
                                {{ number_format($overallProgress, 1) }}%
                            </div>
                            <span class="dash-muted mb-1">Average progress</span>
                        </div>

                        <div class="progress mt-3">
                            <div class="progress-bar bg-primary" style="width:{{ min(100, max(0, $overallProgress)) }}%">
                            </div>
                        </div>
                    </div>
                </div>
            @endcan

            @can('milestones.view')
                <div class="col-6 col-md-3 col-xl-2">
                    <div class="dash-card">
                        <div class="dash-label mb-2">Milestones</div>
                        <div class="dash-value">{{ number_format($milestoneCounts['total']) }}</div>
                        <div class="dash-sub">
                            {{ number_format($milestoneCounts['completed']) }} completed
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-3 col-xl-2">
                    <div class="dash-card">
                        <div class="dash-label mb-2">Overdue milestones</div>
                        <div class="dash-value text-danger">
                            {{ number_format($milestoneCounts['overdue']) }}
                        </div>
                        <div class="dash-sub">Past approved deadline</div>
                    </div>
                </div>
            @endcan

            @can('updates.view')
                <div class="col-6 col-md-3 col-xl-2">
                    <div class="dash-card">
                        <div class="dash-label mb-2">Pending updates</div>
                        <div class="dash-value">{{ number_format($pendingUpdateCount) }}</div>
                        <div class="dash-sub">Awaiting review or action</div>
                    </div>
                </div>
            @endcan

            @can('director_feedback.view')
                <div class="col-6 col-md-3 col-xl-2">
                    <div class="dash-card">
                        <div class="dash-label mb-2">Pending feedback</div>
                        <div class="dash-value">{{ number_format($pendingFeedbackCount) }}</div>
                        <div class="dash-sub">Open feedback threads</div>
                    </div>
                </div>
            @endcan

            @canany(['milestones.view', 'updates.view', 'director_feedback.view'])
                <div class="col-6 col-md-3 col-xl-2">
                    <div class="dash-card">
                        <div class="dash-label mb-2">Attention required</div>
                        <div class="dash-value {{ $attention ? 'text-danger' : 'text-success' }}">
                            {{ number_format($attention) }}
                        </div>
                        <div class="dash-sub">Overdue + pending actions</div>
                    </div>
                </div>
            @endcanany

        </div>

        {{-- Project Register --}}
        @can('projects.view')
            <div class="dash-card dash-section">

                <div class="dash-card-header">
                    <div>
                        <h2 class="dash-heading">Project register overview</h2>
                        <div class="dash-muted mt-1">
                            Search and filter the projects you are authorized to view.
                        </div>
                    </div>

                    <a href="{{ route('projects.index') }}" class="small text-decoration-none text-nowrap">
                        Full project register <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                {{-- Project Filters --}}
                <form method="GET" action="{{ route('dashboard') }}" class="dash-filter mb-3">
                    <div class="row g-2 align-items-center">

                        <div class="col-12 col-md-5">
                            <input type="search" name="q" value="{{ request('q') }}"
                                class="form-control form-control-sm" placeholder="Search project name, code or reference">
                        </div>

                        <div class="col-6 col-md-3">
                            <select name="status" class="form-select form-select-sm">
                                <option value="">All statuses</option>
                                @foreach (config('projecttrack.project_status_labels', []) as $status => $label)
                                    <option value="{{ $status }}" @selected(request('status') === $status)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-6 col-md-3">
                            <select name="department_id" class="form-select form-select-sm">
                                <option value="">All departments</option>
                                @foreach ($departments as $department)
                                    <option value="{{ $department->id }}" @selected((string) request('department_id') === (string) $department->id)>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-1 d-grid">
                            <button class="btn btn-sm btn-primary">
                                <i class="bi bi-funnel me-1"></i>
                                <span class="d-md-none">Apply filters</span>
                            </button>
                        </div>

                    </div>
                </form>

                {{-- Project Table --}}
                <div class="table-responsive">
                    <table class="table dash-table table-hover">
                        <thead>
                            <tr>
                                <th>Project</th>
                                <th>Department</th>
                                <th>Manager</th>
                                <th>Status</th>
                                <th style="min-width:140px">Progress</th>
                                <th>Target date</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($projects as $project)
                                <tr>
                                    <td>
                                        <a class="fw-semibold text-decoration-none"
                                            href="{{ route('projects.show', $project) }}">
                                            {{ $project->name }}
                                        </a>
                                        <div class="dash-muted">{{ $project->code }}</div>
                                    </td>

                                    <td>{{ $project->department?->name ?? '—' }}</td>

                                    <td>{{ $project->manager?->name ?? '—' }}</td>

                                    <td>
                                        <span class="dash-pill">
                                            {{ config(
                                                'projecttrack.project_status_labels.' . $project->status,
                                                str($project->status)->replace('_', ' ')->title(),
                                            ) }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="d-flex justify-content-between small mb-1">
                                            <span>
                                                {{ number_format((float) $project->progress_percentage, 1) }}%
                                            </span>
                                        </div>

                                        <div class="progress">
                                            <div class="progress-bar bg-primary"
                                                style="width:{{ min(100, max(0, (float) $project->progress_percentage)) }}%">
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        {{ $project->target_completion_date?->format(config('projecttrack.date_format', 'd M Y')) ?? '—' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-secondary py-4">
                                        <i class="bi bi-folder2-open d-block fs-3 mb-2"></i>
                                        No projects match the selected filters.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $projects->links() }}
                </div>

            </div>
        @endcan

        {{-- Charts --}}
        <div class="row g-3 dash-section">

            @can('projects.view')
                <div class="col-12 col-xl-6">
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <div>
                                <h2 class="dash-heading">Project progress comparison</h2>
                                <div class="dash-muted mt-1">
                                    Highest progress among visible projects.
                                </div>
                            </div>
                            <span class="dash-icon">
                                <i class="bi bi-bar-chart"></i>
                            </span>
                        </div>

                        <div class="chart-wrap">
                            <canvas id="projectProgressChart" aria-label="Project progress chart"></canvas>
                        </div>
                    </div>
                </div>
            @endcan

            @can('milestones.view')
                <div class="col-12 col-xl-6">
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <div>
                                <h2 class="dash-heading">Milestone progress comparison</h2>
                                <div class="dash-muted mt-1">
                                    Progress across active milestones.
                                </div>
                            </div>
                            <span class="dash-icon">
                                <i class="bi bi-graph-up"></i>
                            </span>
                        </div>

                        <div class="chart-wrap">
                            <canvas id="milestoneProgressChart" aria-label="Milestone progress chart"></canvas>
                        </div>
                    </div>
                </div>
            @endcan

        </div>

        {{-- Pending Updates and Upcoming Deadlines --}}
        <div class="row g-3 dash-section">

            @can('updates.view')
                <div class="col-12 col-xl-6">
                    <div class="dash-card">

                        <div class="dash-card-header">
                            <div>
                                <h2 class="dash-heading">Pending update submissions</h2>
                                <div class="dash-muted mt-1">
                                    Submitted updates requiring management action.
                                </div>
                            </div>

                            <a href="{{ route('updates.index') }}" class="small text-decoration-none text-nowrap">
                                View all
                            </a>
                        </div>

                        <div class="dash-list">
                            @forelse($pendingUpdates as $update)
                                <div class="dash-list-item">
                                    <div class="dash-list-content">
                                        <a href="{{ route('projects.milestones.updates.show', [$update->project_id, $update->milestone_id, $update->id]) }}"
                                            class="text-decoration-none">
                                            {{ $update->title }}
                                        </a>

                                        <div class="dash-list-meta">
                                            {{ $update->project?->code }} ·
                                            {{ $update->milestone?->name }}
                                        </div>
                                    </div>

                                    <span class="dash-pill">
                                        {{ config('projecttrack.update_statuses.' . $update->status . '.label', ucfirst($update->status)) }}
                                    </span>
                                </div>
                            @empty
                                <div class="dash-empty">
                                    <i class="bi bi-check-circle fs-4 d-block mb-2"></i>
                                    No pending updates.
                                </div>
                            @endforelse
                        </div>

                    </div>
                </div>
            @endcan

            @can('milestones.view')
                <div class="col-12 col-xl-6">
                    <div class="dash-card">

                        <div class="dash-card-header">
                            <div>
                                <h2 class="dash-heading">Upcoming deadlines</h2>
                                <div class="dash-muted mt-1">
                                    Milestones due within the next 30 days.
                                </div>
                            </div>

                            <a href="{{ route('milestones.index') }}" class="small text-decoration-none text-nowrap">
                                Milestones
                            </a>
                        </div>

                        <div class="dash-list">
                            @forelse($upcomingDeadlines as $milestone)
                                <div class="dash-list-item">
                                    <div class="dash-list-content">
                                        <a href="{{ route('projects.milestones.show', [$milestone->project_id, $milestone->id]) }}"
                                            class="text-decoration-none">
                                            {{ $milestone->name }}
                                        </a>

                                        <div class="dash-list-meta">
                                            {{ $milestone->project?->code }} ·
                                            {{ $milestone->responsible?->name ?? 'Unassigned' }}
                                        </div>
                                    </div>

                                    <span class="dash-pill">
                                        {{ $milestone->current_approved_deadline?->format(config('projecttrack.date_format', 'd M Y')) }}
                                    </span>
                                </div>
                            @empty
                                <div class="dash-empty">
                                    <i class="bi bi-calendar-check fs-4 d-block mb-2"></i>
                                    No upcoming deadlines in the next 30 days.
                                </div>
                            @endforelse
                        </div>

                    </div>
                </div>
            @endcan

        </div>

        {{-- Recently Completed and Director Feedback --}}
        <div class="row g-3 dash-section">

            @can('milestones.view')
                <div class="col-12 col-xl-6">
                    <div class="dash-card">

                        <div class="dash-card-header">
                            <div>
                                <h2 class="dash-heading">Recently completed milestones</h2>
                                <div class="dash-muted mt-1">
                                    Latest successfully completed milestones.
                                </div>
                            </div>
                            <span class="dash-icon">
                                <i class="bi bi-check2-circle"></i>
                            </span>
                        </div>

                        <div class="dash-list">
                            @forelse($recentlyCompleted as $milestone)
                                <div class="dash-list-item">
                                    <div class="dash-list-content">
                                        <div class="dash-list-title">
                                            {{ $milestone->name }}
                                        </div>
                                        <div class="dash-list-meta">
                                            {{ $milestone->project?->code }}
                                        </div>
                                    </div>

                                    <span class="dash-muted text-nowrap">
                                        {{ $milestone->actual_completion_date?->format(config('projecttrack.date_format', 'd M Y')) ?? 'Completed' }}
                                    </span>
                                </div>
                            @empty
                                <div class="dash-empty">
                                    <i class="bi bi-clipboard-check fs-4 d-block mb-2"></i>
                                    No completed milestones recorded yet.
                                </div>
                            @endforelse
                        </div>

                    </div>
                </div>
            @endcan

            @can('director_feedback.view')
                <div class="col-12 col-xl-6">
                    <div class="dash-card">

                        <div class="dash-card-header">
                            <div>
                                <h2 class="dash-heading">Pending director feedback</h2>
                                <div class="dash-muted mt-1">
                                    Feedback threads awaiting attention.
                                </div>
                            </div>

                            <a href="{{ route('director-feedback.index') }}"
                                class="small text-decoration-none text-nowrap">
                                Open register
                            </a>
                        </div>

                        <div class="dash-list">
                            @forelse($pendingFeedback as $feedback)
                                <div class="dash-list-item">
                                    <div class="dash-list-content">
                                        <a href="{{ route('director-feedback.show', $feedback) }}"
                                            class="text-decoration-none">
                                            {{ $feedback->subject ?: 'Project feedback' }}
                                        </a>

                                        <div class="dash-list-meta">
                                            {{ $feedback->project?->code }} ·
                                            {{ $feedback->user?->name }} ·
                                            {{ str($feedback->status)->replace('_', ' ')->title() }}
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="dash-empty">
                                    <i class="bi bi-chat-square-check fs-4 d-block mb-2"></i>
                                    No pending feedback threads.
                                </div>
                            @endforelse
                        </div>

                    </div>
                </div>
            @endcan

        </div>

        {{-- Recent Project Activities --}}
        @can('projects.view')
            <div class="dash-card dash-section">

                <div class="dash-card-header">
                    <div>
                        <h2 class="dash-heading">Recent project activities</h2>
                        <div class="dash-muted mt-1">
                            Latest activities and changes across visible projects.
                        </div>
                    </div>

                    <span class="dash-icon">
                        <i class="bi bi-clock-history"></i>
                    </span>
                </div>

                <div>
                    @forelse($recentActivities as $activity)
                        <div class="dash-activity">

                            <div class="dash-icon flex-shrink-0">
                                <i class="bi bi-clock-history"></i>
                            </div>

                            <div class="dash-activity-content">
                                <div class="small fw-semibold">
                                    {{ $activity->description ?: str($activity->action)->replace('_', ' ')->title() }}
                                </div>

                                <div class="dash-list-meta">
                                    {{ $activity->project?->code }} ·
                                    {{ $activity->user?->name ?? 'System' }} ·
                                    {{ $activity->created_at?->diffForHumans() }}
                                </div>
                            </div>

                        </div>
                    @empty
                        <div class="dash-empty">
                            <i class="bi bi-clock-history fs-4 d-block mb-2"></i>
                            No recent project activities available.
                        </div>
                    @endforelse
                </div>

            </div>
        @endcan

    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const projectLabels = @json($projectChart->pluck('name')->values());

            const projectValues = @json($projectChart->pluck('progress_percentage')->map(fn($v) => (float) $v)->values());

            const milestoneLabels = @json($milestoneChart->map(fn($m) => $m->name . ' · ' . ($m->project?->code ?? ''))->values());

            const milestoneValues = @json($milestoneChart->pluck('progress_percentage')->map(fn($v) => (float) $v)->values());

            const makeChart = (id, labels, values) => {

                const el = document.getElementById(id);

                if (!el || typeof Chart === 'undefined') return;

                new Chart(el, {
                    type: 'bar',

                    data: {
                        labels,
                        datasets: [{
                            label: 'Progress (%)',
                            data: values,
                            borderRadius: 6,
                            backgroundColor: '#3978c6',
                            maxBarThickness: 24,
                        }]
                    },

                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,

                        interaction: {
                            intersect: false,
                            mode: 'index'
                        },

                        plugins: {
                            legend: {
                                display: false
                            },

                            tooltip: {
                                callbacks: {
                                    label: context => 'Progress: ' + context.parsed.x + '%'
                                }
                            }
                        },

                        scales: {
                            x: {
                                beginAtZero: true,
                                max: 100,

                                grid: {
                                    color: '#edf1f5'
                                },

                                ticks: {
                                    callback: v => v + '%',
                                    font: {
                                        size: 11
                                    }
                                }
                            },

                            y: {
                                grid: {
                                    display: false
                                },

                                ticks: {
                                    autoSkip: false,
                                    font: {
                                        size: 11
                                    }
                                }
                            }
                        }
                    }
                });
            };

            makeChart('projectProgressChart', projectLabels, projectValues);

            makeChart('milestoneProgressChart', milestoneLabels, milestoneValues);

        });
    </script>

</x-app-layout>
