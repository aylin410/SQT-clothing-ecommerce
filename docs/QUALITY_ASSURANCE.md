# Quality assurance

## Standards

- Laravel conventions over custom frameworks
- PSR-12 style via Laravel Pint (`vendor/bin/pint`)
- English UI strings
- Form Requests for all writes
- Policies or middleware for admin vs customer
- Eloquent relationships; no raw SQL unless a report needs it
- Descriptive test names

## Testing strategy

PHPUnit 12, as installed with Laravel 13.

| Kind | When | Examples |
| --- | --- | --- |
| Feature | Every user-facing write/read path | Admin creates product; guest sees it |
| Unit | Pure logic | Price/discount calculation helpers (Phase 4) |
| Database | Integrity | Variant unique constraint; stock cannot go negative at application level |
| Authorization | Auth changes | Customer cannot PATCH admin product |
| Validation | Forms | Negative price rejected |

Application tests use MySQL database `sqt_clothing_ecommerce_test` (see `phpunit.xml`). Do not point tests at SQLite in order to “make CI easier” for this course.

Use factories and `RefreshDatabase` on feature tests that touch the schema. Fake the filesystem for uploads.

## Phase 1 test list (to implement later)

1. Application home responds (already a Laravel example test).
2. Unauthenticated admin route redirect.
3. Admin can create product with variants.
4. Duplicate size/color for one product fails.
5. Storefront shows persisted product name and price.
6. Inactive products are hidden from the shop.

## Review process

See [TEAM_WORKFLOW.md](TEAM_WORKFLOW.md). Reviews are a quality gate, not a formality. Capture actual comments in the AI log or a “review notes” section of the final report **after** they occur.

## Validation approach (product)

| Field | Rules (planned) |
| --- | --- |
| name | required, string, max:255 |
| slug | required, unique, alpha_dash |
| description | required, string |
| price | required, numeric, min:0.01 |
| category_id | required, exists:categories,id |
| images | image, mimes:jpg,jpeg,png,webp, max:2048 |
| variants.*.size_id | required, exists:sizes,id |
| variants.*.color_id | required, exists:colors,id |
| variants.*.stock | required, integer, min:0 |

## Reliability

- Foreign keys in migrations
- Transactions around product+variant+image create
- Phase 3: `lockForUpdate` or equivalent when decrementing stock

## Security

- CSRF on all forms
- Hashed passwords
- Role middleware
- Stored image paths, not user-controlled absolute URLs
- Mass assignment only via `$fillable` / Fillable attributes

## What is not claimed

No code coverage number, no completed review log, and no Phase 1 test results exist yet. This file is the **plan**.
