<?php

namespace Database\Factories;

use App\Enums\ProductGender;
use App\Enums\ProductSeason;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'category_id' => Category::factory(),
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('####'),
            'description' => fake()->paragraph(),
            'base_price' => fake()->randomFloat(2, 15, 250),
            'gender' => fake()->randomElement(ProductGender::cases()),
            'season' => fake()->optional()->randomElement(ProductSeason::cases()),
            'is_active' => true,
        ];
    }
}
