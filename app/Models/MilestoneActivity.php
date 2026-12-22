<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MilestoneActivity extends Model
{
    protected $fillable = ['milestone_id', 'user_id', 'action', 'description', 'properties'];

    protected function casts(): array { return ['properties' => 'array']; }
    public function milestone(): BelongsTo { return $this->belongsTo(Milestone::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
