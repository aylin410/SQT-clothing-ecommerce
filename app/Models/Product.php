<?php

namespace App\Models;

use App\Enums\ProductGender;
use App\Enums\ProductSeason;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['category_id', 'name', 'slug', 'description', 'base_price', 'gender', 'season', 'is_active'])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'gender' => ProductGender::class,
            'season' => ProductSeason::class,
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function primaryImagePath(): ?string
    {
        $image = $this->images->firstWhere('is_primary', true) ?? $this->images->first();

        return $image?->image_path;
    }

    /**
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Women collection: women's and unisex pieces.
     *
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeForWomen(Builder $query): Builder
    {
        return $query->whereIn('gender', [ProductGender::Women, ProductGender::Unisex]);
    }

    /**
     * Men collection: men's and unisex pieces.
     *
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeForMen(Builder $query): Builder
    {
        return $query->whereIn('gender', [ProductGender::Men, ProductGender::Unisex]);
    }

    /**
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeForSeason(Builder $query, ProductSeason $season): Builder
    {
        return $query->where('season', $season);
    }

    /**
     * New Arrivals: newest catalog rows by created_at. Not a category.
     *
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeNewArrivals(Builder $query): Builder
    {
        return $query->latest('created_at');
    }
}
