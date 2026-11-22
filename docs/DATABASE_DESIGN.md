# Database design

Target: MySQL 8, `utf8mb4`, Eloquent.

Money uses `DECIMAL(10,2)`. Stock is an unsigned integer on **variants**, not on products.

## Status

**Implemented (Phase 1B):** `categories`, `products`, `product_images`, `sizes`, `colors`, `product_variants`.

**Still planned:** `users.role`, carts, wishlists, addresses, discount_codes, orders, order_items, shipments, store_settings.

Framework tables already exist: `users`, `password_reset_tokens`, `sessions`, `cache`, `jobs`.

## Implemented tables

### categories

id, name, slug (unique), description (nullable), parent_id (nullable FK → categories, `nullOnDelete`), is_active, sort_order, timestamps.

Indexes: `(is_active, sort_order)`, `parent_id`.

Self-parenting is rejected in the Category model `saving` hook. Form Request rules will repeat that check in Phase 1C.

### products

id, category_id (FK restrict), name, slug (unique), description, base_price `DECIMAL(10,2)`, gender (`women` | `men` | `unisex`), season (`fall_winter` | `spring_summer` | null), is_active, timestamps.

Gender and season are string columns backed by PHP enums (`ProductGender`, `ProductSeason`). No extra lookup tables — collections are query filters, not categories.

**New Arrivals** uses `created_at` (`Product::scopeNewArrivals()`), not a category row.

Indexes: category_id, is_active, gender, season, created_at.

### product_images

id, product_id (cascade), image_path, alt_text (nullable), sort_order, is_primary, timestamps.

Upload UI is Phase 1C. Paths will point at the public disk.

### sizes

id, name (unique), sort_order, is_active, timestamps.

Seeded: XS–XXL.

### colors

id, name (unique), hex_code (nullable, `#RRGGBB`), is_active, timestamps.

Seeded: Black, White, Navy, Stone, Camel, Sage, Ivory, Charcoal.

### product_variants

id, product_id (cascade), size_id (restrict), color_id (restrict), sku (unique), stock_quantity (unsigned int, default 0), price_override (nullable decimal), is_active, timestamps.

Unique `(product_id, size_id, color_id)`. Negative stock is rejected by MySQL unsigned type.

Effective price in later UI: `price_override ?? product.base_price`.

## Collection queries (Phase 1C storefront)

| Page | Intended query |
| --- | --- |
| Women | `Product::query()->active()->forWomen()` |
| Men | `Product::query()->active()->forMen()` |
| Fall / Winter | `Product::query()->active()->forSeason(ProductSeason::FallWinter)` |
| New Arrivals | `Product::query()->active()->newArrivals()` |
| Products dropdown | `Category::query()->forNavigation()` |

Storefront still uses `CatalogPreview` until Phase 1C.

## Planned commerce tables (unchanged)

users.role, carts, cart_items, wishlists, addresses, discount_codes, orders, order_items, shipments — see earlier design notes. Not migrated.

## Relationships (catalog)

- Category 1—n Category (children)
- Category 1—n Product
- Product 1—n ProductImage
- Product 1—n ProductVariant
- Size 1—n ProductVariant
- Color 1—n ProductVariant

## Deletion behavior

- Prefer deactivating products over hard delete once orders exist.
- Restrict deleting sizes/colors still used by variants.
- Cascade images and variants when a product row is deleted.
- Restrict deleting a category that still has products.

## ER diagram (catalog)

```mermaid
erDiagram
    categories ||--o{ categories : parent
    categories ||--o{ products : contains
    products ||--o{ product_images : has
    products ||--o{ product_variants : has
    sizes ||--o{ product_variants : used
    colors ||--o{ product_variants : used

    categories {
        bigint id PK
        string name
        string slug UK
        bigint parent_id FK
        boolean is_active
    }
    products {
        bigint id PK
        bigint category_id FK
        string slug UK
        decimal base_price
        string gender
        string season
    }
    product_variants {
        bigint id PK
        bigint product_id FK
        bigint size_id FK
        bigint color_id FK
        string sku UK
        uint stock_quantity
    }
```

## Seeders and factories

**Implemented:** SizeSeeder, ColorSeeder, CategorySeeder (idempotent `updateOrCreate`). Factories for Category, Product, ProductImage, ProductVariant, Size, Color.

**Not seeded:** products, admin users, customers, orders.
