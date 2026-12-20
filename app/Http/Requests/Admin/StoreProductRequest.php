<?php

namespace App\Http\Requests\Admin;

use App\Enums\ProductGender;
use App\Enums\ProductSeason;
use App\Models\ProductVariant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin')?->isAdmin() === true;
    }

    protected function prepareForValidation(): void
    {
        if (! $this->filled('slug') && $this->filled('name')) {
            $this->merge(['slug' => str($this->string('name'))->slug()->toString()]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $product = $this->route('product');
        $productId = $product?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('products', 'slug')->ignore($productId)],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'base_price' => ['required', 'numeric', 'min:0.01'],
            'gender' => ['required', Rule::enum(ProductGender::class)],
            'season' => ['nullable', Rule::enum(ProductSeason::class)],
            'is_active' => ['sometimes', 'boolean'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image_ids' => ['nullable', 'array'],
            'remove_image_ids.*' => ['integer'],
            'primary_image_id' => ['nullable', 'integer'],
            'variants' => ['required', 'array', 'min:1'],
            'variants.*.id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'variants.*.size_id' => ['required', 'integer', 'exists:sizes,id'],
            'variants.*.color_id' => ['required', 'integer', 'exists:colors,id'],
            'variants.*.sku' => ['nullable', 'string', 'max:64'],
            'variants.*.stock_quantity' => ['required', 'integer', 'min:0'],
            'variants.*.price_override' => ['nullable', 'numeric', 'min:0'],
            'variants.*.is_active' => ['sometimes', 'boolean'],
            'variants.*._delete' => ['sometimes', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $pairs = [];
            $skus = [];

            $remaining = 0;

            foreach ($this->input('variants', []) as $index => $variant) {
                if (! empty($variant['_delete'])) {
                    continue;
                }

                $remaining++;

                $pair = ($variant['size_id'] ?? '').'-'.($variant['color_id'] ?? '');
                if (isset($pairs[$pair])) {
                    $validator->errors()->add("variants.$index.size_id", 'Each size and color pair must be unique.');
                }
                $pairs[$pair] = true;

                $sku = trim((string) ($variant['sku'] ?? ''));
                if ($sku === '') {
                    continue;
                }
                if (isset($skus[strtolower($sku)])) {
                    $validator->errors()->add("variants.$index.sku", 'SKU values must be unique on this form.');
                }
                $skus[strtolower($sku)] = true;

                $query = ProductVariant::query()->where('sku', $sku);
                if (! empty($variant['id'])) {
                    $query->where('id', '!=', $variant['id']);
                }
                if ($query->exists()) {
                    $validator->errors()->add("variants.$index.sku", 'This SKU is already in use.');
                }
            }

            if ($remaining < 1) {
                $validator->errors()->add('variants', 'Add at least one size and color combination.');
            }
        });
    }
}
