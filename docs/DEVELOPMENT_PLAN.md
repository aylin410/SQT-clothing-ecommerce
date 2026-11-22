# Development plan

Work is split so several students can own branches without colliding on the same files. **Required** items are needed for the course product. **Optional** items are extras if time remains.

Do not start Phase 1 until the team is ready; this document is the roadmap only.

---

## Phase 0 — Project foundation

**Objective:** Runnable Laravel skeleton, MySQL-oriented config, documentation, Git habits.

**Scope:** Environment, Laravel 13 install, docs, `.env.example`. No catalog UI.

**Main tasks:** Verify PHP/Composer/Node/MySQL; install Laravel; configure MySQL in env templates; write docs.

**Dependencies:** Local tools.

**Deliverables:** This repository state.

**Acceptance:** `php artisan --version` works; docs exist; application is not using SQLite as the intended database.

**Testing:** Default example tests.

**Complexity:** Low.

**Status:** Completed. MySQL is configured locally.

---

## Phase 1 — Product management MVP (highest priority)

**Objective:** Admin creates a real product in MySQL; storefront displays it with size and color.

**Required**

1. Create MySQL databases and confirm `php artisan migrate` against MySQL.
2. Extend `users` with `role`; seed one admin.
3. Admin login (session auth) and logout.
4. Admin layout with sidebar (Dashboard, Products).
5. Migrations: categories, products, images, sizes, colors, product_variants.
6. Seed default sizes and colors.
7. Admin category list/create (minimal).
8. Admin product create form: name, slug, description, price, category, active, images, variant matrix (size, color, stock).
9. Store product + variants + image in MySQL (transaction).
10. Admin product index and edit; deactivate rather than hard delete if preferred.
11. Storefront layout, home (featured/latest products from DB), shop listing, product detail with size/color selectors (Alpine.js).
12. Feature tests: admin cannot access without login; product store validation; product appears on storefront from DB.

**Optional:** Multiple images, slug auto-from-name, inventory page separate from product form.

**Dependencies:** Phase 0, working MySQL credentials.

**Deliverables:** Vertical slice for 26 November 2026. See [DEMO_PLAN.md](DEMO_PLAN.md).

**Acceptance criteria**

- Admin logs in and creates a product with at least two variants and one image.
- Row exists in `products` and `product_variants`.
- Guest opens storefront, finds the product, opens detail, selects size and color.
- No hardcoded catalog arrays.

**Testing:** Feature tests listed above; Form Request tests; image upload test with `Storage::fake`.

**Complexity:** Medium–high.

**Status:** Phase 1A–1C remain on `feature/storefront-admin-ui`. Phase 1D (hierarchical categories, live storefront catalog, variant selection, demo product seed) is implemented locally and uncommitted. Cart/checkout are still out of scope.

**Recommended order:** migrations → models/relationships → admin auth → product form → storefront read → tests.

**Branch split (example)**

| Branch idea | Owner files |
| --- | --- |
| `feature/catalog-schema` | `database/migrations`, models |
| `feature/admin-auth` | auth routes, login views, middleware |
| `feature/admin-products` | Admin product controllers, requests, views |
| `feature/storefront-catalog` | storefront controllers and Blade |
| `feature/phase1-tests` | `tests/Feature` |

Avoid two people editing the same Blade layout at once; extract layout first.

---

## Phase 2 — Customer accounts and shopping experience

**Objective:** Customers can register, search, save favorites, and fill a cart.

**Required:** registration/login; profile; search and category/price filters; cart add/update/remove; wishlist; address CRUD.

**Optional:** Guest cart merged on login; “recently viewed”.

**Dependencies:** Phase 1 catalog and variants.

**Deliverables:** Authenticated shopping before checkout.

**Acceptance:** Logged-in user adds a variant to cart; quantity persisted in MySQL; wishlist survives reload.

**Testing:** Auth tests, cart quantity validation, authorization so users cannot edit another cart.

**Complexity:** Medium.

**Order:** auth → search/filter → cart → wishlist → addresses.

**Branches:** `feature/customer-auth`, `feature/search`, `feature/cart`, `feature/wishlist`, `feature/addresses`.

---

## Phase 3 — Checkout and orders

**Objective:** Simulated checkout creates durable orders and adjusts stock safely.

**Required:** checkout page; validate stock; create order + order_items snapshots; decrement variant stock in a DB transaction; confirmation page; customer order history and detail; admin order list/status.

**Optional:** Email log driver “receipts”; coupon field (can wait for Phase 4).

**Dependencies:** Phase 2 cart and addresses.

**Deliverables:** End-to-end simulated purchase.

**Acceptance:** Two concurrent-looking sequential checkouts cannot oversell (feature test with insufficient stock). Payment is marked paid without a gateway.

**Testing:** Stock decrement, snapshot prices, unauthorized order access.

**Complexity:** High.

**Order:** order schema → checkout service → customer history → admin orders.

---

## Phase 4 — Additional store management

**Objective:** Promotions, shipping simulation, content pages, light reporting.

**Required:** discount codes; shipment status; about/contact/FAQ/shipping pages; admin customer list; dashboard counts (products, orders, revenue).

**Optional:** contact form stored in DB; advanced charts.

**Dependencies:** Phase 3 orders.

**Testing:** Discount min-order and expiry; report queries with known seed data.

**Complexity:** Medium.

---

## Phase 5 — Testing, refinement, presentation

**Objective:** Course-quality evidence pack.

**Required:** fill coverage gaps (policies, validation, integrity); Pint/style pass; responsive pass; demo seeder; update docs with real review notes (do not invent them earlier); final script.

**Optional:** extra accessibility pass.

**Dependencies:** Phases 1–4 as delivered.

**Acceptance:** Documented test run, known issues list, demo dataset, presentation outline.

**Complexity:** Medium.

---

## Required vs optional (whole project)

**Required:** Phase 1 slice, customer auth, cart, simulated checkout, orders, variant stock, admin catalog, automated tests for critical paths, English responsive UI.

**Optional:** guest checkout, email, advanced reports, multiple warehouses, reviews/ratings, full CMS.
