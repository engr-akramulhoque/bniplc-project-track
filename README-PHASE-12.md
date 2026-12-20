# Phase 12 — Reports & Analytics

## Delivered
- Central reporting workspace with ten report types: overall project progress, project, milestone, update status, daily progress, overdue milestones, deadline extensions, director feedback, user activity, and document activity.
- Shared project/date filters and update-status filter.
- Project visibility scoping is applied to report queries; audit-oriented user/document activity reports additionally require audit/document-management privileges.
- PDF export generated as a dependency-free, multi-page PDF using standard Helvetica.
- Excel-compatible SpreadsheetML `.xls` export and UTF-8 CSV export.
- Browser print layout with print action.
- Navigation link and report/export permission middleware.

## Deployment
No new Composer package or database migration is required. Run the normal application deployment commands and ensure the existing `reports.view`, `reports.export`, `audit_logs.view`, and `documents.manage` permissions have been seeded.

## Notes
- User activity aggregates project, milestone, update-status, and daily-report history records. Document activity is available as a separate report.
- Exports use the same filters and authorization scope as the on-screen report.
- PDF output uses ASCII transliteration for broad compatibility with the built-in Helvetica font; source data remains unchanged in the application and Excel/CSV exports.
