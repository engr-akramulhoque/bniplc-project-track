<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectMilestoneUpdateAttachment extends Model
{
    protected $fillable = ['project_milestone_update_id', 'uploaded_by', 'original_name', 'disk', 'path', 'mime_type', 'size_bytes'];

    public function milestoneUpdate(): BelongsTo
    {
        return $this->belongsTo(ProjectMilestoneUpdate::class, 'project_milestone_update_id');
    }
}
