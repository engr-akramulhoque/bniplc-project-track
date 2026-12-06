# BNI ProjectTrack — Phase 6

Phase 6 adds Project Milestone Management and the read-only Director Reporting Portal.

## Install

1. Back up your Phase 5 project and database.
2. Extract this package over the Phase 5 source, preserving `.env` and uploaded private storage.
3. Run `composer install` if dependencies are not installed.
4. Run `php artisan migrate`.
5. Run `php artisan optimize:clear`.
6. Run `php artisan test --filter=ProjectMilestoneTest` and `php artisan test --filter=DirectorReportTest`.

## Admin navigation

Open **Projects → Select Project → Milestones** to manage milestones. Project details also link to the Director report URL.

## Director portal

`PROJECT_REPORT_SECURE_URL=false`: `/project-report/{project-slug}` is public. Anyone with the URL can view the report.

`PROJECT_REPORT_SECURE_URL=true`: `/project-report/{secret-token}` requires the active, unexpired token created by the existing report-link rotation function. Token plaintext is shown only when generated; rotate the token to revoke the previous one.

The Director portal is read-only and displays published updates only. Published attachments are streamed through project-scoped download routes while remaining in private storage.

See `docs/PHASE-6.md` for route details and security notes.
