# Phase 10 — Deadline & Extension Management

## Delivered

- Preserve the original milestone deadline as the baseline and retain the current approved deadline separately.
- Capture actual completion date automatically when a milestone is marked completed through the milestone update workflow.
- Track whether completion was late against the original baseline and/or the current approved deadline.
- Submit extension requests with a proposed date and mandatory justification.
- Prevent duplicate pending requests for the same milestone.
- Director/authorized reviewer approval and rejection workflow, including reviewer notes, reviewer identity and timestamp.
- Update the current approved deadline only after approval; rejected requests never alter it.
- Detect stale requests where the current deadline changed after the request was raised and block approval until a fresh request is made.
- Preserve extension decision history and activity log entries.
- Deadline register with pending/approved/rejected counts, upcoming milestones and overdue milestones.
- Daily database notifications to milestone responsible persons and project managers for deadlines approaching within seven days or already overdue.
- Deadline reminders scheduled daily at 08:00 using Laravel's scheduler.
- Existing project visibility rules and `deadline_extensions.*` permissions are enforced.

## New files

- `database/migrations/2026_12_17_000010_create_deadline_extension_workflow.php`
- `app/Models/DeadlineExtensionRequest.php`
- `app/Http/Controllers/Deadlines/DeadlineExtensionController.php`
- `app/Notifications/DeadlineExtensionNotification.php`
- `app/Notifications/DeadlineReminderNotification.php`
- `app/Console/Commands/SendDeadlineReminders.php`
- `resources/views/deadlines/*`

## Deployment

Run `php artisan migrate --force`, then ensure the Laravel scheduler is running (for example, configure the standard once-per-minute `php artisan schedule:run` cron entry). No new Composer dependency is required.

The reminder command can also be run manually with `php artisan bni:send-deadline-reminders`.
