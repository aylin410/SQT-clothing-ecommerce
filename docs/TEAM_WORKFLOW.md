# Team workflow

## Repository

One GitHub repository for the whole team. `main` is the stable branch. Day-to-day work happens on feature branches. Do not commit directly to `main` during normal development.

This local folder was initialized from a Laravel installer inside a directory that **did not contain a `.git` folder** (it looked like a source zip named `SQT-clothing-ecommerce-main`). Before collaboration, clone `aylin410/SQT-clothing-ecommerce` (or add `origin` to this tree) so GitHub history is shared.

Never commit `.env`, `vendor/`, `node_modules/`, uploaded product images, MySQL dumps, or SQLite files. Share the catalog through migrations and seeders only (`php artisan migrate` then `php artisan db:seed`). See [TEAM_DATABASE.md](TEAM_DATABASE.md).

## Branch naming

```text
feature/<short-task>
fix/<short-task>
docs/<short-task>
test/<short-task>
```

Examples: `feature/admin-product-form`, `test/product-store-validation`.

Keep branches short-lived (hours to a few days).

## Task ownership

- One primary owner per branch.
- Prefer splitting by **files** (schema vs admin UI vs storefront vs tests) rather than two people editing one controller.
- Shared files (`layouts/app.blade.php`, `routes/web.php`) should be touched in small PRs first, then others rebase.

## Pull requests

1. Open a PR into `main` with a short description: intent, how to test, screenshots for UI.
2. At least one teammate reviews.
3. Address comments with new commits (or a follow-up commit); do not force-push to `main`.
4. Merge only when tests relevant to the change pass locally.
5. Delete the branch after merge.

PR size: preferably under a few hundred lines. Schema + empty models can be one PR; the full admin form another.

## Code review checklist

- Does this meet the task, not a hidden extra feature?
- Validation and authorization present for writes?
- English UI copy?
- No secrets, no SQLite switch, no hardcoded catalog?
- Names follow Laravel conventions?
- Tests added or an explicit reason they are not?

## Conflict resolution

1. Rebase or merge `main` into the feature branch locally.
2. If two people edited the same Blade file, talk before resolving so design stays consistent.
3. Database conflicts: never rewrite another student’s migration timestamp; add a new migration.

## Commit messages

Imperative, why-focused: `Add variant uniqueness constraint so size/color pairs cannot duplicate`.

## Classroom evidence

Save PR URLs and a short note of review feedback for [QUALITY_ASSURANCE.md](QUALITY_ASSURANCE.md) and the demo. Record them only when they happen.
