<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectUpdate extends Model
{
    public const STATUSES = ['draft' => 'Draft', 'pending' => 'Pending Review', 'published' => 'Published', 'rejected' => 'Rejected'];
    public const TYPES = ['progress' => 'Progress Update', 'informational' => 'Informational', 'announcement' => 'General Announcement'];

    protected $fillable = ['project_id', 'project_progress_id', 'project_activity_id', 'created_by', 'reviewed_by', 'title', 'body', 'update_type', 'proposed_completion', 'status', 'submitted_at', 'published_at', 'rejected_at', 'review_note', 'progress_applied_at'];

    protected function casts(): array
    {
        return ['proposed_completion' => 'decimal:2', 'submitted_at' => 'datetime', 'published_at' => 'datetime', 'rejected_at' => 'datetime', 'progress_applied_at' => 'datetime'];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
    public function category(): BelongsTo
    {
        return $this->belongsTo(ProjectProgress::class, 'project_progress_id');
    }
    public function activity(): BelongsTo
    {
        return $this->belongsTo(ProjectActivity::class, 'project_activity_id');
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
        return $this->hasMany(ProjectUpdateAttachment::class);
    }
    public function notification(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(NotificationLog::class, 'project_update_id')->where('event', 'update_published');
    }
    public function history(): HasMany
    {
        return $this->hasMany(ActivityProgressHistory::class, 'project_update_id');
    }
}
