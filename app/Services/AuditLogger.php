<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class AuditLogger
{
    /** Fields that must never be copied into the audit database. */
    private const SENSITIVE_FIELDS = [
        'password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes',
        'api_token', 'token', 'secret', 'smtp_password', 'mail_password',
    ];

    public function record(
        string $event,
        ?Model $subject = null,
        array $oldValues = [],
        array $newValues = [],
        ?string $description = null,
        ?string $subjectLabel = null,
        ?int $actorId = null,
    ): AuditLog {
        if (! (bool) config('projecttrack.audit.enabled', true) && $event !== 'system_settings_updated') {
            return new AuditLog();
        }
        $request = app()->runningInConsole() ? null : request();
        $label = $subjectLabel ?? $this->labelFor($subject);

        return AuditLog::query()->create([
            'user_id' => $actorId ?? auth()->id(),
            'event' => Str::limit($event, 80, ''),
            'auditable_type' => $subject ? $subject::class : null,
            'auditable_id' => $subject?->getKey(),
            'subject' => Str::limit($label, 255, ''),
            'description' => $description,
            'old_values' => $this->clean($oldValues),
            'new_values' => $this->clean($newValues),
            'ip_address' => $request?->ip(),
            'user_agent' => $request ? Str::limit((string) $request->userAgent(), 2000) : null,
            'created_at' => now(),
        ]);
    }

    public function recordModelEvent(Model $model, string $event): void
    {
        $excluded = ['created_at', 'updated_at', 'deleted_at'];
        $old = [];
        $new = [];

        if ($event === 'created') {
            $new = Arr::except($model->getAttributes(), $excluded);
            if (in_array($model::class, [\App\Models\Document::class, \App\Models\ProjectDocument::class, \App\Models\MilestoneDocument::class, \App\Models\DailyReportDocument::class], true)) {
                $event = 'document_uploaded';
            } elseif ($model instanceof \App\Models\ProjectActivity || $model instanceof \App\Models\MilestoneActivity || $model instanceof \App\Models\DailyReportHistory) {
                $event = (string) ($model->getAttribute('action') ?: 'activity_recorded');
            } elseif ($model instanceof \App\Models\UpdateStatusHistory) {
                $event = 'update_status_changed';
            }
        } elseif ($event === 'deleted') {
            $old = Arr::except($model->getOriginal(), $excluded);
        } elseif ($event === 'restored') {
            $old = ['deleted_at' => 'deleted'];
            $new = ['deleted_at' => null];
        } else {
            $changes = Arr::except($model->getChanges(), $excluded);
            if ($changes === []) {
                return;
            }
            foreach ($changes as $key => $value) {
                $old[$key] = $model->getOriginal($key);
                $new[$key] = $value;
            }
            $event = $this->classifyUpdate($model, $changes);
        }

        $this->record(
            $event,
            $model,
            $old,
            $new,
            $this->description($model, $event),
        );
    }

    private function classifyUpdate(Model $model, array $changes): string
    {
        if (array_key_exists('cancelled_at', $changes) && $changes['cancelled_at'] !== null) {
            return 'cancelled';
        }
        if (array_key_exists('cancelled_at', $changes) && $changes['cancelled_at'] === null) {
            return 'reopened';
        }
        if (array_key_exists('status', $changes)) {
            if ($model instanceof \App\Models\DeadlineExtensionRequest) {
                return match ($changes['status']) {
                    'approved' => 'extension_approved',
                    'rejected' => 'extension_rejected',
                    default => 'extension_status_changed',
                };
            }
            return $changes['status'] === 'cancelled' ? 'cancelled' : 'status_changed';
        }
        if ($model instanceof \App\Models\NotificationSetting) {
            return 'configuration_changed';
        }
        return 'updated';
    }

    private function description(Model $model, string $event): string
    {
        if ($model instanceof \App\Models\ProjectActivity || $model instanceof \App\Models\MilestoneActivity) {
            return (string) ($model->getAttribute('description') ?: Str::headline($event));
        }
        if ($model instanceof \App\Models\DailyReportHistory) {
            return (string) ($model->getAttribute('remarks') ?: 'Daily report '.Str::headline($event).'.');
        }
        if ($model instanceof \App\Models\UpdateStatusHistory) {
            return 'Update status changed from '.($model->getAttribute('from_status') ?: '—').' to '.($model->getAttribute('to_status') ?: '—').'.';
        }

        $type = class_basename($model);
        $identifier = $model->getAttribute('reference_number')
            ?? $model->getAttribute('code')
            ?? $model->getAttribute('name')
            ?? $model->getAttribute('title')
            ?? ('#'.$model->getKey());

        return match ($event) {
            'created' => "{$type} {$identifier} created.",
            'document_uploaded' => "{$type} {$identifier} uploaded.",
            'deleted' => "{$type} {$identifier} deleted.",
            'restored' => "{$type} {$identifier} restored.",
            'cancelled' => "{$type} {$identifier} cancelled.",
            'reopened' => "{$type} {$identifier} reopened.",
            'status_changed' => "{$type} {$identifier} status changed.",
            'extension_approved' => "Deadline extension {$identifier} approved.",
            'extension_rejected' => "Deadline extension {$identifier} rejected.",
            'configuration_changed' => "{$type} {$identifier} configuration changed.",
            default => "{$type} {$identifier} updated.",
        };
    }

    private function labelFor(?Model $model): ?string
    {
        if (! $model) {
            return null;
        }

        $identifier = $model->getAttribute('reference_number')
            ?? $model->getAttribute('code')
            ?? $model->getAttribute('name')
            ?? $model->getAttribute('title');

        return class_basename($model).($identifier ? ': '.$identifier : ' #'.$model->getKey());
    }

    private function clean(array $values): ?array
    {
        $values = Arr::except($values, self::SENSITIVE_FIELDS);
        foreach ($values as $key => $value) {
            if (in_array(strtolower((string) $key), self::SENSITIVE_FIELDS, true)) {
                unset($values[$key]);
                continue;
            }
            if (is_string($value)) {
                $values[$key] = Str::limit($value, 5000);
            } elseif (is_array($value)) {
                $values[$key] = $this->clean($value);
            } elseif (is_object($value)) {
                $values[$key] = method_exists($value, '__toString') ? (string) $value : '[object]';
            }
        }
        return $values === [] ? null : $values;
    }
}
