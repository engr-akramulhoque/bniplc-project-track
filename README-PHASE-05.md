# BNI PLC ProjectTrack — Phase 05: Milestone Management

This phase extends the existing Phase 04 Laravel application with milestone management under individual projects.

## Included

- Milestone create, view, edit, and soft-archive operations.
- Unique generated milestone codes in the `BNI-MST-YYYY-XXXXXX` format.
- Project association and project-policy-aware access checks.
- Description, start date, original deadline, current approved deadline, responsible employee, and status.
- Global milestone register with search, project/status filters, and overdue-only filtering.
- Milestone details with project context, responsible employee, documents, and activity history.
- Milestone document upload/download/delete using the existing document permissions.
- Milestone activity entries mirrored into the parent project's activity history.
- Overdue query and model detection based on the current approved deadline; completed and cancelled milestones are excluded.
- A prepared `updates()` relationship integration point for Phase 06.

## Milestone statuses

- `not_started`
- `in_progress`
- `completed`
- `on_hold`
- `cancelled`

## Deadline handling

`original_deadline` is the baseline date and is never overwritten by general milestone edits. `current_approved_deadline` defaults to the original deadline when a milestone is created without a separately supplied approved date. Both deadline fields are read-only in the general edit screen. The later deadline-extension approval workflow should update `current_approved_deadline` and preserve the original baseline.

Overdue means the current approved deadline is earlier than today and the milestone is not completed or cancelled. A missing approved deadline is not considered overdue.

## Routes

- `GET /milestones` — accessible milestone register.
- `GET /projects/{project}/milestones/create` — create form.
- `POST /projects/{project}/milestones` — create milestone.
- `GET /projects/{project}/milestones/{milestone}` — details.
- `GET /projects/{project}/milestones/{milestone}/edit` — edit form.
- `PUT /projects/{project}/milestones/{milestone}` — update details/status/responsible person.
- `DELETE /projects/{project}/milestones/{milestone}` — soft archive.
- Nested document routes for upload, download, and delete.

Nested routes use scoped model binding so a milestone/document cannot be accessed through a different project URL.

## Database

The new migration creates:

- `milestones`
- `milestone_documents`
- `milestone_activities`

The migration adds no destructive changes to existing Phase 01–04 tables. One new permission, `milestones.assign`, is registered and assigned to the Project Manager role. Run the role/permission seeder again to register it.

## Upgrade

Back up the database and extract this project over the existing Phase 04 application, preserving `.env` and uploaded storage files. Then run:

```bash
composer install
php artisan migrate --seed
php artisan storage:link
php artisan optimize:clear
```

If the role/permission seeder is not run as part of the deployment, run:

```bash
php artisan db:seed --class=RolePermissionSeeder
```

Ensure `storage` is writable by the web server. Milestone documents use Laravel's `public` storage disk, consistent with the existing project document module.

## Validation notes

PHP syntax checks and ZIP integrity are run during packaging. PHPUnit, migrations, database behavior, and browser rendering must be executed in an environment with Composer dependencies and a configured MySQL database. The build environment used to prepare this archive does not have Composer installed, so runtime tests cannot be claimed as passed.
