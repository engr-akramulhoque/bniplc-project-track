<?php
namespace App\Notifications;
use App\Models\Update;
class UpdateWorkflowNotification extends ProjectTrackNotification
{
    protected string $eventKey='updates';
    protected string $mailTitle='Project update workflow notification';
    public function __construct(public Update $update, public string $event) {}
    public function toArray(object $notifiable): array
    {
        $message=match($this->event){'submitted'=>'An update was submitted for review: ','reviewed'=>'An update review decision was recorded: ','completed'=>'An update was completed: ',default=>'A project update was created: '};
        return ['type'=>'update_workflow','event'=>$this->event,'update_id'=>$this->update->id,'project_id'=>$this->update->project_id,'milestone_id'=>$this->update->milestone_id,'message'=>$message.$this->update->title,'url'=>route('projects.milestones.updates.show',[$this->update->project_id,$this->update->milestone_id,$this->update->id])];
    }
}
