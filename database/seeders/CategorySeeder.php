<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $tops = $this->upsert('tops', 'Tops', 'Knits and woven shirts.', null, 1);
        $this->upsert('t-shirts', 'T-Shirts', 'Essential cotton layers.', $tops->id, 2);
        $this->upsert('shirts', 'Shirts', 'Clean lines for work and weekends.', $tops->id, 3);

        $bottoms = $this->upsert('bottoms', 'Bottoms', 'Trousers and easy fits.', null, 4);
        $this->upsert('trousers', 'Trousers', 'Tailored and relaxed silhouettes.', $bottoms->id, 5);

        $this->upsert('outerwear', 'Outerwear', 'Jackets and coats.', null, 6);

        $this->upsert('archive', 'Archive', 'Inactive reference category for navigation tests.', null, 99, false);
    }

    private function upsert(string $slug, string $name, string $description, ?int $parentId, int $sortOrder, bool $active = true): Category
    {
        return Category::query()->updateOrCreate(
            ['slug' => $slug],
            [
                'name' => $name,
                'description' => $description,
                'parent_id' => $parentId,
                'sort_order' => $sortOrder,
                'is_active' => $active,
            ],
        );
    }
}
