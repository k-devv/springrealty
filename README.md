# Spring Realty

Property showcase and private admin workspace for Spring Realty, focused on Tatu City developments in Kenya.

## Stack

- Laravel 13 / PHP 8.3+
- Blade, Tailwind CSS 4, Vite 8
- MySQL in production; SQLite in-memory for tests
- Laravel Socialite for Google sign-in

## Local development

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm run build
php artisan serve
```

The public site uses the existing CDN Tailwind setup. The admin workspace uses
its own Vite entry (`resources/css/admin.css` and `resources/js/admin.js`) and
defaults to a neutral dark theme.

## Tests

```bash
php artisan test --compact
```

Tests use an in-memory SQLite database and a fake image disk; they do not touch
production data or production uploads.

## Admin

- `/login` — sign in
- `/admin` — development-led admin workspace
- `/admin/developments` — development manager
- `/admin/properties?view=log` — newest edits in Nairobi time

Admin routes require an authenticated user with `is_admin = true`.

## Backend documentation

- [Architecture](docs/backend-architecture.md)
- [Image storage contract](docs/image-storage.md)
- [Operations and rollback](docs/operations.md)
- [Client admin guide](docs/admin-guide.md)

Production holds real client data. Read the operations guide and take a
verified backup before any deployment or migration.
