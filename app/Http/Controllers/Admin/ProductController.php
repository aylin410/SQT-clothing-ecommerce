<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProductGender;
use App\Enums\ProductSeason;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\Size;
use App\Services\Catalog\ProductCatalogWriter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private readonly ProductCatalogWriter $writer) {}

    public function index(Request $request): View
    {
        $query = Product::query()->with('category')->latest();

        if ($search = $request->string('q')->toString()) {
            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        return view('admin.products.index', [
            'products' => $query->paginate(15)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', $this->formData(new Product([
            'is_active' => true,
            'gender' => ProductGender::Unisex,
        ])));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $product = $this->writer->save(
            new Product,
            $this->productAttributes($request),
            $this->uploadedImages($request),
            [],
            $request->input('variants', []),
            $request->integer('primary_image_id') ?: null,
        );

        return redirect()->route('admin.products.edit', $product)->with('status', 'Product created.');
    }

    public function edit(Product $product): View
    {
        $product->load(['images', 'variants']);

        return view('admin.products.form', $this->formData($product));
    }

    public function update(StoreProductRequest $request, Product $product): RedirectResponse
    {
        $this->writer->save(
            $product,
            $this->productAttributes($request),
            $this->uploadedImages($request),
            $request->input('remove_image_ids', []),
            $request->input('variants', []),
            $request->integer('primary_image_id') ?: null,
        );

        return redirect()->route('admin.products.edit', $product)->with('status', 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->writer->delete($product);

        return redirect()->route('admin.products.index')->with('status', 'Product deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(Product $product): array
    {
        return [
            'product' => $product,
            'categories' => Category::query()->orderBy('name')->get(),
            'sizes' => Size::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'colors' => Color::query()->where('is_active', true)->orderBy('name')->get(),
            'genders' => ProductGender::cases(),
            'seasons' => ProductSeason::cases(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function productAttributes(StoreProductRequest $request): array
    {
        $data = $request->safe()->only([
            'name', 'slug', 'description', 'category_id', 'base_price', 'gender', 'season',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $data['season'] = $data['season'] ?? null;

        return $data;
    }

    /**
     * @return list<\Illuminate\Http\UploadedFile>
     */
    private function uploadedImages(StoreProductRequest $request): array
    {
        $images = $request->file('images', []);

        if ($images === null) {
            return [];
        }

        return is_array($images) ? array_values($images) : [$images];
    }
}
