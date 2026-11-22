# SQT Clothing E-Commerce

Educational clothing store for a university Software Quality and Testing (SQT) course. The application is a local Laravel MVC storefront plus an admin dashboard, backed by MySQL. Real payment and shipping providers are out of scope.

**Status:** Phases 1A–1D are implemented locally: admin catalog, nested categories, MySQL storefront listings, and variant selection. Cart and checkout are not implemented.

## Technology stack

| Layer | Choice |
| --- | --- |
| Backend | PHP 8.3+, Laravel 13 |
| Frontend | Blade, Tailwind CSS 4, Vite, Alpine.js only where needed |
| Database | MySQL 8 |
| Tests | PHPUnit 12 (Laravel feature and unit tests) |
| Collaboration | Git and GitHub |

Not used: React, Vue SPA, Next.js, Docker, Redis, microservices, live payment or shipping APIs.

## Requirements

- PHP 8.3+ with `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`
- Composer 2
- Node.js 22+ and npm
- MySQL 8 (local server)
- Git

## Local setup

1. Clone the repository and enter the project directory.
2. Copy environment configuration:

   ```bash
   copy .env.example .env
   ```

   On macOS/Linux: `cp .env.example .env`

3. Set `DB_PASSWORD` (and username if needed) in `.env`. MySQL on this machine rejects passwordless `root` logins.
4. Create databases:

   ```sql
   CREATE DATABASE sqt_clothing_ecommerce CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE DATABASE sqt_clothing_ecommerce_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

5. Install PHP and Node dependencies, generate the app key, link storage, and run framework migrations:

   ```bash
   composer install
   npm install
   php artisan key:generate
   php artisan storage:link
   php artisan migrate
   php artisan db:seed
   ```

   Set `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env` before seeding. Those values are the local admin login at `/admin/login`. Do not commit them.

6. Run the app:

   ```bash
   php artisan serve
   ```

   In a second terminal:

   ```bash
   npm run dev
   ```

7. Open [http://127.0.0.1:8000](http://127.0.0.1:8000).

Do not switch `DB_CONNECTION` to SQLite. Product, customer, and order data must live in MySQL.

## Tests

```bash
php artisan test
```

Feature tests that touch the database use MySQL database `sqt_clothing_ecommerce_test`. Set the same credentials in `.env` and, if needed, `phpunit.xml` `DB_PASSWORD`.

## Project documentation

| File | Purpose |
| --- | --- |
| [docs/PROJECT_OVERVIEW.md](docs/PROJECT_OVERVIEW.md) | Scope, features, limitations |
| [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) | Layers, conventions, quality decisions |
| [docs/DATABASE_DESIGN.md](docs/DATABASE_DESIGN.md) | Planned schema and ER diagram |
| [docs/DEVELOPMENT_PLAN.md](docs/DEVELOPMENT_PLAN.md) | Phased roadmap |
| [docs/DEMO_PLAN.md](docs/DEMO_PLAN.md) | First classroom demo (26 November 2026) |
| [docs/TEAM_WORKFLOW.md](docs/TEAM_WORKFLOW.md) | Git, PRs, reviews |
| [docs/QUALITY_ASSURANCE.md](docs/QUALITY_ASSURANCE.md) | Testing and review standards |
| [docs/AI_USAGE_LOG.md](docs/AI_USAGE_LOG.md) | AI-assistance log template |

## Development workflow

See [docs/TEAM_WORKFLOW.md](docs/TEAM_WORKFLOW.md). Short version:

- `main` stays stable.
- One feature branch per task.
- Pull requests and review before merge.
- No business data or `.env` secrets in Git.

## Scope reminder

In scope: local storefront, admin dashboard, MySQL persistence, simulated checkout, automated tests, quality documentation.

Out of scope: production hosting, Stripe/PayPal, carrier APIs, microservices, hardcoded catalogs as the source of truth.
