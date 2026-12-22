<?php

namespace App\Providers;

use App\Repositories\Reports\Contracts\ReportRepositoryInterface;
use App\Repositories\Reports\EloquentReportRepository;
use Illuminate\Support\ServiceProvider;

/**
 * Binds reporting repository interfaces to their Eloquent implementations.
 *
 * Report-oriented data access lives behind interfaces so it can be swapped
 * or mocked in tests without touching controllers or services.
 */
class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register report repository bindings.
     */
    public function register(): void
    {
        $this->app->bind(ReportRepositoryInterface::class, EloquentReportRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
