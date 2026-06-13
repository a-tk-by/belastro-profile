# Docker development (profile folder)

This folder contains Docker configuration to run the Central User Service locally using PHP 8.5, Nginx and MySQL.

Key points:
- PHP image: `php:8.5-fpm`
- Nginx serves static/Blade pages and forwards PHP to `app` service.
- MySQL data directory is bind-mounted to `./docker/mysql/data` to persist DB files on the host and avoid accidental data loss.

Quick start:

```bash
docker compose up -d --build
```

Notes:
- The compose `db` service maps MySQL data to `profile/docker/mysql/data` on the host. Back this directory up as needed.
- Application code is mounted into the `app` container from the project root (parent folder of `profile`).
- After containers are running, run migrations and install Passport keys from the `app` container:

```bash
docker compose exec app bash
composer install
php artisan key:generate
php artisan migrate
composer require laravel/passport
php artisan passport:install
exit
```

Access the app at http://localhost:8080

