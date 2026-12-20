<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_admin_can_create_nested_subcategory(): void
    {
        $parent = Category::factory()->create(['name' => 'Clothing', 'slug' => 'clothing-test']);

        $this->actingAs($this->admin(), 'admin')
            ->post('/admin/categories', [
                'name' => 'Hoodies',
                'parent_id' => $parent->id,
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'slug' => 'hoodies',
            'parent_id' => $parent->id,
        ]);

        $this->actingAs($this->admin(), 'admin')
            ->get('/admin/categories')
            ->assertOk()
            ->assertSee('Clothing')
            ->assertSee('Hoodies')
            ->assertSee('Main')
            ->assertSee('Subcategory');
    }

    public function test_admin_can_create_and_list_categories(): void
    {
        $this->actingAs($this->admin(), 'admin')
            ->post('/admin/categories', [
                'name' => 'Knitwear',
                'description' => 'Sweaters',
                'sort_order' => 2,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['slug' => 'knitwear', 'is_active' => 1]);

        $this->actingAs($this->admin(), 'admin')->get('/admin/categories')->assertOk()->assertSee('Knitwear');
    }

    public function test_duplicate_slug_is_rejected(): void
    {
        Category::factory()->create(['slug' => 'shirts']);

        $this->actingAs($this->admin(), 'admin')
            ->post('/admin/categories', [
                'name' => 'Other',
                'slug' => 'shirts',
                'sort_order' => 1,
            ])
            ->assertSessionHasErrors('slug');
    }

    public function test_self_parent_is_rejected(): void
    {
        $category = Category::factory()->create();

        $this->actingAs($this->admin(), 'admin')
            ->put('/admin/categories/'.$category->id, [
                'name' => $category->name,
                'slug' => $category->slug,
                'parent_id' => $category->id,
                'sort_order' => 0,
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('parent_id');
    }

    public function test_circular_parent_is_rejected(): void
    {
        $parent = Category::factory()->create();
        $child = Category::factory()->create(['parent_id' => $parent->id]);

        $this->actingAs($this->admin(), 'admin')
            ->put('/admin/categories/'.$parent->id, [
                'name' => $parent->name,
                'slug' => $parent->slug,
                'parent_id' => $child->id,
                'sort_order' => 0,
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('parent_id');
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $category = Category::factory()->create();
        Product::factory()->create(['category_id' => $category->id]);

        $this->actingAs($this->admin(), 'admin')
            ->delete('/admin/categories/'.$category->id)
            ->assertSessionHasErrors('delete');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_category_can_be_deactivated(): void
    {
        $category = Category::factory()->create(['is_active' => true]);

        $this->actingAs($this->admin(), 'admin')
            ->put('/admin/categories/'.$category->id, [
                'name' => $category->name,
                'slug' => $category->slug,
                'sort_order' => 0,
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertFalse($category->fresh()->is_active);
    }

    public function test_empty_category_can_be_deleted(): void
    {
        $category = Category::factory()->create();

        $this->actingAs($this->admin(), 'admin')
            ->delete('/admin/categories/'.$category->id)
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }
}
