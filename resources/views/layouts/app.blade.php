<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'BNI PLC ProjectTrack') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="{{ asset('css/jetstream-utilities.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/projecttrack.css') }}" rel="stylesheet">

    <style>
        /* =========================================
           SIDEBAR STRUCTURE
        ========================================= */

        .app-sidebar {
            display: flex;
            flex-direction: column;
            height: 100vh;
            height: 100dvh;
            overflow: hidden;
            min-height: 0;
        }

        /* Fixed brand header */
        .brand-lockup {
            flex-shrink: 0;
        }

        /* Scrollable navigation */
        .sidebar-nav {
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 10px 12px 18px;
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, .25) transparent;
            overscroll-behavior: contain;
        }

        .sidebar-nav::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-nav::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, .22);
            border-radius: 20px;
        }

        .sidebar-nav::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, .4);
        }

        /* Fixed footer */
        .sidebar-footer {
            flex-shrink: 0;
        }

        /* =========================================
           COLLAPSIBLE MENU GROUPS
        ========================================= */

        .sidebar-group {
            margin-bottom: 7px;
        }

        .sidebar-group-toggle {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 11px 12px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            color: inherit;
            text-align: left;
            font-family: inherit;
            font-size: .72rem;
            font-weight: 750;
            letter-spacing: .075em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background .2s ease, color .2s ease;
        }

        .sidebar-group-toggle:hover,
        .sidebar-group-toggle:focus-visible {
            background: rgba(255, 255, 255, .07);
            outline: none;
        }

        .sidebar-group-toggle .group-label {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-group-toggle .group-icon {
            font-size: .95rem;
            opacity: .85;
        }

        .sidebar-group-toggle .group-chevron {
            font-size: .75rem;
            transition: transform .2s ease;
        }

        .sidebar-group-toggle[aria-expanded="true"] .group-chevron {
            transform: rotate(180deg);
        }

        .sidebar-group-toggle.group-active {
            color: #fff;
        }

        /* Submenu */
        .sidebar-submenu {
            padding: 4px 0 7px 0;
        }

        .sidebar-submenu .sidebar-link {
            margin: 3px 0;
        }

        /* Active group */
        .sidebar-group.has-active>.sidebar-group-toggle {
            color: #fff;
        }

        /* Sidebar link alignment */
        .sidebar-nav .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 42px;
            border-radius: 9px;
            padding: 10px 12px;
            text-decoration: none;
            font-size: .82rem;
            font-weight: 550;
            transition: background .18s ease, color .18s ease;
        }

        .sidebar-nav .sidebar-link i {
            width: 19px;
            min-width: 19px;
            font-size: 1rem;
            text-align: center;
        }

        .sidebar-nav .sidebar-link span {
            min-width: 0;
        }

        .sidebar-submenu .sidebar-link {
            padding-left: 17px;
        }

        .sidebar-submenu .sidebar-link.active {
            font-weight: 700;
        }

        /* Section spacing */
        .sidebar-group+.sidebar-group {
            margin-top: 9px;
        }

        /* =========================================
           MOBILE SIDEBAR
        ========================================= */

        .sidebar-overlay {
            display: none;
        }

        @media (max-width: 991.98px) {
            .app-sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                z-index: 1055;
                width: min(290px, 85vw);
                height: 100vh;
                height: 100dvh;
                transform: translateX(-105%);
                transition: transform .25s ease;
                box-shadow: none;
            }

            .app-sidebar.sidebar-open {
                transform: translateX(0);
                box-shadow: 12px 0 35px rgba(0, 0, 0, .18);
            }

            .sidebar-overlay {
                position: fixed;
                inset: 0;
                z-index: 1050;
                background: rgba(12, 24, 40, .48);
                backdrop-filter: blur(2px);
            }

            .sidebar-overlay.show {
                display: block;
            }

            body.sidebar-visible {
                overflow: hidden;
            }

            .sidebar-nav {
                padding-bottom: 25px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .app-sidebar,
            .sidebar-group-toggle,
            .sidebar-group-toggle .group-chevron {
                transition: none !important;
            }
        }
    </style>

    @livewireStyles
</head>

