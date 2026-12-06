<?php

namespace App\Mail;

use App\Models\NotificationLog;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProjectUpdatePublished extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public NotificationLog $notification) {}

    public function envelope(): Envelope
    {
        $project = $this->notification->update->project;
        return new Envelope(subject: 'Project Update Published: '.$project->name);
    }

    public function content(): Content
    {
        $update = $this->notification->update;
        $project = $update->project;

        return new Content(
            view: 'emails.project-update-published',
            with: [
                'project' => $project,
                'update' => $update,
                'reportUrl' => $this->notification->report_url,
            ],
        );
    }
}
