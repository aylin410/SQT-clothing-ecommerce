<?php

namespace App\Support\Catalog;

use App\Enums\ProductGender;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

final class RelatedProductFinder
{
    private const int LIMIT = 4;

    /**
     * @return Collection<int, Product>
     */
    public function for(Product $product): Collection
    {
        $category = $product->category;
        if ($category === null) {
            return $this->genderFallback($product, collect());
        }

        $selected = collect();
        $excludeIds = [$product->id];

        $sameCategory = $this->baseQuery($excludeIds)
            ->where('category_id', $category->id)
            ->latest()
            ->limit(self::LIMIT)
            ->get();

        $selected = $this->mergeUnique($selected, $sameCategory);
        $excludeIds = $this->excludeIds($selected, $excludeIds);

        if ($selected->count() >= self::LIMIT) {
            return $selected->take(self::LIMIT);
        }

        $siblingCategoryIds = Category::query()
            ->where('parent_id', $category->parent_id)
            ->where('id', '!=', $category->id)
            ->pluck('id')
            ->all();

        if ($siblingCategoryIds !== []) {
            $siblings = $this->baseQuery($excludeIds)
                ->whereIn('category_id', $siblingCategoryIds)
                ->latest()
                ->limit(self::LIMIT - $selected->count())
                ->get();
            $selected = $this->mergeUnique($selected, $siblings);
            $excludeIds = $this->excludeIds($selected, $excludeIds);
        }

        if ($selected->count() >= self::LIMIT) {
            return $selected->take(self::LIMIT);
        }

        if ($category->parent_id !== null) {
            $parent = Category::query()->find($category->parent_id);
            if ($parent !== null) {
                $all = CategoryHierarchy::load();
                $descendantIds = CategoryHierarchy::descendantAndSelfIds((int) $parent->id, $all);
                $descendantIds = array_values(array_diff($descendantIds, [$category->id], $siblingCategoryIds));

                if ($descendantIds !== []) {
                    $fromTree = $this->baseQuery($excludeIds)
                        ->whereIn('category_id', $descendantIds)
                        ->latest()
                        ->limit(self::LIMIT - $selected->count())
                        ->get();
                    $selected = $this->mergeUnique($selected, $fromTree);
                    $excludeIds = $this->excludeIds($selected, $excludeIds);
                }
            }
        }

        if ($selected->count() >= self::LIMIT) {
            return $selected->take(self::LIMIT);
        }

        return $this->genderFallback($product, $selected, $excludeIds)->take(self::LIMIT);
    }

    /**
     * @param  list<int>  $excludeIds
     * @return Builder<Product>
     */
    private function baseQuery(array $excludeIds): Builder
    {
        return Product::query()
            ->active()
            ->with(['category', 'images'])
            ->when($excludeIds !== [], fn (Builder $query): Builder => $query->whereNotIn('id', $excludeIds));
    }

    /**
     * @param  Collection<int, Product>  $selected
     * @param  Collection<int, Product>  $incoming
     * @return Collection<int, Product>
     */
    private function mergeUnique(Collection $selected, Collection $incoming): Collection
    {
        foreach ($incoming as $item) {
            if ($selected->contains('id', $item->id)) {
                continue;
            }
            $selected->push($item);
        }

        return $selected;
    }

    /**
     * @param  Collection<int, Product>  $selected
     * @param  list<int>  $excludeIds
     * @return list<int>
     */
    private function excludeIds(Collection $selected, array $excludeIds): array
    {
        return array_values(array_unique([...$excludeIds, ...$selected->pluck('id')->all()]));
    }

    /**
     * @param  Collection<int, Product>  $selected
     * @param  list<int>  $excludeIds
     * @return Collection<int, Product>
     */
    private function genderFallback(Product $product, Collection $selected, array $excludeIds = []): Collection
    {
        $excludeIds = $this->excludeIds($selected, $excludeIds === [] ? [$product->id] : $excludeIds);

        $query = $this->baseQuery($excludeIds);

        $query = match ($product->gender) {
            ProductGender::Women => $query->forWomen(),
            ProductGender::Men => $query->forMen(),
            ProductGender::Unisex => $query,
        };

        $more = $query->latest()->limit(self::LIMIT - $selected->count())->get();

        return $this->mergeUnique($selected, $more);
    }
}
