<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\HomepageSectionController;
use App\Http\Controllers\Admin\PreviewController as AdminPreviewController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Storefront\CategoryController;
use App\Http\Controllers\Storefront\CollectionController;
use App\Http\Controllers\Storefront\ContentController;
use App\Http\Controllers\Storefront\HomeController;
use App\Http\Controllers\Storefront\PlaceholderController;
use App\Http\Controllers\Storefront\ProductController;
use App\Http\Controllers\Storefront\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/shop', ShopController::class)->name('shop');
Route::get('/collections/{slug}', [CollectionController::class, 'show'])->name('collections.show');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');

Route::get('/cart', [PlaceholderController::class, 'cart'])->name('cart');
Route::get('/wishlist', [PlaceholderController::class, 'wishlist'])->name('wishlist');
Route::get('/checkout', [PlaceholderController::class, 'checkout'])->name('checkout');
Route::get('/login', [PlaceholderController::class, 'login'])->name('login');
Route::get('/register', [PlaceholderController::class, 'register'])->name('register');
Route::get('/account', [PlaceholderController::class, 'profile'])->name('account.profile');

Route::get('/about', [ContentController::class, 'about'])->name('about');
Route::get('/contact', [ContentController::class, 'contact'])->name('contact');
Route::get('/faq', [ContentController::class, 'faq'])->name('faq');
Route::get('/shipping-returns', [ContentController::class, 'shipping'])->name('shipping');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
    Route::get('/products/{slug}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::get('/categories', [AdminPreviewController::class, 'categories'])->name('categories.index');
    Route::get('/inventory', [AdminPreviewController::class, 'inventory'])->name('inventory');
    Route::get('/orders', [AdminPreviewController::class, 'orders'])->name('orders');
    Route::get('/customers', [AdminPreviewController::class, 'customers'])->name('customers');
    Route::get('/reports', [AdminPreviewController::class, 'reports'])->name('reports');
    Route::get('/settings', [AdminPreviewController::class, 'settings'])->name('settings');
    Route::get('/homepage', [HomepageSectionController::class, 'index'])->name('homepage.index');
    Route::put('/homepage/{section}', [HomepageSectionController::class, 'update'])->name('homepage.update');
});
