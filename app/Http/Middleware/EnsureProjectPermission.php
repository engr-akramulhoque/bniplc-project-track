<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProjectPermission
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        abort_unless($user, 401);

        $route = (string) $request->route()?->getName();
        $permission = $this->permissionFor($route, $request->method());

        abort_unless($permission !== null && $user->can($permission), 403, 'You are not authorized to access this project management function.');

        return $next($request);
    }

    private function permissionFor(string $route, string $method): ?string
    {
        if (str_starts_with($route, 'admin.users.')) {
            return 'manage users';
        }

        if ($route === 'dashboard') {
            return 'view dashboard';
        }

        if ($route === 'admin.projects.rotate-report-link') {
            return 'manage director links';
        }

        if (str_starts_with($route, 'admin.projects.categories.activities.')) {
            return in_array($route, [
                'admin.projects.categories.activities.index',
            ], true) ? 'view projects' : 'manage activities';
        }

        if (str_starts_with($route, 'admin.projects.categories.')) {
            return in_array($route, ['admin.projects.categories.index'], true)
                ? 'view projects' : 'manage categories';
        }

        if (str_starts_with($route, 'admin.projects.updates.')) {
            if (in_array($route, ['admin.projects.updates.publish', 'admin.projects.updates.reject'], true)) {
                return 'publish updates';
            }
            if (in_array($route, ['admin.projects.updates.index', 'admin.projects.progress-history'], true)) {
                return 'view progress history';
            }
            return 'manage updates';
        }

        if (str_starts_with($route, 'admin.projects.milestones.updates.')) {
            return in_array($route, ['admin.projects.milestones.updates.index'], true)
                ? 'view projects' : 'manage milestones';
        }

        if (str_starts_with($route, 'admin.projects.milestones.')) {
            return in_array($route, ['admin.projects.milestones.index', 'admin.projects.milestones.show'], true)
                ? 'view projects' : 'manage milestones';
        }

        if (str_starts_with($route, 'admin.projects.')) {
            return match ($route) {
                'admin.projects.index', 'admin.projects.show' => 'view projects',
                'admin.projects.create', 'admin.projects.store' => 'create projects',
                'admin.projects.edit', 'admin.projects.update' => 'edit projects',
                'admin.projects.destroy' => 'archive projects',
                'admin.projects.progress-history' => 'view progress history',
                default => 'view projects',
            };
        }

        return null;
    }
}
