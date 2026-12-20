# BNI PLC ProjectTrack — Phase 03

## Employee, Department & User Administration

Phase 03 extends the Phase 02 Laravel 13 + Jetstream Livewire + Spatie Permission application. It introduces employee profile fields, department records, administrator-managed user accounts, and account security actions.

### Included

- Department table and Eloquent model with unique name/code, description, active status, and employee relationship.
- Employee fields on users: unique employee ID, phone number, designation, department assignment, active/inactive status, and last login timestamp.
- Employee directory with pagination and filters for name, email, employee ID, phone, department, role, and account status.
- Administrator-controlled employee creation and editing.
- Role assignment through Spatie; assignment of the `super-admin` role is restricted to an existing Super Administrator.
- Optional direct user permissions for administrators with `permissions.assign_direct`.
- New employee accounts receive a random initial password, an email-verification notification, and a password setup/reset link (mail transport must be configured).
- Employee activation/deactivation; self-deactivation and deactivation/demotion of the last active Super Administrator are blocked.
- Department listing, creation, and activation/deactivation.
- Profile photo upload using Jetstream's profile photo support (2 MB maximum).
- Employee details page with role, department, email verification, 2FA, creation/update and last-login information.
- Administrative password reset links and browser-session revocation.
- Login event tracking for `last_login_at`.
- Inactive users are logged out and redirected to login when accessing web routes.
- Permission-protected sidebar navigation for Employees & Users and Departments.
- Feature tests for employee creation, updates, access control, activation, and department creation.

### Permission notes

Phase 03 adds these permission keys to `RolePermissionSeeder`:

- `users.reset_password`
- `users.activate`
- `users.deactivate`
- `departments.view`
- `departments.manage`

The existing Super Administrator and System Administrator roles receive all registered permissions through the existing idempotent seeder. Director and Department Head receive department view access. Confirm the role matrix against BNI PLC's approved authority matrix before production rollout.

### Database upgrade

For an existing Phase 02 installation, back up the database and project files first. Then:

```bash
composer install
php artisan migrate --seed
php artisan optimize:clear
```

`migrate` creates the departments table and adds employee administration fields to users. Existing users remain in place and are active by default. Re-running `RolePermissionSeeder` adds the new permissions and synchronizes the role matrix.

Configure SMTP/mail delivery in `.env` for employee verification and password setup/reset emails. Set `SESSION_DRIVER=database` to support administrative browser-session revocation (the Phase 01 `.env.example` already uses the database session driver).

### Activity and security scope

`last_login_at` is tracked from successful Laravel login events from the point Phase 03 is installed; historic login times cannot be reconstructed. The activity overview currently shows account creation/update, last login, email verification, and two-factor status. Project action history and audit trails will be connected when those modules are implemented. Browser-session revocation relies on database-backed sessions.

### Validation

PHP syntax validation is performed for application, migration, seeder, route, and test PHP files. Composer dependencies and a configured MySQL server are required to execute migrations and PHPUnit tests. This build environment does not contain `vendor/`, so runtime migrations, Blade rendering, and PHPUnit execution are not claimed as completed.
