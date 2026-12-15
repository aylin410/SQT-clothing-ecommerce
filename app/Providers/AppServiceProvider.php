<?php

namespace App\Providers;

use App\Models\ContactMessage;
use App\Models\StoreSetting;
use App\Models\User;
use App\Services\Cart\SessionCart;
use App\Services\Wishlist\WishlistService;
use App\Support\Storefront\EloquentNavigationCategoryProvider;
use App\Support\Storefront\NavigationCategoryProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(NavigationCategoryProvider::class, EloquentNavigationCategoryProvider::class);
        $this->app->singleton(SessionCart::class);
        $this->app->singleton(WishlistService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Route::bind('customer', function (string $value): User {
            return User::query()->findOrFail($value);
        });

        View::composer(['components.layouts.storefront', 'components.product-card', 'storefront.*'], function ($view): void {
            $view->with(
                'navigationCategories',
                $this->app->make(NavigationCategoryProvider::class)->activeForNavigation(),
            );
            $view->with(
                'cartItemCount',
                $this->app->make(SessionCart::class)->itemCount(),
            );
            $view->with('storeSettings', StoreSetting::current());
            $wishlist = $this->app->make(WishlistService::class);
            $view->with('wishlistCount', $wishlist->count());
            $view->with('wishlistProductIds', $wishlist->ids());
        });

        View::composer('components.layouts.admin', function ($view): void {
            $view->with(
                'unreadMessageCount',
                ContactMessage::query()->whereNull('read_at')->count(),
            );
        });
    }
}
