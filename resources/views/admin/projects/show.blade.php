@extends('layouts.admin')
@section('title', $project->name)
@section('page-heading', 'Project Details')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 mb-4">
        <div>
            <a href="{{ route('admin.projects.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Back to projects</a>
            <h1 class="h4 fw-bold mt-2 mb-1">{{ $project->name }}</h1>
            <div class="text-secondary">{{ $project->project_code }} · {{ $project->location }}</div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.projects.milestones.index', $project) }}" class="btn btn-outline-primary"><i class="bi bi-flag me-1"></i>Milestones</a>
            <a href="{{ route('admin.projects.updates.index', $project) }}" class="btn btn-outline-primary"><i class="bi bi-journal-text me-1"></i>Project Updates</a>
            <a href="{{ route('admin.projects.categories.index', $project) }}" class="btn btn-outline-primary"><i class="bi bi-diagram-3 me-1"></i>Categories & Activities</a>
            <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-outline-primary"><i class="bi bi-pencil me-1"></i>Edit project</a>
            <form method="POST" action="{{ route('admin.projects.destroy', $project) }}"
                  onsubmit="return confirm('Archive this project? It will be removed from the active project list.');">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger"><i class="bi bi-archive me-1"></i>Archive</button>
            </form>
        </div>
    </div>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="alert alert-warning">{{ session('error') }}</div>@endif

    @if (session('new_report_url'))
        <div class="alert alert-info">
            <div class="fw-semibold mb-1"><i class="bi bi-link-45deg me-1"></i>Director report URL</div>
            <div class="input-group">
                <input id="newReportUrl" class="form-control" value="{{ session('new_report_url') }}" readonly>
                <button class="btn btn-outline-primary" type="button" onclick="navigator.clipboard.writeText(document.getElementById('newReportUrl').value)">
                    <i class="bi bi-copy me-1"></i>Copy
                </button>
            </div>
            <div class="small mt-2">Keep secure URLs private and share them only with the intended Director.</div>
        </div>
    @endif

    <div class="row g-3">
        <div class="col-12 col-xl-8">
            <section class="section-card p-3 p-lg-4 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 class="h6 fw-bold mb-0">Overall project progress</h2>
                    <span class="fs-4 fw-bold">{{ number_format($project->progress, 2) }}%</span>
                </div>
                <div class="progress mb-3" role="progressbar" aria-valuenow="{{ $project->progress }}" aria-valuemin="0" aria-valuemax="100" style="height:9px"><div class="progress-bar" style="width:{{ $project->progress }}%"></div></div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">Project information</h2>
                    @php($badge = ['active'=>'success','on_hold'=>'warning','completed'=>'primary','archived'=>'secondary'][$project->status] ?? 'secondary')
                    <span class="badge text-bg-{{ $badge }}">{{ $project->status_label }}</span>
                </div>
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-secondary fw-normal">Project code</dt><dd class="col-sm-8 fw-semibold">{{ $project->project_code }}</dd>
                    <dt class="col-sm-4 text-secondary fw-normal">Project name</dt><dd class="col-sm-8">{{ $project->name }}</dd>
                    <dt class="col-sm-4 text-secondary fw-normal">Location</dt><dd class="col-sm-8">{{ $project->location }}</dd>
                    <dt class="col-sm-4 text-secondary fw-normal">Start date</dt><dd class="col-sm-8">{{ $project->start_date?->format('d M Y') ?? 'Not set' }}</dd>
                    <dt class="col-sm-4 text-secondary fw-normal">Expected completion</dt><dd class="col-sm-8">{{ $project->expected_completion_date?->format('d M Y') ?? 'Not set' }}</dd>
                    <dt class="col-sm-4 text-secondary fw-normal">Description</dt><dd class="col-sm-8 text-break">{{ $project->description ?: 'No description added.' }}</dd>
                </dl>
            </section>
            <section class="section-card p-3 p-lg-4 mt-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h2 class="h6 fw-bold mb-1">Category-wise progress</h2>
                        <p class="small text-secondary mb-0">Weighted progress calculated from active activities</p>
                    </div>
                    <a href="{{ route('admin.projects.categories.index', $project) }}" class="btn btn-sm btn-outline-primary">Manage categories & activities</a>
                </div>
                @php($activeCategories = $project->categories->where('is_active', true))
                @forelse ($activeCategories as $category)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                            <div class="fw-semibold small">{{ $category->name }} <span class="text-secondary fw-normal">({{ number_format((float) $category->weight, 1) }}% weight)</span></div>
                            <span class="small fw-semibold">{{ number_format($category->progress, 1) }}%</span>
                        </div>
                        <div class="progress mb-2" style="height:7px">
                            <div class="progress-bar" role="progressbar" style="width:{{ min(100, max(0, $category->progress)) }}%" aria-valuenow="{{ $category->progress }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="d-flex justify-content-between small text-secondary">
                            <span>{{ $category->activities->where('is_active', true)->count() }} active activities</span>
                            <a href="{{ route('admin.projects.categories.activities.index', [$project, $category]) }}" class="text-decoration-none">View activities</a>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-secondary py-4">
                        <i class="bi bi-diagram-3 fs-3 d-block mb-2"></i>
                        No active progress categories configured yet.
                        <div><a href="{{ route('admin.projects.categories.create', $project) }}" class="btn btn-sm btn-primary mt-2">Add first category</a></div>
                    </div>
                @endforelse
            </section>

            <section class="section-card p-3 p-lg-4 mt-3">
                <h2 class="h6 fw-bold mb-3">Director contact</h2>
                <div class="d-flex align-items-center gap-3">
                    <div class="metric-icon"><i class="bi bi-person-badge"></i></div>
                    <div>
                        <div class="fw-semibold">{{ $project->director_name }}</div>
                        <a href="mailto:{{ $project->director_email }}" class="text-decoration-none">{{ $project->director_email }}</a>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-12 col-xl-4">
            <section class="section-card p-3 p-lg-4">
                <h2 class="h6 fw-bold mb-2">Director report link</h2>
                <p class="text-secondary small">Global URL mode: <strong>{{ config('project-reporting.secure_url') ? 'Secure token' : 'Public project slug' }}</strong></p>
                @if (!config('project-reporting.secure_url'))
                    <label class="form-label small fw-semibold">Project URL</label>
                    <div class="input-group mb-2">
                        <input id="reportUrl" class="form-control form-control-sm" value="{{ $reportUrl }}" readonly>
                        <button class="btn btn-outline-secondary btn-sm" type="button" onclick="navigator.clipboard.writeText(document.getElementById('reportUrl').value)"><i class="bi bi-copy"></i></button>
                    </div>
                    <div class="small text-secondary">Public mode means anyone with the URL can view this read-only report.</div>
                    <a href="{{ $reportUrl }}" target="_blank" rel="noopener" class="btn btn-primary btn-sm w-100 mt-2"><i class="bi bi-box-arrow-up-right me-1"></i>Open Director report</a>
                @else
                    <div class="alert alert-warning small">Secure tokens cannot be retrieved after generation. Generate a new link to display it once; the previous token will stop working.</div>
                    <form method="POST" action="{{ route('admin.projects.rotate-report-link', $project) }}">
                        @csrf
                        <button class="btn btn-primary btn-sm w-100"><i class="bi bi-arrow-repeat me-1"></i>Generate / rotate secure link</button>
                    </form>
                @endif
                <hr>
                <div class="small text-secondary">Director portal is read-only. Published updates and attachments are visible according to the selected global URL mode.</div>
            </section>
        </div>
    </div>
@endsection
