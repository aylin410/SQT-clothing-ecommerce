<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Models\Category;
use App\Support\Catalog\CategoryHierarchy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $all = CategoryHierarchy::load();

        return view('admin.categories.index', [
            'categories' => CategoryHierarchy::flatten($all),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.categories.form', [
            'category' => new Category([
                'is_active' => true,
                'sort_order' => 0,
                'parent_id' => $request->integer('parent_id') ?: null,
            ]),
            'parents' => CategoryHierarchy::flatten(CategoryHierarchy::load()),
        ]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        Category::query()->create($data);

        return redirect()->route('admin.categories.index')->with('status', 'Category created.');
    }

    public function edit(Category $category): View
    {
        $all = CategoryHierarchy::load();
        $blocked = CategoryHierarchy::descendantAndSelfIds((int) $category->id, $all);

        return view('admin.categories.form', [
            'category' => $category,
            'parents' => CategoryHierarchy::flatten($all)
                ->reject(fn (Category $row): bool => in_array((int) $row->id, $blocked, true)),
        ]);
    }

    public function update(StoreCategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $category->update($data);

        return redirect()->route('admin.categories.index')->with('status', 'Category updated.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists() || $category->children()->exists()) {
            return back()->withErrors([
                'delete' => 'This category still has products or child categories. Deactivate it instead of deleting.',
            ]);
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('status', 'Category deleted.');
    }
}
