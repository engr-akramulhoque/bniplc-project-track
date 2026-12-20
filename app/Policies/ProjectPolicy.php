<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    /**
     * View project listing.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([
            'super-admin',
            'system-admin',
            'director',
        ]) || $user->can('projects.view')
            || $user->can('projects.manage');
    }

    /**
     * View an individual project.
     */
    public function view(User $user, Project $project): bool
    {
        if ($user->hasAnyRole([
            'super-admin',
            'system-admin',
            'director',
        ])) {
            return true;
        }

        if (!$user->can('projects.view') && !$user->can('projects.manage')) {
            return false;
        }

        return $user->can('projects.manage')
            || $user->managedProjects()->whereKey($project->id)->exists()
            || (int) $project->created_by === (int) $user->id
            || $user->projects()->whereKey($project->id)->exists()
            || $project->milestones()
            ->where('responsible_user_id', $user->id)
            ->exists()
            || $project->milestones()
            ->whereHas('updates', function ($query) use ($user) {
                $query->where('responsible_user_id', $user->id)
                    ->orWhere('created_by', $user->id);
            })->exists()
            || (
                $user->department_id
                && (int) $project->department_id === (int) $user->department_id
                && $user->hasRole('department-head')
            );
    }

    /**
     * Create projects.
     */
    public function create(User $user): bool
    {
        return $user->can('projects.create')
            || $user->can('projects.manage')
            || $user->hasAnyRole(['super-admin', 'system-admin']);
    }

    /**
     * Update projects.
     */
    public function update(User $user, Project $project): bool
    {
        if ($user->hasAnyRole(['super-admin', 'system-admin'])) {
            return true;
        }

        return (
            $user->can('projects.update')
            || $user->can('projects.manage')
        ) && (
            $user->can('projects.manage')
            || (int) $project->project_manager_id === (int) $user->id
        );
    }

    /**
     * Delete/archive projects.
     */
    public function delete(User $user, Project $project): bool
    {
        return $user->hasAnyRole(['super-admin', 'system-admin'])
            || $user->can('projects.manage');
    }

    /**
     * Assign project manager, department and team.
     */
    public function assign(User $user, Project $project): bool
    {
        return $user->can('projects.assign')
            || $user->can('projects.manage')
            || $user->hasAnyRole(['super-admin', 'system-admin']);
    }
}
