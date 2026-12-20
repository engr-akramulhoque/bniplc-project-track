<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use App\Services\SystemSettings;
use Illuminate\Console\Command;

class PruneAuditLogs extends Command
{
    protected $signature = 'bni:prune-audit-logs';
    protected $description = 'Apply the configured audit log retention policy.';

    public function handle(SystemSettings $settings): int
    {
        $days = (int) data_get($settings->get('audit'), 'retention_days', 0);
        if ($days <= 0) {
            $this->info('Audit retention is indefinite; no records were removed.');
            return self::SUCCESS;
        }
        $deleted = AuditLog::query()->where('created_at', '<', now()->subDays($days))->delete();
        $this->info("Deleted {$deleted} audit records older than {$days} days.");
        return self::SUCCESS;
    }
}
