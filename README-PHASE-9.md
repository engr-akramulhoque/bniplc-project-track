# BNI ProjectTrack — Phase 9

**Phase:** Testing, Security and Quality Assurance  
**Status:** Implemented; execution of the automated suite requires Composer dependencies.

## Delivered

- Expanded feature coverage for project CRUD and soft-delete archiving.
- Added cross-project isolation tests for nested categories and updates.
- Added attachment storage/download and unpublished-attachment access tests.
- Added secure Director-link rotation, expiry and revocation tests.
- Added notification retry endpoint coverage.
- Retained and extended existing tests for category/activity weight validation, weighted progress, progress history, publication idempotency, notification delivery, dashboard filters and Director read-only reports.
- Added `RolePermissionSeeder`, `UserSeeder` and `ProjectSeeder`; updated `DatabaseSeeder` to run them in dependency order.
- Demo data uses three projects (active, on-hold and completed) with category/activity allocations totaling exactly 100% at each active level.
- Seeders use `updateOrCreate` patterns and are intended to be safely re-runnable.

## Seed accounts

The default local administrator is:

- Email: `admin@bniplc.com`
- Password: `ChangeMe@12345`

Change the password immediately after first login. Override the administrator seed credentials using `SEED_ADMIN_NAME`, `SEED_ADMIN_EMAIL` and `SEED_ADMIN_PASSWORD` in `.env` before running the seeder.

Demo users:

- `project.manager@bniplc.test` / `ChangeMe@12345`
- `project.viewer@bniplc.test` / `ChangeMe@12345`

Do not use demo credentials in production. Run seeders only in a development/test environment unless the administrator credentials have been explicitly configured.

## Setup and QA commands

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan test
```

For a clean local demo database only:

```bash
php artisan migrate:fresh --seed
```

`migrate:fresh` deletes all existing database tables and data. Never run it against production.

## QA execution note

PHP source files were syntax-checked during packaging. The automated Laravel/PHPUnit suite could not be executed in the packaging environment because Composer and the `vendor/` dependencies were not installed. Execute `php artisan test` after installing dependencies and configuring a test database before treating the application as production-ready.

## Security and operational checklist

- Set a unique strong `APP_KEY` and keep it private.
- Set `APP_DEBUG=false` in production.
- Use HTTPS and secure session cookies.
- Configure private local/object storage for update attachments; do not expose the local disk as a public disk.
- Configure SMTP and a persistent queue worker; monitor failed jobs and notification logs.
- Keep secure Director report mode enabled where reports should not be public; rotate/revoke links when needed.
- Review role assignments and replace all demo passwords.
- Back up the database and attachment storage before deployment.
- Complete the full automated test suite and manual browser testing on desktop, tablet and mobile before production release.

## Central project welcome page

The public root URL (`/`) now renders the responsive BNI PLC Project Welcome & Overview page without redirecting to login or the admin dashboard. It displays project statistics, charts, searchable project cards, real milestones, category-wise weighted progress and recent published updates. The authenticated administration dashboard remains at `/dashboard`. Public Director links are displayed only when public-slug reporting is enabled; secure bearer tokens are never exposed on the public landing page. See [docs/PROJECT-WELCOME-PAGE.md](docs/PROJECT-WELCOME-PAGE.md).
