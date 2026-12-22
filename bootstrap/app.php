<?php

use App\Console\Commands\UpdateProfileNotificationCommand;
use App\Http\Middleware\isOnlyManager;
use App\Http\Middleware\isOnlyUser;
use App\Http\Middleware\UserManager;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middleware\RoleMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // Web routes keep their original "App\Http\Controllers" namespace
            // resolution (routes reference controllers as "Admin\...", etc.).
            Route::middleware('web')
                ->namespace('App\\Http\\Controllers')
                ->group(base_path('routes/web.php'));

            Route::middleware('api')
                ->prefix('api')
                ->namespace('App\\Http\\Controllers\\Api\\V1')
                ->group(base_path('routes/api.php'));
        },
    )
    ->withCommands([
        UpdateProfileNotificationCommand::class,
    ])
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'user-manager' => UserManager::class,
            'isOnlyUser' => isOnlyUser::class,
            'isOnlyManager' => isOnlyManager::class,
        ]);

        $middleware->redirectGuestsTo(
            fn (Request $request) => $request->expectsJson() ? null : route('login')
        );

        $middleware->redirectUsersTo(
            fn () => route('fe.home')
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })
    ->withSchedule(function (Schedule $schedule): void {
        $schedule->command('update:profile')
            ->weekly()
            ->withoutOverlapping();
    })
    ->create();
