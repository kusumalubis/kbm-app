<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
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
        // Standar panjang string default untuk kompatibilitas MySQL / MariaDB di berbagai hosting
        Schema::defaultStringLength(191);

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
