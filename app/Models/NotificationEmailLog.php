<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class NotificationEmailLog extends Model
{
    protected $table='notification_email_logs';
    protected $fillable=['event_key','notification_type','notification_id','user_id','recipient_email','cc_emails','subject','status','attempts','error_message','queued_at','sent_at'];
    public function user() { return $this->belongsTo(User::class); }
    protected function casts(): array { return ['cc_emails'=>'array','queued_at'=>'datetime','sent_at'=>'datetime']; }
}
