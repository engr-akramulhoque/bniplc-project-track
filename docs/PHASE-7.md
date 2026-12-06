# Phase 7 — Email Notifications

## Delivered

- SMTP settings are exposed through Laravel's standard `MAIL_*` environment variables.
- Publishing an update creates/reuses the unique `notification_logs` outbox row and dispatches a queued Director email only after the publication transaction commits.
- Email content includes project name/code/location, update title/type/body, publication time, progress completion where relevant, and the Director report URL.
- Queue job retries three times with backoff (60, 300 and 900 seconds); each execution increments the notification attempt counter and records the last attempt/error.
- Successful delivery sets `status=sent` and `dispatched_at`; exhausted retries set `status=failed` and `failed_at`.
- `ShouldBeUnique` plus the database unique key `(project_update_id, event)` prevents duplicate dispatch for the same published update.
- Email/queue errors are isolated from the publication transaction and cannot undo published progress or its audit history.
- `project-notifications:retry` requeues pending/failed notification records; `--id=` targets one record.

## SMTP configuration

Set these values in `.env` for your SMTP provider. Port 587 normally uses `MAIL_SCHEME=smtp` with STARTTLS; port 465 normally uses `MAIL_SCHEME=smtps` for implicit TLS. Do not commit real credentials.

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=your-smtp-username
MAIL_PASSWORD=your-smtp-password
MAIL_FROM_ADDRESS=notifications@example.com
MAIL_FROM_NAME="BNI ProjectTrack"
QUEUE_CONNECTION=database
```

Then run:

```bash
php artisan config:clear
php artisan queue:restart
```

## Queue worker

Keep a worker running under Supervisor/systemd or the hosting provider's process manager:

```bash
php artisan queue:work database --queue=mail,default --tries=3 --timeout=90
```

The project already includes Laravel's database queue migration. Confirm the `jobs` and `failed_jobs` tables exist after migrations. For local development, use `QUEUE_CONNECTION=database` to verify real asynchronous behavior; `sync` is useful only for quick local mail rendering and does not provide asynchronous delivery.

## Retry failed messages

```bash
php artisan project-notifications:retry
php artisan project-notifications:retry --id=123
php artisan queue:failed
php artisan queue:retry all
```

The project command requeues notification-log rows marked `pending` or `failed`. Laravel's `queue:retry` is for queue records that were moved into `failed_jobs`; use either route as appropriate and avoid manually creating duplicate notification rows.

## Secure Director URLs

Public report mode uses the project slug and can be stored directly in the notification outbox. Secure mode requires an active bearer URL. The secure token is still validated using its HMAC fingerprint; Phase 7 additionally stores an encrypted copy using Laravel's application key so the existing secure URL can be included in email. Never change `APP_KEY` without understanding the effect on encrypted values.

Existing secure links created before Phase 7 have no encrypted token copy. Rotate each such project's report link once in the Admin project page before publishing a notification. Rotation revokes the old token, as in the existing Phase 6 behavior. Newly generated links can then be included in notifications.

## Notification status and attempts

`notification_logs` is the delivery outbox and audit record. Relevant statuses are `pending`, `queued`, `sending`, `sent` and `failed`. `attempts`, `last_attempt_at`, `last_error`, `dispatched_at`, `queued_at` and `failed_at` provide delivery diagnostics. Every worker execution also creates a detailed row in `notification_attempts`, recording attempt number, start/end time, status and error. The unique `(project_update_id, event)` constraint is retained.

## Operational notes

- Configure valid Director email addresses on each project.
- SMTP credentials and `APP_KEY` must be configured before production use.
- A queue worker must be supervised and kept running; queuing alone does not send mail.
- Mail delivery is at-least-once at the transport boundary. The application prevents duplicate dispatch records/jobs, but a network timeout after an SMTP server accepts a message can make absolute exactly-once delivery impossible.

The Admin **Project Updates** list displays each notification's delivery status and attempt count. Failed or pending notifications can be retried from the row using **Retry email**.

The `report_url` field in `notification_logs` is encrypted by the Eloquent encrypted cast; secure bearer tokens are not stored as plaintext in that outbox field.