<body class="app-body">

    <div class="app-shell">

        {{-- =========================================
             SIDEBAR
        ========================================== --}}

        <aside class="app-sidebar" id="appSidebar">

            {{-- Fixed Brand Header --}}
            <a href="{{ route('dashboard') }}" class="brand-lockup">

                <span class="brand-mark">
                    @if (app(\App\Services\SystemSettings::class)->get('logo_path'))
                        <img src="{{ Storage::disk('public')->url(app(\App\Services\SystemSettings::class)->get('logo_path')) }}"
                            alt="BNI" style="width:34px;height:34px;object-fit:contain">
                    @else
                        BNI
                    @endif
                </span>

                <span class="brand-copy">
                    <strong>ProjectTrack</strong>
                    <small>
                        {{ app(\App\Services\SystemSettings::class)->get('organization_name', 'Bangladesh National Insurance PLC') }}
                    </small>
                </span>

            </a>

            {{-- Scrollable Navigation --}}
            <nav class="sidebar-nav" id="sidebarNavigation">

                {{-- =====================================
                     WORKSPACE GROUP
                ====================================== --}}

                @canany(['dashboard.view', 'projects.view', 'milestones.view', 'updates.view', 'daily_reports.view',
                    'daily_reports.create', 'daily_reports.manage', 'documents.view', 'documents.manage'])
                    @php
                        $workspaceActive =
                            request()->routeIs('dashboard') ||
                            request()->routeIs('projects.*') ||
                            request()->routeIs('milestones.*') ||
                            request()->routeIs('updates.*') ||
                            request()->routeIs('daily-reports.*') ||
                            request()->routeIs('documents.*');
                    @endphp

                    <div class="sidebar-group {{ $workspaceActive ? 'has-active' : '' }}">

                        <button class="sidebar-group-toggle {{ $workspaceActive ? 'group-active' : '' }}" type="button"
                            data-bs-toggle="collapse" data-bs-target="#workspaceMenu"
                            aria-expanded="{{ $workspaceActive ? 'true' : 'false' }}" aria-controls="workspaceMenu">

                            <span class="group-label">
                                <i class="bi bi-grid group-icon"></i>
                                <span>Workspace</span>
                            </span>

                            <i class="bi bi-chevron-down group-chevron"></i>
                        </button>

                        <div class="collapse {{ $workspaceActive ? 'show' : '' }}" id="workspaceMenu">

                            <div class="sidebar-submenu">

                                @can('dashboard.view')
                                    <a href="{{ route('dashboard') }}"
                                        class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                        <i class="bi bi-grid-1x2-fill"></i>
                                        <span>Dashboard</span>
                                    </a>
                                @endcan

                                @can('projects.view')
                                    <a href="{{ route('projects.index') }}"
                                        class="sidebar-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">
                                        <i class="bi bi-building"></i>
                                        <span>Projects</span>
                                    </a>
                                @endcan

                                @can('milestones.view')
                                    <a href="{{ route('milestones.index') }}"
                                        class="sidebar-link {{ request()->routeIs('milestones.*') || request()->routeIs('projects.milestones.*') ? 'active' : '' }}">
                                        <i class="bi bi-flag"></i>
                                        <span>Milestones</span>
                                    </a>
                                @endcan

                                @can('updates.view')
                                    <a href="{{ route('updates.index') }}"
                                        class="sidebar-link {{ request()->routeIs('updates.*') || request()->routeIs('projects.milestones.updates.*') ? 'active' : '' }}">
                                        <i class="bi bi-list-check"></i>
                                        <span>Updates</span>
                                    </a>
                                @endcan

                                @canany(['daily_reports.view', 'daily_reports.create', 'daily_reports.manage'])
                                    <a href="{{ route('daily-reports.index') }}"
                                        class="sidebar-link {{ request()->routeIs('daily-reports.*') ? 'active' : '' }}">
                                        <i class="bi bi-calendar2-check"></i>
                                        <span>Daily Reports</span>
                                    </a>
                                @endcanany

                                @canany(['documents.view', 'documents.manage'])
                                    <a href="{{ route('documents.index') }}"
                                        class="sidebar-link {{ request()->routeIs('documents.*') ? 'active' : '' }}">
                                        <i class="bi bi-folder2-open"></i>
                                        <span>Document Register</span>
                                    </a>
                                @endcanany

                            </div>
                        </div>
                    </div>
                @endcanany


                {{-- =====================================
                     MANAGEMENT GROUP
                ====================================== --}}

                @canany(['reports.view', 'reports.export', 'users.view', 'users.manage', 'users.create', 'users.update',
                    'roles.view', 'roles.create', 'roles.update', 'roles.delete', 'permissions.assign_direct',
                    'settings.view', 'settings.manage', 'departments.view', 'departments.manage', 'notifications.manage'])
                    @php
                        $managementActive =
                            request()->routeIs('reports.*') ||
                            request()->routeIs('admin.users.*') ||
                            request()->routeIs('admin.departments.*') ||
                            request()->routeIs('admin.roles.*') ||
                            request()->routeIs('admin.settings.*') ||
                            request()->routeIs('admin.notifications.*');
                    @endphp

                    <div class="sidebar-group {{ $managementActive ? 'has-active' : '' }}">

                        <button class="sidebar-group-toggle {{ $managementActive ? 'group-active' : '' }}" type="button"
                            data-bs-toggle="collapse" data-bs-target="#managementMenu"
                            aria-expanded="{{ $managementActive ? 'true' : 'false' }}" aria-controls="managementMenu">

                            <span class="group-label">
                                <i class="bi bi-sliders group-icon"></i>
                                <span>Management</span>
                            </span>

                            <i class="bi bi-chevron-down group-chevron"></i>
                        </button>

                        <div class="collapse {{ $managementActive ? 'show' : '' }}" id="managementMenu">

                            <div class="sidebar-submenu">

                                @canany(['reports.view', 'reports.export'])
                                    <a href="{{ route('reports.index') }}"
                                        class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                                        <i class="bi bi-bar-chart-line"></i>
                                        <span>Reports & Analytics</span>
                                    </a>
                                @endcanany

                                @canany(['users.view', 'users.manage', 'users.create', 'users.update'])
                                    <a href="{{ route('admin.users.index') }}"
                                        class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                                        <i class="bi bi-people"></i>
                                        <span>Employees & Users</span>
                                    </a>
                                @endcanany

                                @canany(['departments.view', 'departments.manage'])
                                    <a href="{{ route('admin.departments.index') }}"
                                        class="sidebar-link {{ request()->routeIs('admin.departments.*') ? 'active' : '' }}">
                                        <i class="bi bi-diagram-3"></i>
                                        <span>Departments</span>
                                    </a>
                                @endcanany

                                @canany(['roles.view', 'roles.create', 'roles.update', 'roles.delete',
                                    'permissions.assign_direct'])
                                    <a href="{{ route('admin.roles.index') }}"
                                        class="sidebar-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                                        <i class="bi bi-shield-lock"></i>
                                        <span>Roles & Permissions</span>
                                    </a>
                                @endcanany

                                @canany(['settings.view', 'settings.manage'])
                                    <a href="{{ route('admin.settings.index') }}"
                                        class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                                        <i class="bi bi-gear"></i>
                                        <span>System Settings</span>
                                    </a>
                                @endcanany

                                {{-- Original notifications access preserved --}}
                                <a href="{{ route('notifications.index') }}"
                                    class="sidebar-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                                    <i class="bi bi-bell"></i>
                                    <span>Notifications</span>
                                </a>

                                @can('notifications.manage')
                                    <a href="{{ route('admin.notifications.settings') }}"
                                        class="sidebar-link {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
                                        <i class="bi bi-envelope-gear"></i>
                                        <span>Notification Settings</span>
                                    </a>
                                @endcan

                            </div>
                        </div>
                    </div>
                @endcanany


                {{-- =====================================
                     SECURITY & AUDIT GROUP
                ====================================== --}}

                @can('audit_logs.view')
                    @php
                        $securityActive = request()->routeIs('audit-logs.*');
                    @endphp

                    <div class="sidebar-group {{ $securityActive ? 'has-active' : '' }}">

                        <button class="sidebar-group-toggle {{ $securityActive ? 'group-active' : '' }}" type="button"
                            data-bs-toggle="collapse" data-bs-target="#securityMenu"
                            aria-expanded="{{ $securityActive ? 'true' : 'false' }}" aria-controls="securityMenu">

                            <span class="group-label">
                                <i class="bi bi-shield-check group-icon"></i>
                                <span>Security & Audit</span>
                            </span>

                            <i class="bi bi-chevron-down group-chevron"></i>
                        </button>

                        <div class="collapse {{ $securityActive ? 'show' : '' }}" id="securityMenu">

                            <div class="sidebar-submenu">

                                <a href="{{ route('audit-logs.index') }}"
                                    class="sidebar-link {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">
                                    <i class="bi bi-journal-text"></i>
                                    <span>Audit Logs</span>
                                </a>

                            </div>
                        </div>
                    </div>
                @endcan

            </nav>

            {{-- Fixed Sidebar Footer --}}
            <div class="sidebar-footer">
                <div class="sidebar-footer-icon">
                    <i class="bi bi-shield-check"></i>
                </div>

                <div>
                    <strong>Secure workspace</strong>
                    <small>BNI PLC internal system</small>
                </div>
            </div>

        </aside>


        {{-- Mobile Sidebar Overlay --}}
        <div class="sidebar-overlay" id="sidebarOverlay"></div>


        {{-- =========================================
             MAIN CONTENT
        ========================================== --}}

        <div class="app-main-wrap">

            {{-- Topbar --}}
            <header class="topbar">

                <div class="d-flex align-items-center gap-3">

                    <button class="btn btn-icon d-lg-none" type="button" id="sidebarToggle"
                        aria-label="Toggle navigation" aria-controls="appSidebar" aria-expanded="false">

                        <i class="bi bi-list"></i>
                    </button>

                    <div class="topbar-context">
                        <span class="context-kicker">BNI PLC / PROJECTTRACK</span>
                        <div class="context-title">{{ $header ?? 'Workspace' }}</div>
                    </div>

                </div>

                <div class="topbar-actions">

                    {{-- Notifications --}}
                    <a class="btn btn-sm btn-outline-secondary position-relative"
                        href="{{ route('notifications.index') }}" aria-label="Notifications">

                        <i class="bi bi-bell"></i>

                        @if (Auth::user()->unreadNotifications()->count())
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ Auth::user()->unreadNotifications()->count() }}
                            </span>
                        @endif

                    </a>

                    <span class="environment-pill">
                        <span></span>
                        Internal workspace
                    </span>

                    {{-- User Dropdown --}}
                    <div class="dropdown">

                        <button class="user-menu-button dropdown-toggle" data-bs-toggle="dropdown"
                            aria-expanded="false">

                            <span class="user-avatar">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>

                            <span class="user-menu-copy">
                                <strong>{{ Auth::user()->name }}</strong>
                                <small>{{ Auth::user()->email }}</small>
                            </span>

                        </button>

                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 user-dropdown">

                            <li>
                                <a class="dropdown-item" href="{{ route('profile.show') }}">
                                    <i class="bi bi-person me-2"></i>
                                    My profile
                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf

                                    <button class="dropdown-item text-danger" type="submit">
                                        <i class="bi bi-box-arrow-right me-2"></i>
                                        Sign out
                                    </button>
                                </form>
                            </li>

                        </ul>

                    </div>

                </div>

            </header>


            {{-- Page Content --}}
            <main class="app-content">

                @if (isset($header))
                    <div class="page-heading">
                        {{ $header }}
                    </div>
                @endif

                @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">

                        {{ session('status') }}

                        <button type="button" class="btn-close" data-bs-dismiss="alert">
                        </button>

                    </div>
                @endif

                {{ $slot }}

            </main>


            {{-- Footer --}}
            <footer class="app-footer">

                <span>
                    © {{ date('Y') }}
                    {{ app(\App\Services\SystemSettings::class)->get('organization_name', 'Bangladesh National Insurance PLC') }}
                </span>

                <span>
                    {{ app(\App\Services\SystemSettings::class)->get('organization_tagline', 'Project Progress Monitoring & Management System') }}
                </span>

            </footer>

        </div>

    </div>


    {{-- Bootstrap --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Sidebar Functionality --}}
    <script>
        (() => {

            const sidebar = document.getElementById('appSidebar');
            const toggle = document.getElementById('sidebarToggle');
            const overlay = document.getElementById('sidebarOverlay');
            const navigation = document.getElementById('sidebarNavigation');

            if (!sidebar || !toggle) return;

            const isMobile = () => window.innerWidth < 992;

            const openSidebar = () => {
                sidebar.classList.add('sidebar-open');
                overlay?.classList.add('show');
                document.body.classList.add('sidebar-visible');
                toggle.setAttribute('aria-expanded', 'true');
            };

            const closeSidebar = () => {
                sidebar.classList.remove('sidebar-open');
                overlay?.classList.remove('show');
                document.body.classList.remove('sidebar-visible');
                toggle.setAttribute('aria-expanded', 'false');
            };

            toggle.addEventListener('click', () => {
                if (sidebar.classList.contains('sidebar-open')) {
                    closeSidebar();
                } else {
                    openSidebar();
                }
            });

            overlay?.addEventListener('click', closeSidebar);

            // Close mobile sidebar after selecting a navigation link.
            navigation?.querySelectorAll('a.sidebar-link').forEach(link => {
                link.addEventListener('click', () => {
                    if (isMobile()) {
                        closeSidebar();
                    }
                });
            });

            // Close sidebar when pressing Escape.
            document.addEventListener('keydown', event => {
                if (event.key === 'Escape' && sidebar.classList.contains('sidebar-open')) {
                    closeSidebar();
                }
            });

            // Reset mobile overlay when returning to desktop.
            window.addEventListener('resize', () => {
                if (!isMobile()) {
                    closeSidebar();
                }
            });

        })();
    </script>

    @livewireScripts

</body>

</html>
