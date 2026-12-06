<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectActivity extends Model
{
    public const STATUSES = [
        'not_started' => 'Not Started',
        'in_progress' => 'In Progress',
        'completed' => 'Completed',
        'on_hold' => 'On Hold',
    ];

    protected $fillable = [
        'project_id',
        'project_progress_id',
        'name',
        'description',
        'weight',
        'completion_percentage',
        'status',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'weight' => 'decimal:2',
            'completion_percentage' => 'decimal:2',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProjectProgress::class, 'project_progress_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? 'Not Started';
    }

    public static function statusForCompletion(float $completion, string $requestedStatus): string
    {
        if ($requestedStatus === 'on_hold') {
            return 'on_hold';
        }

        return match (true) {
            $completion <= 0 => 'not_started',
            $completion >= 100 => 'completed',
            default => 'in_progress',
        };
    }
}
