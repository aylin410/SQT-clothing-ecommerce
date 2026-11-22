# First classroom demo — 26 November 2026

## Goal

Show a **working vertical slice**, not a finished store.

Flow that must be real (MySQL, no hardcoded products):

1. Open the app locally.
2. Log in as administrator.
3. Open the admin dashboard.
4. Create a clothing product (name, description, price, category).
5. Configure color and size variants with stock.
6. Upload a product image.
7. Save; confirm rows in MySQL.
8. Open the customer storefront.
9. Find the new product.
10. Open product detail.
11. Select an available size and color.
12. Explain that data is loaded from the database.

## What will be implemented for this demo

- Laravel app running locally
- MySQL connection
- Admin authentication
- Catalog schema: categories, products, images, sizes, colors, variants
- Admin product create/list (edit if time)
- Storefront home or shop + product detail
- Responsive layout using the design system
- A small set of automated tests for this slice

## What will not be in the first demo

Cart, checkout, customer registration, wishlist, discounts, reports, shipping APIs, payments.

## Demo script (suggested 8–10 minutes)

1. Architecture slide: MVC, MySQL, Blade (1 min). See [ARCHITECTURE.md](ARCHITECTURE.md).
2. Quality slide: validation, auth, tests, reviews (1 min).
3. Live admin create product (3 min).
4. Live storefront + size/color (2 min).
5. Optional: `php artisan test` or show a passing test in the terminal (1 min).
6. Challenges and next phase (1 min).

## Tests planned for the slice (to write in Phase 1)

- Guest is redirected away from `/admin`.
- Admin can create a valid product; database has product and variants.
- Invalid price or missing name is rejected.
- Storefront product page shows the created name and price.
- Image is stored on the public disk (fake disk in tests).

Do not claim these tests pass until they exist.

## Evidence to collect during Phase 1 (do not fabricate)

| Evidence | How |
| --- | --- |
| Architecture decisions | Notes in PRs and this docs set |
| Quality decisions | Form Requests, policies, test list |
| Code reviews | GitHub PR comments; list what changed after review |
| Challenges | MySQL credentials, variant form UX, image storage, Windows paths |
| Improvements vs Phase 0 | Working catalog vs skeleton only |
| Test results | PHPUnit output saved when tests actually run |
| Database proof | Screenshot or `SELECT` of the demo product |

## Demo data

Seed: one admin user, a few sizes/colors, one category (for example “T-Shirts”). The live demo should still **create** a product in front of the class.

## Environment checklist before class

- `.env` MySQL password set
- Databases created
- `php artisan migrate --seed`
- `php artisan storage:link`
- `php artisan serve` and `npm run dev`
- Known admin email/password for the presenter
