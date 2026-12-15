<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ColorSeeder;
use Database\Seeders\DemoProductSeeder;
use Database\Seeders\PresentationDemoSeeder;
use Database\Seeders\SizeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PresentationDemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_demo_records_and_is_idempotent_without_restocking(): void
    {
        $this->seed([
            SizeSeeder::class,
            ColorSeeder::class,
            CategorySeeder::class,
            DemoProductSeeder::class,
        ]);

        $this->seed(PresentationDemoSeeder::class);

        $orders = Order::query()->count();
        $customers = User::query()->where('email', 'like', '%@example.com')->count();
        $messages = ContactMessage::query()->count();
        $stock = (int) ProductVariant::query()->sum('stock_quantity');
        $mayaOrders = Order::query()->where('customer_email', PresentationDemoSeeder::PRIMARY_EMAIL)->count();

        $this->assertGreaterThanOrEqual(8, $customers);
        $this->assertGreaterThanOrEqual(25, $orders);
        $this->assertGreaterThanOrEqual(5, $messages);
        $this->assertGreaterThanOrEqual(4, $mayaOrders);
        $this->assertTrue(Order::query()->whereNull('user_id')->exists());
        $this->assertTrue(Order::query()->where('status', 'fulfilled')->exists());
        $this->assertTrue(Order::query()->where('status', 'cancelled')->exists());

        $this->seed(PresentationDemoSeeder::class);

        $this->assertSame($orders, Order::query()->count());
        $this->assertSame($customers, User::query()->where('email', 'like', '%@example.com')->count());
        $this->assertSame($messages, ContactMessage::query()->count());
        $this->assertSame($stock, (int) ProductVariant::query()->sum('stock_quantity'));
    }
}
