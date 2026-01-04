<?php

namespace App\Providers;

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
        \Illuminate\Support\Facades\View::composer('layouts.public-navigation', function ($view) {
            $view->with('categories', \App\Models\Category::all());
            $view->with('menus_posts', \App\Models\Post::latest()->take(5)->get());
        });
    }
}
