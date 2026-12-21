<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(config('app.name', 'BNI PLC ProjectTrack')); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="<?php echo e(asset('css/jetstream-utilities.css')); ?>" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/projecttrack.css')); ?>" rel="stylesheet">
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

</head>
<body class="app-body">
<div class="app-shell">
    <aside class="app-sidebar" id="appSidebar">
        <a href="<?php echo e(route('dashboard')); ?>" class="brand-lockup">
            <span class="brand-mark"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(app(\App\Services\SystemSettings::class)->get('logo_path')): ?><img src="<?php echo e(Storage::disk('public')->url(app(\App\Services\SystemSettings::class)->get('logo_path'))); ?>" alt="BNI" style="width:34px;height:34px;object-fit:contain"><?php else: ?> BNI <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></span>
            <span class="brand-copy"><strong>ProjectTrack</strong><small><?php echo e(app(\App\Services\SystemSettings::class)->get('organization_name', 'Bangladesh National Insurance PLC')); ?></small></span>
        </a>
        <div class="sidebar-caption">WORKSPACE</div>
        <nav class="sidebar-nav">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('dashboard.view')): ?>
                <a href="<?php echo e(route('dashboard')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                    <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span>
                </a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('projects.view')): ?>
                <a href="<?php echo e(route('projects.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('projects.*') ? 'active' : ''); ?>"><i class="bi bi-building"></i><span>Projects</span></a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('milestones.view')): ?>
                <a href="<?php echo e(route('milestones.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('milestones.*') || request()->routeIs('projects.milestones.*') ? 'active' : ''); ?>"><i class="bi bi-flag"></i><span>Milestones</span></a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('updates.view')): ?>
                <a href="<?php echo e(route('updates.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('updates.*') || request()->routeIs('projects.milestones.updates.*') ? 'active' : ''); ?>"><i class="bi bi-list-check"></i><span>Updates</span></a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['daily_reports.view', 'daily_reports.create', 'daily_reports.manage'])): ?>
                <a href="<?php echo e(route('daily-reports.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('daily-reports.*') ? 'active' : ''); ?>"><i class="bi bi-calendar2-check"></i><span>Daily Reports</span></a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['documents.view', 'documents.manage'])): ?>
                <a href="<?php echo e(route('documents.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('documents.*') ? 'active' : ''); ?>"><i class="bi bi-folder2-open"></i><span>Document Register</span></a>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['reports.view', 'reports.export', 'users.view', 'users.manage', 'roles.view', 'roles.delete', 'settings.view', 'settings.manage', 'audit_logs.view', 'departments.view', 'departments.manage'])): ?>
                <div class="sidebar-caption mt-4">MANAGEMENT</div>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['reports.view', 'reports.export'])): ?>
                <a href="<?php echo e(route('reports.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('reports.*') ? 'active' : ''); ?>"><i class="bi bi-bar-chart-line"></i><span>Reports & Analytics</span></a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['users.view', 'users.manage', 'users.create', 'users.update'])): ?>
                <a href="<?php echo e(route('admin.users.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>"><i class="bi bi-people"></i><span>Employees & Users</span></a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['departments.view', 'departments.manage'])): ?>
                <a href="<?php echo e(route('admin.departments.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.departments.*') ? 'active' : ''); ?>"><i class="bi bi-diagram-3"></i><span>Departments</span></a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['roles.view', 'roles.create', 'roles.update', 'roles.delete', 'permissions.assign_direct'])): ?>
                <a href="<?php echo e(route('admin.roles.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.roles.*') ? 'active' : ''); ?>"><i class="bi bi-shield-lock"></i><span>Roles & Permissions</span></a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['settings.view', 'settings.manage'])): ?>
                <a href="<?php echo e(route('admin.settings.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.settings.*') ? 'active' : ''); ?>"><i class="bi bi-gear"></i><span>System Settings</span></a>
            <?php endif; ?>
            <a href="<?php echo e(route('notifications.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('notifications.*') ? 'active' : ''); ?>"><i class="bi bi-bell"></i><span>Notifications</span></a>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('notifications.manage')): ?><a href="<?php echo e(route('admin.notifications.settings')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.notifications.*') ? 'active' : ''); ?>"><i class="bi bi-envelope-gear"></i><span>Notification Settings</span></a><?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('audit_logs.view')): ?>
                <a href="<?php echo e(route('audit-logs.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('audit-logs.*') ? 'active' : ''); ?>"><i class="bi bi-journal-text"></i><span>Audit Logs</span></a>
            <?php endif; ?>
        </nav>
        <div class="sidebar-footer">
            <div class="sidebar-footer-icon"><i class="bi bi-shield-check"></i></div>
            <div><strong>Secure workspace</strong><small>BNI PLC internal system</small></div>
        </div>
    </aside>

    <div class="app-main-wrap">
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-icon d-lg-none" type="button" id="sidebarToggle" aria-label="Toggle navigation"><i class="bi bi-list"></i></button>
                <div class="topbar-context"><span class="context-kicker">BNI PLC / PROJECTTRACK</span><div class="context-title"><?php echo e($header ?? 'Workspace'); ?></div></div>
            </div>
            <div class="topbar-actions">
                <a class="btn btn-sm btn-outline-secondary position-relative" href="<?php echo e(route('notifications.index')); ?>" aria-label="Notifications"><i class="bi bi-bell"></i><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->unreadNotifications()->count()): ?><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?php echo e(Auth::user()->unreadNotifications()->count()); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></a>
                <span class="environment-pill"><span></span> Internal workspace</span>
                <div class="dropdown">
                    <button class="user-menu-button dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="user-avatar"><?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?></span>
                        <span class="user-menu-copy"><strong><?php echo e(Auth::user()->name); ?></strong><small><?php echo e(Auth::user()->email); ?></small></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 user-dropdown">
                        <li><a class="dropdown-item" href="<?php echo e(route('profile.show')); ?>"><i class="bi bi-person me-2"></i>My profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Sign out</button></form></li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="app-content">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($header)): ?><div class="page-heading"><?php echo e($header); ?></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('status')): ?><div class="alert alert-success alert-dismissible fade show" role="alert"><?php echo e(session('status')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php echo e($slot); ?>

        </main>
        <footer class="app-footer"><span>© <?php echo e(date('Y')); ?> <?php echo e(app(\App\Services\SystemSettings::class)->get('organization_name', 'Bangladesh National Insurance PLC')); ?></span><span><?php echo e(app(\App\Services\SystemSettings::class)->get('organization_tagline', 'Project Progress Monitoring & Management System')); ?></span></footer>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (() => {
        const sidebar = document.getElementById('appSidebar');
        const toggle = document.getElementById('sidebarToggle');
        toggle?.addEventListener('click', () => sidebar?.classList.toggle('sidebar-open'));
        document.addEventListener('click', (event) => {
            if (window.innerWidth < 992 && sidebar?.classList.contains('sidebar-open') && !sidebar.contains(event.target) && !toggle?.contains(event.target)) sidebar.classList.remove('sidebar-open');
        });
    })();
</script>
<?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

</body>
</html>
<?php /**PATH D:\Herd\bni-project-track\resources\views\layouts\app.blade.php ENDPATH**/ ?>