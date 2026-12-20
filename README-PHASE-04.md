# BNI PLC ProjectTrack — Phase 04

## Project Management

Phase 04 adds project administration to the existing Phase 01–03 Laravel application.

### Included
- Project CRUD with soft-delete/archive behavior.
- Automatically generated unique project codes (`BNI-PRJ-YYYY-XXXXXX`) and reference numbers (`BNI/PRJ/YYYY/XXXXXXXX`) when no reference is supplied.
- Category, description, dates, department, manager, team and status fields.
- Project statuses: Planning, Active, On Hold, Completed and Cancelled.
- Multiple employee team assignments.
- Project cover image uploads.
- Project document upload, download and deletion with permission checks.
- Project activity history for creation, edits, team assignment, document operations and archive.
- Search and filtering by name/code/reference, status, department and category.
- Project access policies for administrators, directors, department heads, project managers and assigned team members.
- Permission-aware Projects navigation link.

### Upgrade
Back up the Phase 03 database, deploy this source over the existing project, then run:

```bash
composer install
php artisan migrate --seed
php artisan storage:link
php artisan optimize:clear
```

Ensure the `public` filesystem disk is writable. Project cover images and documents are stored under `storage/app/public/projects`.

### Authorization behavior
- Super Administrator/System Administrator and Director can view all projects (subject to seeded permissions).
- Department Heads can view projects assigned to their department.
- Project Managers can view projects they manage or belong to as a team member.
- Employees can view projects to which they are assigned as team members.
- Project editing is limited to users with project update/manage permission and appropriate manager/admin scope.
- Document operations require the corresponding `documents.*` permission.

### Verification
PHP syntax and ZIP integrity checks are run at packaging time. Database migrations, Composer dependency resolution, browser rendering and PHPUnit require a configured Laravel runtime and must be run in the deployment environment.
