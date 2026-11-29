<?php

namespace App\Providers;

use App\Models\Product;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        Paginator::defaultView('partials.pagination');

        View::composer('layouts.app', function ($view) {
            $lowStock = Product::where('is_active', true)
                ->whereColumn('quantity', '<=', 'minimum_stock')
                ->orderBy('quantity')
                ->get();
            $view->with('navLowStock', $lowStock);
        });
    }
}
