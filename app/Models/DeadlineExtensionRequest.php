<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeadlineExtensionRequest extends Model
{
    protected $fillable = ['milestone_id', 'requested_by', 'reviewed_by', 'previous_deadline', 'proposed_deadline', 'reason', 'status', 'reviewer_note', 'reviewed_at'];

    protected function casts(): array
    {
        return ['previous_deadline' => 'date', 'proposed_deadline' => 'date', 'reviewed_at' => 'datetime'];
    }

    public function milestone(): BelongsTo { return $this->belongsTo(Milestone::class); }
    public function requester(): BelongsTo { return $this->belongsTo(User::class, 'requested_by'); }
    public function reviewer(): BelongsTo { return $this->belongsTo(User::class, 'reviewed_by'); }
}
