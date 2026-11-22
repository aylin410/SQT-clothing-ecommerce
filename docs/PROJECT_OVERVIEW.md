# Project overview

## Purpose

SQT Clothing is a course project that demonstrates a maintainable e-commerce system and the software quality practices around it: validation, authorization, database integrity, automated tests, and Git-based review.

The product is a small fashion store: customers browse clothing, choose size and color, and place simulated orders. Administrators manage catalog, inventory, orders, and basic reports.

## Audience and environment

- Student development team
- Local execution only (`php artisan serve` + Vite)
- Classroom demonstrations and a final presentation
- All customer-facing and admin UI text in English

## In-scope features (full course, not the first demo)

**Storefront:** home, shop, product detail, categories, search, cart, wishlist, checkout simulation, order confirmation, login, registration, profile, orders, addresses, about, contact, FAQ, shipping and returns.

**Admin:** dashboard, products (create, edit, list, deactivate), categories, variants, inventory, orders, customers, discount codes, basic sales reports, store settings, admin profile.

**Data:** MySQL persistence for products, variants, customers, carts, orders, and related entities. Images stored on the local filesystem with paths in the database.

## Explicit limitations

- No production deployment
- No real payment gateway
- No real shipping-provider APIs
- Checkout confirms a simulated payment and writes an order
- No React/Vue/Next SPA, Docker, Redis, or split repositories
- No microservices
- Stock and catalog must not exist only in frontend state or hardcoded arrays

## First delivery vs later work

The first classroom demo (26 November 2026) is a vertical slice only: an administrator creates a clothing product with variants and an image; MySQL stores it; the storefront shows it; a visitor can select size and color. See [DEMO_PLAN.md](DEMO_PLAN.md).

## Quality goals

The course grade depends as much on how the software is built as on what it does. The project should make these attributes visible:

- Maintainability: Laravel conventions, small controllers, Form Requests, Blade components
- Testability: PHPUnit feature tests against MySQL for catalog and later checkout
- Reliability: variant-level stock, foreign keys, order-item snapshots
- Security: hashed passwords, CSRF, authorization policies, validated uploads
- Usability: one quiet fashion design system, responsive layouts, English copy
