<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MilestoneNotificationLog extends Model
{
    protected $fillable = ['project_milestone_update_id', 'event', 'recipient', 'status', 'attempts', 'last_error', 'queued_at', 'sent_at', 'failed_at'];

    protected function casts(): array
    {
        return ['queued_at' => 'datetime', 'sent_at' => 'datetime', 'failed_at' => 'datetime'];
    }

    public function milestoneUpdate(): BelongsTo
    {
        return $this->belongsTo(ProjectMilestoneUpdate::class, 'project_milestone_update_id');
    }
}
