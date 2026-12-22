<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class DirectorFeedback extends Model {
 protected $table='director_feedback'; protected $fillable=['update_id','project_id','milestone_id','parent_id','user_id','type','status','subject','message','resolved_at','resolved_by']; protected function casts(): array{return ['resolved_at'=>'datetime'];}
 public function updateRecord(): BelongsTo{return $this->belongsTo(Update::class,'update_id');} public function project(): BelongsTo{return $this->belongsTo(Project::class);} public function milestone(): BelongsTo{return $this->belongsTo(Milestone::class);} public function user(): BelongsTo{return $this->belongsTo(User::class);} public function resolver(): BelongsTo{return $this->belongsTo(User::class,'resolved_by');} public function parent(): BelongsTo{return $this->belongsTo(self::class,'parent_id');} public function replies(): HasMany{return $this->hasMany(self::class,'parent_id')->with('user');} public function scopeThreads($q){return $q->whereNull('parent_id');}
}
