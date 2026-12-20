<?php

namespace Tests\Feature\Admin;

use App\Models\Color;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_stock(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create();
        $variant = ProductVariant::factory()->create([
            'product_id' => $product->id,
            'size_id' => Size::factory(),
            'color_id' => Color::factory(),
            'stock_quantity' => 2,
        ]);

        $this->actingAs($admin, 'admin')
            ->put('/admin/inventory', [
                'stock' => [$variant->id => 18],
            ])
            ->assertRedirect(route('admin.inventory'));

        $this->assertSame(18, $variant->fresh()->stock_quantity);
    }

    public function test_negative_inventory_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        $variant = ProductVariant::factory()->create(['stock_quantity' => 2]);

        $this->actingAs($admin, 'admin')
            ->put('/admin/inventory', [
                'stock' => [$variant->id => -3],
            ])
            ->assertSessionHasErrors('stock.'.$variant->id);
    }
}
