# Storefront navigation (VELORA)

## Products dropdown

The header **Products** menu is filled by `App\Support\Storefront\NavigationCategoryProvider`.

Blade never lists category names by hand. It loops `$navigationCategories`, injected by a view composer in `AppServiceProvider`.

### Current binding (Phase 1A / 1B)

`PreviewNavigationCategoryProvider` still reads `CatalogPreview`. The MySQL `categories` table exists as of Phase 1B but is **not** connected to the header yet.

### Future binding (Phase 1C)

1. Add `App\Support\Storefront\EloquentNavigationCategoryProvider`.
2. Query `Category::query()->forNavigation()`.
3. Return `[['slug' => ..., 'name' => ...], ...]`.
4. Bind `NavigationCategoryProvider` to that class in `AppServiceProvider`.

No Blade changes are required. Inactive categories (`is_active = false`, e.g. seeded Archive) stay out of the menu.

Empty menus render “No categories yet.”

## Collection pages

Routes: `/collections/{women|men|fall-winter|new-arrivals}`.

**Now:** `CatalogPreview` membership arrays.

**After Phase 1C:** `Product` scopes — `forWomen()`, `forMen()`, `forSeason(ProductSeason::FallWinter)`, `newArrivals()` (see [DATABASE_DESIGN.md](DATABASE_DESIGN.md)). Unisex items appear in both Women and Men. Products with `season = null` are year-round and omitted from seasonal pages.
