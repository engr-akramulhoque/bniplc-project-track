# Phase 6 — Milestones and Director Reporting Portal

## Delivered

- Project-specific milestone CRUD with title, description, target date, completed date, status and display order.
- Milestone statuses: Planned, In Progress, Completed, Delayed and On Hold.
- Read-only Director report with project information, overall weighted progress, active category and activity progress, milestones and latest five published updates.
- Published update archive with pagination and individual published update details.
- Public download endpoint for attachments belonging only to published updates; files remain on the private local disk and are streamed through a project-scoped controller.
- Global public-slug and secure bearer-token modes, following `PROJECT_REPORT_SECURE_URL` and the existing Phase 2 token fingerprint service.
- Secure tokens are HMAC-fingerprinted in the database, checked for active state and expiration, and last access is recorded.
- Archived projects, unpublished updates, cross-project updates and cross-project attachments are not exposed.
- Director routes are outside the authenticated admin middleware and expose GET-only pages/downloads; no Director write routes are provided.

## Routes

Admin (authenticated):
- `GET /admin/projects/{project}/milestones`
- `GET /admin/projects/{project}/milestones/create`
- `POST /admin/projects/{project}/milestones`
- `GET /admin/projects/{project}/milestones/{milestone}/edit`
- `PUT /admin/projects/{project}/milestones/{milestone}`
- `DELETE /admin/projects/{project}/milestones/{milestone}`

Director (read-only):
- `GET /project-report/{slug-or-token}`
- `GET /project-report/{slug-or-token}/updates`
- `GET /project-report/{slug-or-token}/updates/{published-update-id}`
- `GET /project-report/{slug-or-token}/attachments/{published-attachment-id}`

The identifier is a project slug when `PROJECT_REPORT_SECURE_URL=false`, and a bearer token when it is `true`.

## Installation

```bash
php artisan migrate
php artisan optimize:clear
php artisan test --filter=ProjectMilestoneTest
php artisan test --filter=DirectorReportTest
```

## Security and visibility notes

- Public-slug mode is intentionally public: anyone who knows or discovers the URL can read the project report and published attachments. Do not publish confidential information or documents.
- Secure mode protects the report using the existing random token URL. Keep the token private; rotate it to revoke the previous token.
- Only published updates and their attachments are visible. Draft, pending and rejected updates are excluded.
- The Director portal is read-only. Milestone editing, update authoring and publication remain in the authenticated administration area.
- Attachments are stored on the private local disk and downloaded through a controller that verifies project ownership and publication status.

## Testing boundary

Feature tests cover milestone management, project scoping, public report visibility, published update visibility, archived-project rejection and secure token validation. Run tests in the target environment after installing Composer dependencies. SMTP remains Phase 7.
