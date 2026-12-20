<?php

namespace App\Policies;

use App\Models\User;

class DepartmentPolicy
{
    public function viewAny(User $user): bool { return $user->can('departments.view') || $user->can('departments.manage'); }
    public function create(User $user): bool { return $user->can('departments.manage'); }
    public function update(User $user): bool { return $user->can('departments.manage'); }
    public function delete(User $user): bool { return $user->can('departments.manage'); }
}
