# BNI ProjectTrack — Phase 5

This package continues from the Phase 4 source and adds the Project Updates and Progress History module.

See `docs/PHASE-5.md` for scope, routes, workflow rules, attachment storage and installation instructions.

Quick start:

```bash
composer install
php artisan migrate
php artisan optimize:clear
php artisan test --filter=ProjectUpdateTest
```

Keep the `.env` file from your existing installation. Do not replace production environment values with sample values.
