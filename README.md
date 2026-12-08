# BNI ProjectTrack

BNI PLC Project Monitoring & Reporting System.

## Technology foundation

- Laravel 13
- PHP 8.3+
- Jetstream / Fortify authentication
- Spatie Laravel Permission
- Bootstrap 5.3 admin interface
- MySQL (recommended for local and production environments)

## Phase 1 setup

1. Install PHP 8.3+, Composer, Node.js and MySQL.
2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Create the environment file and application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Create a MySQL database named `bni_project_track`, then update `DB_*` values in `.env`.
5. Run database migrations and seed the Admin role:

   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. Create the first administrator:

   ```bash
   php artisan bni:admin:create
   ```

   The command prompts for the name, email and password. Use a strong unique password.

7. Start the application:

   ```bash
   php artisan serve
   ```

   Open `http://127.0.0.1:8000/login`.

## Authentication notes

- Jetstream and Fortify remain responsible for login, password reset, profile and account security.
- Public self-registration is disabled. Create administrator accounts with `php artisan bni:admin:create`.
- The existing Jetstream authentication screens are retained. The authenticated admin dashboard uses Bootstrap 5.3.
- Email verification is not enabled in this starter configuration. It can be enabled when SMTP is configured.

## Project reporting configuration

`config/project-reporting.php` contains the global reporting URL mode, attachment defaults, progress precision and notification defaults.

```env
PROJECT_REPORT_SECURE_URL=false
```

Public mode uses project slugs and is genuinely public. Secure mode will use a revocable bearer-token URL:

```env
PROJECT_REPORT_SECURE_URL=true
```

After changing environment configuration, run:

```bash
php artisan config:clear
```

Do not put confidential documents in the public attachment disk.

## Frontend assets

The Bootstrap admin shell currently loads Bootstrap 5.3.3 and Bootstrap Icons from jsDelivr CDN. Jetstream's existing frontend build remains in place for authentication screens. A network connection is required to load the CDN assets.

## Current phase

Phase 7 includes the Phase 6 Director reporting portal and automated queued Director email notifications. See `README-PHASE-7.md` and `docs/PHASE-7.md` for SMTP, queue worker, retry and secure-link upgrade instructions.

## Phase 2: Project management

After running the Phase 1 setup and migrations, run the new migration:

```bash
php artisan migrate
```

Open **Admin → Projects** or visit `/admin/projects` after signing in.

Project fields include:
- Unique project code, project name and location
- Project description and lifecycle status
- One Director name and one Director email per project
- Start date and expected completion date
- Automatically generated unique project slug
- Project-specific Director report URL preview

Project records use soft deletes so historical records can be retained as later reporting modules are developed.

### Reporting URL mode

- Public mode (`PROJECT_REPORT_SECURE_URL=false`) previews `/project-report/{project-slug}`.
- Secure mode (`PROJECT_REPORT_SECURE_URL=true`) creates a cryptographically random bearer token. The token is validated by keyed HMAC fingerprint and stored encrypted at rest for authorized report-link reuse. Rotating the link invalidates the previous token.
- The Director portal is available from Phase 6. Phase 7 notifications include the current Director report URL in the publication email.

After changing the global URL mode, clear cached configuration:

```bash
php artisan config:clear
```


## Phase 3: Progress category management

Run the Phase 3 migration:

```bash
php artisan migrate
```

Open a project from **Admin → Projects**, then choose **Categories**.

Categories are created inactive with a weight of `0.00%`. Use the **Weight allocation** section to set category weights and activation states in one operation. The save is accepted only when the combined weight of active categories equals exactly `100.00%`. The system never redistributes weights automatically. Active categories cannot be deleted; deactivate them through allocation before deleting.

See `docs/PHASE-3.md` for implementation details and test coverage.


## Phase 4: Activity management

Run the Phase 4 migration:

```bash
php artisan migrate
```

Open **Admin → Projects → Categories**, then choose **Activities** beside a category. Activities are created inactive with `0.00%` completion. Set the active activity weights in the category's **Activity weight allocation** section; active activity weights must total exactly `100.00%` within that category. No weights are automatically redistributed.

Edit an activity to update its descriptive details and status only. Official completion percentage is changed exclusively through a submitted and approved project update. The system derives the activity status from approved completion; On Hold can be selected separately and does not reset completion. Category progress and overall project progress are calculated automatically from active weighted records. Active activities must be deactivated before deletion, and a category containing activities cannot be deleted.

See `docs/PHASE-4.md` for calculation rules, routes and implementation details.


## Phase 7: Director email notifications

When an update is published, BNI ProjectTrack records a unique notification outbox row and queues an email to the project's Director. The email contains project and update information plus the Director report URL. Mail delivery is isolated from the publication transaction.

Configure SMTP and start a supervised database queue worker before production use. Failed or pending notifications can be retried from the Project Updates list or with `php artisan project-notifications:retry`. See `docs/PHASE-7.md` for the complete setup and operational instructions.


## Phase 9 — Testing, Security and Quality Assurance

See [README-PHASE-9.md](README-PHASE-9.md) and [docs/PHASE-9.md](docs/PHASE-9.md) for the test coverage, seed accounts, setup commands and production security checklist.

Run the complete automated suite with `php artisan test` after installing Composer dependencies.

## Central project welcome page

The public root page (`/`) is the responsive BNI PLC Project Welcome & Overview page. It displays project statistics, progress charts, project cards, milestones, category progress and published updates. Public Director Details / Archive links are shown when public-slug reporting is enabled. The authenticated administration dashboard remains at `/dashboard`. See `docs/PROJECT-WELCOME-PAGE.md` for public/secure link behavior.


## Hybrid milestone workflow (December 2026)

Milestones support two types:

- **Activity-linked:** select an active activity in the same project. Milestone completion and status are derived from that activity's official approved progress; no milestone-specific approval or manual completion field is used.
- **Standalone:** create a milestone without an activity. Add progress updates from its details page; draft and pending updates do not change completion. Only approved updates set the official completion. Evidence files are stored on the private `local` disk and downloaded through authenticated routes.

The migration `2026_12_08_000001_add_hybrid_milestone_workflow.php` adds the type/activity relationship and standalone milestone update/evidence tables without deleting existing milestone rows. Run `php artisan migrate` during deployment. Published/approved milestone updates cannot be edited or deleted; draft and rejected records can be edited or deleted.

## Administrator quick guide

1. Create a project from **Projects** and set its lifecycle dates/status.
2. Open a project, create its categories, then configure active category weights to total exactly 100%.
3. Create activities inside each category and configure active activity weights to total exactly 100% per category. Activity completion is changed only by a progress update.
4. Create a project update, attach evidence if needed, submit it, then have an authorized reviewer approve or reject it. Approval applies activity progress once and records history.
5. Create milestones as either activity-linked or standalone. Standalone milestone progress follows its own draft → pending → approved/rejected workflow.
6. Use the project overview and dashboard to monitor weighted progress. Public Director pages show published project updates and approved progress only.


## December 2026 implementation and QA notes

See [docs/IMPLEMENTATION-DEC-2026.md](docs/IMPLEMENTATION-DEC-2026.md) for the hybrid milestone architecture, permission and user administration changes, migration notes, deployment commands and known gaps. See [TESTING-REPORT.md](TESTING-REPORT.md) for the exact tests that were and were not executable in the packaging environment.
