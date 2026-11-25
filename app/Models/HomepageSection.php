<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable(['key', 'placement', 'eyebrow', 'title', 'description', 'image_path', 'image_path_tablet', 'image_path_mobile', 'link_url', 'link_label', 'sort_order', 'is_active'])]
class HomepageSection extends Model
{
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @param  Builder<HomepageSection>  $query
     * @return Builder<HomepageSection>
     */
    public function scopePlacement(Builder $query, string $placement): Builder
    {
        return $query->where('placement', $placement)->where('is_active', true)->orderBy('sort_order');
    }

    public function hasImage(): bool
    {
        return filled($this->image_path) || filled($this->image_path_tablet) || filled($this->image_path_mobile);
    }

    /**
     * @param  'desktop'|'tablet'|'mobile'|null  $variant
     */
    public function imageUrl(?string $variant = 'desktop'): ?string
    {
        $path = match ($variant) {
            'tablet' => $this->image_path_tablet ?: $this->image_path ?: $this->image_path_mobile,
            'mobile' => $this->image_path_mobile ?: $this->image_path_tablet ?: $this->image_path,
            default => $this->image_path ?: $this->image_path_tablet ?: $this->image_path_mobile,
        };

        if (! $path) {
            return null;
        }

        return Storage::disk('public')->url($path);
    }

    /**
     * URL for an uploaded variant with no fallback (admin previews).
     *
     * @param  'desktop'|'tablet'|'mobile'  $variant
     */
    public function uploadedImageUrl(string $variant): ?string
    {
        $path = match ($variant) {
            'tablet' => $this->image_path_tablet,
            'mobile' => $this->image_path_mobile,
            default => $this->image_path,
        };

        return $path ? Storage::disk('public')->url($path) : null;
    }
}
