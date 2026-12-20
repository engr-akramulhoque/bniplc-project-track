# Phase 08 — Central Document Management

## Scope delivered

Phase 08 adds a central private document registry to the cumulative Phase 01–07 BNI PLC ProjectTrack application.

- Multi-file upload (up to 10 files per request, 20 MB per file).
- Attachments associated with projects, milestones, updates and daily progress reports.
- Metadata: original filename, stored filename, MIME type, size, SHA-256 checksum, category, description, extension, uploader and timestamps.
- Private storage on Laravel's `local` disk (`storage/app/private`); no public storage URLs are generated.
- File validation by allowed extension/MIME validation and maximum size.
- Authenticated, parent-record-authorized download and safe inline preview (PDF, JPEG, PNG, WebP and plain text).
- Central document register with filename/description/category search and record-type/category filters.
- Version groups, sequential version numbers, current-version marker and prior-version retention.
- Per-document activity records for upload, new version, preview, download and deletion.
- Upload controls and current attachment lists on project, milestone, update and daily-report detail pages.
- Permission registry entries for document search, preview and version operations.

Existing phase-specific attachment tables and their legacy download routes are retained for backward compatibility. New Phase 08 uploads are stored in the central `documents` registry and exposed through the unified document register.

## Migration

`database/migrations/2026_12_17_000008_create_central_documents_tables.php`

Creates `documents` and `document_activities`. The migration uses a polymorphic owner relationship and stores versions as separate rows sharing a `document_group` UUID. It also imports existing project, milestone and daily-report attachment metadata into the unified register without moving or duplicating the underlying files. Existing project/milestone legacy files remain on their original public disk for backward compatibility; all new central uploads are stored on the private local disk. Existing daily-report files remain on their private local disk. Update attachments created from Phase 08 onward are stored directly in the central registry.

## Deployment

Back up the database and `storage/app/private` before upgrading. Then run:

```bash
composer install
php artisan migrate --force
php artisan db:seed --class=RolePermissionSeeder --force
php artisan optimize:clear
php artisan test --filter=CentralDocumentManagementTest
```

No `storage:link` is required for central documents because they remain on the private local disk and are served through authenticated controller actions.

## Security notes

- Owner records are restricted to the four supported model types; arbitrary morph classes are not accepted.
- Each upload, preview, download, history and delete operation is checked against the parent record's project visibility and document permissions.
- The register applies project visibility constraints before returning records.
- Inline preview is limited to a conservative allowlist; other supported file types must be downloaded.
- Filenames are treated as display metadata; server-generated storage paths are used.

## Verification status

PHP syntax and ZIP integrity are checked during packaging. PHPUnit/database runtime tests require Composer dependencies and should be run in the deployment/test environment.
