<?php

namespace App\Providers;

use App\Support\Site;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Site::class);
    }

    public function boot(): void
    {
        RateLimiter::for('enquiry', fn (Request $r) => [Limit::perMinute(5)->by($r->ip()), Limit::perDay(30)->by($r->ip())]);
        RateLimiter::for('login', fn (Request $r) => Limit::perMinute(5)->by(strtolower((string) $r->input('login')).'|'.$r->ip()));
    }
}
