<?php
namespace App\Notifications;
use App\Models\DeadlineExtensionRequest;
class DeadlineExtensionNotification extends ProjectTrackNotification
{
    protected string $eventKey='extensions';
    protected string $mailTitle='Deadline extension update';
    public function __construct(public DeadlineExtensionRequest $request, public string $event='submitted') {}
    public function toArray(object $notifiable): array
    {
        $milestone=$this->request->milestone;
        return ['type'=>'deadline_extension','event'=>$this->event,'extension_request_id'=>$this->request->id,'milestone_id'=>$milestone?->id,'project_id'=>$milestone?->project_id,'milestone'=>$milestone?->name,'message'=>match($this->event){'approved'=>'Deadline extension approved for '.$milestone?->name,'rejected'=>'Deadline extension rejected for '.$milestone?->name,default=>'A deadline extension request was submitted for '.$milestone?->name},'url'=>route('deadline-extensions.show',$this->request)];
    }
}
