# Phase 06 — Update Management & Progress Calculation Engine

## Scope delivered

- Update register with search/status filtering and project/milestone context.
- Create, view, edit, and archive update records.
- Generated unique references in the `BNI-UPD-YYYY-XXXXXX` format.
- Update records are associated with one project and one milestone; the relationship is validated at route and controller level.
- Active employee assignment, with `updates.assign` required to assign another employee.
- Configurable status labels and percentage mapping in `config/projecttrack.php`.
- Status workflow: Draft → Submitted → Processing → Achieved → Completed.
- Submission by the creator/responsible employee; review transitions by authorized reviewers; final completion requires `updates.complete`.
- Cancellation with mandatory reason and an authorized reopen action for cancelled or completed updates (reopened into Processing).
- Append-only status history with user, timestamps, previous/next status, previous/next percentage, and remarks.
- Update timeline on the update details page.
- Central `ProgressCalculationService` with two-decimal precision and unweighted average calculations.
- Automatic recalculation on update save/archive and milestone save/archive. Cancelled updates and cancelled/soft-deleted milestones do not contribute.
- Project and milestone detail pages display calculated progress; milestone details list associated updates.
- Role permissions extended with update assignment.

## Status-to-progress mapping

| Status | Progress |
|---|---:|
| Draft | 0% |
| Submitted | 25% |
| Processing | 50% |
| Achieved | 75% |
| Completed | 100% |

The mapping is defined in `config/projecttrack.php` under `update_statuses`.

## Calculation rules

- Milestone progress is the arithmetic mean of progress percentages for its non-cancelled, non-deleted updates. If there are no active updates, progress is `0.00%`.
- Project progress is the arithmetic mean of progress percentages for its non-cancelled, non-deleted milestones. A milestone with no active updates contributes `0.00%` to that average.
- No weights are applied.
- Cancelled updates are excluded regardless of their previous status/progress.
- Decimal values are stored to two places.

## Database changes

- `updates`
- `update_status_histories`
- `projects.progress_percentage`
- `milestones.progress_percentage`

## Routes

- `GET /updates` — update register.
- `/projects/{project}/milestones/{milestone}/updates` — nested update CRUD and workflow actions.

## Permissions

Existing update permissions remain in use. New `updates.assign` allows project managers to assign updates to other active employees. `updates.complete` controls the final Achieved → Completed transition. `updates.review` controls intermediate review, cancellation, and reopening.

## Upgrade

Back up the database and uploaded files. Then run:

```bash
composer install
php artisan migrate --force
php artisan db:seed --class=RolePermissionSeeder --force
php artisan optimize:clear
```

For existing deployments, run the permission seeder so the new `updates.assign` permission is registered and assigned.

## Verification status

PHP syntax checks are run across application, migration, route, seeder, and test files. Feature tests are included in `tests/Feature/UpdateProgressCalculationTest.php`. Runtime PHPUnit/database/browser execution requires Composer dependencies (`vendor/`) and should be run in the deployment/dev environment:

```bash
php artisan test --filter=UpdateProgressCalculationTest
php artisan test --filter=MilestoneManagementTest
```
