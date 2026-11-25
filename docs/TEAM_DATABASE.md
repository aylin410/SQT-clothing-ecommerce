# Shared MySQL catalog (team)

Every teammate must be able to recreate the **same initial catalog** on their own machine. The source of truth is Git: Laravel migrations plus seeders. MySQL data files, dumps, and `.env` passwords are not shared.

## What is version-controlled

| Item | Where |
| --- | --- |
| Schema | `database/migrations/` |
| Sizes | `database/seeders/SizeSeeder.php` |
| Colors | `database/seeders/ColorSeeder.php` |
| Categories and subcategories | `database/seeders/CategorySeeder.php` |
| Demo products, variants, stock | `database/seeders/DemoProductSeeder.php` |
| Homepage copy | `database/seeders/HomepageSectionSeeder.php` |
| Shared homepage photos | `public/images/homepage/` |
| Shared demo product photos | `public/images/products/` |
| Admin user | `AdminUserSeeder` using `ADMIN_EMAIL` / `ADMIN_PASSWORD` from **local** `.env` |

## What is never committed

- `.env` and `.env.backup`
- MySQL data directories
- `.sql` / `.dump` files
- Passwords, app keys, or personal admin credentials
- SQLite files
- Files under `storage/app/public` (admin uploads on your machine)

Shared demo photos in `public/images/` **are** committed so every clone sees the same homepage and product pictures. New admin uploads stay in `storage/app/public` and are not committed.

## Fresh machine

1. Install MySQL 8. Create empty databases (names must match `.env` / `phpunit.xml`):

   ```sql
   CREATE DATABASE sqt_clothing_ecommerce CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE DATABASE sqt_clothing_ecommerce_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Copy `.env.example` to `.env`. Set:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sqt_clothing_ecommerce
   DB_USERNAME=root
   DB_PASSWORD=your_local_mysql_password
   ADMIN_EMAIL=you@example.com
   ADMIN_PASSWORD=choose-a-local-password
   ```

   Leave `DB_CONNECTION=mysql`. Do not switch to SQLite.

3. Install and initialize:

   ```bash
   composer install
   npm install
   php artisan key:generate
   php artisan storage:link
   php artisan migrate
   php artisan db:seed
   ```

4. Confirm the storefront: open `/` and `/shop`. You should see seeded products such as **Classic Cotton T-Shirt** and the shared homepage photographs. Product detail: `/products/classic-cotton-tee`.

5. Admin login is `/admin/login` with the `ADMIN_*` values you set. If those env vars are empty, the admin user is skipped (catalog still seeds).

## Re-running seeders

`php artisan db:seed` is **idempotent**:

- Sizes, colors, and categories use `updateOrCreate` on a stable unique name/slug.
- Demo products are inserted **only when the slug is missing**. Existing products, SKUs, and stock are left unchanged so teammate edits are not wiped.

Do **not** use `migrate:fresh --seed` on a database that already has work you want to keep. That drops all tables.

## Tests

PHPUnit uses MySQL database `sqt_clothing_ecommerce_test` (`phpunit.xml`). It does not set `DB_PASSWORD`, so the password from your `.env` is used. If tests fail with MySQL `1045`, fix the local password; do not commit it.

```bash
php artisan test
```
