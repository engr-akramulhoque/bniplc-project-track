# BNI PLC ProjectTrack — Phase 01

Phase 01 establishes the Laravel application foundation and Jetstream authentication.

## Included

- Existing Laravel 13.17 project retained.
- Laravel Jetstream 5.5 with Livewire 3 retained.
- Fortify authentication: login, logout, password reset and password confirmation.
- Email verification enabled; `App\Models\User` implements `MustVerifyEmail`.
- Jetstream profile management and profile photos enabled.
- Password update and two-factor authentication enabled, including confirmation and recovery codes.
- Browser session management through Jetstream's profile page.
- Public self-registration disabled for this internal corporate application.
- MySQL configured as the default database connection in `.env.example`.
- Asia/Dhaka configured as the application timezone.
- Responsive BNI PLC ProjectTrack shell with corporate sidebar, top navigation and dashboard foundation.
- Bootstrap 5 styling integrated alongside the Tailwind utility stylesheet needed by existing Jetstream Livewire views.

## Environment setup

1. Install PHP 8.3 or later, Composer, Node.js and MySQL.
2. Create a MySQL database named `bni_projecttrack` (or update `DB_DATABASE`).
3. Copy `.env.example` to `.env`.
4. Set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`.
5. Set `APP_URL` and mail settings for your environment.
6. For the first administrator, set `BNI_ADMIN_NAME`, `BNI_ADMIN_EMAIL`, and `BNI_ADMIN_PASSWORD` in `.env`.
7. Run:

```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

The initial administrator seeder marks the configured account's email as verified. It does not create a default or publicly known password. If the admin variables are not configured, the seeder safely skips account creation.

## Authentication behavior

- Public registration is intentionally disabled. This is an internal BNI PLC application; accounts will be provisioned by administrators in the user-administration phase.
- Users must authenticate and verify their email before accessing `/dashboard`.
- Two-factor authentication is available from the Jetstream profile/security page.
- Jetstream's team and account-deletion features are not enabled.

## Bootstrap and Jetstream styling note

The application shell and new screens use Bootstrap 5. Jetstream's generated Livewire profile/security forms still depend on Jetstream's Tailwind utility classes, so the existing compiled utility stylesheet is retained for those components. Bootstrap is loaded after it, and the ProjectTrack stylesheet is loaded last.

## Current phase boundary

Phase 01 does not yet create employee/department records, default Spatie roles, project modules or project permissions. Those belong to Phase 02 and Phase 03. Spatie's package, migration and middleware aliases were already present in the supplied starter project and have been retained.
