<?php

namespace App\Http\Requests\Admin;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreCategoryRequest extends FormRequest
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
        $categoryId = $this->route('category')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('categories', 'slug')->ignore($categoryId)],
            'description' => ['nullable', 'string', 'max:2000'],
            'parent_id' => ['nullable', 'integer', 'exists:categories,id', Rule::notIn(array_filter([$categoryId]))],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $parentId = $this->integer('parent_id') ?: null;
            $category = $this->route('category');

            if ($parentId === null || ! $category instanceof Category) {
                return;
            }

            $cursor = $parentId;
            $guard = 0;
            while ($cursor) {
                if ((int) $cursor === (int) $category->id) {
                    $validator->errors()->add('parent_id', 'A category cannot use a descendant as its parent.');

                    return;
                }
                $cursor = Category::query()->whereKey($cursor)->value('parent_id');
                $guard++;
                if ($guard > 25) {
                    $validator->errors()->add('parent_id', 'The category hierarchy is too deep.');

                    return;
                }
            }
        });
    }
}
