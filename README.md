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

## Free Cloud Hosting Guide (Recommended: Render.com Free Tier)

This repository includes a production `Dockerfile` (`php:8.4-apache` + `pdo_sqlite` + `pdo_mysql` + `mod_rewrite`), `docker/start.sh` (binds Apache to `$PORT`), and `render.yaml` for one-click Blueprint deploys on **Render.com** (\$0/month, no credit card required, automatic HTTPS).

### Option A: Fastest Free Deploy on Render (Built-in SQLite Demo)
Best when you want a live link in under 3 minutes with zero external database setup:

1. Push this folder to a **GitHub** repository.
2. Sign in to **Render.com** -> click **New +** -> **Blueprint** (or **Web Service** -> Docker runtime -> **Free** plan) -> select your repository -> click **Deploy**.
3. Open your `https://<app-name>.onrender.com` URL. `Core\DatabaseSeeder` automatically creates the SQLite schema and seeds `demo@readingroom.app` (`password123`).

> Note on Render Free Tier: Free web services spin down after 15 minutes of no traffic (~1 minute cold start on wake) and use an ephemeral filesystem, so new books created during a session reset back to the 4 seeded sample books whenever the container restarts.

### Option B: 100% Free Permanent Data (Render Free + TiDB Cloud Starter MySQL)
To keep user accounts and books saved permanently for \$0/month:

1. Create a free **TiDB Cloud Starter** cluster (MySQL-compatible, 5 GiB free storage, no credit card) and create a database (for example `shelfmark`) plus a SQL user/password.
2. In **Render Dashboard -> your service -> Environment**, add:
   - `DB_CONNECTION=mysql`
   - `DB_HOST=<your-tidb-host>` (for example `gateway01.us-east-1.prod.aws.tidbcloud.com`)
   - `DB_PORT=4000`
   - `DB_DATABASE=shelfmark`
   - `DB_USERNAME=<your-tidb-username>`
   - `DB_PASSWORD=<your-tidb-password>`
   - `DB_SSL=true` (also auto-enabled for `*.tidbcloud.com` hosts)
3. Redeploy or visit your Render URL. `Core\DatabaseSeeder` creates the MySQL tables (`database/schema.mysql.sql`) and seeds the demo user automatically on the first request.

### Other Cloud Hosts (Railway / Fly.io)
- **Railway**: Connect your GitHub repo and attach a **MySQL** service; `config.php` automatically reads Railway's `MYSQLHOST`, `MYSQLPORT`, `MYSQLDATABASE`, `MYSQLUSER`, and `MYSQLPASSWORD` variables.
- **Fly.io**: Run `fly launch` (detects `Dockerfile`), attach a volume (`fly volumes create shelfmark_data --size 1`) mounted at `/data`, and set `DB_SQLITE_PATH=/data/database.sqlite`.
