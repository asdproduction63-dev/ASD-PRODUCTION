<?php

namespace App\Providers;

use App\Models\Service;
use App\Support\MockData;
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
        // Data brand (nama, kontak) dibutuhkan header & footer di semua halaman.
        View::composer('components.layouts.app', function ($view) {
            $view->with('brand', MockData::brand());
            $view->with('footerServices', Service::active()->pluck('name', 'slug'));
        });
    }
}
