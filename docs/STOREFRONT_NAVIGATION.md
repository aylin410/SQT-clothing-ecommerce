# Storefront navigation (VELORA)

## Products dropdown

The header **Products** menu is filled by `App\Support\Storefront\NavigationCategoryProvider`.

Blade never lists category names by hand. It loops `$navigationCategories`, injected by a view composer in `AppServiceProvider`.

### Current binding (Phase 1D)

`EloquentNavigationCategoryProvider` uses `CategoryHierarchy::navigationRows()`: one query, depth-first tree, active categories only, ancestors must also be active. Women and Men mega menus reuse the same tree and append `?gender=women|men` on category links. The Products menu uses the same tree without a gender filter.

`PreviewNavigationCategoryProvider` remains unused.

Blade never hardcodes category names. Inactive categories stay out of the menus.

Empty menus render “No categories yet.”

## Collection pages

Routes: `/collections/{women|men|fall-winter|spring-summer|new-arrivals}`. The header lists New Arrivals, Women, Men, Fall / Winter, and Spring / Summer. There is no Products dropdown; category trees live in the Women and Men mega menus as columns.

Shop, collections, category pages, home featured products, and product detail now query Eloquent. Category pages include products from descendant categories (`CategoryHierarchy::descendantAndSelfIds`, computed in memory after one category query). Unisex items appear in both Women and Men. Products with `season = null` are year-round and omitted from Fall / Winter.
