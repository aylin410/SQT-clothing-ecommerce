<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $clothing = $this->upsert('clothing', 'Clothing', 'Apparel for everyday wear.', null, 1);
        $tops = $this->upsert('tops', 'Tops', 'Knits and woven shirts.', $clothing->id, 1);
        $this->upsert('t-shirts', 'T-Shirts', 'Essential cotton layers.', $tops->id, 1);
        $this->upsert('shirts', 'Shirts', 'Clean lines for work and weekends.', $tops->id, 2);
        $this->upsert('blouses', 'Blouses', 'Soft woven tops.', $tops->id, 3);
        $this->upsert('sweaters', 'Sweaters', 'Knit layers.', $tops->id, 4);
        $this->upsert('hoodies', 'Hoodies', 'Casual hooded knits.', $tops->id, 5);
        $this->upsert('sweatshirts', 'Sweatshirts', 'Easy fleece layers.', $tops->id, 6);

        $bottoms = $this->upsert('bottoms', 'Bottoms', 'Trousers and easy fits.', $clothing->id, 2);
        $this->upsert('jeans', 'Jeans', 'Denim fits.', $bottoms->id, 1);
        $this->upsert('trousers', 'Trousers', 'Tailored and relaxed silhouettes.', $bottoms->id, 2);
        $this->upsert('shorts', 'Shorts', 'Warm-weather bottoms.', $bottoms->id, 3);
        $this->upsert('skirts', 'Skirts', 'Easy and tailored skirts.', $bottoms->id, 4);

        $dresses = $this->upsert('dresses', 'Dresses', 'One-piece silhouettes.', $clothing->id, 3);
        $this->upsert('mini-dresses', 'Mini Dresses', 'Short dress lengths.', $dresses->id, 1);
        $this->upsert('midi-dresses', 'Midi Dresses', 'Mid-calf dress lengths.', $dresses->id, 2);
        $this->upsert('maxi-dresses', 'Maxi Dresses', 'Full-length dresses.', $dresses->id, 3);
        $this->upsert('evening-dresses', 'Evening Dresses', 'Occasion dresses.', $dresses->id, 4);

        $outerwear = $this->upsert('outerwear', 'Outerwear', 'Jackets and coats.', $clothing->id, 4);
        $this->upsert('jackets', 'Jackets', 'Light outer layers.', $outerwear->id, 1);
        $this->upsert('coats', 'Coats', 'Heavier seasonal coats.', $outerwear->id, 2);

        $shoes = $this->upsert('shoes', 'Shoes', 'Footwear.', null, 2);
        $sneakers = $this->upsert('sneakers', 'Sneakers', 'Everyday sneakers.', $shoes->id, 1);
        $this->upsert('low-top-sneakers', 'Low-Top Sneakers', 'Low-cut sneakers.', $sneakers->id, 1);
        $this->upsert('high-top-sneakers', 'High-Top Sneakers', 'High-cut sneakers.', $sneakers->id, 2);

        $boots = $this->upsert('boots', 'Boots', 'Seasonal boots.', $shoes->id, 2);
        $this->upsert('ankle-boots', 'Ankle Boots', 'Ankle-height boots.', $boots->id, 1);
        $this->upsert('knee-boots', 'Knee Boots', 'Knee-height boots.', $boots->id, 2);

        $casual = $this->upsert('casual-shoes', 'Casual Shoes', 'Easy everyday shoes.', $shoes->id, 3);
        $this->upsert('loafers', 'Loafers', 'Slip-on casual shoes.', $casual->id, 1);
        $this->upsert('sandals', 'Sandals', 'Open warm-weather shoes.', $casual->id, 2);

        $accessories = $this->upsert('accessories', 'Accessories', 'Bags and finishing pieces.', null, 3);
        $bags = $this->upsert('bags', 'Bags', 'Carry pieces.', $accessories->id, 1);
        $this->upsert('tote-bags', 'Tote Bags', 'Open everyday totes.', $bags->id, 1);
        $this->upsert('crossbody-bags', 'Crossbody Bags', 'Hands-free bags.', $bags->id, 2);

        $belts = $this->upsert('belts', 'Belts', 'Leather and fabric belts.', $accessories->id, 2);
        $this->upsert('leather-belts', 'Leather Belts', 'Leather waist belts.', $belts->id, 1);
        $this->upsert('fabric-belts', 'Fabric Belts', 'Soft fabric belts.', $belts->id, 2);

        $hats = $this->upsert('hats', 'Hats', 'Caps and winter hats.', $accessories->id, 3);
        $this->upsert('caps', 'Caps', 'Casual caps.', $hats->id, 1);
        $this->upsert('beanies', 'Beanies', 'Knit winter hats.', $hats->id, 2);

        $scarves = $this->upsert('scarves', 'Scarves', 'Light and wool scarves.', $accessories->id, 4);
        $this->upsert('silk-scarves', 'Silk Scarves', 'Lightweight silk scarves.', $scarves->id, 1);
        $this->upsert('wool-scarves', 'Wool Scarves', 'Warm wool scarves.', $scarves->id, 2);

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
