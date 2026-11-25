<?php

namespace App\Providers;

use App\Services\Cart\SessionCart;
use App\Support\Storefront\EloquentNavigationCategoryProvider;
use App\Support\Storefront\NavigationCategoryProvider;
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
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('components.layouts.storefront', function ($view): void {
            $view->with(
                'navigationCategories',
                $this->app->make(NavigationCategoryProvider::class)->activeForNavigation(),
            );
            $view->with(
                'cartItemCount',
                $this->app->make(SessionCart::class)->itemCount(),
            );
        });
    }
}
