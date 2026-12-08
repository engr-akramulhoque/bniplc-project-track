<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectMilestoneUpdate extends Model
{
    public const STATUSES = ['draft' => 'Draft', 'pending' => 'Pending Review', 'approved' => 'Approved', 'rejected' => 'Rejected'];

    protected $fillable = [
        'project_milestone_id', 'created_by', 'reviewed_by', 'title', 'body',
        'proposed_completion', 'status', 'submitted_at', 'reviewed_at',
        'review_note', 'progress_applied_at',
    ];

    protected function casts(): array
    {
        return [
            'proposed_completion' => 'decimal:2',
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'progress_applied_at' => 'datetime',
        ];
    }

    public function milestone(): BelongsTo
    {
        return $this->belongsTo(ProjectMilestone::class, 'project_milestone_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ProjectMilestoneUpdateAttachment::class);
    }

    public function notificationLogs(): HasMany
    {
        return $this->hasMany(MilestoneNotificationLog::class, 'project_milestone_update_id');
    }
}
