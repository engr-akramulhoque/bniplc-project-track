<?php

namespace App\Policies;

use App\Models\Milestone;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class MilestonePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('milestones.view') && $user->can('projects.view');
    }

    public function view(User $user, Milestone $milestone): bool
    {
        return $user->can('milestones.view')
            && $milestone->project !== null
            && Gate::forUser($user)->allows('view', $milestone->project);
    }

    public function create(User $user, Project $project): bool
    {
        return ($user->can('milestones.create') || $user->can('milestones.manage'))
            && Gate::forUser($user)->allows('view', $project);
    }

    public function update(User $user, Milestone $milestone): bool
    {
        return ($user->can('milestones.update') || $user->can('milestones.manage'))
            && $milestone->project !== null
            && Gate::forUser($user)->allows('view', $milestone->project)
            && ($user->can('milestones.manage') || $milestone->project->project_manager_id === $user->id || $user->hasAnyRole(['super-admin', 'system-admin', 'director']));
    }

    public function delete(User $user, Milestone $milestone): bool
    {
        return ($user->can('milestones.delete') || $user->can('milestones.manage'))
            && $milestone->project !== null
            && Gate::forUser($user)->allows('view', $milestone->project)
            && ($user->can('milestones.manage') || $user->hasAnyRole(['super-admin', 'system-admin']));
    }

    public function assign(User $user, Project $project): bool
    {
        return ($user->can('milestones.assign') || $user->can('milestones.manage'))
            && Gate::forUser($user)->allows('view', $project);
    }
}
