<?php

namespace App\Support\Storefront;

use App\Support\Catalog\CategoryHierarchy;

final class EloquentNavigationCategoryProvider implements NavigationCategoryProvider
{
    public function activeForNavigation(): array
    {
        return CategoryHierarchy::navigationRows();
    }
}
