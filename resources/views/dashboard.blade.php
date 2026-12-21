<x-app-layout>
    <x-slot name="header">Management Dashboard</x-slot>
    <style>
        .dash-card {
            border: 1px solid #e8edf3;
            border-radius: 14px;
            background: #fff;
            padding: 18px;
            height: 100%;
            box-shadow: 0 2px 8px rgba(20, 40, 70, .035)
        }

        .dash-label {
            font-size: .76rem;
            color: #6b7788;
            font-weight: 600
        }

        .dash-value {
            font-size: 1.8rem;
            font-weight: 750;
            letter-spacing: -.04em;
            color: #172b4d;
            line-height: 1.2
        }

        .dash-icon {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            background: #edf4ff;
            color: #245da8;
            font-size: 1.1rem
        }

        .dash-sub {
            font-size: .72rem;
            color: #7b8794;
            margin-top: 7px
        }

        .dash-heading {
            font-size: .96rem;
            font-weight: 700;
            color: #1d3557;
            margin: 0
        }

        .dash-muted {
            font-size: .75rem;
            color: #788596
        }

        .dash-table td,
        .dash-table th {
            padding: .7rem .55rem;
            vertical-align: middle;
            font-size: .79rem
        }

        .dash-table th {
            color: #718096;
            font-weight: 650;
            white-space: nowrap
        }

        .dash-pill {
            font-size: .68rem;
            padding: .32rem .55rem;
            border-radius: 99px;
            background: #f1f4f8;
            color: #536273
        }

        .chart-wrap {
            height: 245px;
            position: relative
        }

        .progress {
            height: 7px;
            background: #edf1f5
        }

        .progress-bar {
            border-radius: 10px
        }

        .dash-section {
            margin-bottom: 1rem
        }
    </style>

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <div class="dash-muted">BNI PLC · PROJECTTRACK</div>
            <h1 class="h4 fw-bold mb-1">Good day, {{ auth()->user()->name }}</h1>
            <div class="dash-muted">Project delivery, milestone performance and management attention.</div>
        </div>
        <div class="d-flex flex-wrap gap-2"><span class="dash-pill"><i
                    class="bi bi-calendar3 me-1"></i>{{ now()->format(config('projecttrack.date_format', 'd M Y')) }}</span>
            @can('reports.view')
                <a href="{{ route('reports.index') }}" class="btn btn-sm btn-outline-primary"><i
                        class="bi bi-file-earmark-bar-graph me-1"></i>Reports</a>
                @endcan @can('projects.create')
                <a href="{{ route('projects.create') }}" class="btn btn-sm btn-primary"><i
                        class="bi bi-plus-lg me-1"></i>New project</a>
            @endcan
        </div>
    </div>

    @can('projects.view')
        <div class="row g-3 dash-section">
            @foreach ([['Total projects', $projectCounts['total'], 'bi-buildings', 'blue', 'All visible projects'], ['Active projects', $projectCounts['active'], 'bi-activity', 'green', 'Currently in progress'], ['Completed projects', $projectCounts['completed'], 'bi-check2-circle', 'purple', 'Successfully delivered'], ['On hold', $projectCounts['on_hold'], 'bi-pause-circle', 'orange', 'Temporarily paused'], ['Cancelled', $projectCounts['cancelled'], 'bi-x-circle', 'red', 'Cancelled projects']] as $metric)
                <div class="col-6 col-md-4 col-xl">
                    <div class="dash-card">
                        <div class="d-flex justify-content-between align-items-center mb-3"><span
                                class="dash-label">{{ $metric[0] }}</span><span class="dash-icon"><i
                                    class="bi {{ $metric[2] }}"></i></span></div>
                        <div class="dash-value">{{ number_format($metric[1]) }}</div>
                        <div class="dash-sub">{{ $metric[4] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    @endcan

    <div class="row g-3 dash-section">
        @can('projects.view')
            <div class="col-12 col-md-6 col-xl-3">
                <div class="dash-card">
                    <div class="dash-label mb-2">Overall project progress</div>
                    <div class="d-flex align-items-end gap-2">
                        <div class="dash-value">{{ number_format($overallProgress, 1) }}%</div><span
                            class="dash-muted mb-1">average progress</span>
                    </div>
                    <div class="progress mt-3">
                        <div class="progress-bar bg-primary" style="width:{{ min(100, max(0, $overallProgress)) }}%"></div>
                    </div>
                </div>
            </div>
        @endcan
        @can('milestones.view')
            <div class="col-6 col-md-3 col-xl-2">
                <div class="dash-card">
                    <div class="dash-label mb-2">Milestones</div>
                    <div class="dash-value">{{ number_format($milestoneCounts['total']) }}</div>
                    <div class="dash-sub">{{ number_format($milestoneCounts['completed']) }} completed</div>
                </div>
            </div>
            <div class="col-6 col-md-3 col-xl-2">
                <div class="dash-card">
                    <div class="dash-label mb-2">Overdue milestones</div>
                    <div class="dash-value text-danger">{{ number_format($milestoneCounts['overdue']) }}</div>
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
                        {{ number_format($attention) }}</div>
                    <div class="dash-sub">Overdue + pending actions</div>
                </div>
            </div>
        @endcanany
    </div>

    @can('projects.view')
        <div class="dash-card dash-section">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h2 class="dash-heading">Project register overview</h2>
                    <div class="dash-muted">Search and filter the projects you are authorized to view.</div>
                </div><a href="{{ route('projects.index') }}" class="small text-decoration-none">Full project register <i
                        class="bi bi-arrow-right"></i></a>
            </div>
            <form method="GET" action="{{ route('dashboard') }}" class="row g-2 mb-3">
                <div class="col-12 col-md-5"><input type="search" name="q" value="{{ request('q') }}"
                        class="form-control form-control-sm" placeholder="Search project name, code or reference"></div>
                <div class="col-6 col-md-3"><select name="status" class="form-select form-select-sm">
                        <option value="">All statuses</option>
                        @foreach (config('projecttrack.project_status_labels', []) as $status => $label)
                            <option value="{{ $status }}" @selected(request('status') === $status)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3"><select name="department_id" class="form-select form-select-sm">
                        <option value="">All departments</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" @selected((string) request('department_id') === (string) $department->id)>{{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-1 d-grid"><button class="btn btn-sm btn-primary">Apply</button></div>
            </form>
            <div class="table-responsive">
                <table class="table dash-table table-hover mb-0">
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
                                <td><a class="fw-semibold text-decoration-none"
                                        href="{{ route('projects.show', $project) }}">{{ $project->name }}</a>
                                    <div class="dash-muted">{{ $project->code }}</div>
                                </td>
                                <td>{{ $project->department?->name ?? '—' }}</td>
                                <td>{{ $project->manager?->name ?? '—' }}</td>
                                <td><span
                                        class="dash-pill">{{ config('projecttrack.project_status_labels.' . $project->status, str($project->status)->replace('_', ' ')->title()) }}</span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span>{{ number_format((float) $project->progress_percentage, 1) }}%</span></div>
                                    <div class="progress">
                                        <div class="progress-bar bg-primary"
                                            style="width:{{ min(100, max(0, (float) $project->progress_percentage)) }}%">
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $project->target_completion_date?->format(config('projecttrack.date_format', 'd M Y')) ?? '—' }}
                                </td>
                            </tr>
                        @empty<tr>
                                <td colspan="6" class="text-center text-secondary py-4">No projects match the selected
                                    filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $projects->links() }}</div>
        </div>
    @endcan

    <div class="row g-3 dash-section">
        @can('projects.view')
            <div class="col-12 col-xl-6">
                <div class="dash-card">
                    <div class="mb-3">
                        <h2 class="dash-heading">Project progress comparison</h2>
                        <div class="dash-muted">Highest progress among visible projects.</div>
                    </div>
                    <div class="chart-wrap"><canvas id="projectProgressChart"
                            aria-label="Project progress chart"></canvas></div>
                </div>
            </div>
        @endcan
        @can('milestones.view')
            <div class="col-12 col-xl-6">
                <div class="dash-card">
                    <div class="mb-3">
                        <h2 class="dash-heading">Milestone progress comparison</h2>
                        <div class="dash-muted">Progress across active milestones.</div>
                    </div>
                    <div class="chart-wrap"><canvas id="milestoneProgressChart"
                            aria-label="Milestone progress chart"></canvas></div>
                </div>
            </div>
        @endcan
    </div>

    <div class="row g-3 dash-section">
        @can('updates.view')<div class="col-12 col-xl-6">
                <div class="dash-card">
                    <div class="d-flex justify-content-between mb-3">
                        <div>
                            <h2 class="dash-heading">Pending update submissions</h2>
                            <div class="dash-muted">Submitted updates requiring management action.</div>
                        </div><a href="{{ route('updates.index') }}" class="small text-decoration-none">View all</a>
                    </div>
                    @forelse($pendingUpdates as $update)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2 gap-2">
                            <div><a href="{{ route('projects.milestones.updates.show', [$update->project_id, $update->milestone_id, $update->id]) }}"
                                    class="small fw-semibold text-decoration-none">{{ $update->title }}</a>
                                <div class="dash-muted">{{ $update->project?->code }} · {{ $update->milestone?->name }}
                                </div>
                            </div><span
                                class="dash-pill">{{ config('projecttrack.update_statuses.' . $update->status . '.label', ucfirst($update->status)) }}</span>
                    </div>@empty<div class="dash-muted py-3">No pending updates.</div>
                    @endforelse
                </div>
        </div>@endcan
        @can('milestones.view')<div class="col-12 col-xl-6">
                <div class="dash-card">
                    <div class="d-flex justify-content-between mb-3">
                        <div>
                            <h2 class="dash-heading">Upcoming deadlines</h2>
                            <div class="dash-muted">Milestones due within the next 30 days.</div>
                        </div><a href="{{ route('milestones.index') }}" class="small text-decoration-none">Milestones</a>
                    </div>
                    @forelse($upcomingDeadlines as $milestone)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2 gap-2">
                            <div><a href="{{ route('projects.milestones.show', [$milestone->project_id, $milestone->id]) }}"
                                    class="small fw-semibold text-decoration-none">{{ $milestone->name }}</a>
                                <div class="dash-muted">{{ $milestone->project?->code }} ·
                                    {{ $milestone->responsible?->name ?? 'Unassigned' }}</div>
                            </div><span
                                class="dash-pill">{{ $milestone->current_approved_deadline?->format(config('projecttrack.date_format', 'd M Y')) }}</span>
                    </div>@empty<div class="dash-muted py-3">No upcoming deadlines in the next 30 days.</div>
                    @endforelse
                </div>
        </div>@endcan
    </div>

    <div class="row g-3 dash-section">
        @can('milestones.view')<div class="col-12 col-xl-6">
                <div class="dash-card">
                    <h2 class="dash-heading mb-3">Recently completed milestones</h2>
                    @forelse($recentlyCompleted as $milestone)
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <div>
                                <div class="small fw-semibold">{{ $milestone->name }}</div>
                                <div class="dash-muted">{{ $milestone->project?->code }}</div>
                            </div><span
                                class="dash-muted">{{ $milestone->actual_completion_date?->format(config('projecttrack.date_format', 'd M Y')) ?? 'Completed' }}</span>
                    </div>@empty<div class="dash-muted py-3">No completed milestones recorded yet.</div>
                    @endforelse
                </div>
        </div>@endcan
        @can('director_feedback.view')<div class="col-12 col-xl-6">
                <div class="dash-card">
                    <div class="d-flex justify-content-between mb-3">
                        <h2 class="dash-heading">Pending director feedback</h2><a
                            href="{{ route('director-feedback.index') }}" class="small text-decoration-none">Open
                            register</a>
                    </div>
                    @forelse($pendingFeedback as $feedback)
                        <div class="border-bottom py-2"><a href="{{ route('director-feedback.show', $feedback) }}"
                                class="small fw-semibold text-decoration-none">{{ $feedback->subject ?: 'Project feedback' }}</a>
                            <div class="dash-muted">{{ $feedback->project?->code }} · {{ $feedback->user?->name }} ·
                                {{ str($feedback->status)->replace('_', ' ')->title() }}</div>
                    </div>@empty<div class="dash-muted py-3">No pending feedback threads.</div>
                    @endforelse
                </div>
        </div>@endcan
    </div>

    @can('projects.view')<div class="dash-card">
            <h2 class="dash-heading mb-3">Recent project activities</h2>
            @forelse($recentActivities as $activity)
                <div class="d-flex gap-3 border-bottom py-2">
                    <div class="dash-icon flex-shrink-0"><i class="bi bi-clock-history"></i></div>
                    <div class="flex-grow-1">
                        <div class="small fw-semibold">
                            {{ $activity->description ?: str($activity->action)->replace('_', ' ')->title() }}</div>
                        <div class="dash-muted">{{ $activity->project?->code }} ·
                            {{ $activity->user?->name ?? 'System' }} · {{ $activity->created_at?->diffForHumans() }}</div>
                    </div>
            </div>@empty<div class="dash-muted py-3">No recent project activities available.</div>
            @endforelse
    </div>@endcan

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
                            backgroundColor: '#3978c6'
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                max: 100,
                                ticks: {
                                    callback: v => v + '%'
                                }
                            },
                            y: {
                                ticks: {
                                    autoSkip: false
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
