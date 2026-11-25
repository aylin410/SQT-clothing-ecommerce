# SQT Clothing E-Commerce

Educational clothing store for a university Software Quality and Testing (SQT) course. The application is a local Laravel MVC storefront plus an admin dashboard, backed by **MySQL**. Real payment and shipping providers are out of scope.

**Status:** Admin catalog, nested categories, MySQL storefront listings, and variant selection are implemented. Cart and checkout are not.

## Technology stack

| Layer | Choice |
| --- | --- |
| Backend | PHP 8.3+, Laravel 13 |
| Frontend | Blade, Tailwind CSS 4, Vite |
| Database | MySQL 8 only |
| Tests | PHPUnit 12 |
| Collaboration | Git and GitHub |

Not used: React, Vue SPA, Next.js, Docker, Redis, microservices, live payment or shipping APIs, **SQLite**.

## Requirements

- PHP 8.3+ with `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`
- Composer 2
- Node.js 22+ and npm
- MySQL 8 (local server)
- Git

## Team database (mandatory)

The initial catalog is **not** copied as a `.sql` dump. Every teammate rebuilds it from Git:

- Schema: `php artisan migrate`
- Shared data: `php artisan db:seed`

That seeds sizes, colors, nested categories, demo products, variants, stock, and **shared Git-tracked photos**. Seeders are idempotent. **Demo products are inserted only if the slug does not already exist**, so rerunning `db:seed` does not wipe products or stock you changed in admin. Homepage copy that you edited in admin is left unchanged. Demo image paths are filled only when a section or product has no photo, or still points at the original hashed storage files from the first demo upload.

Full MySQL notes: [docs/TEAM_DATABASE.md](docs/TEAM_DATABASE.md).

Never commit `.env`, MySQL data files, or SQL dumps. Never set `DB_CONNECTION=sqlite`.

## Local setup

1. Clone the repository and enter the project directory.

2. Copy environment configuration:

   ```bash
   copy .env.example .env
   ```

   On macOS/Linux: `cp .env.example .env`

3. Configure **MySQL** in `.env` (each teammate uses their own password):

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sqt_clothing_ecommerce
   DB_USERNAME=root
   DB_PASSWORD=your_local_mysql_password
   ADMIN_EMAIL=you@example.com
   ADMIN_PASSWORD=choose-a-local-admin-password
   ```

   Leave `DB_PASSWORD` empty only if your MySQL root user has no password. Many Windows installs require a password.

4. Create empty databases in MySQL:

   ```sql
   CREATE DATABASE sqt_clothing_ecommerce CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE DATABASE sqt_clothing_ecommerce_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

5. Install dependencies and initialize the catalog:

   ```bash
   composer install
   npm install
   php artisan key:generate
   php artisan storage:link
   php artisan migrate
   php artisan db:seed
   ```

   Shared demo photos live in Git under `public/images/homepage` and `public/images/products`. They appear after `db:seed` without importing a SQL dump.

   `php artisan storage:link` is still required so **new photos uploaded in admin** (`storage/app/public`) are visible. It is not required for the seeded demo images.

6. Start the app:

   ```bash
   php artisan serve
   ```

   In a second terminal:

   ```bash
   npm run dev
   ```

7. Open [http://127.0.0.1:8000](http://127.0.0.1:8000). After a successful seed you should see the shared homepage photos and demo products on Home and Shop, including **Classic Cotton T-Shirt**. Detail page: [http://127.0.0.1:8000/products/classic-cotton-tee](http://127.0.0.1:8000/products/classic-cotton-tee).

8. Admin: [http://127.0.0.1:8000/admin/login](http://127.0.0.1:8000/admin/login) with the `ADMIN_EMAIL` / `ADMIN_PASSWORD` from your `.env`. If those variables are blank, catalog seed still runs and the admin user is skipped.

Do not run `migrate:fresh --seed` on a database that already contains work you want to keep.

## Tests

```bash
php artisan test
```

Tests use MySQL database `sqt_clothing_ecommerce_test`. `phpunit.xml` does not store `DB_PASSWORD`; PHPUnit reuses the password from `.env`. If login fails (`1045`), correct the local password locally — do not commit it.

## Project documentation

| File | Purpose |
| --- | --- |
| [docs/TEAM_DATABASE.md](docs/TEAM_DATABASE.md) | Shared MySQL setup for the team |
| [docs/PROJECT_OVERVIEW.md](docs/PROJECT_OVERVIEW.md) | Scope, features, limitations |
| [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) | Layers, conventions, quality decisions |
| [docs/DATABASE_DESIGN.md](docs/DATABASE_DESIGN.md) | Schema and ER notes |
| [docs/DEVELOPMENT_PLAN.md](docs/DEVELOPMENT_PLAN.md) | Phased roadmap |
| [docs/DEMO_PLAN.md](docs/DEMO_PLAN.md) | First classroom demo (26 November 2026) |
| [docs/TEAM_WORKFLOW.md](docs/TEAM_WORKFLOW.md) | Git, PRs, reviews |
| [docs/QUALITY_ASSURANCE.md](docs/QUALITY_ASSURANCE.md) | Testing and review standards |
| [docs/AI_USAGE_LOG.md](docs/AI_USAGE_LOG.md) | AI-assistance log template |
| [docs/STOREFRONT_NAVIGATION.md](docs/STOREFRONT_NAVIGATION.md) | Header menus and collections |

## Development workflow

See [docs/TEAM_WORKFLOW.md](docs/TEAM_WORKFLOW.md). Short version:

- `main` stays stable.
- One feature branch per task.
- Pull requests and review before merge.
- No business data or `.env` secrets in Git.

## Scope reminder

In scope: local storefront, admin dashboard, MySQL persistence, simulated checkout later, automated tests, quality documentation.

Out of scope: production hosting, Stripe/PayPal, carrier APIs, microservices, hardcoded catalogs as the source of truth.
