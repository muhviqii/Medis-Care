# MedisCare SIMRS

MedisCare is a Laravel-based hospital information system for patient registration, clinical workflows, pharmacy, billing, reports, and staff administration.

## Requirements

- PHP 8.2 or newer with the extensions required by Laravel
- Composer
- Node.js and npm
- MySQL or MariaDB

## Local setup

1. Install PHP and JavaScript dependencies:

   ```sh
   composer install
   npm install
   ```

2. Create the environment file and application key (PowerShell):

   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```

   Configure the database connection in `.env`, then create an empty database.

3. Run migrations and seed the reference/demo data:

   ```sh
   php artisan migrate --seed
   ```

4. Build frontend assets and start the application:

   ```sh
   npm run build
   php artisan serve
   ```

   Open the URL printed by `php artisan serve`.

## Tests

Run the automated suite with:

```sh
php artisan test
```

## Free hosting demo

See [deploy/idcloudhost.md](deploy/idcloudhost.md) for a PHP + MySQL/MariaDB deployment guide for IDCloudHost. It is intended for a demo with fictional data, not real patient data.

## Security and offline behavior

The demo seeder creates demo accounts with a default password. Change all demo credentials before using any non-local environment. Configure HTTPS for installations outside localhost.

MedisCare can be installed as a Progressive Web App in supported browsers. The service worker only caches static assets and a generic offline notice; authenticated pages and patient data are never cached for offline use.
