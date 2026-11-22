<?php

namespace App\Support\UiPreview;

use App\Support\Storefront\NavigationCategoryProvider;

/**
 * Reads isolated UI preview categories. This is not MySQL.
 * Replace the service binding with an Eloquent provider in Phase 1B+.
 */
final class PreviewNavigationCategoryProvider implements NavigationCategoryProvider
{
    public function activeForNavigation(): array
    {
        $categories = array_values(array_filter(
            CatalogPreview::categories(),
            fn (array $category): bool => (bool) ($category['is_active'] ?? true),
        ));

        usort($categories, fn (array $a, array $b): int => ($a['sort_order'] ?? 0) <=> ($b['sort_order'] ?? 0));

        return array_map(
            fn (array $category): array => [
                'slug' => $category['slug'],
                'name' => $category['name'],
                'depth' => 0,
            ],
            $categories,
        );
    }
}
