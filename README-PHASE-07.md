# Phase 07 — Daily Progress Reporting

**Status:** Implemented in the cumulative Phase 01–07 codebase. Runtime verification remains pending in an environment with Composer dependencies and a configured database.

## Delivered functionality

- Daily report register with search and pagination.
- Create, view, edit, and soft-archive daily reports.
- Generated unique reference: `BNI-DPR-YYYY-XXXXXX`.
- Required project association; optional milestone and update association.
- Server-side validation that selected milestones and updates belong to the selected project (and update belongs to selected milestone).
- Report date (today or earlier) and progress description.
- One photograph upload (JPG/JPEG/PNG/WebP, max 5 MB).
- Up to five supporting documents (PDF, Office documents, CSV, TXT and images; max 10 MB each).
- Report history for creation, edits, document uploads/removals, and archive action.
- Date-range, project, milestone, and text search filters.
- Filter-aware CSV export with UTF-8 BOM, streamed in chunks.
- Project visibility checks and policy-based report access.
- Download and removal of supporting documents.
- Daily Reports navigation entry.

## Permissions

Uses existing permission registry entries:

- `daily_reports.view`
- `daily_reports.create`
- `daily_reports.update`
- `daily_reports.delete`
- `daily_reports.manage`
- `reports.export`

Project-level visibility is enforced using the existing ProjectPolicy and report query scope. Employees and coordinators can create reports only for projects they can access. Update and delete actions are restricted by ownership/management permissions.

## Database

Migration: `2026_12_17_000007_create_daily_reports_tables.php`

Creates:

- `daily_reports`
- `daily_report_documents`
- `daily_report_histories`

Uploads use Laravel's private `local` disk under `daily-reports/photographs` and `daily-reports/documents`. Photograph viewing and document downloads pass through authenticated, policy-checked routes; no public storage link is required for these records.

## Verification

Feature tests are included in `tests/Feature/DailyProgressReportingTest.php` for report creation, association validation, attachment upload, filtering, CSV export, edit history, and soft deletion.

The local development environment does not include Composer or the `vendor/` directory, so Artisan, migrations, and PHPUnit could not be executed here. PHP syntax checks and archive integrity checks are the available static verification only.

## Setup

```bash
composer install
php artisan migrate --force
php artisan storage:link
php artisan optimize:clear
php artisan test --filter=DailyProgressReportingTest
```

Back up the database and uploaded files before deploying the migration.
