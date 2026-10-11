<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // General API limiter — 100 requests per 15 min per IP
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinutes(15, 100)->by($request->ip());
        });

        // Stricter limiter for write operations — 30 per 15 min per IP
        RateLimiter::for('writes', function (Request $request) {
            return Limit::perMinutes(15, 30)->by($request->ip());
        });
    }
}