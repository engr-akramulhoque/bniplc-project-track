<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DailyReport extends Model
{
    use SoftDeletes;

    protected $fillable = ['reference_number', 'project_id', 'milestone_id', 'update_id', 'report_date', 'description', 'photograph_path', 'is_public', 'created_by'];

    protected function casts(): array
    {
        return ['report_date' => 'date', 'is_public' => 'boolean'];
    }

    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
    public function milestone(): BelongsTo { return $this->belongsTo(Milestone::class); }
    public function updateRecord(): BelongsTo { return $this->belongsTo(Update::class, 'update_id'); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function documents(): HasMany { return $this->hasMany(DailyReportDocument::class); }
    public function centralDocuments(): \Illuminate\Database\Eloquent\Relations\MorphMany { return $this->morphMany(Document::class, 'documentable'); }
    public function histories(): HasMany { return $this->hasMany(DailyReportHistory::class)->latest(); }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->hasAnyRole(['super-admin', 'system-admin', 'director']) || $user->can('projects.manage')) return $query;

        return $query->whereHas('project', function (Builder $projects) use ($user) {
            $projects->where(function (Builder $scope) use ($user) {
                $scope->where('project_manager_id', $user->id)
                    ->orWhere('created_by', $user->id)
                    ->orWhereHas('teamMembers', fn (Builder $team) => $team->where('users.id', $user->id))
                    ->orWhereHas('milestones', fn (Builder $milestones) => $milestones->where('responsible_user_id', $user->id)->orWhereHas('updates', fn (Builder $updates) => $updates->where('responsible_user_id', $user->id)->orWhere('created_by', $user->id)));
                if ($user->hasRole('department-head') && $user->department_id) $scope->orWhere('department_id', $user->department_id);
            });
        });
    }
}
