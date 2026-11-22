<?php

namespace Tests\Feature\Catalog;

use App\Models\Category;
use App\Models\Color;
use App\Models\Size;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ColorSeeder;
use Database\Seeders\SizeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_reference_seeders_are_idempotent(): void
    {
        $this->seed([SizeSeeder::class, ColorSeeder::class, CategorySeeder::class]);
        $this->seed([SizeSeeder::class, ColorSeeder::class, CategorySeeder::class]);

        $this->assertSame(6, Size::query()->count());
        $this->assertSame(8, Color::query()->count());
        $this->assertSame(45, Category::query()->count());
        $this->assertTrue(Category::query()->where('slug', 't-shirts')->where('is_active', true)->exists());
        $this->assertTrue(Category::query()->where('slug', 'archive')->where('is_active', false)->exists());
        $this->assertEquals(
            Category::query()->where('slug', 'tops')->value('id'),
            Category::query()->where('slug', 't-shirts')->value('parent_id'),
        );
        $this->assertEquals(
            Category::query()->where('slug', 'clothing')->value('id'),
            Category::query()->where('slug', 'tops')->value('parent_id'),
        );

        $roots = Category::query()->whereNull('parent_id')->where('is_active', true)->pluck('id');
        $midLevel = Category::query()->whereIn('parent_id', $roots)->where('is_active', true)->withCount('children')->get();
        foreach ($midLevel as $category) {
            $this->assertGreaterThan(0, $category->children_count, $category->slug.' should have subcategories.');
        }
    }
}
