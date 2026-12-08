<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectMilestone extends Model
{
    public const TYPES = ['activity' => 'Activity-linked', 'standalone' => 'Standalone'];
    public const STATUSES = ['planned' => 'Planned', 'in_progress' => 'In Progress', 'completed' => 'Completed', 'delayed' => 'Delayed', 'on_hold' => 'On Hold'];

    protected $fillable = [
        'project_id', 'milestone_type', 'project_activity_id', 'title', 'description',
        'target_date', 'completed_at', 'weight', 'is_active', 'status', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'target_date' => 'date', 'completed_at' => 'date', 'sort_order' => 'integer',
            'weight' => 'decimal:2', 'is_active' => 'boolean',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(ProjectActivity::class, 'project_activity_id');
    }

    public function updates(): HasMany
    {
        return $this->hasMany(ProjectMilestoneUpdate::class, 'project_milestone_id')->latest();
    }

    public function getProgressAttribute(): float
    {
        if ($this->milestone_type === 'activity') {
            return (float) ($this->activity?->completion_percentage ?? 0);
        }

        $latestApproved = $this->relationLoaded('updates')
            ? $this->updates->first(fn ($update) => $update->status === 'approved')
            : $this->updates()->where('status', 'approved')->latest('reviewed_at')->first();

        return (float) ($latestApproved?->proposed_completion ?? 0);
    }

    public function getStatusAttribute(): string
    {
        if (($this->attributes['milestone_type'] ?? 'standalone') === 'activity') {
            if ($this->progress >= 100) {
                return 'completed';
            }
            if ($this->activity?->status === 'on_hold') {
                return 'on_hold';
            }
            if ($this->progress > 0) {
                return 'in_progress';
            }
            return ($this->target_date && $this->target_date->isBefore(today())) ? 'delayed' : 'planned';
        }

        $progress = $this->progress;
        if ($progress >= 100) {
            return 'completed';
        }
        if (($this->attributes['status'] ?? 'planned') === 'on_hold') {
            return 'on_hold';
        }
        if ($progress > 0) {
            return 'in_progress';
        }
        if ($this->target_date && $this->target_date->isBefore(today())) {
            return 'delayed';
        }
        return 'planned';
    }

    public function getCompletedAtAttribute($value): ?\Illuminate\Support\Carbon
    {
        if ($this->status !== 'completed') {
            return null;
        }
        if ($value) {
            return \Illuminate\Support\Carbon::parse($value);
        }

        $timestamp = $this->milestone_type === 'activity'
            ? $this->activity?->progressHistories()->latest('applied_at')->value('applied_at')
            : $this->updates()->where('status', 'approved')->latest('reviewed_at')->value('reviewed_at');

        return $timestamp ? \Illuminate\Support\Carbon::parse($timestamp) : null;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }
}
