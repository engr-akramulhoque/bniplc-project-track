<?php

namespace App\Services;

use App\Models\SystemSetting;
use App\Models\NotificationSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;
use Throwable;

class SystemSettings
{
    public const DEFAULTS = [
        'organization_name' => 'Bangladesh National Insurance PLC',
        'organization_tagline' => 'Project Progress Monitoring & Management System',
        'timezone' => 'Asia/Dhaka',
        'date_format' => 'd M Y',
        'project_categories' => ['IT & Digital Transformation', 'Business Process', 'Infrastructure', 'Compliance', 'Other'],
        'project_status_labels' => ['planning' => 'Planning', 'active' => 'Active', 'on_hold' => 'On Hold', 'completed' => 'Completed', 'cancelled' => 'Cancelled'],
        'milestone_status_labels' => ['not_started' => 'Not Started', 'in_progress' => 'In Progress', 'completed' => 'Completed', 'on_hold' => 'On Hold', 'cancelled' => 'Cancelled'],
        'update_statuses' => ['draft' => ['label' => 'Draft', 'progress' => 0], 'submitted' => ['label' => 'Submitted', 'progress' => 25], 'processing' => ['label' => 'Processing', 'progress' => 50], 'achieved' => ['label' => 'Achieved', 'progress' => 75], 'completed' => ['label' => 'Completed', 'progress' => 100]],
        'workflow' => ['allow_reopen' => true, 'require_cancellation_reason' => true, 'require_director_completion' => false],
        'notification_events' => ['updates' => true, 'feedback' => true, 'deadlines' => true, 'extensions' => true],
        'email_templates' => ['subject' => 'BNI ProjectTrack notification', 'footer' => 'This is an automated message from BNI PLC ProjectTrack.'],
        'smtp' => ['host' => '', 'port' => 587, 'encryption' => 'tls', 'username' => '', 'from_address' => '', 'from_name' => 'BNI PLC ProjectTrack'],
        'document' => ['max_upload_kb' => 20480, 'allowed_mimes' => 'pdf,doc,docx,xls,xlsx,ppt,pptx,csv,jpg,jpeg,png,txt'],
        'password_policy' => ['min' => 12, 'letters' => true, 'mixed' => true, 'numbers' => true, 'symbols' => true],
        'session_timeout' => 120,
        'audit' => ['enabled' => true, 'retention_days' => 0],
    ];

    public function get(string $key, mixed $default = null): mixed
    {
        $fallback = $default ?? data_get(self::DEFAULTS, $key);
        if (! $this->available()) return $fallback;

        return Cache::remember('bni.system-setting.'.$key, 60, function () use ($key, $fallback) {
            $row = SystemSetting::query()->where('key', $key)->first();
            if (! $row && $key === 'smtp') {
                $scheme = config('mail.mailers.smtp.scheme');
                return [
                    'host' => config('mail.mailers.smtp.host', ''),
                    'port' => (int) config('mail.mailers.smtp.port', 587),
                    'encryption' => $scheme === 'smtps' ? 'ssl' : 'tls',
                    'username' => config('mail.mailers.smtp.username', ''),
                    'from_address' => config('mail.from.address', ''),
                    'from_name' => config('mail.from.name', config('app.name')),
                ];
            }
            if (! $row && $key === 'notification_events') {
                $legacy = NotificationSetting::query()->first();
                if ($legacy?->event_settings) return array_replace((array) $fallback, $legacy->event_settings);
            }
            if (! $row) return $fallback;
            if ($row->is_encrypted) {
                try { return Crypt::decryptString((string) $row->value); }
                catch (Throwable) { return $fallback; }
            }
            $decoded = json_decode((string) $row->value, true);
            return json_last_error() === JSON_ERROR_NONE ? $decoded : $fallback;
        });
    }

    public function set(string $key, mixed $value, bool $encrypted = false): void
    {
        $stored = $encrypted ? Crypt::encryptString((string) $value) : json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        SystemSetting::query()->updateOrCreate(['key' => $key], [
            'value' => $stored,
            'is_encrypted' => $encrypted,
            'updated_by' => auth()->id(),
        ]);
        Cache::forget('bni.system-setting.'.$key);
    }

    public function all(): array
    {
        $values = [];
        foreach (array_keys(self::DEFAULTS) as $key) $values[$key] = $this->get($key);
        return $values;
    }

    public function apply(): void
    {
        $settings = $this->all();
        config(['projecttrack.date_format' => $settings['date_format']]);
        config(['app.name' => $settings['organization_name'] ?: config('app.name')]);
        config(['app.timezone' => $settings['timezone'] ?: 'Asia/Dhaka']);
        config(['session.lifetime' => max(5, min(1440, (int) $settings['session_timeout']))]);
        date_default_timezone_set(config('app.timezone'));
        config(['projecttrack.project_categories' => $settings['project_categories']]);
        config(['projecttrack.project_status_labels' => $settings['project_status_labels']]);
        config(['projecttrack.milestone_status_labels' => $settings['milestone_status_labels']]);
        config(['projecttrack.update_statuses' => $settings['update_statuses']]);
        config(['projecttrack.workflow' => $settings['workflow']]);
        config(['projecttrack.document' => $settings['document']]);
        config(['projecttrack.audit' => $settings['audit']]);

        $smtp = $settings['smtp'];
        if (filled($smtp['host'] ?? null)) {
            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp.host' => $smtp['host'],
                'mail.mailers.smtp.port' => (int) ($smtp['port'] ?? 587),
                'mail.mailers.smtp.scheme' => ($smtp['encryption'] ?? 'tls') === 'ssl' ? 'smtps' : 'smtp',
                'mail.mailers.smtp.username' => $smtp['username'] ?: null,
                'mail.mailers.smtp.password' => $this->get('smtp_password', config('mail.mailers.smtp.password', '')) ?: null,
                'mail.from.address' => $smtp['from_address'] ?: config('mail.from.address'),
                'mail.from.name' => $smtp['from_name'] ?: $settings['organization_name'],
            ]);
        }
    }

    private function available(): bool
    {
        try { return Schema::hasTable('system_settings'); }
        catch (Throwable) { return false; }
    }
}
