<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            SizeSeeder::class,
            ColorSeeder::class,
            CategorySeeder::class,
            HomepageSectionSeeder::class,
            AdminUserSeeder::class,
            DemoProductSeeder::class,
        ]);
    }
}
