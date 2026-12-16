# Dog Adoption and Impound Management System

A Laravel application for managing dogs, impound records, adoption requests, and user accounts. Administrators manage the system; registered users can browse available dogs and apply to adopt them.

## Requirements

- PHP 8.3 or later
- Composer
- MySQL
- Node.js and npm (if rebuilding frontend assets)

## Setup

1. Install PHP and JavaScript dependencies:

   ```powershell
   composer install
   npm install
   ```

2. Create `.env` from `.env.example` if it does not already exist. Set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` for your MySQL server, and create the configured database.

3. Generate the application key, migrate and seed the database, and create the public image-storage link:

   ```powershell
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   ```

4. Build frontend assets and start the development server:

   ```powershell
   npm run build
   php artisan serve
   ```

Open the URL printed by `php artisan serve`. Uploaded dog images are stored on Laravel's public disk and served through the storage link.

## Initial administrator

The database seeder creates an administrator account:

- Username: `admin`
- Password: `admin123`

Change this password immediately after the first login. Public registration only creates regular user accounts.

## Tests

The test environment is configured to use SQLite in memory. Run the suite with:

```powershell
php artisan test --compact
```
