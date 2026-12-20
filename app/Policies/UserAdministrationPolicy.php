<?php

namespace App\Policies;

use App\Models\User;

class UserAdministrationPolicy
{
    public function viewAny(User $user): bool { return $user->can('users.view') || $user->can('users.manage'); }
    public function view(User $user, User $target): bool { return $user->can('users.view') || $user->can('users.manage'); }
    public function create(User $user): bool { return $user->can('users.create') || $user->can('users.manage'); }
    public function update(User $user, User $target): bool { return $user->can('users.update') || $user->can('users.manage'); }
    public function delete(User $user, User $target): bool { return $user->can('users.delete') || $user->can('users.manage'); }
    public function assignRoles(User $user): bool { return $user->can('users.assign_roles') || $user->can('users.manage'); }
    public function resetPassword(User $user): bool { return $user->can('users.reset_password') || $user->can('users.manage'); }
}
