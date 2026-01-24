<?php

namespace App\Providers;

use App\Models\Service;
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
        // Share services data with home view
        View::composer('home', function ($view) {
            $services = Service::where('is_active', true)->orderBy('order')->get();
            $view->with('services', $services);
        });
    }
}
