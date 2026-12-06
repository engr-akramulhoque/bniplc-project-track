# Phase 4 — Activity Management

**Project:** BNI ProjectTrack  
**Organization:** BNI PLC  
**Technology:** Laravel 13, PHP 8.3+, MySQL, Blade, Bootstrap 5.3  
**Base:** Phase 3 — Progress Category Management

## Scope delivered

- Project-specific activities nested under a progress category.
- Activity creation, editing and deletion.
- Activity name, description and display order.
- Individual activity weights (two decimal places).
- Activity completion percentage (0.00–100.00).
- Activity status: Not Started, In Progress, Completed and On Hold.
- Active activity allocation must equal exactly 100.00% within a category.
- Allocation is submitted as one batch; weights are never redistributed automatically.
- Active activities cannot be deleted. Deactivate first.
- Category deletion is blocked while it contains activities.
- Project/category/activity ownership is checked by nested route queries and a composite database foreign key.
- Category and overall project progress are calculated from active weighted records.

## Calculation rules

Category progress:

`SUM(activity weight × activity completion percentage) / 100`

Overall project progress:

`SUM(category weight × category progress) / 100`

Only active activities contribute to category progress. Only active categories contribute to overall project progress. Calculated values are rounded to two decimal places and are not manually editable.

## Activity status rules

- 0.00% completion → Not Started
- 0.01–99.99% completion → In Progress
- 100.00% completion → Completed
- On Hold is a separate status and preserves the completion percentage.

When completion is saved, the system derives Not Started, In Progress or Completed. On Hold can be selected explicitly.

## Allocation validation

- Each category has its own activity allocation.
- Active activity weights must total exactly 100.00%.
- A category that is active cannot be saved with zero active activities.
- Inactive categories can remain without active activities while being configured.
- Invalid allocation changes are rejected without partially saving any weights or activation flags.
- No automatic redistribution occurs.

## Routes

- `GET admin/projects/{project}/categories/{category}/activities`
- `GET admin/projects/{project}/categories/{category}/activities/create`
- `POST admin/projects/{project}/categories/{category}/activities`
- `GET admin/projects/{project}/categories/{category}/activities/{activity}/edit`
- `PUT admin/projects/{project}/categories/{category}/activities/{activity}`
- `DELETE admin/projects/{project}/categories/{category}/activities/{activity}`
- `PUT admin/projects/{project}/categories/{category}/activities-allocation`

All routes remain inside the existing authenticated administrator route group.

## Database

New table: `project_activities`

Important columns: `project_id`, `project_progress_id`, `name`, `description`, `weight`, `completion_percentage`, `status`, `sort_order`, `is_active`.

A composite foreign key ensures the referenced category belongs to the same project as the activity.

## Installation

```bash
php artisan migrate
php artisan optimize:clear
php artisan test --filter=ProjectActivityTest
```

Run the complete suite with `php artisan test`.
