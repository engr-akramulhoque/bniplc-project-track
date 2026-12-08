# BNI PLC Project Monitoring System — Implementation Notes

## Existing implementation retained

The supplied project already contained Laravel 13 / Jetstream authentication, Spatie roles and permissions, project CRUD with soft deletes, category/activity allocation, weighted project progress accessors, project-update draft/review/publish workflow, private project-update attachments, progress history, Director report pages, report-link modes, email notification outbox/retry, dashboard statistics, a responsive welcome page, and feature tests. These components were retained and extended rather than replaced.

## Changes in this package

### Hybrid milestone workflow

- Added `milestone_type` with exactly `activity` and `standalone` values.
- Added a same-project activity relationship for activity-linked milestones, protected by a composite foreign key.
- Activity-linked completion/status is derived from the linked activity's official approved completion; there is no independent progress update or manual completion input.
- Added standalone milestone update, evidence and notification-log tables. Standalone updates follow Draft → Pending → Approved/Rejected. Only an approved update contributes to official milestone completion. Submission, approval and completion notifications are queued to the project Director with duplicate-event protection and retry controls.
- Approval locks both milestone and update rows in a database transaction, checks pending status and the applied timestamp, and prevents a second application.
- Draft/rejected standalone updates can be edited or deleted; approved and pending records cannot be modified or deleted through these routes.
- Evidence is stored on the private `local` disk and served through authenticated, project-scoped routes.
- Director and welcome pages now show milestone approved completion.

### Access control and users

- Added route-level permission middleware for dashboard and administrative project routes. The middleware checks actual permissions even when a user enters a URL directly.
- Added account-active middleware and an `is_active` flag. Existing accounts migrate as active.
- Added Users & Roles screens for creating and editing users, assigning existing roles, changing passwords, and activating/deactivating accounts.
- Prevented self-deactivation/self-demotion and deactivation/demotion of the last active administrator.
- Changed default database seeding to create role/permission definitions only; it no longer creates predictable demo credentials or inserts demonstration progress records. Use `php artisan bni:admin:create` to create the first administrator.

### Navigation and data integrity

- Corrected sidebar active-state logic so unrelated project modules are not all highlighted together.
- Sidebar module links now take the administrator to the current project's module when a project context exists, or to the project directory otherwise.
- Prevented category/activity deletion when dependent update/history/milestone records exist.
- Changed project and milestone update evidence deletion to occur after the corresponding database deletion succeeds.
- Updated README guidance so it no longer implies that activity completion can be edited directly.

## Migrations added

1. `2026_12_08_000001_add_hybrid_milestone_workflow.php`
   - Adds milestone type, optional activity link, weight and active flag.
   - Creates standalone milestone update and attachment tables.
   - Existing milestone records are retained and default to standalone. Previously completed milestones are backfilled with an explicitly labelled legacy-approved 100% history row; the row notes that the old schema did not retain reviewer/evidence details.
2. `2026_12_08_000002_add_active_flag_to_users_table.php`
   - Adds `users.is_active` with a default of `true`; existing accounts remain enabled.

No existing migration was rewritten and no destructive migration was added.

## Deployment

Back up the database and private evidence storage. Deploy the full source tree, then run:

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env # only if the deployment has no existing .env
php artisan key:generate # only for a brand-new installation; never rotate an existing production key casually
php artisan migrate --force
php artisan db:seed --force
php artisan bni:admin:create
php artisan storage:link
npm ci
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan queue:restart
```

Configure production MySQL credentials, `APP_ENV=production`, `APP_DEBUG=false`, HTTPS `APP_URL`, private storage, SMTP and `QUEUE_CONNECTION=database`. Run a supervised queue worker:

```bash
php artisan queue:work database --queue=mail,default --tries=3 --timeout=90
```

For an existing deployment, do not overwrite its `.env`, `APP_KEY`, uploaded evidence, or database. Ensure existing users have an appropriate Spatie role after the upgrade; accounts without the required permission will receive HTTP 403 on protected administrative routes.

## Known gaps / limitations

- Notifications for general project status changes are not added; existing project-update notifications and the new standalone milestone submission/approval/completion notifications are supported.
- The supplied application did not contain Director comments/instructions and administrator replies. No new public comment endpoint was exposed; that feature remains outside the existing implemented architecture.
- No separate user-management audit log was present or added.
- Project update and milestone update evidence are private and authenticated, but an administrator can download evidence for a non-published project update as part of internal review.
- Responsive browser verification and database-backed workflow execution remain outstanding in a fully provisioned Laravel environment (see `TESTING-REPORT.md`).
