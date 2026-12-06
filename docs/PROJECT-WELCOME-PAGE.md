# BNI ProjectTrack — Public Project Welcome Page

## Purpose

The root URL (`/`) now renders a public, responsive BNI PLC project welcome page based on the supplied `index-v2(1).html` design. It does not redirect guests to login or authenticated users to the admin dashboard. The administration dashboard remains separately available at `/dashboard` behind authentication.

## Page contents

- BNI PLC navy header, teal progress accents, gold highlights and responsive light layout.
- Project summary cards: total, active, completed and on-hold.
- Weighted project completion chart and project-status doughnut chart.
- Search by project name, code or location, plus lifecycle status filtering.
- Project overview cards with project code, name, location, Director name, target completion date and calculated progress.
- Actual development milestones and their current status/target dates.
- Category-wise weighted progress from active categories and activities.
- Latest three published updates for each project.
- Director Details and Director Archive links in public report mode.
- Responsive layouts for desktop, tablet and mobile.
- Admin Login link for guests and Admin Dashboard shortcut for authenticated administrators.

## Public and secure Director links

With `PROJECT_REPORT_SECURE_URL=false`, the welcome page lists the public slug-based Director Details and Archive links.

With `PROJECT_REPORT_SECURE_URL=true`, the welcome page intentionally does not display bearer-token URLs. Publishing those tokens on a public landing page would defeat the purpose of secure links. In secure mode, administrators must distribute the generated Director links privately from the administration area.

## Data and business rules

- Archived projects are excluded from public project listing and summary statistics.
- Progress values use the existing weighted calculation accessors; no progress percentage is manually entered or duplicated.
- Only active categories and activities contribute to category and project progress.
- Only published updates are shown. Draft, pending and rejected updates remain private to administration.
- No database migration is required.

## Routes

- `/` — public welcome page; no authentication redirect.
- `/login` — administrator login.
- `/dashboard` — authenticated administration dashboard.
- `/admin/projects` — authenticated project management.
- `/project-report/{identifier}` — configured Director Details route.
- `/project-report/{identifier}/updates` — configured Director Archive route.

## Updated files

- `app/Http/Controllers/WelcomeController.php`
- `routes/web.php`
- `resources/views/welcome.blade.php`
- `tests/Feature/PublicWelcomePageTest.php`
- `docs/PROJECT-WELCOME-PAGE.md`
- `README.md`

## Validation

The new controller and feature test pass PHP syntax checks. The full PHP source tree and ZIP integrity are checked during packaging. Laravel feature tests require Composer dependencies (`vendor/`), which are not bundled in the source ZIP; run `composer install` followed by `php artisan test` in the target environment.
