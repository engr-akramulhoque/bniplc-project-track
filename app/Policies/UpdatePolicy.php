<?php
namespace App\Policies;
use App\Models\Update;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
class UpdatePolicy
{
    public function viewAny(User $user): bool { return $user->can('updates.view'); }
    public function view(User $user, Update $update): bool
    {
        return $user->can('updates.view') && $update->project && Gate::forUser($user)->allows('view',$update->project);
    }
    public function create(User $user, mixed $milestone = null): bool
    {
        return $user->can('updates.create') && $milestone && $milestone->project && Gate::forUser($user)->allows('view',$milestone->project);
    }
    public function update(User $user, Update $update): bool
    {
        return $user->can('updates.update') && $this->view($user,$update)
            && ($update->isEditable() || $user->can('updates.review'))
            && ($user->can('updates.review') || $update->created_by===$user->id || $update->responsible_user_id===$user->id);
    }
    public function delete(User $user, Update $update): bool { return $user->can('updates.delete') && $this->view($user,$update) && ($user->can('updates.review') || $update->created_by===$user->id); }
    public function submit(User $user, Update $update): bool { return $user->can('updates.submit') && $this->view($user,$update) && $update->isEditable() && ($update->created_by===$user->id || $update->responsible_user_id===$user->id || $user->can('updates.review')); }
    public function review(User $user, Update $update): bool { return $user->can('updates.review') && $this->view($user,$update); }
    public function complete(User $user, Update $update): bool { return $user->can('updates.complete') && $this->view($user,$update) && $update->status==='achieved'; }
    public function cancel(User $user, Update $update): bool { return ($user->can('updates.review') || $user->can('updates.delete')) && $this->view($user,$update) && $update->status!=='cancelled'; }
    public function reopen(User $user, Update $update): bool { return $user->can('updates.review') && $this->view($user,$update) && in_array($update->status,['completed','cancelled'],true); }
}
