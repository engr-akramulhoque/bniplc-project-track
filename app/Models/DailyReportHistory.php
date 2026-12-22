<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyReportHistory extends Model
{
    protected $fillable = ['user_id', 'action', 'changes', 'remarks'];
    protected function casts(): array { return ['changes' => 'array']; }
    public function report(): BelongsTo { return $this->belongsTo(DailyReport::class, 'daily_report_id'); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
