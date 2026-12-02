# Test & Tag Compliance Management Platform

IT7745 capstone project for Wellington Test & Tag. A Laravel web application that calculates
AS/NZS 3760 retest dates, keeps an append-only test history and gives each client a view of
its own equipment.

## Requirements
- PHP 8.2 or later
- Composer 2
- MySQL 8 or MariaDB 10.4 (tested with XAMPP 8.2.12)

## Installation
1. Clone the repository and install dependencies:
   ```
   composer install
   ```
2. Copy the example settings and create an application key:
   ```
   copy .env.example .env
   php artisan key:generate
   ```
3. Create an empty database (utf8mb4_unicode_ci) and set the `DB_` values in `.env`.
4. Create the tables and load the test data:
   ```
   php artisan migrate --seed
   ```
5. Start the application and open http://127.0.0.1:8000:
   ```
   php artisan serve
   ```

## Test accounts (dummy data)
| Role          | Email                  | Password |
|---------------|------------------------|----------|
| Administrator | admin@example.com      | password |
| Technician    | technician@example.com | password |
| Client        | client@example.com     | password |

The interval values in `ComplianceSeeder` are sample values and must be replaced with the
intervals confirmed by Wellington Test & Tag. No real client data is included.

## Running the tests
```
php artisan test
```
Tests use an in-memory SQLite database and do not change the development database.

## Performance test data (optional)
```
php artisan db:seed --class=VolumeTestSeeder
```
Creates 10,000 dummy appliances and 100,000 test records for the Chapter 6 performance experiment.