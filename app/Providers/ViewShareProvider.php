<?php

namespace App\Providers;

use App\Models\Municipal;
use App\Notifications\UserNotification;
use App\Models\PropertyStatus;
use App\Models\SiteSetting;
use App\Models\Sponser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewShareProvider extends ServiceProvider
{
    /**
     * Cached data shared with every view for the current request.
     */
    private ?array $shared = null;

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * The lookups are performed lazily inside view composers so console
     * commands (migrate, queue:work, route:list, ...) never touch the
     * database while booting the application.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $view->with($this->sharedData());
        });

        View::composer('admin.partials.navbar', function ($view) {
            $unReadNotifications = [];

            if (Auth::check()) {
                $unReadNotifications = Auth::user()
                    ->unreadNotifications()
                    ->orderBy('created_at', 'desc')
                    ->get()
                    ->toArray();
            }

            $view->with('unReadNotifications', $unReadNotifications);
        });

        View::composer('frontend.partials.notification-partial', function ($view) {
            $unReadNotifications = [];

            if (Auth::check()) {
                $unReadNotifications = Auth::user()
                    ->unreadNotifications()
                    ->where('type', '=', UserNotification::class)
                    ->orderBy('created_at', 'desc')
                    ->get()
                    ->toArray();
            }

            $view->with('unReadNotifications', $unReadNotifications);
        });
    }

    /**
     * Data historically shared with every Blade view.
     */
    private function sharedData(): array
    {
        if ($this->shared !== null) {
            return $this->shared;
        }

        try {
            $this->shared = [
                'setting' => SiteSetting::find(1),
                'sponsers' => Sponser::where('status', 1)->get(),
                'sitePropertyStatuses' => PropertyStatus::all(),
                'municipals' => Municipal::get(),
            ];
        } catch (\Throwable $e) {
            // The database may not be migrated yet (e.g. during install).
            $this->shared = [
                'setting' => null,
                'sponsers' => collect(),
                'sitePropertyStatuses' => collect(),
                'municipals' => collect(),
            ];
        }

        return $this->shared;
    }
}
