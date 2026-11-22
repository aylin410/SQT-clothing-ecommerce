<?php

namespace Tests\Feature\Catalog;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CatalogSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_tables_exist(): void
    {
        foreach (['categories', 'products', 'product_images', 'sizes', 'colors', 'product_variants'] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Missing table {$table}");
        }
    }

    public function test_products_table_has_expected_columns(): void
    {
        $this->assertTrue(Schema::hasColumns('products', [
            'id',
            'category_id',
            'name',
            'slug',
            'description',
            'base_price',
            'gender',
            'season',
            'is_active',
            'created_at',
            'updated_at',
        ]));
    }

    public function test_product_variants_table_has_expected_columns(): void
    {
        $this->assertTrue(Schema::hasColumns('product_variants', [
            'id',
            'product_id',
            'size_id',
            'color_id',
            'sku',
            'stock_quantity',
            'price_override',
            'is_active',
        ]));
    }
}
