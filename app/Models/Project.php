<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Auth;

class Project extends Model
{
    use SoftDeletes;

    public const STATUSES = ['planning', 'active', 'on_hold', 'completed', 'cancelled'];

    protected $fillable = [
        'code',
        'reference_number',
        'name',
        'slug',
        'is_confidential',
        'category',
        'description',
        'start_date',
        'target_completion_date',
        'project_manager_id',
        'department_id',
        'status',
        'cover_image_path',
        'created_by',
        'progress_percentage',
    ];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'target_completion_date' => 'date', 'progress_percentage' => 'decimal:2', 'is_confidential' => 'boolean'];
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->hasAnyRole(['super-admin', 'system-admin', 'director']) || $user->can('projects.manage')) return $query;
        return $query->where(function ($scope) use ($user) {
            $scope->where('project_manager_id', $user->id)
                ->orWhere('created_by', $user->id)
                ->orWhereHas('teamMembers', fn($team) => $team->where('users.id', $user->id))
                ->orWhereHas('milestones', fn($milestones) => $milestones->where('responsible_user_id', $user->id)
                    ->orWhereHas('updates', fn($updates) => $updates->where('responsible_user_id', $user->id)->orWhere('created_by', $user->id)));
            if ($user->hasRole('department-head') && $user->department_id) $scope->orWhere('department_id', $user->department_id);
        });
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'project_manager_id');
    }
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function teamMembers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'project_team_members')->withPivot('team_role')->withTimestamps();
    }
    public function milestones(): HasMany
    {
        return $this->hasMany(Milestone::class);
    }
    public function updates(): HasMany
    {
        return $this->hasMany(Update::class);
    }
    public function dailyReports(): HasMany
    {
        return $this->hasMany(DailyReport::class);
    }
    public function documents(): HasMany
    {
        return $this->hasMany(ProjectDocument::class);
    }
    public function centralDocuments(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }
    public function activities(): HasMany
    {
        return $this->hasMany(ProjectActivity::class)->latest();
    }

    public function logActivity(string $action, ?string $description = null, array $properties = []): void
    {
        $this->activities()->create([
            'user_id' => Auth::id(),
            'action' => $action,
            'description' => $description,
            'properties' => $properties ?: null,
        ]);
    }
}
