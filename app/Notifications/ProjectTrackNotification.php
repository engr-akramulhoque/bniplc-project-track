<?php
namespace App\Notifications;

use App\Models\NotificationPreference;
use App\Models\NotificationSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

abstract class ProjectTrackNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public array $backoff = [60, 300, 900];
    public int $maxExceptions = 3;
    protected string $eventKey = 'general';
    protected string $mailTitle = 'BNI ProjectTrack notification';

    public function via(object $notifiable): array
    {
        $channels=[];
        $preference=NotificationPreference::query()->where('user_id',$notifiable->getKey())->first();
        if ($preference?->in_app_enabled ?? true) $channels[]='database';
        if (NotificationSetting::enabled($this->eventKey) && ($preference?->email_enabled ?? true) && filled($notifiable->email)) $channels[]='mail';
        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $data=$this->toArray($notifiable);
        $templates = app(\App\Services\SystemSettings::class)->get('email_templates', ['subject' => $this->mailTitle, 'footer' => 'This is an automated message from BNI PLC ProjectTrack.']);
        $mail=(new MailMessage)->subject($templates['subject'] ?: $this->mailTitle)->greeting('Dear '.$notifiable->name.',')
            ->line($data['message'] ?? 'A new ProjectTrack event requires your attention.')
            ->action('Open ProjectTrack', $data['url'] ?? url('/dashboard'))
            ->line($templates['footer'] ?? 'This is an automated message from BNI PLC ProjectTrack.');
        $settings=NotificationSetting::query()->first();
        $cc=$settings?->cc_emails ?? [];
        foreach ($cc as $address) $mail->cc($address);
        return $mail;
    }
}
