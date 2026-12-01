<?php

namespace App\Providers;

use App\Models\Category;
use App\Services\CartService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        View::composer(['layouts.app', 'partials.*'], function ($view) {
            try {
                $cartService = app(CartService::class);
                $view->with('bagCount', $cartService->getItemCount());
                $view->with('navCategories', Category::where('is_active', true)->orderBy('sort_order')->get());
            } catch (\Throwable) {
                $view->with('bagCount', 0);
                $view->with('navCategories', collect());
            }
        });
    }
}
