<?php

namespace App\Jobs;

use App\Mail\MilestoneUpdateNotification as MilestoneUpdateMail;
use App\Models\MilestoneNotificationLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendMilestoneUpdateNotification implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 60;
    public int $uniqueFor = 86400;

    public function __construct(public int $notificationLogId)
    {
        $this->onQueue('mail');
    }

    public function uniqueId(): string
    {
        return 'milestone-notification:'.$this->notificationLogId;
    }

    public function backoff(): array
    {
        return [60, 300, 900];
    }

    public function handle(): void
    {
        $log = MilestoneNotificationLog::with('milestoneUpdate.milestone.project')->find($this->notificationLogId);
        if (! $log || $log->status === 'sent') {
            return;
        }

        $log->update(['status' => 'sending', 'attempts' => $log->attempts + 1, 'last_error' => null, 'failed_at' => null]);
        try {
            if (! filter_var($log->recipient, FILTER_VALIDATE_EMAIL)) {
                throw new \RuntimeException('The project Director email address is missing or invalid.');
            }
            Mail::to($log->recipient)->send(new MilestoneUpdateMail($log));
            $log->update(['status' => 'sent', 'sent_at' => now(), 'last_error' => null]);
        } catch (Throwable $exception) {
            $log->update(['status' => 'failed', 'failed_at' => now(), 'last_error' => mb_substr($exception->getMessage(), 0, 60000)]);
            throw $exception;
        }
    }

    public function failed(?Throwable $exception): void
    {
        MilestoneNotificationLog::whereKey($this->notificationLogId)->where('status', '!=', 'sent')->update([
            'status' => 'failed', 'failed_at' => now(),
            'last_error' => mb_substr($exception?->getMessage() ?? 'Email delivery failed after all queue attempts.', 0, 60000),
            'updated_at' => now(),
        ]);
    }
}
