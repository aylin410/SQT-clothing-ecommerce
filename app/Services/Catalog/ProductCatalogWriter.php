<?php

namespace App\Services\Catalog;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductCatalogWriter
{
    /**
     * @param  array<string, mixed>  $attributes
     * @param  list<UploadedFile>  $newImages
     * @param  list<int>  $removeImageIds
     * @param  list<array<string, mixed>>  $variants
     */
    public function save(Product $product, array $attributes, array $newImages, array $removeImageIds, array $variants, ?int $primaryImageId): Product
    {
        return DB::transaction(function () use ($product, $attributes, $newImages, $removeImageIds, $variants, $primaryImageId): Product {
            $product->fill($attributes);
            $product->save();

            $this->syncImages($product, $newImages, $removeImageIds, $primaryImageId);
            $this->syncVariants($product, $variants);

            return $product->refresh()->load(['category', 'images', 'variants']);
        });
    }

    public function delete(Product $product): void
    {
        DB::transaction(function () use ($product): void {
            foreach ($product->images as $image) {
                Storage::disk('public')->delete($image->image_path);
            }

            $product->delete();
        });
    }

    /**
     * @param  list<UploadedFile>  $newImages
     * @param  list<int>  $removeImageIds
     */
    private function syncImages(Product $product, array $newImages, array $removeImageIds, ?int $primaryImageId): void
    {
        if ($removeImageIds !== []) {
            $images = $product->images()->whereIn('id', $removeImageIds)->get();
            foreach ($images as $image) {
                Storage::disk('public')->delete($image->image_path);
                $image->delete();
            }
        }

        foreach ($newImages as $index => $file) {
            $path = $file->store('products/'.$product->id, 'public');
            $product->images()->create([
                'image_path' => $path,
                'alt_text' => $product->name,
                'sort_order' => ($product->images()->max('sort_order') ?? 0) + $index + 1,
                'is_primary' => false,
            ]);
        }

        $product->unsetRelation('images');
        $images = $product->images()->get();

        if ($images->isEmpty()) {
            return;
        }

        $primary = $images->firstWhere('id', $primaryImageId) ?? $images->first();
        $product->images()->update(['is_primary' => false]);
        $primary->update(['is_primary' => true]);
    }

    /**
     * @param  list<array<string, mixed>>  $variants
     */
    private function syncVariants(Product $product, array $variants): void
    {
        $keptIds = [];

        foreach ($variants as $row) {
            if (! empty($row['_delete']) && ! empty($row['id'])) {
                ProductVariant::query()
                    ->where('product_id', $product->id)
                    ->whereKey($row['id'])
                    ->delete();

                continue;
            }

            if (! empty($row['_delete'])) {
                continue;
            }

            $payload = [
                'size_id' => $row['size_id'],
                'color_id' => $row['color_id'],
                'sku' => ($row['sku'] ?? '') !== '' ? $row['sku'] : $this->makeSku($product),
                'stock_quantity' => (int) $row['stock_quantity'],
                'price_override' => ($row['price_override'] ?? '') !== '' && ($row['price_override'] ?? null) !== null
                    ? $row['price_override']
                    : null,
                'is_active' => ! empty($row['is_active']),
            ];

            if (! empty($row['id'])) {
                $variant = ProductVariant::query()
                    ->where('product_id', $product->id)
                    ->whereKey($row['id'])
                    ->firstOrFail();
                $variant->update($payload);
                $keptIds[] = $variant->id;
            } else {
                $variant = $product->variants()->create($payload);
                $keptIds[] = $variant->id;
            }
        }

        $product->variants()->whereNotIn('id', $keptIds)->delete();
    }

    private function makeSku(Product $product): string
    {
        do {
            $sku = strtoupper(Str::slug($product->slug).'-'.Str::upper(Str::random(4)));
        } while (ProductVariant::query()->where('sku', $sku)->exists());

        return $sku;
    }
}
