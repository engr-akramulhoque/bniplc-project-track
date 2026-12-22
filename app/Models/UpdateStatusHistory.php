<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class UpdateStatusHistory extends Model
{
    protected $fillable=['user_id','from_status','to_status','from_percentage','to_percentage','remarks'];
    protected function casts(): array { return ['from_percentage'=>'decimal:2','to_percentage'=>'decimal:2']; }
    public function updateRecord(): BelongsTo { return $this->belongsTo(Update::class,'update_id'); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
