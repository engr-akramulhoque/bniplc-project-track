<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NotificationLog extends Model
{
    protected $fillable = ['project_update_id', 'event', 'recipient', 'report_url', 'status', 'attempts', 'last_error', 'dispatched_at', 'queued_at', 'last_attempt_at', 'failed_at'];
    protected function casts(): array
    {
        return ['report_url' => 'encrypted', 'dispatched_at' => 'datetime', 'queued_at' => 'datetime', 'last_attempt_at' => 'datetime', 'failed_at' => 'datetime'];
    }

    public function projectUpdate(): BelongsTo
    {
        return $this->belongsTo(ProjectUpdate::class, 'project_update_id');
    }
    public function attemptsHistory(): HasMany
    {
        return $this->hasMany(NotificationAttempt::class)->orderBy('attempt_number');
    }
}
