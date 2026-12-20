<?php
namespace App\Notifications;
use App\Models\DirectorFeedback;
class DirectorFeedbackNotification extends ProjectTrackNotification
{
    protected string $eventKey='feedback';
    protected string $mailTitle='Director feedback / project response';
    public function __construct(public DirectorFeedback $feedback, public ?DirectorFeedback $reply=null) {}
    public function toArray(object $notifiable): array
    {
        return ['type'=>'director_feedback','feedback_id'=>$this->feedback->id,'reply_id'=>$this->reply?->id,'subject'=>$this->feedback->subject ?: 'Update feedback','message'=>str($this->reply?->message ?? $this->feedback->message)->limit(180)->toString(),'project_id'=>$this->feedback->project_id,'update_id'=>$this->feedback->update_id,'url'=>route('director-feedback.show',$this->feedback)];
    }
}
