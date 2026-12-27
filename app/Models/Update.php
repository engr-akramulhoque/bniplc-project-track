<?php

namespace App\Models;

use App\Services\ProgressCalculationService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Auth;

class Update extends Model
{
    use SoftDeletes;
    protected $fillable = ['project_id', 'milestone_id', 'reference_number', 'title', 'details', 'report_date', 'responsible_user_id', 'status', 'progress_percentage', 'submitted_at', 'cancelled_at', 'cancellation_reason', 'created_by'];
    protected function casts(): array
    {
        return ['report_date' => 'date', 'progress_percentage' => 'decimal:2', 'submitted_at' => 'datetime', 'cancelled_at' => 'datetime'];
    }
    protected static function booted(): void
    {
        static::saved(function (self $update): void {
            if ($update->milestone) app(ProgressCalculationService::class)->recalculateForMilestone($update->milestone);
        });
        static::deleted(function (self $update): void {
            if ($update->milestone) app(ProgressCalculationService::class)->recalculateForMilestone($update->milestone);
        });
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
    public function milestone(): BelongsTo
    {
        return $this->belongsTo(Milestone::class);
    }
    public function responsible(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_user_id');
    }
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function dailyReports(): HasMany
    {
        return $this->hasMany(DailyReport::class);
    }
    public function feedbackThreads(): HasMany
    {
        return $this->hasMany(DirectorFeedback::class, 'update_id')->whereNull('parent_id')->latest();
    }
    public function centralDocuments(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }
    public function histories(): HasMany
    {
        return $this->hasMany(UpdateStatusHistory::class)->latest();
    }
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('cancelled_at')->where('status', '!=', 'cancelled');
    }
    public function isEditable(): bool
    {
        return $this->status === 'draft' && $this->cancelled_at === null;
    }
    public function recordStatus(string $to, ?string $remarks = null): void
    {
        $from = $this->status;
        $fromPct = (float)$this->progress_percentage;
        $toPct = (float)config("projecttrack.update_statuses.{$to}.progress", 0);
        $this->forceFill(['status' => $to, 'progress_percentage' => number_format($toPct, 2, '.', ''), 'submitted_at' => $to === 'submitted' ? ($this->submitted_at ?? now()) : $this->submitted_at])->save();
        $this->histories()->create(['user_id' => Auth::id(), 'from_status' => $from, 'to_status' => $to, 'from_percentage' => number_format($fromPct, 2, '.', ''), 'to_percentage' => number_format($toPct, 2, '.', ''), 'remarks' => $remarks]);
        $this->milestone?->logActivity('update_status_changed', "Update {$this->reference_number} changed from {$from} to {$to}.", ['update_id' => $this->id, 'from' => $from, 'to' => $to, 'from_percentage' => $fromPct, 'to_percentage' => $toPct]);
    }
    public function cancel(string $reason): void
    {
        $from = $this->status;
        $fromPct = (float)$this->progress_percentage;
        $this->forceFill(['status' => 'cancelled', 'progress_percentage' => '0.00', 'cancelled_at' => now(), 'cancellation_reason' => $reason])->save();
        $this->histories()->create(['user_id' => Auth::id(), 'from_status' => $from, 'to_status' => 'cancelled', 'from_percentage' => number_format($fromPct, 2, '.', ''), 'to_percentage' => '0.00', 'remarks' => $reason]);
        $this->milestone?->logActivity('update_cancelled', "Update {$this->reference_number} cancelled.", ['update_id' => $this->id, 'reason' => $reason]);
    }
}
