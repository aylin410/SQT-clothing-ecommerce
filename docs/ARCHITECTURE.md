# Architecture

## Style

Standard Laravel MVC on one application. Responsibilities are grouped by storefront vs admin, not by microservices.

```text
Browser (Blade + Tailwind + little Alpine.js)
        |
   HTTP (routes/web.php)
        |
 Controllers  -->  Form Requests, Policies
        |
 Eloquent models  -->  MySQL
        |
 Views (layouts, pages, components)
```

Service classes are used only when a use case has non-trivial rules (for example, placing an order and decrementing stock in one transaction). Catalog CRUD in Phase 1 should stay in controllers + Form Requests + models.

## Application layers

| Layer | Location | Responsibility |
| --- | --- | --- |
| HTTP | `routes/web.php` | Named routes, middleware groups |
| Storefront controllers | `app/Http/Controllers/Storefront/` | Customer pages (planned) |
| Admin controllers | `app/Http/Controllers/Admin/` | Protected catalog and operations (planned) |
| Form Requests | `app/Http/Requests/` | Validation and authorization of input |
| Policies | `app/Policies/` | Role checks (`admin`, `customer`) |
| Models | `app/Models/` | Persistence and relationships. Catalog: Category, Product, ProductImage, Size, Color, ProductVariant |
| Enums | `app/Enums/` | `ProductGender`, `ProductSeason` |
| Services | `app/Services/` | Multi-model transactions when justified |
| Views | `resources/views/storefront`, `admin`, `components` | UI |
| Assets | `resources/css`, `resources/js` | Tailwind, Vite |
| Uploads | `storage/app/public` | Product images; public disk |
| Tests | `tests/Feature`, `tests/Unit` | PHPUnit |

These directories are created when the first real class is added. Empty placeholder classes are not generated during initialization.

## Authentication and authorization

Admin uses Laravel session authentication (`/admin/login`, `/admin/logout`). `users.role` is `admin` or `customer` (`UserRole`). `EnsureUserIsAdmin` (`admin` middleware) redirects guests to the admin login and returns 403 for non-admins. Login is throttled (`5` attempts per minute). Sessions regenerate on login and invalidate on logout. Passwords use the hashed cast. Customer authentication is still out of scope.

Writes use Form Requests (`authorize` requires `isAdmin()`): `StoreCategoryRequest`, `StoreProductRequest`, `UpdateInventoryRequest`. Product image and variant persistence runs inside `ProductCatalogWriter` transactions.

## Validation

Every write endpoint uses a Form Request. Phase 1C catalog rules:

- Product name: required, string, max 255
- Slug: required, unique, alpha-dash
- Description: required, string
- Price: required, numeric, min 0.01, decimal(10,2)
- Category: required, exists
- Status: boolean / enum active-inactive
- Images: required on create, image, mimes jpeg/png/webp, max size limit
- Variant size/color: required, exist in lookup tables
- Stock: required, integer, min 0
- Unique (product_id, size_id, color_id)

## Design system

One visual language for storefront and admin:

- White / off-white backgrounds
- Black and dark gray type
- Thin borders, generous spacing
- Product cards with image, name, price
- Admin: sidebar layout, tables, simple forms
- Minimal motion

Reusable Blade components (planned): `layout`, `nav`, `product-card`, `button`, `alert`, `form-input`, `admin-sidebar`.

## Important decisions and tradeoffs

**Laravel 13 on PHP 8.3.** Compatible with the local CLI. Tradeoff: the team must follow Laravel 13 docs, not older Laravel 10 tutorials.

**Blade + Tailwind, not an SPA.** Faster for a student team, easier testing of HTML responses, one repo. Tradeoff: fewer client-side interactions; Alpine.js covers size/color selection.

**MySQL, not SQLite.** Matches the course requirement and production-like constraints (decimal types, foreign keys). Tradeoff: each developer must run MySQL and keep `.env` credentials private. The installer default SQLite file is not the application database.

**Variant-level stock.** Clothing cannot be sold as a single product stock count. Tradeoff: slightly more complex admin forms and uniqueness constraints.

**Order item snapshots (Phase 3).** Copy name, SKU/variant labels, and unit price onto `order_items` so later catalog edits do not rewrite history. Tradeoff: duplicated strings; correctness beats DRY here.

**No Redis, queues, or Docker.** File sessions and sync queue keep local setup small. Tradeoff: not a production topology; acceptable for a local course app.

**PHPUnit, not Pest.** PHPUnit is what Laravel 13 installed. Switching would add a dependency without a course requirement.

## How this supports quality attributes

- Maintainability: conventional folders, named routes, components
- Testability: HTTP feature tests, factories, a dedicated test database
- Reliability: FK constraints, transactions around stock
- Security: CSRF, hashed passwords, policies, validated uploads
- Usability: one design system, English UI, responsive layouts

## Catalog classification (Phase 1B)

Women / Men / Unisex and Fall/Winter / Spring/Summer live as columns on `products`, not as extra tables. New Arrivals is `created_at` order. That keeps the Products dropdown as **admin categories only** (T-Shirts, Shirts, …) and collections as filters.

## What is implemented vs planned

**Implemented:** Phase 1A–1C plus Phase 1D storefront catalog from MySQL, nested category navigation, descendant category listings, and live variant/stock selection on product pages.

**Still later:** cart, checkout, customer accounts, orders.
