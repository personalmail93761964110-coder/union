# Village Registry System (Laravel)

The Laravel application is in this directory. The original PHP implementation remains in the repository root and is not modified.

## Requirements

- PHP 8.2+
- Composer
- MySQL/MariaDB, or SQLite for local development

## Local setup

```powershell
cd C:\xampp\htdocs\Village-registry-system\laravel-app
if (!(Test-Path .env)) { Copy-Item .env.example .env }
composer install
php artisan key:generate
```

Set the `DB_*` values in `.env` for your database. For MySQL, create an empty database first. Then run:

```powershell
php artisan migrate
php artisan serve
```

Open the URL printed by `artisan serve`. AdminLTE is loaded from public CDNs, so the browser needs internet access to display its styles and scripts.

## Create the first administrator

There are no default credentials. Create an account with a password you choose:

```powershell
php artisan tinker
```

Then in Tinker:

```php
\App\Models\User::create([
    'name' => 'Administrator',
    'email' => 'admin@example.com',
    'password' => 'choose-a-strong-password',
    'role' => 'admin',
]);
```

The `User` model hashes the password automatically. Sign in at `/login`.

## Included in this Laravel conversion

- AdminLTE dashboard with birth/death totals and recent registrations
- Session authentication and sign out
- Birth and death registration forms with server-side validation
- Searchable, paginated registers
- Automatic 17-digit birth registration number assignment
- Printable internal birth-record extract clearly marked as unofficial
- Laravel migrations for users and registry records

Existing records from the legacy MySQL database are not imported automatically. Back up the database before migrating or importing data; configure the Laravel database separately and plan a data import if you need to carry existing records across.

## Tests

```powershell
php artisan test
```
