# Phase 5 — Project Updates and Progress History

## Delivered
- Project updates with Draft, Pending, Published and Rejected states.
- Progress, informational and general announcement update types.
- Optional category association and activity association; progress updates require an activity and an absolute proposed completion percentage before submission.
- Pending updates do not modify official activity completion. Direct activity editing no longer changes completion; all official completion changes must pass through publication so the audit history cannot be bypassed.
- Publishing is transaction-protected and locks the update and activity rows. The update's completion proposal is applied once and an immutable before/after history row is written in the same transaction.
- Unique `activity_progress_histories.project_update_id` prevents a second history application for the same update; `progress_applied_at` provides an additional idempotency guard.
- Unique `(project_update_id,event)` notification log records one publication notification intent per update. Actual mail delivery remains Phase 7.
- Private local-disk file attachments, up to 10 files per submission, 10 MB each; accepted types: PDF, JPG/JPEG, PNG, WEBP, DOC/DOCX, XLS/XLSX.
- Project-scoped composite foreign keys prevent attaching category/activity references from another project.
- Draft/rejected updates can be edited/deleted; pending updates can be published/rejected; published updates are immutable through this workflow.

## Routes
- `GET /admin/projects/{project}/updates`
- `GET|POST /admin/projects/{project}/updates/create` (GET create, POST store)
- `GET|PUT /admin/projects/{project}/updates/{update}/edit` (GET edit, PUT update)
- `POST .../{update}/submit|publish|reject`
- `GET /admin/projects/{project}/progress-history`
- `GET /admin/projects/{project}/updates/{update}/attachments/{attachment}` (authenticated download)

## Installation
```bash
php artisan migrate
php artisan optimize:clear
php artisan test --filter=ProjectUpdateTest
```

Attachments use the private `local` disk. Do not expose `storage/app/private` through the web server. Download is authorized through the authenticated, project-scoped route.

## Notification boundary
Phase 5 writes a unique pending notification log when publishing. SMTP, queued mail delivery, retries and failure handling are implemented in Phase 7; no email is sent by this phase.
