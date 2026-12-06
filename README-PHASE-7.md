# BNI ProjectTrack — Phase 7

Phase 7 adds queued email notifications to the project's designated Director when a project update is published.

## Install / upgrade

1. Back up the current Phase 6 source and database.
2. Extract this package over the Phase 6 project, preserving `.env` and uploaded private storage.
3. Run `composer install` if dependencies are not installed.
4. Run `php artisan migrate`.
5. Configure SMTP and `QUEUE_CONNECTION=database` in `.env` (see `docs/PHASE-7.md`).
6. Run `php artisan optimize:clear`.
7. Start a supervised worker: `php artisan queue:work database --queue=mail,default --tries=3 --timeout=90`.
8. Test publication, email delivery, notification attempts and retry behavior.

## Retry

`php artisan project-notifications:retry` requeues pending/failed notifications. Use `--id=123` for a single notification log.

## Important secure URL upgrade note

Existing secure report links created before Phase 7 need to be rotated once in the Admin project page. Phase 7 stores the generated token encrypted at rest in addition to its HMAC fingerprint so the email can include the current secure URL. Rotation revokes the old link.

See `docs/PHASE-7.md` for SMTP, worker, retry, status and secure-link details.
