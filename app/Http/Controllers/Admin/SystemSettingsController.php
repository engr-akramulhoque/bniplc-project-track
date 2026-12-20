<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Update;
use App\Models\Milestone;
use App\Services\ProgressCalculationService;
use App\Services\AuditLogger;
use App\Services\SystemSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SystemSettingsController extends Controller
{
    public function index(Request $request, SystemSettings $settings): View
    {
        abort_unless($request->user()->can('settings.view') || $request->user()->can('settings.manage'), 403);
        return view('admin.settings.index', ['settings' => $settings->all(), 'backupFiles' => $this->backupFiles()]);
    }

    public function update(Request $request, SystemSettings $settings, AuditLogger $audit): RedirectResponse
    {
        abort_unless($request->user()->can('settings.manage'), 403);
        $data = $request->validate([
            'organization_name' => ['required', 'string', 'max:180'],
            'organization_tagline' => ['nullable', 'string', 'max:255'],
            'timezone' => ['required', 'timezone'],
            'date_format' => ['required', Rule::in(['d M Y', 'd/m/Y', 'm/d/Y', 'Y-m-d', 'd-m-Y'])],
            'project_categories_text' => ['required', 'string', 'max:5000'],
            'project_status_labels_text' => ['required', 'string', 'max:2000'],
            'milestone_status_labels_text' => ['required', 'string', 'max:2000'],
            'update_statuses_text' => ['required', 'string', 'max:2000'],
            'allow_reopen' => ['nullable', 'boolean'],
            'require_cancellation_reason' => ['nullable', 'boolean'],
            'require_director_completion' => ['nullable', 'boolean'],
            'notification_events' => ['nullable', 'array'],
            'notification_events.*' => ['boolean'],
            'email_subject' => ['required', 'string', 'max:180'],
            'email_footer' => ['required', 'string', 'max:1000'],
            'smtp_host' => ['nullable', 'string', 'max:255'],
            'smtp_port' => ['required', 'integer', 'between:1,65535'],
            'smtp_encryption' => ['required', Rule::in(['tls', 'ssl', 'none'])],
            'smtp_username' => ['nullable', 'string', 'max:255'],
            'smtp_password' => ['nullable', 'string', 'max:1000'],
            'smtp_from_address' => ['nullable', 'email:rfc', 'max:255'],
            'smtp_from_name' => ['required', 'string', 'max:180'],
            'document_max_upload_kb' => ['required', 'integer', 'between:256,102400'],
            'document_allowed_mimes' => ['required', 'string', 'max:500'],
            'password_min' => ['required', 'integer', 'between:8,64'],
            'password_letters' => ['nullable', 'boolean'],
            'password_mixed' => ['nullable', 'boolean'],
            'password_numbers' => ['nullable', 'boolean'],
            'password_symbols' => ['nullable', 'boolean'],
            'session_timeout' => ['required', 'integer', 'between:5,1440'],
            'audit_enabled' => ['nullable', 'boolean'],
            'audit_retention_days' => ['required', 'integer', 'between:0,3650'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ]);

        $projectStatuses = $this->parseLabels($data['project_status_labels_text'], ['planning', 'active', 'on_hold', 'completed', 'cancelled']);
        $milestoneStatuses = $this->parseLabels($data['milestone_status_labels_text'], ['not_started', 'in_progress', 'completed', 'on_hold', 'cancelled']);
        $updateStatuses = $this->parseUpdateStatuses($data['update_statuses_text']);
        $allowedExtensions = ['pdf','doc','docx','xls','xlsx','ppt','pptx','csv','jpg','jpeg','png','webp','txt'];
        $extensions = array_values(array_unique(array_filter(array_map(fn ($value) => strtolower(trim($value)), explode(',', $data['document_allowed_mimes'])))));
        if ($extensions === [] || array_diff($extensions, $allowedExtensions)) return back()->withErrors(['document_allowed_mimes' => 'Allowed extensions must be selected from: '.implode(', ', $allowedExtensions)])->withInput();
        $categories = collect(preg_split('/\r\n|\r|\n/', $data['project_categories_text']))->map(fn ($value) => trim($value))->filter()->unique()->values()->all();
        if (count($categories) > 50) return back()->withErrors(['project_categories_text' => 'A maximum of 50 project categories is supported.'])->withInput();

        $old = [
            'organization_name' => $settings->get('organization_name'),
            'organization_tagline' => $settings->get('organization_tagline'),
            'timezone' => $settings->get('timezone'),
            'date_format' => $settings->get('date_format'),
            'project_categories' => $settings->get('project_categories'),
            'project_status_labels' => $settings->get('project_status_labels'),
            'milestone_status_labels' => $settings->get('milestone_status_labels'),
            'update_statuses' => $settings->get('update_statuses'),
            'workflow' => $settings->get('workflow'),
            'document' => $settings->get('document'),
            'password_policy' => $settings->get('password_policy'),
            'session_timeout' => $settings->get('session_timeout'),
            'audit' => $settings->get('audit'),
            'notification_events' => $settings->get('notification_events'),
            'email_templates' => $settings->get('email_templates'),
            'smtp' => ['host' => data_get($settings->get('smtp'), 'host'), 'port' => data_get($settings->get('smtp'), 'port'), 'encryption' => data_get($settings->get('smtp'), 'encryption'), 'username' => data_get($settings->get('smtp'), 'username'), 'from_address' => data_get($settings->get('smtp'), 'from_address'), 'from_name' => data_get($settings->get('smtp'), 'from_name')],
            'logo_path' => $settings->get('logo_path'),
        ];

        $settings->set('organization_name', $data['organization_name']);
        $settings->set('organization_tagline', $data['organization_tagline'] ?? '');
        $settings->set('timezone', $data['timezone']);
        $settings->set('date_format', $data['date_format']);
        $settings->set('project_categories', $categories);
        $settings->set('project_status_labels', $projectStatuses);
        $settings->set('milestone_status_labels', $milestoneStatuses);
        $settings->set('update_statuses', $updateStatuses);
        $settings->set('workflow', [
            'allow_reopen' => $request->boolean('allow_reopen'),
            'require_cancellation_reason' => $request->boolean('require_cancellation_reason'),
            'require_director_completion' => $request->boolean('require_director_completion'),
        ]);
        $settings->set('notification_events', array_replace(['updates' => false, 'feedback' => false, 'deadlines' => false, 'extensions' => false], $data['notification_events'] ?? []));
        $settings->set('email_templates', ['subject' => $data['email_subject'], 'footer' => $data['email_footer']]);
        $settings->set('smtp', [
            'host' => $data['smtp_host'] ?? '', 'port' => (int) $data['smtp_port'], 'encryption' => $data['smtp_encryption'],
            'username' => $data['smtp_username'] ?? '',
            'from_address' => $data['smtp_from_address'] ?? '', 'from_name' => $data['smtp_from_name'],
        ]);
        if (filled($data['smtp_password'] ?? null)) $settings->set('smtp_password', $data['smtp_password'], true);
        $notificationSettings = \App\Models\NotificationSetting::current();
        $notificationSettings->update(['event_settings' => $settings->get('notification_events')]);
        $settings->set('document', ['max_upload_kb' => (int) $data['document_max_upload_kb'], 'allowed_mimes' => trim($data['document_allowed_mimes'])]);
        $settings->set('password_policy', ['min' => (int) $data['password_min'], 'letters' => $request->boolean('password_letters'), 'mixed' => $request->boolean('password_mixed'), 'numbers' => $request->boolean('password_numbers'), 'symbols' => $request->boolean('password_symbols')]);
        $settings->set('session_timeout', (int) $data['session_timeout']);
        $settings->set('audit', ['enabled' => $request->boolean('audit_enabled'), 'retention_days' => (int) $data['audit_retention_days']]);

        if ($request->hasFile('logo')) {
            $oldLogo = $settings->get('logo_path');
            if ($oldLogo) Storage::disk('public')->delete($oldLogo);
            $settings->set('logo_path', $request->file('logo')->store('branding', 'public'));
        }

        $settings->apply();
        if ($old['update_statuses'] !== $updateStatuses) {
            Update::query()->whereIn('status', array_keys($updateStatuses))->chunkById(200, function ($updates) use ($updateStatuses): void {
                foreach ($updates as $update) {
                    $percentage = $updateStatuses[$update->status]['progress'];
                    if ((float) $update->progress_percentage !== (float) $percentage) {
                        $update->forceFill(['progress_percentage' => number_format((float) $percentage, 2, '.', '')])->save();
                    }
                }
            });
            $calculator = app(ProgressCalculationService::class);
            Milestone::query()->where('status', '!=', 'cancelled')->chunkById(200, function ($milestones) use ($calculator): void {
                foreach ($milestones as $milestone) $calculator->recalculateForMilestone($milestone);
            });
        }
        Artisan::call('queue:restart');
        $audit->record('system_settings_updated', null, $old, [
            'organization_name' => $data['organization_name'], 'organization_tagline' => $data['organization_tagline'] ?? '', 'timezone' => $data['timezone'], 'date_format' => $data['date_format'],
            'project_categories' => $categories, 'project_status_labels' => $projectStatuses, 'milestone_status_labels' => $milestoneStatuses,
            'update_statuses' => $updateStatuses, 'workflow' => $settings->get('workflow'), 'document' => $settings->get('document'),
            'password_policy' => $settings->get('password_policy'), 'session_timeout' => $settings->get('session_timeout'), 'audit' => $settings->get('audit'),
            'notification_events' => $settings->get('notification_events'), 'email_templates' => $settings->get('email_templates'),
            'logo_path' => $settings->get('logo_path'),
            'smtp' => ['host' => $data['smtp_host'] ?? '', 'port' => (int) $data['smtp_port'], 'encryption' => $data['smtp_encryption'], 'configured' => filled($data['smtp_host'] ?? null)],
        ], 'System configuration was updated.', 'System Settings');

        if ($request->input('action') === 'smtp_test') {
            abort_unless(filled($data['smtp_host'] ?? null) && filled($data['smtp_from_address'] ?? null), 422, 'Set an SMTP host and From email before testing delivery.');
            try {
                Mail::mailer('smtp')->raw('This is a test email from BNI PLC ProjectTrack system settings.', function ($message) use ($request): void {
                    $message->to($request->user()->email)->subject('BNI ProjectTrack SMTP test');
                });
                $audit->record('smtp_test_sent', null, [], ['recipient' => $request->user()->email], 'SMTP test email was sent.', 'SMTP Configuration');
                return back()->with('status', 'SMTP test email sent to your account email address.');
            } catch (\Throwable $exception) {
                report($exception);
                return back()->withErrors(['smtp_host' => 'SMTP test failed. Check host, port, encryption and credentials, then inspect the application log.']);
            }
        }
        return back()->with('status', 'System settings saved and applied. SMTP password was stored encrypted.');
    }

    public function roles(Request $request): View
    {
        abort_unless($request->user()->can('roles.view') || $request->user()->can('roles.update'), 403);
        return view('admin.settings.roles', [
            'roles' => Role::query()->with('permissions')->whereNotIn('name', ['super-admin', 'system-admin'])->orderBy('name')->get(),
            'permissions' => Permission::query()->where('guard_name', 'web')->orderBy('name')->get(),
        ]);
    }

    public function updateRole(Request $request, Role $role, AuditLogger $audit): RedirectResponse
    {
        abort_unless($request->user()->can('roles.update'), 403);
        abort_if(in_array($role->name, ['super-admin', 'system-admin'], true), 403, 'Protected administrator roles cannot be modified here.');
        $data = $request->validate(['permissions' => ['nullable', 'array'], 'permissions.*' => ['string', 'exists:permissions,name']]);
        $old = $role->permissions()->pluck('name')->all();
        $role->syncPermissions($data['permissions'] ?? []);
        $audit->record('role_permissions_changed', $role, ['permissions' => $old], ['permissions' => $data['permissions'] ?? []], 'Role permissions were changed.', 'Role & Permissions');
        return back()->with('status', 'Role permissions updated.');
    }

    public function backup(Request $request, AuditLogger $audit): RedirectResponse
    {
        abort_unless($request->user()->can('backups.manage'), 403);
        $data = $request->validate(['type' => ['required', Rule::in(['database', 'documents', 'all'])]]);
        $exit = Artisan::call('bni:backup', ['type' => $data['type']]);
        $output = trim(Artisan::output());
        if ($exit !== 0) return back()->withErrors(['backup' => Str::limit($output, 1000)]);
        $audit->record('backup_created', null, [], ['type' => $data['type']], 'A system backup was created.', 'System Backup');
        return back()->with('status', 'Backup completed successfully. '.$output);
    }

    public function downloadBackup(Request $request, string $filename, AuditLogger $audit): BinaryFileResponse
    {
        abort_unless($request->user()->can('backups.manage'), 403);
        abort_unless(basename($filename) === $filename && preg_match('/^(database|documents)_\d{8}_\d{6}\.(sqlite|sql|zip)$/', $filename), 404);
        $path = storage_path('app/private/backups/'.$filename);
        abort_unless(is_file($path), 404);
        $audit->record('backup_downloaded', null, [], ['filename' => $filename], 'A protected system backup was downloaded.', 'System Backup');
        return response()->download($path);
    }

    private function parseLabels(string $text, array $required): array
    {
        $result = [];
        foreach (preg_split('/\r\n|\r|\n/', $text) as $line) {
            if (! trim($line)) continue;
            [$key, $label] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');
            if (! in_array($key, $required, true) || $label === '') abort(422, 'Status codes are fixed to protect existing workflow data. Use the documented codes and customize only their labels.');
            $result[$key] = Str::limit($label, 60, '');
        }
        if (array_keys($result) !== $required) abort(422, 'All supported status codes must be included exactly once.');
        return $result;
    }

    private function parseUpdateStatuses(string $text): array
    {
        $result = [];
        foreach (preg_split('/\r\n|\r|\n/', $text) as $line) {
            if (! trim($line)) continue;
            [$key, $label, $progress] = array_pad(array_map('trim', explode('|', $line, 3)), 3, '');
            if (! in_array($key, ['draft', 'submitted', 'processing', 'achieved', 'completed'], true) || $label === '' || ! is_numeric($progress) || (int) $progress < 0 || (int) $progress > 100) abort(422, 'Update statuses must use draft, submitted, processing, achieved and completed with percentages from 0 to 100.');
            $result[$key] = ['label' => Str::limit($label, 60, ''), 'progress' => (int) $progress];
        }
        if (array_keys($result) !== ['draft', 'submitted', 'processing', 'achieved', 'completed']) abort(422, 'All five update statuses must be included in the defined order.');
        if ($result['draft']['progress'] !== 0 || $result['completed']['progress'] !== 100) abort(422, 'Draft must remain 0% and Completed must remain 100%.');
        $progressValues = array_column($result, 'progress');
        $sortedValues = $progressValues; sort($sortedValues);
        if ($progressValues !== $sortedValues || count(array_unique($progressValues)) !== count($progressValues)) abort(422, 'Update progress percentages must increase strictly from Draft through Completed.');
        return $result;
    }

    private function backupFiles(): array
    {
        $directory = storage_path('app/private/backups');
        if (! is_dir($directory)) return [];
        return collect(File::files($directory))->filter(fn ($file) => preg_match('/^(database|documents)_\d{8}_\d{6}\.(sqlite|sql|zip)$/', $file->getFilename()))
            ->sortByDesc(fn ($file) => $file->getMTime())->map(fn ($file) => ['name' => $file->getFilename(), 'size' => $file->getSize(), 'modified' => date('Y-m-d H:i:s', $file->getMTime())])->values()->all();
    }
}
