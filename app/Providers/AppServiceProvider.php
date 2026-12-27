<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Blade;

use App\Models\Project;
use App\Models\Milestone;
use App\Models\Update;
use App\Models\DailyReport;
use App\Models\DirectorFeedback;
use App\Models\Department;
use App\Models\User;
use App\Models\NotificationEmailLog;
use App\Models\NotificationSetting;
use App\Models\ProjectActivity;
use App\Models\MilestoneActivity;
use App\Models\UpdateStatusHistory;
use App\Models\DailyReportHistory;

use App\Policies\ProjectPolicy;
use App\Policies\MilestonePolicy;
use App\Policies\UpdatePolicy;
use App\Policies\DailyReportPolicy;
use App\Policies\UserAdministrationPolicy;
use App\Policies\DepartmentPolicy;
use App\Policies\DirectorFeedbackPolicy;
use App\Policies\AuditLogPolicy;

use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;

use App\Models\DeadlineExtensionRequest;
use App\Models\Document;
use App\Models\ProjectDocument;
use App\Models\MilestoneDocument;
use App\Models\DailyReportDocument;
use App\Models\AuditLog;

use App\Observers\AuditModelObserver;
use App\Services\AuditLogger;

use Illuminate\Notifications\Events\NotificationSending;
use Illuminate\Notifications\Events\NotificationSent;
use Illuminate\Notifications\Events\NotificationFailed;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Register Policies
        |--------------------------------------------------------------------------
        */

        Gate::policy(Project::class, ProjectPolicy::class);
        Gate::policy(Milestone::class, MilestonePolicy::class);
        Gate::policy(Update::class, UpdatePolicy::class);
        Gate::policy(DirectorFeedback::class, DirectorFeedbackPolicy::class);
        Gate::policy(DailyReport::class, DailyReportPolicy::class);
        Gate::policy(User::class, UserAdministrationPolicy::class);
        Gate::policy(Department::class, DepartmentPolicy::class);
        Gate::policy(AuditLog::class, AuditLogPolicy::class);

        /*
        |--------------------------------------------------------------------------
        | Custom Blade Directives
        |--------------------------------------------------------------------------
        */

        Blade::directive('projectDate', function ($expression) {
            return "<?php echo ($expression) ? \\Illuminate\\Support\\Carbon::parse($expression)->format(config('projecttrack.date_format', 'd M Y')) : '—'; ?>";
        });

        /*
        |--------------------------------------------------------------------------
        | Apply System Settings
        |--------------------------------------------------------------------------
        */

        try {
            app(\App\Services\SystemSettings::class)->apply();
        } catch (\Throwable) {
            // First install / migration not run yet.
        }

        /*
        |--------------------------------------------------------------------------
        | Register Audit Observers
        |--------------------------------------------------------------------------
        */

        foreach (
            [
                Project::class,
                Milestone::class,
                Update::class,
                DailyReport::class,
                DirectorFeedback::class,
                DeadlineExtensionRequest::class,
                Document::class,
                ProjectDocument::class,
                MilestoneDocument::class,
                DailyReportDocument::class,
                Department::class,
                User::class,
                NotificationSetting::class,
                ProjectActivity::class,
                MilestoneActivity::class,
                UpdateStatusHistory::class,
                DailyReportHistory::class,
            ] as $auditedModel
        ) {
            $auditedModel::observe(AuditModelObserver::class);
        }

        /*
        |--------------------------------------------------------------------------
        | Login Event
        |--------------------------------------------------------------------------
        */

        Event::listen(Login::class, function (Login $event): void {

            $event->user->forceFill([
                'last_login_at' => now(),
            ])->saveQuietly();

            app(AuditLogger::class)->record(
                'login',
                null,
                [],
                [
                    'user_id' => $event->user->getKey(),
                    'guard' => $event->guard,
                ],
                'User logged in.',
                'Authentication',
                $event->user->getAuthIdentifier()
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Logout Event
        |--------------------------------------------------------------------------
        */

        Event::listen(Logout::class, function (Logout $event): void {

            app(AuditLogger::class)->record(
                'logout',
                null,
                [],
                [
                    'user_id' => $event->user?->getAuthIdentifier(),
                    'guard' => $event->guard,
                ],
                'User logged out.',
                'Authentication',
                $event->user?->getAuthIdentifier()
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Notification Sending Event
        |--------------------------------------------------------------------------
        */

        Event::listen(NotificationSending::class, function (NotificationSending $event): void {

            if ($event->channel !== 'mail' || !filled($event->notifiable->email)) {
                return;
            }

            $data = method_exists($event->notification, 'toArray')
                ? $event->notification->toArray($event->notifiable)
                : [];

            $type = $data['type'] ?? class_basename($event->notification);

            $key = match ($type) {
                'update_workflow' => 'updates',
                'director_feedback' => 'feedback',
                'deadline_reminder' => 'deadlines',
                'deadline_extension' => 'extensions',
                default => 'general',
            };

            $settings = NotificationSetting::query()->first();

            $existing = NotificationEmailLog::query()
                ->where('user_id', $event->notifiable->getKey())
                ->where('notification_type', get_class($event->notification))
                ->where('notification_id', $event->notification->id ?? null)
                ->where('recipient_email', $event->notifiable->email)
                ->where('status', 'failed')
                ->latest('id')
                ->first();

            $payload = [
                'event_key' => $key,
                'notification_type' => get_class($event->notification),
                'notification_id' => $event->notification->id ?? null,
                'user_id' => $event->notifiable->getKey(),
                'recipient_email' => $event->notifiable->email,
                'cc_emails' => $settings?->cc_emails ?? [],

                'subject' => match ($key) {
                    'updates' => 'Project update workflow notification',
                    'feedback' => 'Director feedback / project response',
                    'deadlines' => 'Project milestone deadline reminder',
                    'extensions' => 'Deadline extension update',
                    default => 'ProjectTrack notification',
                },

                'status' => 'sending',
                'queued_at' => now(),
                'error_message' => null,
            ];

            if ($existing) {
                $existing->update(
                    $payload + [
                        'attempts' => $existing->attempts + 1,
                    ]
                );
            } else {
                NotificationEmailLog::create(
                    $payload + [
                        'attempts' => 1,
                    ]
                );
            }
        });

        /*
        |--------------------------------------------------------------------------
        | Notification Sent Event
        |--------------------------------------------------------------------------
        */

        Event::listen(NotificationSent::class, function (NotificationSent $event): void {

            if ($event->channel !== 'mail') {
                return;
            }

            NotificationEmailLog::query()
                ->where('user_id', $event->notifiable->getKey())
                ->where('notification_type', get_class($event->notification))
                ->where('notification_id', $event->notification->id ?? null)
                ->where('status', 'sending')
                ->latest('id')
                ->first()?->update([
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);
        });

        /*
        |--------------------------------------------------------------------------
        | Notification Failed Event
        |--------------------------------------------------------------------------
        */

        Event::listen(NotificationFailed::class, function (NotificationFailed $event): void {

            if ($event->channel !== 'mail') {
                return;
            }

            // Safely retrieve the exception from the event data.
            $exception = $event->data['exception'] ?? null;

            $errorMessage = $exception instanceof \Throwable
                ? $exception->getMessage()
                : 'Notification delivery failed.';

            NotificationEmailLog::query()
                ->where('user_id', $event->notifiable->getKey())
                ->where('notification_type', get_class($event->notification))
                ->where('notification_id', $event->notification->id ?? null)
                ->where('status', 'sending')
                ->latest('id')
                ->first()?->update([
                    'status' => 'failed',
                    'error_message' => str($errorMessage)
                        ->limit(4000)
                        ->toString(),
                ]);
        });

        /*
        |--------------------------------------------------------------------------
        | Super Admin Permission Override
        |--------------------------------------------------------------------------
        */

        Gate::before(function ($user, string $ability): ?bool {
            return $user->hasRole('super-admin') ? true : null;
        });
    }
}
