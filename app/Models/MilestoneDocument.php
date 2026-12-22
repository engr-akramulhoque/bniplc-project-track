<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MilestoneDocument extends Model
{
    protected $fillable = ['milestone_id', 'uploaded_by', 'original_name', 'file_path', 'mime_type', 'file_size'];

    public function milestone(): BelongsTo { return $this->belongsTo(Milestone::class); }
    public function uploader(): BelongsTo { return $this->belongsTo(User::class, 'uploaded_by'); }
}
