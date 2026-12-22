<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Milestone extends Model
{
    use SoftDeletes;

    public const STATUSES = ['not_started', 'in_progress', 'completed', 'on_hold', 'cancelled'];

    protected $fillable = [
        'project_id', 'code', 'name', 'description', 'start_date',
        'original_deadline', 'current_approved_deadline', 'actual_completion_date', 'responsible_user_id',
        'status', 'created_by', 'progress_percentage',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'original_deadline' => 'date',
            'current_approved_deadline' => 'date',
            'actual_completion_date' => 'date',
            'progress_percentage' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (self $milestone): void {
            app(\App\Services\ProgressCalculationService::class)->recalculateMilestone($milestone);
            if ($milestone->project) app(\App\Services\ProgressCalculationService::class)->recalculateProject($milestone->project);
        });
        static::deleted(function (self $milestone): void {
            if ($milestone->project) app(\App\Services\ProgressCalculationService::class)->recalculateProject($milestone->project);
        });
    }

    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
    public function responsible(): BelongsTo { return $this->belongsTo(User::class, 'responsible_user_id'); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function dailyReports(): HasMany { return $this->hasMany(DailyReport::class); }
    public function documents(): HasMany { return $this->hasMany(MilestoneDocument::class); }
    public function centralDocuments(): MorphMany { return $this->morphMany(Document::class, 'documentable'); }
    public function activities(): HasMany { return $this->hasMany(MilestoneActivity::class)->latest(); }
    public function deadlineExtensionRequests(): HasMany { return $this->hasMany(DeadlineExtensionRequest::class)->latest(); }

    public function wasCompletedLate(): bool
    {
        return $this->actual_completion_date !== null
            && $this->original_deadline !== null
            && $this->actual_completion_date->gt($this->original_deadline);
    }

    public function wasCompletedAfterApprovedDeadline(): bool
    {
        return $this->actual_completion_date !== null
            && $this->current_approved_deadline !== null
            && $this->actual_completion_date->gt($this->current_approved_deadline);
    }

    /** Progress updates belonging to this milestone. */
    public function updates(): HasMany { return $this->hasMany(\App\Models\Update::class); }

    public function scopeOverdue(Builder $query): Builder
    {
        return $query->whereNotNull('current_approved_deadline')
            ->whereDate('current_approved_deadline', '<', today())
            ->whereNotIn('status', ['completed', 'cancelled']);
    }

    public function isOverdue(): bool
    {
        return $this->current_approved_deadline !== null
            && $this->current_approved_deadline->isBefore(today())
            && ! in_array($this->status, ['completed', 'cancelled'], true);
    }

    public function logActivity(string $action, ?string $description = null, array $properties = []): void
    {
        $this->activities()->create([
            'user_id' => auth()->id(),
            'action' => $action,
            'description' => $description,
            'properties' => $properties ?: null,
        ]);

        if ($this->project) {
            $this->project->logActivity('milestone_'.$action, $description ?: 'Milestone activity recorded.', [
                'milestone_id' => $this->id,
                'milestone_code' => $this->code,
            ] + $properties);
        }
    }
}
