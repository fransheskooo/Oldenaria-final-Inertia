<?php

namespace App\Providers;

use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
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
        Inertia::share([
            'auth' => fn () => [
                'user' => request()->user()
                    ? request()->user()->only('id', 'name', 'email')
                    : null,
            ],
            'flash' => fn () => [
                'success' => session('success'),
                'error' => session('error'),
            ],
            'authRoutes' => fn () => [
                'login' => Route::has('login') ? route('login') : null,
                'register' => Route::has('register') ? route('register') : null,
            ],
        ]);
    }
}
