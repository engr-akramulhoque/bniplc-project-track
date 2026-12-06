<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use SoftDeletes;

    public const STATUSES = [
        'active' => 'Active',
        'on_hold' => 'On Hold',
        'completed' => 'Completed',
        'archived' => 'Archived',
    ];

    protected $fillable = [
        'project_code',
        'name',
        'slug',
        'location',
        'description',
        'director_name',
        'director_email',
        'start_date',
        'expected_completion_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'expected_completion_date' => 'date',
        ];
    }

    public function categories(): HasMany
    {
        return $this->hasMany(ProjectProgress::class, 'project_id')
            ->orderBy('sort_order')->orderBy('id');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(ProjectActivity::class)->orderBy('sort_order')->orderBy('id');
    }

    public function getProgressAttribute(): float
    {
        $categories = $this->relationLoaded('categories') ? $this->categories : $this->categories()->where('is_active', true)->get();
        $active = $categories->where('is_active', true);

        if ($active->isEmpty()) {
            return 0.0;
        }

        $weighted = $active->sum(fn ($category) => (float) $category->weight * (float) $category->progress);
        return round($weighted / 100, 2);
    }

    public function updates(): HasMany
    {
        return $this->hasMany(ProjectUpdate::class)->latest();
    }

    public function progressHistories(): HasMany
    {
        return $this->hasMany(ActivityProgressHistory::class)->latest('applied_at');
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(ProjectMilestone::class)->orderBy('sort_order')->orderBy('target_date');
    }

    public function accessLink(): HasOne
    {
        return $this->hasOne(ProjectAccessLink::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }
}
