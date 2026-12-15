# Programmēšanas kluba biedru portāls (Laravel + PostgreSQL)

Members & events portal for a programming club (600 members, 5 admins, limited seats).
Overlay files for a fresh **Laravel 11 or 12** project (PHP 8.2+).

## Setup

```bash
composer create-project laravel/laravel code-club
cp -r <this-folder>/* code-club/        # overwrites routes/web.php, routes/console.php, config/auth.php, DatabaseSeeder
cd code-club
rm database/migrations/0001_01_01_*      # default users/cache/jobs migrations are not needed
```

`.env`:

```
APP_NAME="Programmēšanas kluba biedru portāls"
APP_TIMEZONE=Europe/Riga
APP_LOCALE=lv
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=code_club
DB_USERNAME=postgres
DB_PASSWORD=your_password
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

```bash
psql -U postgres -c "CREATE DATABASE code_club;"
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Open http://127.0.0.1:8000. Demo logins (shown on the login page while `APP_DEBUG=true`):

| Role | E-mail | Password |
|---|---|---|
| Member | biedrs7@codeclub.lv | parole123 |
| Superadmin | ilze@codeclub.lv | admin123 |
| Editor | peteris@codeclub.lv | admin123 |
| Viewer (read-only) | gatis@codeclub.lv | admin123 |
