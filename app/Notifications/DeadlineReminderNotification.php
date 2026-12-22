<?php
namespace App\Notifications;
use App\Models\Milestone;
class DeadlineReminderNotification extends ProjectTrackNotification
{
    protected string $eventKey='deadlines';
    protected string $mailTitle='Project milestone deadline reminder';
    public function __construct(public Milestone $milestone, public string $event) {}
    public function toArray(object $notifiable): array
    {
        $overdue=$this->event==='overdue';
        return ['type'=>'deadline_reminder','event'=>$this->event,'milestone_id'=>$this->milestone->id,'project_id'=>$this->milestone->project_id,'message'=>$overdue?'Milestone is overdue: '.$this->milestone->name:'Milestone deadline is approaching: '.$this->milestone->name,'deadline'=>$this->milestone->current_approved_deadline?->toDateString(),'url'=>route('projects.milestones.show',[$this->milestone->project_id,$this->milestone->id])];
    }
}
