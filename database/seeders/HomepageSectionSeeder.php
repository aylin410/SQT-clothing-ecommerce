<?php

namespace Database\Seeders;

use App\Models\HomepageSection;
use Illuminate\Database\Seeder;

class HomepageSectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            [
                'key' => 'hero',
                'placement' => 'hero',
                'eyebrow' => 'VELORA',
                'title' => 'Everyday Style, Effortlessly.',
                'description' => 'A considered wardrobe of cotton, linen, and wool.',
                'link_url' => '/shop',
                'link_label' => 'Discover',
                'sort_order' => 1,
            ],
            [
                'key' => 'tile-women',
                'placement' => 'tiles',
                'eyebrow' => 'Women',
                'title' => 'Clothing',
                'description' => null,
                'link_url' => '/collections/women',
                'link_label' => 'Discover',
                'sort_order' => 1,
            ],
            [
                'key' => 'tile-men',
                'placement' => 'tiles',
                'eyebrow' => 'Men',
                'title' => 'Tailoring',
                'description' => null,
                'link_url' => '/collections/men',
                'link_label' => 'Discover',
                'sort_order' => 2,
            ],
            [
                'key' => 'tile-season',
                'placement' => 'tiles',
                'eyebrow' => 'Fall / Winter',
                'title' => 'Outerwear',
                'description' => null,
                'link_url' => '/collections/fall-winter',
                'link_label' => 'Discover',
                'sort_order' => 3,
            ],
            [
                'key' => 'editorial-city',
                'placement' => 'editorial',
                'eyebrow' => 'Modern city codes',
                'title' => 'Outerwear',
                'description' => 'Structured coats and quiet layers for the season.',
                'link_url' => '/collections/fall-winter',
                'link_label' => 'Discover',
                'sort_order' => 1,
            ],
            [
                'key' => 'editorial-office',
                'placement' => 'editorial',
                'eyebrow' => 'Office edit',
                'title' => 'Modern tailoring',
                'description' => 'Clean shirts and trousers with an easy silhouette.',
                'link_url' => '/shop',
                'link_label' => 'Discover',
                'sort_order' => 2,
            ],
            [
                'key' => 'story',
                'placement' => 'story',
                'eyebrow' => null,
                'title' => 'About VELORA',
                'description' => 'VELORA is a course-project fashion store. Titles, descriptions, and images on this page are edited in the admin homepage sections.',
                'link_url' => '/about',
                'link_label' => 'Read more',
                'sort_order' => 1,
            ],
        ];

        foreach ($sections as $section) {
            HomepageSection::query()->updateOrCreate(
                ['key' => $section['key']],
                $section + ['is_active' => true],
            );
        }
    }
}
