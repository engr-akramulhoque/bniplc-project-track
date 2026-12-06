<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectProgress extends Model
{
    protected $table = 'project_progress';

    protected $fillable = ['project_id', 'name', 'description', 'weight', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['weight' => 'decimal:2', 'sort_order' => 'integer', 'is_active' => 'boolean'];
    }

    public function activities(): HasMany
    {
        return $this->hasMany(ProjectActivity::class, 'project_progress_id')->orderBy('sort_order')->orderBy('id');
    }

    public function getProgressAttribute(): float
    {
        $activities = $this->relationLoaded('activities') ? $this->activities : $this->activities()->where('is_active', true)->get();
        $active = $activities->where('is_active', true);

        if ($active->isEmpty()) {
            return 0.0;
        }

        $weighted = $active->sum(fn ($activity) => (float) $activity->weight * (float) $activity->completion_percentage);
        return round($weighted / 100, 2);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
