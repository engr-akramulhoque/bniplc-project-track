# BNI PLC ProjectTrack — Phase 02

## Spatie Permission & Authorization Foundation

Phase 02 extends the Phase 01 Laravel + Jetstream application. It retains the existing Spatie permission migration and `HasRoles` trait and completes the initial authorization foundation.

### Included

- Seven default organizational roles: Super Administrator, System Administrator, Director, Department Head, Project Manager, Project Coordinator, and Employee.
- A central, module-oriented permission registry using `module.action` names.
- Idempotent role and permission seeding through `RolePermissionSeeder`.
- Role-to-permission assignments; the two administrator roles receive the complete permission registry.
- Initial configured administrator receives the `super-admin` role automatically.
- Spatie direct user permissions remain supported independently of role permissions.
- `role`, `permission`, and `role_or_permission` middleware aliases retained in `bootstrap/app.php`.
- Explicit policy mappings and starter policies for Project, Milestone, and Update domain models (these domain models are introduced in the next domain/module phase).
- Super Administrator Gate bypass.
- Dashboard route protection and permission-based sidebar visibility.
- Feature tests for role seeding, administrator assignment, direct permissions, and super-admin authorization.

### Default roles

| Role key | Display name |
|---|---|
| `super-admin` | Super Administrator |
| `system-admin` | System Administrator |
| `director` | Director |
| `department-head` | Department Head |
| `project-manager` | Project Manager |
| `project-coordinator` | Project Coordinator |
| `employee` | Employee |

The role names and initial permission matrix are implementation defaults. Confirm them against BNI PLC's approved organizational authority matrix before production rollout.

### Setup / upgrade

From the Laravel project root:

```bash
composer install
cp .env.example .env   # only if .env does not already exist
php artisan key:generate # only if APP_KEY is empty
php artisan migrate --seed
```

For an existing Phase 01 database, `php artisan migrate --seed` will retain existing users and data, seed the roles/permissions, and attach `super-admin` to the configured initial administrator (when `BNI_ADMIN_EMAIL` and `BNI_ADMIN_PASSWORD` are set).

To refresh only the role and permission registry:

```bash
php artisan db:seed --class=RolePermissionSeeder
```

### Permission checks

```php
$user->assignRole('project-manager');
$user->givePermissionTo('reports.export'); // direct user grant
$user->revokePermissionTo('reports.export');

$user->can('projects.create');
$user->hasRole('department-head');
```

Blade:

```blade
@can('projects.create')
    {{-- show create-project action --}}
@endcan
```

Route middleware:

```php
Route::middleware(['auth', 'permission:projects.create'])->group(function () {
    // protected routes
});
```

Policies are registered for `App\\Models\\Project`, `App\\Models\\Milestone`, and `App\\Models\\Update`. Their policies currently enforce module permissions. Add ownership, department, and assignment scoping when those domain models and their relationships are introduced; permission grants alone should not be treated as record-level data isolation.

### Validation note

PHP syntax checks are included in the delivery. Runtime migrations and PHPUnit execution require Composer dependencies (`vendor/`) and a configured MySQL database; those could not be executed in this build environment.
