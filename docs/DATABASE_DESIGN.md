# Database design

Target: MySQL 8, `utf8mb4`, Eloquent, migrations in Phase 1+. Framework migrations already exist for `users`, `password_reset_tokens`, `sessions`, `cache`, and `jobs`. Catalog and commerce tables are **planned**, not migrated yet.

Money uses `DECIMAL(10,2)`. Stock uses unsigned integers on **variants**, not on products.

## Entity list

| Table | Purpose |
| --- | --- |
| users | Customers and administrators (`role`) |
| categories | Product grouping |
| products | Catalog items |
| product_images | Image paths on disk |
| sizes | Lookup (S, M, L, …) |
| colors | Lookup (name + hex optional) |
| product_variants | Size × color × stock per product |
| carts | One active cart per customer (and optional session guest later) |
| cart_items | Variant lines in a cart |
| wishlists | Customer–variant or customer–product favorites |
| addresses | Customer shipping addresses |
| discount_codes | Promo codes |
| orders | Checkout result |
| order_items | Line snapshots |
| shipments | Simulated delivery status |
| store_settings | Optional key/value for store name, contact (Phase 4) |

Guest carts (session-only) may be added in Phase 2 if time allows; the first cart design assumes authenticated customers.

## Planned columns (summary)

**users** (extend Laravel default in Phase 1)

- Existing: id, name, email unique, password, timestamps
- Add: `role` enum/string (`customer`, `admin`), indexed

**categories:** id, name, slug unique, is_active, timestamps  
**products:** id, category_id FK, name, slug unique, description, price decimal(10,2), is_active, timestamps  
**product_images:** id, product_id FK cascade, path, sort_order, timestamps  
**sizes:** id, code unique, name, sort_order  
**colors:** id, name unique, hex_code nullable  
**product_variants:** id, product_id FK cascade, size_id FK restrict, color_id FK restrict, sku unique nullable, stock unsigned int, is_active, unique(product_id, size_id, color_id)  
**carts:** id, user_id FK unique, timestamps  
**cart_items:** id, cart_id FK cascade, product_variant_id FK restrict, quantity unsigned, unique(cart_id, product_variant_id)  
**wishlists:** id, user_id FK, product_id FK (or variant_id; prefer product_id for clothing “favorite this item”), unique(user_id, product_id)  
**addresses:** id, user_id FK cascade, label, line1, line2, city, region, postal_code, country, is_default, timestamps  
**discount_codes:** id, code unique, type (percent/fixed), value decimal, min_order nullable, starts_at, ends_at, max_uses nullable, uses_count, is_active  
**orders:** id, user_id FK restrict, address snapshot fields or address_id set null, discount_code_id nullable, subtotal, discount_total, shipping_total, grand_total, status, payment_status (simulated), timestamps  
**order_items:** id, order_id FK cascade, product_variant_id nullable set null, product_name, variant_label, unit_price, quantity, line_total  
**shipments:** id, order_id FK unique, status (pending, processing, shipped, delivered, cancelled), carrier_note nullable, timestamps  

## Relationships

- User 1—n Address, Order, Wishlist; 1—1 Cart
- Category 1—n Product
- Product 1—n ProductImage, ProductVariant
- Size 1—n ProductVariant; Color 1—n ProductVariant
- Cart 1—n CartItem → ProductVariant
- Order 1—n OrderItem; Order 1—1 Shipment
- DiscountCode 1—n Order (nullable)

## Deletion behavior

- Do not hard-delete products that appear on orders. Prefer `is_active = false`.
- Restrict deleting sizes/colors still referenced by variants.
- Cascade images and variants when a never-ordered product is removed in admin, or deactivate instead.
- Order rows are retained; variant FK on order_items is nullable so catalog cleanup cannot destroy history.

## Indexes

- Unique slugs, emails, discount codes, variant SKU
- Composite unique on variant (product, size, color)
- Foreign keys as indexes
- `products.is_active`, `orders.status`, `orders.user_id` for listing

## ER diagram

```mermaid
erDiagram
    users ||--o{ addresses : has
    users ||--o| carts : has
    users ||--o{ wishlists : has
    users ||--o{ orders : places
    categories ||--o{ products : contains
    products ||--o{ product_images : has
    products ||--o{ product_variants : has
    products ||--o{ wishlists : favorited
    sizes ||--o{ product_variants : used
    colors ||--o{ product_variants : used
    carts ||--o{ cart_items : contains
    product_variants ||--o{ cart_items : in
    discount_codes ||--o{ orders : applied
    orders ||--o{ order_items : contains
    orders ||--o| shipments : has
    product_variants ||--o{ order_items : snapshotted

    users {
        bigint id PK
        string name
        string email UK
        string role
        string password
    }
    products {
        bigint id PK
        bigint category_id FK
        string name
        string slug UK
        decimal price
        boolean is_active
    }
    product_variants {
        bigint id PK
        bigint product_id FK
        bigint size_id FK
        bigint color_id FK
        uint stock
    }
    orders {
        bigint id PK
        bigint user_id FK
        decimal grand_total
        string status
        string payment_status
    }
```

## Seeders and factories (planned, not created)

- `SizeSeeder`, `ColorSeeder` for standard clothing options
- `AdminUserSeeder` for demo login
- Factories for Product, Variant, User, Order for tests
- Demo catalog seeder in Phase 5

## Validation mapping

See [ARCHITECTURE.md](ARCHITECTURE.md). Database constraints are the last line of defense; Form Requests run first.
