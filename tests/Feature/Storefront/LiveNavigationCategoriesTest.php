<?php

namespace Tests\Feature\Storefront;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LiveNavigationCategoriesTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_categories_appear_in_products_dropdown(): void
    {
        Category::factory()->create(['name' => 'Live Knitwear', 'slug' => 'live-knitwear', 'is_active' => true, 'sort_order' => 1]);
        Category::factory()->inactive()->create(['name' => 'Hidden Archive', 'slug' => 'hidden-archive', 'sort_order' => 2]);

        $this->get('/')
            ->assertOk()
            ->assertSee('id="women-menu"', false)
            ->assertSee('>Live Knitwear</a>', false)
            ->assertDontSee('Hidden Archive', false);
    }

    public function test_new_admin_category_appears_in_navigation(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin, 'admin')->post('/admin/categories', [
            'name' => 'Demo Outerwear',
            'sort_order' => 5,
            'is_active' => '1',
        ]);

        $this->get('/')->assertSee('>Demo Outerwear</a>', false);
    }
}
