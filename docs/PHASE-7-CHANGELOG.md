# Phase 7 Changelog

- Added queued Director update notification job and HTML email template.
- Added delivery status, report URL, queue/attempt/failure timestamps to notification logs and a detailed notification-attempt history table.
- Added retry command for pending and failed notification logs.
- Dispatch now occurs after the project update publication transaction commits.
- Added encrypted-at-rest storage for secure report bearer tokens so notification emails can include the current report URL while HMAC validation remains in place.
- Added feature tests for queue dispatch idempotency, email delivery logging and encrypted secure-link retrieval.
