<?php

namespace App\Jobs;

use App\Mail\ProjectUpdatePublished;
use App\Models\NotificationLog;
use App\Models\NotificationAttempt;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendProjectUpdateNotification implements ShouldQueue, ShouldBeUnique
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
        return 'project-update-notification:'.$this->notificationLogId;
    }

    public function backoff(): array
    {
        return [60, 300, 900];
    }

    public function handle(): void
    {
        $log = NotificationLog::with('update.project')->find($this->notificationLogId);
        if (! $log || $log->status === 'sent') {
            return;
        }

        $attempt = NotificationAttempt::create([
            'notification_log_id' => $log->id,
            'attempt_number' => $log->attempts + 1,
            'status' => 'processing',
            'started_at' => now(),
        ]);

        $log->forceFill([
            'status' => 'sending',
            'attempts' => $log->attempts + 1,
            'last_attempt_at' => now(),
            'last_error' => null,
            'failed_at' => null,
        ])->save();

        try {
            if (! $log->recipient || ! filter_var($log->recipient, FILTER_VALIDATE_EMAIL)) {
                throw new \RuntimeException('The Director email address is missing or invalid.');
            }
            if (! $log->report_url) {
                throw new \RuntimeException('Director report URL is unavailable. Rotate the secure report link and retry this notification.');
            }
            Mail::to($log->recipient)->send(new ProjectUpdatePublished($log));
            $attempt->forceFill(['status' => 'sent', 'finished_at' => now()])->save();
            $log->forceFill(['status' => 'sent', 'dispatched_at' => now(), 'last_error' => null])->save();
        } catch (Throwable $exception) {
            $attempt->forceFill(['status' => 'failed', 'error' => mb_substr($exception->getMessage(), 0, 60000), 'finished_at' => now()])->save();
            $log->forceFill(['status' => 'pending', 'last_error' => mb_substr($exception->getMessage(), 0, 60000)])->save();
            throw $exception;
        }
    }

    public function failed(?Throwable $exception): void
    {
        NotificationLog::whereKey($this->notificationLogId)
            ->where('status', '!=', 'sent')
            ->update([
                'status' => 'failed',
                'failed_at' => now(),
                'last_error' => mb_substr($exception?->getMessage() ?? 'Email delivery failed after all queue attempts.', 0, 60000),
                'updated_at' => now(),
            ]);
    }
}
