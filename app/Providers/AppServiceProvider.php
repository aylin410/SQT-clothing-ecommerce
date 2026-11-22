<?php

namespace App\Providers;

use App\Support\Storefront\NavigationCategoryProvider;
use App\Support\UiPreview\PreviewNavigationCategoryProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(NavigationCategoryProvider::class, PreviewNavigationCategoryProvider::class);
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
        });
    }
}
