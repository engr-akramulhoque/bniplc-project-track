# BNI ProjectTrack — Phase 9 and Security Notes

## Security and access control

- Admin, Project Manager and Viewer roles are defined by `RolePermissionSeeder`.
- Admin has all application permissions; Project Manager can manage project delivery modules; Viewer has read-only dashboard/project/progress-history access.
- Administrative routes enforce the permission associated with each operation. Direct URL access is checked by middleware, not only by sidebar visibility.
- Deactivated accounts are denied access to authenticated application routes.
- User management is available under **Users & Roles** to authorized administrators. The last active administrator cannot be deactivated or demoted, and an administrator cannot deactivate or demote their own account.
- The default database seeder creates roles and permissions only. It does not create predictable demo accounts or insert sample progress into a production database.

Create the first administrator interactively:

```bash
php artisan bni:admin:create
```

The command requires a password of at least 12 characters and assigns the Admin role. For controlled deployments only, `UserSeeder` can create an administrator if `SEED_ADMIN_PASSWORD` is explicitly set to a value of at least 12 characters. `ProjectSeeder` is optional demonstration data and is not called by the default `DatabaseSeeder`.

## QA commands

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan bni:admin:create
php artisan test
```

Never run `migrate:fresh` on a database containing real project data. Back up the database and private evidence storage before deploying migrations.

## Deployment checklist

- Set a unique `APP_KEY`, `APP_DEBUG=false`, production `APP_ENV`, HTTPS `APP_URL`, and secure session cookies.
- Configure MySQL, private local/object storage, SMTP, and a persistent queue worker.
- Keep Director report URL mode aligned with the intended disclosure policy. Public slug mode is accessible to anyone with the URL; secure token mode requires private distribution and a stable `APP_KEY`.
- Verify role assignments for existing accounts after upgrading. Existing users with no role must be assigned a role before accessing protected admin routes.
- Run automated tests and manual browser checks on desktop, tablet, Android and iOS before production use.

## QA execution limitation

The supplied packaging environment did not include Composer or `vendor/`, and PHP lacked the SQLite PDO driver. PHP syntax validation was possible, but Laravel route registration, migrations, database-backed feature tests, queue delivery, SMTP delivery, and browser/responsive checks could not be executed here. Run the commands above in a fully provisioned environment before production release.
