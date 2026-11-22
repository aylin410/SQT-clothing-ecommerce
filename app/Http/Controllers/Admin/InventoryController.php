<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateInventoryRequest;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(): View
    {
        return view('admin.inventory', [
            'products' => Product::query()->with(['category', 'variants.size', 'variants.color'])->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateInventoryRequest $request): RedirectResponse
    {
        foreach ($request->validated('stock') as $variantId => $quantity) {
            ProductVariant::query()->whereKey($variantId)->update([
                'stock_quantity' => $quantity,
            ]);
        }

        return redirect()->route('admin.inventory')->with('status', 'Inventory updated.');
    }
}
