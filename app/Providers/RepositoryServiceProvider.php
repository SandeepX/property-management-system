<?php

namespace App\Providers;

use App\Repositories\Reports\Contracts\ReportRepositoryInterface;
use App\Repositories\Reports\EloquentReportRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ReportRepositoryInterface::class, EloquentReportRepository::class);
    }

    public function boot(): void
    {
    }
}
