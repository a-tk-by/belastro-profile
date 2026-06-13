# Central User Management Service (Laravel)

This repository contains a Laravel-based central user management service.

Features:
- User registration (nickname / email / phone) — email required.
- Profile editing (real name, bio, contact, note).
- Authentication using nickname, email or phone.
- Password recovery (via admin UI placeholder / instructions).
- Roles: owner, admin, user, untrusted.
- Admin features: list users, promote/demote, ban/unban, reset password.
- OAuth2 support via Laravel Passport (instructions included).
- Server-side Blade views only (no client JS frameworks).

Setup (overview):

1. Install dependencies:

```bash
composer install
```

2. Copy env and configure DB in `.env`:

```bash
cp .env.example .env
php artisan key:generate
```

3. Run migrations:

```bash
php artisan migrate
```

4. Install Passport for OAuth2:

```bash
composer require laravel/passport
php artisan vendor:publish --tag=passport-config
php artisan passport:install
```

5. Start server:

```bash
php artisan serve
```

Notes:
- This scaffold provides the core models, controllers, routes and Blade views. You should run the Passport installation and follow the Laravel docs to complete OAuth configuration.
- Adjust migrations and fields as your profile field list changes later.
