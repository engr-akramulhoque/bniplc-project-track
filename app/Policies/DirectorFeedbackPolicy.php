<?php
namespace App\Policies;
use App\Models\DirectorFeedback; use App\Models\User; use Illuminate\Support\Facades\Gate;
class DirectorFeedbackPolicy {
 public function viewAny(User $u):bool{return $u->can('director_feedback.view');}
 public function view(User $u,DirectorFeedback $f):bool{return $u->can('director_feedback.view') && $f->project && Gate::forUser($u)->allows('view',$f->project) && ($u->hasAnyRole(['director','super-admin','system-admin']) || $u->can('director_feedback.manage') || $f->updateRecord?->responsible_user_id===$u->id || $f->updateRecord?->created_by===$u->id || $f->updateRecord?->project?->project_manager_id===$u->id || $f->updateRecord?->project?->teamMembers()->where('users.id',$u->id)->exists() || ($u->hasRole('department-head') && $u->department_id && $f->project?->department_id===$u->department_id));}
 public function create(User $u, mixed $update=null):bool{return $update && $u->can('director_feedback.create') && Gate::forUser($u)->allows('view',$update->project) && ($u->hasAnyRole(['director','super-admin','system-admin']) || $u->can('director_feedback.manage'));}
 public function reply(User $u,DirectorFeedback $f):bool{return $u->can('director_feedback.respond') && $this->view($u,$f) && $f->status!=='resolved';}
 public function resolve(User $u,DirectorFeedback $f):bool{return ($u->can('director_feedback.resolve') || $u->can('director_feedback.manage') || $u->hasAnyRole(['director','super-admin','system-admin'])) && $this->view($u,$f) && $f->parent_id===null && $f->status!=='resolved';}
}
