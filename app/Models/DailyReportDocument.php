<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyReportDocument extends Model
{
    protected $fillable = ['original_name', 'file_path', 'mime_type', 'file_size', 'uploaded_by'];
    public function report(): BelongsTo { return $this->belongsTo(DailyReport::class, 'daily_report_id'); }
    public function uploader(): BelongsTo { return $this->belongsTo(User::class, 'uploaded_by'); }
}
