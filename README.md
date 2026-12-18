# Transaction

Laravel 12 application with separate admin and customer sign-in screens, role protected dashboards, customer registration, and a MySQL database named `Transaction`.

## Setup

1. Create a MySQL database: `CREATE DATABASE Transaction;`
2. Set database credentials and `ADMIN_EMAIL` / `ADMIN_PASSWORD` in `.env`.
3. Install dependencies with `composer install`.
4. Run `php artisan key:generate`.
5. Run `php artisan migrate --seed`.
6. Start the app with `php artisan serve`.

Admin login is at `/admin/login`. The seeded account uses `ADMIN_EMAIL` and `ADMIN_PASSWORD` from `.env` (the starter values are `admin@test.com` and `12345678`). Change the starter password before using the app outside local development.

Customers can register at `/customer/register` and sign in at `/customer/login`. The `role` column stores `1` for administrators and `0` for customers. Login screens and middleware both enforce the matching role.
