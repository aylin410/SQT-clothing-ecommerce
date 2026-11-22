# AI usage log

Record each substantial AI-assisted design or coding session. Do not invent reviews, implementations, or test results. Copy the template for every entry.

---

## Entry template

**Date:**  
**Tool / model:**  
**People present:**  
**Phase:** (0 foundation / 1 catalog / 2 shopping / 3 orders / 4 extras / 5 polish)  
**Task asked:**  

**What the AI produced:** (files, plans, code)  

**What the team kept:**  

**What the team changed or rejected:**  

**Quality check:** (tests run? review? manual demo?)  

**Risks / follow-up:**  

---

## Entries

### 2026-11-22 — Project initialization and planning

**Date:** 2026-11-22  
**Tool / model:** Cursor agent (Composer)  
**People present:** Aylin (and team as applicable)  
**Phase:** 0 foundation  

**Task asked:** Inspect environment and repository; install Laravel if possible; create architecture, database, roadmap, demo, workflow, and QA documentation; do not implement Phase 1 catalog.

**What the AI produced:**

- Laravel 13 project via `composer create-project`
- MySQL-oriented `.env.example` and `phpunit.xml`
- Documentation under `docs/`
- Updated `README.md`

**What the team kept:** (fill after human review)  

**What the team changed or rejected:** (fill after human review)  

**Quality check:** Laravel artisan version verified. MySQL `root` without password failed (`ERROR 1045`). Phase 1 not implemented. No commit/push.

**Risks / follow-up:** Supply MySQL credentials; create databases; attach GitHub remote `aylin410/SQT-clothing-ecommerce` if this folder is not a clone; start Phase 1 only after that.

---

### 2026-11-22 — Phase 1C admin catalog

**Date:** 2026-11-22  
**Tool / model:** Cursor agent (Grok 4.6)  
**People present:** Aylin  
**Phase:** 1 catalog (admin management)

**Task asked:** Implement Phase 1C: admin session auth, category/product/inventory CRUD, local image uploads, Eloquent navigation categories, tests, docs. Do not commit. Do not implement storefront catalog (1D) or commerce.

**What the AI produced:** Admin auth middleware and login, Form Requests, Category/Product/Inventory controllers, `ProductCatalogWriter`, public-disk images, Eloquent `NavigationCategoryProvider`, AdminUserSeeder from env, Feature tests, documentation updates.

**What the team kept:** (fill after human review)

**What the team changed or rejected:** (fill after human review)

**Quality check:** `php artisan test`, `npm run build`, `php artisan route:list` (see session report). No commit/push.

**Risks / follow-up:** Phase 1D storefront catalog from MySQL; customer auth/cart still out of scope.

---

### 2026-11-22 — Phase 1D catalog hierarchy and storefront

**Date:** 2026-11-22  
**Tool / model:** Cursor agent (Grok 4.6)  
**People present:** Aylin  
**Phase:** 1 catalog (storefront + hierarchy)

**Task asked:** Nested admin categories, Women/Men mega menus, live product variants on the storefront, inventory display, idempotent demo products, tests. Do not commit. No cart.

**What the AI produced:** `CategoryHierarchy`, storefront Eloquent controllers, mega menus, `DemoProductSeeder`, inventory availability UI, Feature tests, documentation.

**What the team kept:** (fill after human review)

**Quality check:** `php artisan test` and `npm run build` (see session report). No commit/push.

**Risks / follow-up:** Cart remains Coming Soon. Product photos still optional.

---

### 2026-11-22 — Team MySQL catalog sharing

**Date:** 2026-11-22  
**Tool / model:** Cursor agent (Grok 4.6)  
**People present:** Aylin  
**Phase:** 1 catalog  

**Task asked:** Document and test a shared MySQL catalog so teammates can run migrate + db:seed. Do not commit dumps or `.env`. Do not commit/push until review.

**What the AI produced:** README and `docs/TEAM_DATABASE.md` setup, `.gitignore` SQL dumps, `SeededCatalogTest` for demo products/variants/storefront visibility and rerun safety.

**Quality check:** `php artisan test` for the new catalog tests (see session). No commit/push in this task.

**Risks / follow-up:** Each teammate must set a local `DB_PASSWORD`. Admin credentials stay in `.env` only.

---
