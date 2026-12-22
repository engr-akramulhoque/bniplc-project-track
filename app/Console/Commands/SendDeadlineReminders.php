<?php

namespace App\Console\Commands;

use App\Models\Milestone;
use App\Notifications\DeadlineReminderNotification;
use Illuminate\Console\Command;

class SendDeadlineReminders extends Command
{
    protected $signature = 'bni:send-deadline-reminders';
    protected $description = 'Notify milestone owners of approaching and overdue deadlines.';

    public function handle(): int
    {
        $milestones = Milestone::query()->with(['project', 'responsible'])
            ->whereNotNull('current_approved_deadline')
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->whereDate('current_approved_deadline', '<=', today()->addDays(7))
            ->get();

        $sent = 0;
        foreach ($milestones as $milestone) {
            $event = $milestone->current_approved_deadline->isBefore(today()) ? 'overdue' : 'upcoming';
            $recipients = collect([$milestone->responsible, $milestone->project?->manager])
                ->filter()->unique('id');
            foreach ($recipients as $recipient) {
                $alreadySent = $recipient->notifications()
                    ->where('type', DeadlineReminderNotification::class)
                    ->whereDate('created_at', today())
                    ->whereJsonContains('data->milestone_id', $milestone->id)
                    ->exists();
                if (! $alreadySent) {
                    app(\App\Services\NotificationRouter::class)->send([$recipient],new DeadlineReminderNotification($milestone,$event),'deadlines',$milestone->project);
                    $sent++;
                }
            }
        }

        $this->info("Sent {$sent} deadline reminder(s).");
        return self::SUCCESS;
    }
}
