<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | {{ config('app.name', 'BNI ProjectTrack') }}</title>
    <meta name="theme-color" content="#142b4a">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --bni-navy:#142b4a; --bni-blue:#1f5f9f; --bni-bg:#f4f6fa; }
        body { background:var(--bni-bg); color:#263449; font-family:Inter,system-ui,-apple-system,"Segoe UI",sans-serif; }
        .sidebar { width:260px; min-height:100vh; background:var(--bni-navy); }
        .brand-mark { width:38px;height:38px;border-radius:11px;background:#fff;color:var(--bni-navy);display:grid;place-items:center;font-weight:800; }
        .sidebar .nav-link { color:#c8d3e1;border-radius:9px;padding:.7rem .85rem; }
        .sidebar .nav-link:hover,.sidebar .nav-link.active { color:#fff;background:rgba(255,255,255,.12); }
        .sidebar-label { color:#8297b1;font-size:.68rem;letter-spacing:.12em;text-transform:uppercase;font-weight:700; }
        .topbar { background:#fff;border-bottom:1px solid #e8edf3; }
        .content-wrap { min-width:0; }
        .metric-card { border:1px solid #e8edf3;border-radius:14px;background:#fff;height:100%; }
        .metric-icon { width:42px;height:42px;border-radius:12px;background:#edf4fb;color:var(--bni-blue);display:grid;place-items:center;font-size:1.15rem; }
        .section-card { border:1px solid #e8edf3;border-radius:14px;background:#fff; }
        .sidebar .nav-link.disabled { opacity:.55; }
        @media (max-width: 991.98px) {
            .sidebar { width:100%;min-height:auto; }
            .sidebar-inner { padding-bottom:.75rem; }
            .main-shell { display:block!important; }
            .sidebar .nav { flex-direction:row!important; flex-wrap:wrap; }
            .sidebar .nav-link { padding:.5rem .65rem; font-size:.88rem; }
            .sidebar-label { margin-top:.75rem!important; }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="main-shell d-flex">
    <aside class="sidebar flex-shrink-0">
        <div class="sidebar-inner p-3 p-lg-4">
            <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none mb-4">
                <span class="brand-mark">BNI</span>
                <span class="text-white">
                    <span class="d-block fw-bold">ProjectTrack</span>
                    <small class="text-white-50">BNI PLC</small>
                </span>
            </a>
            @php
                $routeProject = request()->route('project');
                $routeProject = $routeProject instanceof \App\Models\Project ? $routeProject : null;
                $projectRoute = $routeProject ? ['project' => $routeProject] : [];
                $isCategoryRoute = request()->routeIs('admin.projects.categories.*');
                $isActivityRoute = request()->routeIs('admin.projects.categories.activities.*');
                $isUpdateRoute = request()->routeIs('admin.projects.updates.*', 'admin.projects.progress-history');
                $isMilestoneRoute = request()->routeIs('admin.projects.milestones.*');
            @endphp
            <div class="sidebar-label mb-2">Workspace</div>
            <nav class="nav flex-column gap-1">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-grid-1x2-fill me-2"></i>Dashboard</a>
                <a class="nav-link {{ request()->routeIs('admin.projects.index', 'admin.projects.create', 'admin.projects.show', 'admin.projects.edit') ? 'active' : '' }}" href="{{ route('admin.projects.index') }}"><i class="bi bi-buildings me-2"></i>Projects</a>
                <a class="nav-link {{ $isCategoryRoute && !$isActivityRoute ? 'active' : '' }}" href="{{ $routeProject ? route('admin.projects.categories.index', $routeProject) : route('admin.projects.index') }}"><i class="bi bi-diagram-3 me-2"></i>Categories</a>
                <a class="nav-link {{ $isActivityRoute ? 'active' : '' }}" href="{{ $routeProject ? (request()->route('category') ? route('admin.projects.categories.activities.index', [$routeProject, request()->route('category')]) : route('admin.projects.categories.index', $routeProject)) : route('admin.projects.index') }}"><i class="bi bi-list-check me-2"></i>Activities</a>
                <a class="nav-link {{ $isUpdateRoute ? 'active' : '' }}" href="{{ $routeProject ? route('admin.projects.updates.index', $routeProject) : route('admin.projects.index') }}"><i class="bi bi-journal-text me-2"></i>Project Updates</a>
                <a class="nav-link {{ $isMilestoneRoute ? 'active' : '' }}" href="{{ $routeProject ? route('admin.projects.milestones.index', $routeProject) : route('admin.projects.index') }}"><i class="bi bi-flag me-2"></i>Milestones</a>
            </nav>
            @if(auth()->user()->can('manage users'))
                <div class="sidebar-label mt-4 mb-2">System</div>
                <nav class="nav flex-column gap-1">
                    <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}"><i class="bi bi-people me-2"></i>Users & Roles</a>
                </nav>
            @endif
            <div class="mt-4 pt-3 border-top border-light border-opacity-10 text-white-50 small">
                Project monitoring & reporting
            </div>
        </div>
    </aside>

    <div class="content-wrap flex-grow-1">
        <header class="topbar px-3 px-lg-4 py-3 d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-secondary">BNI PLC / Administration</div>
                <div class="fw-semibold">@yield('page-heading', 'Dashboard')</div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-sm-block">
                    <div class="small fw-semibold">{{ auth()->user()->name }}</div>
                    <div class="text-secondary small">{{ auth()->user()->email }}</div>
                </div>
                <div class="dropdown">
                    <button class="btn btn-light border rounded-circle" data-bs-toggle="dropdown" aria-label="Account menu">
                        <i class="bi bi-person"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><span class="dropdown-item-text small text-secondary">{{ auth()->user()->email }}</span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Sign out</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="p-3 p-lg-4">
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @yield('content')
        </main>
        <footer class="px-3 px-lg-4 py-3 text-secondary small">
            &copy; {{ date('Y') }} BNI PLC. BNI ProjectTrack.
        </footer>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
