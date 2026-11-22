<?php

namespace App\Support\Storefront;

/**
 * Supplies active product categories for the storefront Products dropdown.
 *
 * Phase 1A binds a preview implementation. When category CRUD exists, bind an
 * Eloquent implementation in AppServiceProvider instead of changing Blade.
 */
interface NavigationCategoryProvider
{
    /**
     * Active categories only, depth-first for nested menus.
     *
     * @return list<array{slug: string, name: string, depth?: int}>
     */
    public function activeForNavigation(): array;
}
