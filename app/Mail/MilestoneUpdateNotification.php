<?php

namespace App\Mail;

use App\Models\MilestoneNotificationLog;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MilestoneUpdateNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public MilestoneNotificationLog $notification) {}

    public function envelope(): Envelope
    {
        $update = $this->notification->milestoneUpdate;
        $milestone = $update->milestone;
        return new Envelope(subject: 'Milestone Update: '.$milestone->title);
    }

    public function content(): Content
    {
        $update = $this->notification->milestoneUpdate;
        return new Content(view: 'emails.milestone-update-notification', with: [
            'project' => $update->milestone->project,
            'milestone' => $update->milestone,
            'update' => $update,
            'event' => $this->notification->event,
        ]);
    }
}
