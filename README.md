# Shelfmark — PHP Reading & Book Tracker

Shelfmark is a beginner-friendly, hostable PHP web application built around the micro-framework architecture from *PHP For Beginners (2023 Edition)*. It tracks books across three shelves (`Want to Read`, `Reading`, `Finished`), supports ratings, search, and reading notes, and runs zero-config on SQLite locally while switching seamlessly to MySQL in production.

---

## Quick Start (Local)

Requirements: PHP 8.3+ (with `pdo_sqlite` or `pdo_mysql`) and Composer.

```bash
composer install
composer start
```

Open `http://localhost:8000` in your browser. On the first request, `Core\DatabaseSeeder` automatically creates `storage/database.sqlite` and seeds a demo account:

- **Email:** `demo@readingroom.app`
- **Password:** `password123`

Run the unit test suite anytime:

```bash
composer test
```

---

## How to Explain This Project (Course Concept Map)

Use this breakdown when walking someone through the codebase from top to bottom:

| Course Topic | Where It Lives | How to Explain It |
| --- | --- | --- |
| **Front Controller & Document Root** | `public/index.php`, `public/.htaccess` | Only `public/` is exposed to the web server. Every request enters `public/index.php` so configuration, sessions, and routing cannot be bypassed. |
| **Custom Router & Method Spoofing** | `Core/Router.php`, `routes.php` | Maps URIs (`GET /books`, `PATCH /book`, `DELETE /book`) to controllers. HTML forms only support `GET`/`POST`, so edit/delete forms include a hidden `_method` input. |
| **Middleware (`auth` / `guest`)** | `Core/Middleware/` | Runs before a controller to block guests from `/books` (`Auth`) or redirect signed-in users away from `/login` (`Guest`). |
| **Service Container** | `Core/Container.php`, `Core/App.php`, `bootstrap.php` | Binds `Core\Database` in one place so controllers call `App::resolve(Database::class)` instead of duplicating PDO connection logic. |
| **PDO & SQL Injection Defense** | `Core/Database.php`, `database/schema.*.sql` | Wraps PDO with `ERRMODE_EXCEPTION` and `EMULATE_PREPARES = false`. All queries pass `:named` parameters to `prepare()` / `execute()` so user input is never concatenated into SQL. |
| **Authorization & XSS Defense** | `Core/functions.php`, `Http/Controllers/books/*.php` | `authorize((int) $book['user_id'] === current_user_id())` returns HTTP 403 if someone guesses another user's book ID. `e()` escapes every dynamic string rendered in HTML. |
| **Form Objects, PRG & Session Flashing** | `Http/Forms/*.php`, `Core/ValidationException.php`, `Core/Session.php` | Form classes validate inputs and throw `ValidationException`. `public/index.php` catches it, flashes `errors` and safe `old` input (excluding passwords), redirects (`302`), and clears flash data at request end. |
| **Authentication & Bcrypt Hashing** | `Core/Authenticator.php`, `Http/Controllers/registration/`, `Http/Controllers/session/` | Passwords are stored with `password_hash(..., PASSWORD_BCRYPT)` and checked via `password_verify()`. Login calls `session_regenerate_id(true)` and logout clears the session cookie. |
| **CSRF Protection** | `csrf_field()`, `verify_csrf()` in `Core/functions.php` | Every `POST`, `PATCH`, and `DELETE` form includes a hidden per-session `_csrf` token verified with `hash_equals()` inside `Core\Router`. |
| **Composer Autoloading & Pest** | `composer.json`, `tests/Unit/` | PSR-4 autoloads `Core\` and `Http\` automatically without manual `require` chains, and Pest runs unit tests for `Validator` and `Container`. |

---

## Hosting on Modern Cloud PaaS (Railway, Render, Fly.io)

This repository includes a production `Dockerfile` (`php:8.4-apache` + `pdo_sqlite` + `pdo_mysql` + `mod_rewrite`) and `docker/start.sh`, which binds Apache dynamically to `$PORT`.

### Option A: Zero-Config SQLite + Persistent Volume
Good for single-instance demos where you do not want to provision a separate database server:

1. **Railway**: Create a new project from your GitHub repo -> Railway detects `Dockerfile` -> attach a Volume mounted at `/data` -> set `DB_SQLITE_PATH=/data/database.sqlite`.
2. **Render**: Create a new **Web Service** (Docker runtime) -> add a Disk mounted at `/var/data` -> set `DB_SQLITE_PATH=/var/data/database.sqlite`.
3. **Fly.io**: Run `fly launch` (detects `Dockerfile`) -> create a volume (`fly volumes create shelfmark_data --size 1`) -> mount `/data` in `fly.toml` and set `DB_SQLITE_PATH=/data/database.sqlite`.

### Option B: Managed MySQL (Recommended for Multi-Instance Production)
1. Provision a MySQL database (for example, add a **MySQL** service in Railway).
2. On **Railway**, referencing the MySQL service's `MYSQLHOST`, `MYSQLPORT`, `MYSQLDATABASE`, `MYSQLUSER`, and `MYSQLPASSWORD` environment variables is detected automatically by `config.php`.
3. On any other host, set:
   - `DB_CONNECTION=mysql`
   - `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
4. On the first request, `Core\DatabaseSeeder` creates the MySQL tables (`database/schema.mysql.sql`) and seeds the demo user and sample books automatically.
