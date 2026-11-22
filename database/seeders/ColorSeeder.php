<?php

namespace Database\Seeders;

use App\Models\Color;
use Illuminate\Database\Seeder;

class ColorSeeder extends Seeder
{
    public function run(): void
    {
        $colors = [
            ['name' => 'Black', 'hex_code' => '#111111'],
            ['name' => 'White', 'hex_code' => '#F5F5F4'],
            ['name' => 'Navy', 'hex_code' => '#1E3A5F'],
            ['name' => 'Stone', 'hex_code' => '#D6D3D1'],
            ['name' => 'Camel', 'hex_code' => '#C4A574'],
            ['name' => 'Sage', 'hex_code' => '#9CA68E'],
            ['name' => 'Ivory', 'hex_code' => '#FFFFF0'],
            ['name' => 'Charcoal', 'hex_code' => '#36454F'],
        ];

        foreach ($colors as $color) {
            Color::query()->updateOrCreate(
                ['name' => $color['name']],
                ['hex_code' => $color['hex_code'], 'is_active' => true],
            );
        }
    }
}
