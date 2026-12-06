# BNI ProjectTrack — Phase 3\n\n**Implementation status: Implemented in this package.**

## Progress Category Management

Phase 3 adds project-specific progress categories using the existing Laravel 13, PHP 8.3+, MySQL, Blade and Bootstrap 5.3 stack.

### Implemented features

- Create and edit project-specific category names and descriptions.
- Configure category display order.
- Store category weights to two decimal places.
- Activate and deactivate categories through a single allocation form.
- Require the sum of active category weights to equal exactly 100.00%.
- Save all allocation changes atomically; no automatic redistribution occurs.
- Create new categories as inactive with a weight of 0.00%.
- Prevent deletion of active categories.
- Allow deletion of inactive categories.
- Scope category reads and writes through the owning project relationship.
- Lock the project and category rows during allocation writes to reduce concurrent allocation conflicts.

### Allocation workflow

1. Open a project and select **Categories**.
2. Create all required categories. New categories remain inactive.
3. Open **Weight allocation** on the category directory.
4. Enter each category's weight and select which categories are active.
5. Save the allocation. The request is rejected unless active weights total exactly 100.00%.

This batch allocation workflow is intentional: it allows administrators to change multiple weights and activation states in one operation without temporarily persisting an invalid total.

### Database

Migration: `2026_12_05_000003_create_project_progress_table.php`

Table: `project_progress`

Fields:
- `id`
- `project_id` — foreign key to `projects`
- `name`
- `description`
- `weight` — `DECIMAL(5,2)`, default `0.00`
- `sort_order`
- `is_active`
- timestamps

A unique constraint prevents duplicate category names within the same project.

### Routes

- `GET admin/projects/{project}/categories`
- `GET admin/projects/{project}/categories/create`
- `POST admin/projects/{project}/categories`
- `GET admin/projects/{project}/categories/{category}/edit`
- `PUT admin/projects/{project}/categories/{category}`
- `DELETE admin/projects/{project}/categories/{category}`
- `PUT admin/projects/{project}/categories-allocation`

All routes remain inside the existing authenticated and verified administrator route group.

### Tests

Feature tests cover:
- New categories default to inactive and zero weight.
- Active category weights must total exactly 100.00%.
- Valid allocations are saved without redistribution.
- Active categories cannot be deleted.
- Categories cannot be accessed through another project's URL.

Run:

```bash
php artisan migrate
php artisan test --filter=ProjectProgressCategoryTest
```

### Phase boundary

Activity creation, activity weights, completion percentages and project progress calculations remain in Phase 4. Phase 3 does not calculate overall project progress.
