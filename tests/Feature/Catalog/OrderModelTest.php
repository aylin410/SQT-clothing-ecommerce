<?php

namespace Tests\Feature\Catalog;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Color;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class OrderModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_tables_exist(): void
    {
        $this->assertTrue(Schema::hasTable('orders'));
        $this->assertTrue(Schema::hasTable('order_items'));
    }

    public function test_order_belongs_to_a_customer_and_has_items(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id]);
        $item = OrderItem::factory()->create(['order_id' => $order->id]);

        $this->assertTrue($order->user->is($user));
        $this->assertTrue($user->orders->contains($order));
        $this->assertTrue($order->items->contains($item));
        $this->assertTrue($item->order->is($order));
        $this->assertSame(OrderStatus::Pending, $order->status);
        $this->assertSame(PaymentStatus::Unpaid, $order->payment_status);
    }

    public function test_order_item_snapshots_survive_catalog_price_and_name_changes(): void
    {
        $product = Product::factory()->create([
            'name' => 'Classic Cotton Tee',
            'base_price' => 40.00,
        ]);
        $variant = ProductVariant::factory()->create([
            'product_id' => $product->id,
            'size_id' => Size::factory()->create(['name' => 'M'])->id,
            'color_id' => Color::factory()->create(['name' => 'Black'])->id,
            'sku' => 'VEL-TEE-BLK-M',
            'price_override' => null,
        ]);

        $order = Order::factory()->create();
        $item = OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'product_name' => 'Classic Cotton Tee',
            'size_name' => 'M',
            'color_name' => 'Black',
            'sku' => 'VEL-TEE-BLK-M',
            'unit_price' => 40.00,
            'quantity' => 2,
            'line_total' => 80.00,
        ]);

        $product->update(['name' => 'Renamed Tee', 'base_price' => 99.00]);
        $variant->update(['sku' => 'NEW-SKU', 'price_override' => 12.00]);

        $item->refresh();

        $this->assertSame('Classic Cotton Tee', $item->product_name);
        $this->assertSame('VEL-TEE-BLK-M', $item->sku);
        $this->assertSame('40.00', $item->unit_price);
        $this->assertSame('80.00', $item->line_total);
        $this->assertSame('M', $item->size_name);
        $this->assertSame('Black', $item->color_name);
    }

    public function test_deleting_a_product_nulls_order_item_catalog_keys_and_keeps_snapshots(): void
    {
        $product = Product::factory()->create(['name' => 'Classic Cotton Tee']);
        $variant = ProductVariant::factory()->create(['product_id' => $product->id]);
        $order = Order::factory()->create();
        $item = OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'product_name' => 'Classic Cotton Tee',
            'sku' => $variant->sku,
            'unit_price' => 40.00,
            'quantity' => 1,
            'line_total' => 40.00,
        ]);

        $product->delete();
        $item->refresh();

        $this->assertNull($item->product_id);
        $this->assertNull($item->product_variant_id);
        $this->assertSame('Classic Cotton Tee', $item->product_name);
        $this->assertSame('40.00', $item->unit_price);
        $this->assertTrue(Order::query()->whereKey($order->id)->exists());
    }

    public function test_order_reference_must_be_unique(): void
    {
        Order::factory()->create(['reference' => 'VEL-TEST-0001']);

        $this->expectException(QueryException::class);

        Order::factory()->create(['reference' => 'VEL-TEST-0001']);
    }

    public function test_guest_order_can_persist_with_nullable_user_id(): void
    {
        $order = Order::factory()->guest()->create([
            'customer_name' => 'Guest Buyer',
            'customer_email' => 'guest@example.com',
        ]);

        $this->assertNull($order->user_id);
        $this->assertTrue($order->isGuestOrder());
        $this->assertNull($order->user);
        $this->assertSame('Guest Buyer', $order->customer_name);
        $this->assertSame('guest@example.com', $order->customer_email);
    }

    public function test_guest_order_is_not_linked_to_an_account_with_the_same_email(): void
    {
        $user = User::factory()->create(['email' => 'shared@example.com']);

        $order = Order::factory()->guest()->create([
            'customer_email' => 'shared@example.com',
        ]);

        $this->assertNull($order->user_id);
        $this->assertFalse($user->orders->contains($order));
        $this->assertSame('shared@example.com', $order->customer_email);
    }

    public function test_guest_order_snapshots_survive_catalog_changes(): void
    {
        $product = Product::factory()->create(['name' => 'Classic Cotton Tee', 'base_price' => 40.00]);
        $variant = ProductVariant::factory()->create([
            'product_id' => $product->id,
            'sku' => 'VEL-TEE-BLK-M',
        ]);

        $order = Order::factory()->guest()->create([
            'customer_name' => 'Guest Buyer',
            'customer_email' => 'guest@example.com',
        ]);
        $item = OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'product_name' => 'Classic Cotton Tee',
            'sku' => 'VEL-TEE-BLK-M',
            'unit_price' => 40.00,
            'quantity' => 1,
            'line_total' => 40.00,
        ]);

        $product->update(['name' => 'Renamed Tee', 'base_price' => 99.00]);
        $item->refresh();

        $this->assertNull($order->fresh()->user_id);
        $this->assertSame('Classic Cotton Tee', $item->product_name);
        $this->assertSame('40.00', $item->unit_price);
        $this->assertSame('Guest Buyer', $order->fresh()->customer_name);
    }
}
