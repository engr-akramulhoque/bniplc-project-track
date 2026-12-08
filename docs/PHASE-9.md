# Phase 9 — Testing, Security and Quality Assurance

The feature suite covers the following areas:

| Area | Coverage |
|---|---|
| Project CRUD | Create, update, archive/soft-delete |
| Categories and activities | Project scoping, exact 100% allocations, activity completion edit rules |
| Progress calculation | Weighted category and project progress |
| Progress history | Publication creates one history record; repeated publication does not duplicate it |
| Update workflow | Draft, pending, publish, reject and announcement behavior |
| Director portal | Read-only report, published-only content, archived project denial |
| Secure links | Token validation, expiry, revocation and rotation |
| Attachments | Private storage, admin download and Director published-only access |
| Notifications | Queue dispatch, successful send, failed attempt and retry |
| Data isolation | Nested category/update/attachment records cannot cross project boundaries |
| Dashboard | Statistics, search and status filtering |
| Authorization | Role permission checks, direct route protection and inactive account denial |
| Hybrid milestones | Activity-linked derived progress and standalone approval workflow |
| Seed safety | Default seeder creates roles/permissions only; no predictable demo credentials or sample progress |

Run the automated suite after installing dependencies:

```bash
composer install
php artisan test
```

The packaging environment did not include Composer, `vendor/`, or the SQLite PDO extension. Consequently, automated tests and database migrations were not executed during this package build. See `TESTING-REPORT.md` for the precise validation status and deployment verification commands.
