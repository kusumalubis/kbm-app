<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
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
        // Set paginator agar menggunakan template Bootstrap 5 (Sneat Theme)
        Paginator::useBootstrapFive();

        // Set lokalisasi dan timezone aplikasi ke Bahasa Indonesia & WIB
        config(['app.locale' => 'id']);
        config(['app.fallback_locale' => 'en']);
        config(['app.timezone' => 'Asia/Jakarta']);

        Carbon::setLocale('id');
        date_default_timezone_set('Asia/Jakarta');
    }
}
