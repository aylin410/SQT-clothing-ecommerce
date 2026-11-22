<?php

namespace App\Http\Controllers\Storefront;

use App\Enums\ProductGender;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Support\Catalog\CategoryHierarchy;
use App\Support\Catalog\StorefrontProductPresenter;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CategoryController extends Controller
{
    public function show(Request $request, string $slug): View
    {
        $category = Category::query()->where('slug', $slug)->where('is_active', true)->first();

        if ($category === null) {
            throw new NotFoundHttpException('Category not found.');
        }

        $all = CategoryHierarchy::load();
        $ids = CategoryHierarchy::descendantAndSelfIds((int) $category->id, $all);

        $query = Product::query()
            ->active()
            ->with(['category', 'images'])
            ->whereIn('category_id', $ids);

        $gender = $request->string('gender')->toString();
        if ($gender === ProductGender::Women->value) {
            $query->forWomen();
        } elseif ($gender === ProductGender::Men->value) {
            $query->forMen();
        }

        $products = $query->latest()->get();

        return view('storefront.category', [
            'category' => [
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
            ],
            'products' => StorefrontProductPresenter::cards($products),
            'gender' => $gender,
        ]);
    }
}
