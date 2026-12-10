# Faculty Directory Management Portal

Laravel 13 application for a public faculty directory, faculty self-service, and administrator-managed faculty lifecycle.

## Requirements

- PHP 8.3+ with `exif`, `fileinfo`, `gd`, `pdo_mysql`, and `zip`
- Composer 2
- Node.js 20.19+ (20.x) or 22.12+ and npm
- MySQL 8.0+ for normal local/production use (SQLite is supported for tests)

## Local setup on Windows

1. **Start MySQL in WAMP.** Open phpMyAdmin and create a database named `faculty_management`. If it already exists, use it as is.

2. **Open PowerShell in the project folder and install dependencies.**

   ```powershell
   cd C:\wamp64\www\faculty-management
   composer install
   npm ci
   ```

3. **Set up `.env`.** If you already have an `.env` file, keep it. Otherwise run:

   ```powershell
   Copy-Item .env.example .env
   ```

   Check these settings in `.env`. Use your own MySQL username, password, and port if they differ.

   ```dotenv
   APP_ENV=local
   APP_URL=http://127.0.0.1:8000
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=faculty_management
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   If `APP_KEY` is blank, run `php artisan key:generate`.

4. **Create the tables, load demo data, and build the frontend.**

   ```powershell
   php artisan migrate --seed
   npm run build
   ```

5. **Start Laravel.**

   ```powershell
   php artisan serve
   ```

   Open [the faculty directory](http://127.0.0.1:8000/faculty). Keep the PowerShell window open while using the app.

## Demo sign-in

Open [Staff sign in](http://127.0.0.1:8000/login). The local seeder adds 25 fictional faculty profiles and prints the demo credentials when it finishes. Profiles without a matching portrait receive a random one from the three existing demo images. Reseeding keeps photos already assigned.

| Role | Email | Initial password |
| --- | --- | --- |
| Admin | `admin@example.test` | `admin@123` |
| Staff | `meera.iyer@example.test` | `staff-demo-2026` |

The staff login opens the faculty portal for Dr. Meera Iyer. Rerunning the seeder preserves existing account passwords and faculty details.

The demo portraits in `database/seeders/portraits` use original images made with the built-in ImageGen tool. The prompts called for photorealistic, centered faculty headshots with soft daylight and no institutional branding. Meera wears teal in a computing lab, Dev wears a navy jacket in an office, and Leena wears a rust blazer in a library.

Mail defaults to the log driver locally, so password-setup links are written to `storage/logs/laravel.log` unless a real mailer is configured.

For development assets, run `npm run dev` in a second terminal.

## Quality checks

```powershell
php artisan test
vendor\bin\pint --test
npm run build
composer audit
```

PHPUnit runs migrations on an in-memory SQLite database. No SQLite file is required.

On installations that already ran the original combined faculty migration, use `php artisan migrate --seed`. The split migrations leave those existing tables under the original migration's ownership.

Faculty media is stored on the private `private` disk and is delivered only through visibility-checked routes. Do not create a public symlink for `storage/app/faculty-media`.
