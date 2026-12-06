# EstateHub

EstateHub is a property listing manager for the OUSL EEI3347 Web Technology Mini Project 2026. Members can browse the shared catalogue, see who published each listing, and manage their own properties.

## Setup

Run these commands from the real-estate directory. Use PHP 8.4 or newer with PDO MySQL, PDO SQLite, XML, Fileinfo and Mbstring, plus Composer. Set the PHP upload limit to at least 5 MB and the request limit above 5 MB so the application can accept its maximum image size.

```sh
composer install
composer check-platform-reqs
```

Keep the existing Aiven environment file in place. On a new machine, provision the configuration securely and ensure the app has an application key and the correct CA path. Generate a key only if the application does not already have one. Keep debug mode disabled on shared or deployed instances.

Check the active MySQL connection before applying migrations. The command below prints the selected database name on success and reports a generic error on failure. Proceed only if it prints real_estate_db.

```sh
php <<'PHP'
<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';

try {
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    $connection = $app['db']->connection();
    if ($connection->getDriverName() !== 'mysql') {
        throw new RuntimeException();
    }

    $database = $connection->selectOne('SELECT DATABASE() AS name')->name;
    if ($database !== 'real_estate_db') {
        throw new RuntimeException();
    }

    echo $database.PHP_EOL;
} catch (Throwable $error) {
    error_log('Could not verify the real_estate_db MySQL connection.');
    exit(1);
}
PHP
```

```sh
php artisan migrate --force
php artisan serve
```

Open the address printed by Artisan and register a test member. Blade loads Bootstrap 5 from jsDelivr and serves the project CSS and JavaScript from public. The application can serve its pages without running Node or building assets. Listing images are stored under storage/app/private and served through a signed-in route.

## Image uploads on Windows

From the same PowerShell terminal you use to run Artisan, run:

```powershell
php --ini
php -r "echo ini_get('upload_max_filesize'), PHP_EOL, ini_get('post_max_size'), PHP_EOL;"
```

Open the loaded php.ini reported by the first command and use these values to enable the full 5 MB application limit:

```ini
file_uploads = On
upload_max_filesize = 5M
post_max_size = 8M
```

Restart php artisan serve after changing PHP settings. The listing form shows the effective server limit. Use a JPEG, PNG or WebP photo up to 6000 × 6000 pixels. Private listing images are served by Laravel after sign-in.

## Verification

```sh
php artisan route:list --except-vendor
composer test
```

Feature tests boot Laravel with in-memory SQLite and use a fake local disk for uploaded files. The test base class checks the active connection before database setup.

## Architecture for the viva

- Routes in routes/web.php use Laravel's guest and auth middleware. AuthController validates registrations and credentials, uses Laravel's session guard, and regenerates or invalidates the session when authentication changes.
- User has many properties, and each Property belongs to one user. The database enforces that association with a foreign key. The controller creates listings through the signed-in user's relationship, and the catalogue eager-loads publisher names.
- PropertyPolicy protects the edit, update and delete routes. SavePropertyRequest validates the submitted fields and the image type, size and dimensions. Price is stored as a decimal and displayed in LKR. The listing date comes from created_at.
- Blade templates escape listing data and include CSRF tokens on forms. Laravel's query builder binds input through Eloquent, and explicit fillable fields prevent mass assignment of ownership. Image replacement and deletion remove obsolete files after the database change succeeds.
