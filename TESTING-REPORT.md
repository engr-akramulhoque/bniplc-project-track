# Testing Report — BNI PLC Project Monitoring System

## Executed successfully in the supplied packaging environment

- [x] ZIP archive extracted and source tree inspected.
- [x] PHP syntax validation (`php -l`) across application, bootstrap, configuration, migrations, routes and test files.
- [x] New migration, models, controllers, middleware, route declarations, Blade templates and feature tests included in the source tree.
- [x] No `.env` file or private key was present in the source package.
- [x] Source ZIP integrity verified during final packaging.

## Added / updated automated test coverage (not executed here)

- [ ] Activity-linked milestone progress follows linked activity completion.
- [ ] Standalone milestone draft and pending updates do not affect official completion.
- [ ] Standalone milestone approval applies progress once; repeated approval is denied.
- [ ] Milestone submission/approval/completion email jobs are queued once and failed notifications can be retried.
- [ ] Cross-project activity links are rejected.
- [ ] Viewer can read project pages but cannot create or modify projects.
- [ ] Inactive accounts cannot access authenticated application routes.
- [ ] Existing project, activity, category, project-update, notification, attachment, dashboard, Director portal and authentication tests.

## Not executed / environment limitations

The source ZIP does not include Composer's `vendor/` directory. Composer is not installed in the packaging environment, and PHP does not have the SQLite PDO extension. Therefore the following were not run and must not be considered passed:

- `php artisan route:list`
- `php artisan migrate` / migration rollback verification
- `php artisan test` / PHPUnit feature tests
- Database-backed project and milestone workflows
- Queue dispatch, SMTP delivery and retry verification
- Frontend asset compilation (`npm ci && npm run build`; `node_modules` is absent)
- Manual desktop/tablet/Android/iOS browser testing

## Required deployment verification

Run in a fully provisioned staging environment with the target PHP extensions, Composer dependencies, database, storage and mail configuration:

```bash
composer install
php artisan migrate --force
php artisan route:list
php artisan test
npm ci
npm run build
```

Then perform manual browser checks for Admin, Project Manager and Viewer roles, direct URL authorization, public Director data filtering, attachment access, notification delivery, and responsive layouts before production release.
