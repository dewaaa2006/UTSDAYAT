<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Tentukan prefix route untuk aplikasi Anda.
     */
    public const HOME = '/home';

    /**
     * Terapkan konfigurasi batasan rate untuk aplikasi Anda.
     */
    public function boot(): void
    {
        // Mendefinisikan batasan rate untuk API
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        $this->routes(function () {
            // Konfigurasi untuk route API
            Route::middleware('api') // Menerapkan middleware 'api'
                ->prefix('api')        // Memberikan prefix '/api'
                ->group(base_path('routes/api.php')); // Memuat file route API

            // Konfigurasi untuk route WEB
            Route::middleware('web') // Menerapkan middleware 'web'
                ->group(base_path('routes/web.php')); // Memuat file route WEB
        });
    }
}