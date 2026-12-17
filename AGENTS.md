# Capell starter kit

Laravel app with Capell Core, Admin and Frontend pinned in `composer.json`/`composer.lock`. Never edit `vendor/`; extend Capell through its registries and makers.

- Set up or repair with `composer run setup`; it keeps the app key, admin credentials and content. Never run `migrate:fresh`.
- New project: `npm install`, then `php artisan capell:frontend-after-install --apply` (builds the stylesheet); run `npm run build` after changing theme templates.
- Serve on port 8000 (`APP_URL=http://localhost:8000`); other ports redirect. Admin is `/admin`; first admin password is in `storage/app/private/starter-admin-password`.
- Mail uses the `log` driver (`storage/logs/laravel.log`).
- Agent docs: https://docs.capell.app/llms.txt. Checks: `php artisan test`; `vendor/bin/pint --dirty`.
- Laravel conventions for this app (Boost guidelines): `docs/laravel-boost.md`.
