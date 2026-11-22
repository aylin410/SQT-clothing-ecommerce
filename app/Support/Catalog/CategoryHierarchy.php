<?php

namespace App\Support\Catalog;

use App\Models\Category;
use Illuminate\Support\Collection;

final class CategoryHierarchy
{
    /**
     * @return Collection<int, Category>
     */
    public static function load(): Collection
    {
        return Category::query()
            ->withCount('products')
            ->with('parent')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    /**
     * Depth-first rows. Depth is set as a temporary attribute.
     *
     * @param  Collection<int, Category>  $categories
     * @return Collection<int, Category>
     */
    public static function flatten(Collection $categories, bool $activeOnly = false): Collection
    {
        $items = $activeOnly
            ? $categories->filter(fn (Category $category): bool => $category->is_active)->values()
            : $categories;

        $byParent = $items->groupBy(fn (Category $category): int => (int) ($category->parent_id ?? 0));
        $rows = collect();

        $walk = function (int $parentId, int $depth) use (&$walk, $byParent, &$rows): void {
            foreach ($byParent->get($parentId, collect()) as $category) {
                $category->setAttribute('depth', $depth);
                $rows->push($category);
                $walk((int) $category->id, $depth + 1);
            }
        };

        $walk(0, 0);

        return $rows;
    }

    /**
     * @param  Collection<int, Category>  $categories
     * @return list<int>
     */
    public static function descendantAndSelfIds(int $categoryId, Collection $categories): array
    {
        $ids = [$categoryId];

        foreach ($categories->where('parent_id', $categoryId) as $child) {
            $ids = array_merge($ids, self::descendantAndSelfIds((int) $child->id, $categories));
        }

        return $ids;
    }

    /**
     * Active categories whose ancestors are also active.
     *
     * @return list<array{slug: string, name: string, depth: int}>
     */
    public static function navigationRows(): array
    {
        $all = Category::query()->orderBy('sort_order')->orderBy('name')->get();
        $activeIds = $all->where('is_active', true)->pluck('id')->all();

        $visible = $all->filter(function (Category $category) use ($all, $activeIds): bool {
            if (! $category->is_active) {
                return false;
            }

            $cursor = $category->parent_id;
            $guard = 0;
            while ($cursor) {
                if (! in_array((int) $cursor, $activeIds, true)) {
                    return false;
                }
                $cursor = $all->firstWhere('id', $cursor)?->parent_id;
                $guard++;
                if ($guard > 25) {
                    return false;
                }
            }

            return true;
        })->values();

        return self::flatten($visible)
            ->map(fn (Category $category): array => [
                'slug' => $category->slug,
                'name' => $category->name,
                'depth' => (int) $category->getAttribute('depth'),
            ])
            ->all();
    }
}
