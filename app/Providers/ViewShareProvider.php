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
    private ?array $shared = null;

    public function register(): void
    {
    }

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
