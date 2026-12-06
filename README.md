# StudyCirclePak — Laravel + Bootstrap + jQuery

Online preparation portal for government jobs, private jobs, entry tests and competitive exams.
This is the Laravel port of the original React/Vite + Express/Prisma app. It needs nothing beyond PHP + MySQL, so it runs on ordinary shared hosting.

- **Backend:** Laravel 11 (PHP 8.2+), MySQL/MariaDB, session login
- **Frontend:** Blade templates, Bootstrap 5.3, jQuery 3.7, Chart.js 4, Bootstrap Icons, all loaded from CDN (**no npm / build step**)

## Demo accounts (from the seeder)

| Role   | Email                  | Password      |
|--------|------------------------|---------------|
| Admin  | admin@studycircle.com  | admin123      |
| Member | ahmed@example.com      | password123   |

All other seeded members use `studycircle`. **Change or delete these accounts before going live.**

## Run locally (Laragon)

```bash
composer install
cp .env.example .env        # already done in this folder
php artisan key:generate
# create database "studycircle_laravel", then:
php artisan migrate --seed
php artisan serve           # http://127.0.0.1:8000
```

## Deploy to shared hosting (cPanel or similar)

1. **Prepare locally**
   ```bash
   composer install --no-dev --optimize-autoloader
   ```
   Then zip the whole project folder, including `vendor/`. Leave out `.env`, `storage/logs/*.log` and `node_modules` (there isn't one).

2. **Database:** in cPanel → *MySQL Databases*, create a database and user and grant all privileges.
   Then in *phpMyAdmin*, select the database → *Import* → choose **`database/studycircle.sql.gz`**
   (about 2 MB; use `database/studycircle.sql`, about 16 MB, only if your host rejects .gz files).
   That gives you every table, already migrated, with the full question bank (33,703 MCQs in 34 categories),
   exams and practice tests, so you don't need SSH or `artisan migrate`.
   It contains **no demo accounts, payments or test history**, just one admin account (see step 8).
   To rebuild the dump after changing content, see *Regenerating the production SQL* below.

3. **Upload:** upload the zip with *File Manager* and extract it, e.g. to `/home/USER/studycircle`.

4. **Point the domain at `public/`** (recommended)
   - *Domains → Document Root*: set it to `/home/USER/studycircle/public`.
   - If your host won't let you change the document root, extract the project into `public_html` instead.
     The included root `.htaccess` forwards every request into `public/` and blocks access to `.env`, `vendor/`, `storage/` and the other app folders.

5. **Configure:** copy `.env.production.example` to `.env` and fill in:
   - `APP_KEY`: run `php artisan key:generate --show` locally and paste the output
   - `APP_URL`: your domain
   - `DB_*`: the database from step 2
   - `MAIL_*`: an email account from your panel (needed for password-reset and contact-form emails)
   - keep `APP_DEBUG=false` in production

6. **Permissions:** `storage/` and `bootstrap/cache/` must be writable (755, or 775 if your host requires it).

7. **Optional, if your host has a Terminal or SSH:**
   ```bash
   php artisan config:cache && php artisan route:cache && php artisan view:cache
   ```
   If you later change `.env`, run `php artisan config:clear`.

8. **Claim the admin account.** The imported database has one admin, `admin@example.com`, whose password is
   random and known to nobody. In *phpMyAdmin* run this, using a mailbox you can read:
   ```sql
   UPDATE users SET email = 'you@yourdomain.com' WHERE id = 1;
   ```
   Then open `https://yourdomain.com/forgot-password`, enter that address and set your own password from the email.
   This needs the `MAIL_*` settings from step 5 to work, so test them here.

If your domain is not `studycirclepak.com`, update the `Sitemap:` line in `public/robots.txt`.
The sitemap itself (`/sitemap.xml`) is generated automatically from `APP_URL`.

## Regenerating the production SQL

`database/studycircle.sql` is built from the migrations and seeders in production mode
(no demo people), into a throwaway database, so your local database is never touched:

```bash
mysql -uroot -e "CREATE DATABASE studycircle_build CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
APP_ENV=production DB_DATABASE=studycircle_build ADMIN_EMAIL=admin@example.com \
  ADMIN_PASSWORD="$(php -r 'echo bin2hex(random_bytes(20));')" php artisan migrate:fresh --seed --force
mysqldump -uroot --single-transaction --no-tablespaces --skip-comments --add-drop-table \
  studycircle_build > database/studycircle.sql
gzip -9 -k -f database/studycircle.sql
mysql -uroot -e "DROP DATABASE studycircle_build"
```

Always check that `DB_DATABASE` points at the throwaway database before running `migrate:fresh`.

## Project map

| Original (React/Express)            | Laravel                                                     |
|-------------------------------------|-------------------------------------------------------------|
| `server/prisma/schema.prisma`       | `database/migrations/*`                                     |
| `server/prisma/seed.ts`, `src/data` | `database/seeders/DatabaseSeeder.php` + `seeders/data/*.json` |
| `server/src/routes/*.ts`            | `routes/web.php`, `app/Http/Controllers/**`                 |
| scoring / stats / leaderboard logic | `app/Services/StudyStats.php`                               |
| `src/pages/**`                      | `resources/views/{public,mcq,dashboard,admin,auth}`         |
| `src/components/**`                 | `resources/views/partials/*`                                |
| Tailwind theme                      | `public/css/app.css`                                        |
| React state / practice & test UI    | `public/js/app.js`, `public/js/quiz.js` (jQuery)            |
