# Project Guidelines

## Project

This is a Laravel 13 application running on PHP 8.3.

## Common Commands

- Run tests: `php artisan test`
- Format PHP code: `vendor\bin\pint --dirty`
- Run migrations: `php artisan migrate`
- Refresh migrations with seeders: `php artisan migrate:refresh --seed`
- Start local server: `php artisan serve`

## Database

- Current application schema is documented in `Database.md`.
- Migrations use UUID primary keys for application tables.
- The project currently targets MySQL through `.env`.
- Keep real foreign key constraints in migrations so tools such as Navicat can display relationships.

## Coding Rules

- Follow existing Laravel conventions and keep code changes scoped.
- Use Eloquent relationships in models when adding foreign keys.
- Use Laravel schema builder APIs for migrations.
- Run Pint after PHP changes.
- Do not commit generated cache files.

## Verification

After changing migrations, models, factories, or seeders, run:

```bash
vendor\bin\pint --dirty
php artisan test
```

When migration behavior is changed, also run migration verification on a disposable database before applying it to shared data.
