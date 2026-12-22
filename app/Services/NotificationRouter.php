<?php
namespace App\Services;

use App\Models\NotificationSetting;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;

class NotificationRouter
{
    /** Notify event-specific recipients, project team and configured directors. */
    public function send(iterable $primaryRecipients, object $notification, string $eventKey, ?Project $project=null): void
    {
        if (!NotificationSetting::enabled($eventKey)) return;
        $recipients=collect($primaryRecipients)->filter(fn($u)=>$u instanceof User && $u->is_active)->keyBy('id');
        if ($project) {
            $project->loadMissing(['manager','teamMembers']);
            collect([$project->manager])->merge($project->teamMembers)->filter()->each(fn($u)=>$recipients->put($u->id,$u));
        }
        $settings=NotificationSetting::query()->first();
        $directorEmails=$settings?->director_emails ?? [];
        if ($directorEmails) User::query()->where('is_active',true)->whereIn('email',$directorEmails)->get()->each(fn($u)=>$recipients->put($u->id,$u));
        Notification::send($recipients->values(),$notification);
    }
}
