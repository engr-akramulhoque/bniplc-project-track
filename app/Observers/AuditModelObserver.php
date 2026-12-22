<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Services\AuditLogger;
use Illuminate\Database\Eloquent\Model;

class AuditModelObserver
{
    public function created(Model $model): void
    {
        $this->logger()->recordModelEvent($model, 'created');
    }

    public function updated(Model $model): void
    {
        $this->logger()->recordModelEvent($model, 'updated');
    }

    public function deleted(Model $model): void
    {
        $this->logger()->recordModelEvent($model, 'deleted');
    }

    public function restored(Model $model): void
    {
        $this->logger()->recordModelEvent($model, 'restored');
    }

    private function logger(): AuditLogger
    {
        return app(AuditLogger::class);
    }
}
