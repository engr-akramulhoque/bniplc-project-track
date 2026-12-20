# Phase 14 — Audit Trail & Activity Logging

## Objective

Maintain a searchable, exportable record of significant authentication, project, workflow, document, feedback, deadline, permission and configuration activity.

## Delivered

- Central `audit_logs` table with actor, event, affected record, description, previous values, new values, IP address, user agent and timestamp.
- Login and logout events, including the user and authentication guard.
- Eloquent audit observers for projects, milestones, updates, daily reports, feedback, deadline extension requests, central and legacy documents, users, departments, notification settings, and existing project/milestone/update/document/daily-report activity history records.
- Explicit permission-change entries for user role and direct-permission assignments.
- Status-change classification, including update cancellation and reopening and deadline-extension approval/rejection.
- Document download and preview entries, including legacy project, milestone and daily-report attachments.
- Automatic redaction of password, token, two-factor and mail-secret fields from captured values.
- Audit Trail screen with keyword, event, user and date-range filters.
- CSV export using the same filters, with spreadsheet-formula injection protection.
- Restricted access through `audit_logs.view` and `audit_logs.export`; the director role has view access, while export remains limited to administrators with the permission.
- Audit records retain their actor reference as null if a user account is deleted. The audit screen and CSV export are read-only; no delete/edit routes are provided.

## Database migration

Run the new migration:

```bash
php artisan migrate
```

The migration is `2026_12_20_000012_create_audit_logs_table.php`.

The existing `RolePermissionSeeder` already defines `audit_logs.view` and `audit_logs.export`. For an installation that has not seeded Phase 02 permissions, run:

```bash
php artisan db:seed --class=RolePermissionSeeder
```

The seeder's role synchronization resets role permissions to the canonical BNI ProjectTrack role matrix, so review any intentional custom role-permission changes before re-running it in an established environment.

## Access

- Open **Audit Logs** from the application sidebar.
- Users require `audit_logs.view` to search and inspect records.
- Users require `audit_logs.export` to export CSV.
- The standard role matrix grants view access to the Director and full access to System Administrator and Super Administrator. Project and employee roles do not receive audit access by default.

## Notes

- IP addresses and user agents are recorded when a request context is available. Background/console activity may not have an IP address.
- Existing activity tables remain intact. The central audit log supplements them and does not replace the detailed project, milestone, update, daily-report or document histories.
- Previous/new values are stored as JSON. Sensitive credentials and authentication secrets are excluded.
- Audit logging records actions from the point this migration and code are deployed; it does not fabricate historical events for earlier activity.
- This phase introduces no new Composer or npm dependencies.

## Verification

Run the project's normal checks in the local Laravel environment:

```bash
php artisan migrate:status
php artisan route:list --name=audit-logs
php artisan test
```

Then verify login/logout, project and milestone edits, update status/cancel/reopen, document upload/download, feedback replies/resolution, extension approval, user role changes, notification-setting changes, audit filters and CSV export using accounts with and without audit permissions.
