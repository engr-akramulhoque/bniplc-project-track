<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityProgressHistory extends Model
{
    protected $fillable = ['project_id', 'project_activity_id', 'project_update_id', 'changed_by', 'previous_completion', 'new_completion', 'applied_at'];
    protected function casts(): array
    {
        return ['previous_completion' => 'decimal:2', 'new_completion' => 'decimal:2', 'applied_at' => 'datetime'];
    }
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
    public function activity(): BelongsTo
    {
        return $this->belongsTo(ProjectActivity::class, 'project_activity_id');
    }
    public function projectUpdate(): BelongsTo
    {
        return $this->belongsTo(ProjectUpdate::class, 'project_update_id');
    }
}
