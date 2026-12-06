# Phase 9 — Testing, Security and Quality Assurance

The Phase 9 test suite covers:

| Area | Coverage |
|---|---|
| Project CRUD | Create, update, archive/soft-delete |
| Categories and activities | Project scoping, exact 100% allocations, status and edit rules |
| Progress calculation | Weighted category and project progress |
| Progress history | Publication creates one history record; repeat publication does not duplicate it |
| Update workflow | Draft, pending, publish, reject and announcement behavior |
| Director portal | Read-only report, published-only content, archived project denial |
| Secure links | Token validation, expiry, revocation and rotation |
| Attachments | Private storage, admin download and Director published-only access |
| Notifications | Queue dispatch, successful send, failed attempt and retry |
| Data isolation | Nested category/update/attachment records cannot cross project boundaries |
| Dashboard | Statistics, search and status filtering |
| Seed data | Role/user/project seeding and valid weighted allocations |

Run `php artisan test` after `composer install`. Automated test execution was not available in the packaging environment because the Composer executable and Laravel vendor dependencies were absent.
