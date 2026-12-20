# Phase 15 — Admin Settings, Configuration & Security

## Objective

Provide a controlled administration workspace for organization branding, workflow configuration, notifications, email delivery, document policy, password/session security, roles and permissions, audit retention, and protected backups.

## Delivered

- Database-backed `system_settings` key/value registry, cached for 60 seconds and applied during application boot.
- Organization name/tagline, public logo upload, timezone and supported date-format configuration.
- Configurable project categories and display labels for project and milestone statuses.
- Configurable update status labels and progress percentages. Workflow status codes remain fixed to preserve existing records and state transitions; Draft remains 0%, Completed remains 100%, and percentages must strictly increase.
- Workflow switches for update reopening, cancellation reason requirement, and director-only completion approval.
- Notification event switches and configurable email subject/footer. Existing per-user notification preferences remain in place.
- SMTP host, port, encryption, username and sender configuration; SMTP password is encrypted using the application's `APP_KEY`. A save-and-test action sends a test message to the current administrator's account email.
- Configurable document upload maximum and extension allow-list, enforced in central document and legacy project/milestone/daily-report document upload paths.
- Configurable password length/complexity for Fortify password create/reset/update flows.
- Configurable idle session timeout and secure response headers (nosniff, frame denial, referrer and permissions policies, HSTS on HTTPS).
- Role-permission matrix for operational roles. `super-admin` and `system-admin` are protected from changes through this screen.
- Audit enable/retention controls; scheduled pruning runs weekly only when a finite retention period is configured. Zero means indefinite retention.
- Protected database backups for SQLite, MySQL (`mysqldump`) and PostgreSQL (`pg_dump`), plus document archives of private/public application storage. Files are stored under `storage/app/private/backups` with restrictive file permissions and authorized download routes.
- Existing database indexes on projects, milestones, updates and audit logs support common filters and dashboard/report queries; no redundant indexes were added.
- Feature tests cover settings access, backup access restrictions, and protection of administrator roles.

## Migration

Run:

```bash
php artisan migrate
```

New migration: `2026_12_20_000013_create_system_settings_table.php`.

The new `backups.manage` permission is added to the canonical permission seeder. For an established installation, apply the permission registry using the existing seeder only after reviewing its role synchronization behavior:

```bash
php artisan db:seed --class=RolePermissionSeeder
```

This seeder synchronizes each standard role to the canonical permission matrix and can overwrite intentional custom assignments. Back up and review custom role permissions before re-running it.

## Administration

- Open **System Settings** from the management sidebar.
- `settings.view` permits access to the read-only workspace; `settings.manage` permits configuration updates.
- `roles.view` / `roles.update` control the role permission matrix.
- `backups.manage` controls backup creation and download.
- SMTP credentials are encrypted with `APP_KEY`. Keep `APP_KEY` private and backed up; losing it makes encrypted SMTP credentials unrecoverable.
- The SMTP test sends only to the currently signed-in administrator's account email address.

## Backups

The administration screen supports database, document and full backups. The command can also be run manually:

```bash
php artisan bni:backup database
php artisan bni:backup documents
php artisan bni:backup all
```

SQLite is copied as a database file. MySQL requires `mysqldump`; PostgreSQL requires `pg_dump`. Document backup requires PHP's ZipArchive extension. The backup files are local protected archives, not an off-site disaster recovery solution. Production deployments should replicate backups to encrypted, access-controlled off-site/object storage and regularly test restoration.

## Scheduler and production deployment

Add Laravel's scheduler to the server cron (once per minute):

```cron
* * * * * cd /path/to/bni-projecttrack && php artisan schedule:run >> /dev/null 2>&1
```

The weekly audit retention command is scheduled automatically. Keep a persistent queue worker running for notifications and restart workers after deployment/configuration changes. Phase 15 triggers `queue:restart` after settings are saved.

For production, configure at minimum:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-approved-hostname
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
```

Use HTTPS, a strong unique `APP_KEY`, least-privilege database credentials, restricted filesystem permissions, protected `.env`, current PHP/Laravel dependencies, server-level upload limits that match the configured application limit, and a production mail provider. Never commit real SMTP credentials or production `.env` files.

## Security and verification checklist

Run the automated suite in the local application environment:

```bash
php artisan migrate:status
php artisan route:list --path=admin/settings
php artisan test
php artisan config:cache
php artisan route:cache
```

Manually verify:

1. Employee and project roles cannot access settings, role management, backup or backup-download endpoints.
2. System administrators can configure settings but cannot change protected administrator roles.
3. SMTP password is not rendered back into the settings page or written to audit values; SMTP test succeeds with approved credentials.
4. Project/milestone/update status labels and progress calculations reflect the configured values.
5. Password create/reset/change flows enforce the current password policy.
6. Idle sessions expire at the configured threshold; HTTPS responses include HSTS.
7. Upload extension and size restrictions apply to every upload endpoint, with PHP/web-server limits aligned.
8. Database and document backups can be created, downloaded by authorized administrators and restored in a staging environment.
9. Audit retention is indefinite at zero and prunes only older records when a positive retention period is set.
10. Queue workers and scheduler run reliably after deployment.

Runtime migrations, mail delivery, backup execution/restoration, security penetration testing and performance load testing must be performed in the target deployment environment. They are not claimed as completed by source-level validation alone.
