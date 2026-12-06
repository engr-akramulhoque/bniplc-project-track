<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationAttempt extends Model
{
    protected $fillable = ['notification_log_id', 'attempt_number', 'status', 'error', 'started_at', 'finished_at'];

    protected function casts(): array
    {
        return ['started_at' => 'datetime', 'finished_at' => 'datetime'];
    }

    public function notification(): BelongsTo
    {
        return $this->belongsTo(NotificationLog::class, 'notification_log_id');
    }
}
