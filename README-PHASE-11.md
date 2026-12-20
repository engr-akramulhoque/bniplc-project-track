# Phase 11 — Email & Notification System

## Delivered

- Laravel Mail uses the existing `config/mail.php` SMTP transport configuration.
- SMTP credentials remain in the server `.env`; the admin screen deliberately never stores or displays the password.
- Queue-backed notifications for update workflow, director feedback, deadline reminders, and extension requests/decisions.
- Notification event switches, configured director recipients, project manager/team routing, and global CC addresses.
- In-app notification centre, unread indicator, mark-as-read / mark-all-as-read, and personal email/in-app preferences.
- Email delivery logs with recipient, event, CC list, subject, send status, timestamps, and retry attempt count.
- Laravel database queue and failed-job support; queued notifications use 3 attempts with backoff intervals.
- Admin notification settings and email delivery log screens.

## Production configuration

Set these values in the deployment `.env` (never commit real credentials):

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=tls
MAIL_HOST=smtp.your-provider.example
MAIL_PORT=587
MAIL_USERNAME=your-smtp-username
MAIL_PASSWORD=your-smtp-password
MAIL_FROM_ADDRESS=projecttrack@bni.com.bd
MAIL_FROM_NAME="BNI PLC ProjectTrack"
QUEUE_CONNECTION=database
```

The `log` mailer remains the safe default in `.env.example`. Configure real SMTP credentials before expecting external email delivery.

Run the database migration and seed permissions:

```bash
php artisan migrate --force
php artisan db:seed --class=RolePermissionSeeder --force
php artisan optimize:clear
```

Start a persistent queue worker (supervisor/systemd recommended):

```bash
php artisan queue:work database --queue=default --tries=3 --backoff=60 --timeout=120
```

Inspect and retry failed queue jobs after resolving the SMTP cause:

```bash
php artisan queue:failed
php artisan queue:retry all
```

Keep the Laravel scheduler active for the existing daily deadline reminders:

```bash
php artisan schedule:work
```

Or configure the server cron entry `* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1`.

## Admin workflow

- Open **Notification Settings** to enable/disable event groups, configure director user email recipients, and set CC addresses.
- Director recipient addresses must map to active ProjectTrack user accounts.
- Project notifications automatically include the project manager and assigned project team, plus the event's direct recipients.
- SMTP transport credentials are managed by deployment administrators in `.env`; the UI shows non-secret connection metadata only.
- Open **Email Delivery Logs** to review sending, sent, and failed outcomes. Laravel `failed_jobs` stores terminally failed queue jobs for retry.
- Each user can change email and in-app delivery preferences from **Notifications → Preferences**.

## Verification note

PHP syntax checks and archive integrity checks are performed for this phase. Runtime mail delivery, queue worker execution, database migration, and end-to-end SMTP verification require the deployment environment and valid SMTP credentials.
