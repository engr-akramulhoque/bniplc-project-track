<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectMilestone extends Model
{
    public const STATUSES = ['planned' => 'Planned', 'in_progress' => 'In Progress', 'completed' => 'Completed', 'delayed' => 'Delayed', 'on_hold' => 'On Hold'];
    protected $fillable = ['project_id', 'title', 'description', 'target_date', 'completed_at', 'status', 'sort_order'];
    protected function casts(): array
    {
        return ['target_date' => 'date', 'completed_at' => 'date', 'sort_order' => 'integer'];
    }
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }
}
