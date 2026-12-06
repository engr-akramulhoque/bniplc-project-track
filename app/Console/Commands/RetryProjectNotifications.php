<?php

namespace App\Console\Commands;

use App\Jobs\SendProjectUpdateNotification;
use App\Models\NotificationLog;
use Illuminate\Console\Command;

class RetryProjectNotifications extends Command
{
    protected $signature = 'project-notifications:retry {--id= : Retry one notification log ID}';
    protected $description = 'Queue pending or failed Director project update email notifications again';

    public function handle(): int
    {
        $query = NotificationLog::query()->whereIn('status', ['pending', 'failed']);
        if ($id = $this->option('id')) $query->whereKey($id);

        $count = 0;
        $query->orderBy('id')->chunkById(100, function ($logs) use (&$count) {
            foreach ($logs as $log) {
                $log->forceFill(['status' => 'queued', 'queued_at' => now(), 'failed_at' => null])->save();
                SendProjectUpdateNotification::dispatch($log->id);
                $count++;
            }
        });

        $this->info("Queued {$count} Director notification(s) for delivery.");
        return self::SUCCESS;
    }
}
