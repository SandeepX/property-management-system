<?php

namespace App\Providers;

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
        // PostgreSQL does not need the MySQL index-length workaround, but
        // keeping the default 191 keeps the schema portable to MySQL if needed.
        Schema::defaultStringLength(191);
    }
}
