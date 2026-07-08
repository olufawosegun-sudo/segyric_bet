<?php

declare(strict_types=1);

namespace App\Providers;

use App\Contracts\PaymentProviderInterface;
use App\Services\AuditLogger;
use App\Services\Payments\PaymentProviderRegistry;
use App\Services\Security\DeviceTrustService;
use App\Services\Security\TwoFactorService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class PaymentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Singletons — shared across the request lifecycle
        $this->app->singleton(PaymentProviderRegistry::class);
        $this->app->singleton(AuditLogger::class);
        $this->app->singleton(TwoFactorService::class);
        $this->app->singleton(DeviceTrustService::class);
    }

    public function boot(): void
    {
        // Rate limiters for payment endpoints
        RateLimiter::for('deposit', function (Request $request) {
            return Limit::perMinute(10)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('withdrawal', function (Request $request) {
            return Limit::perMinute(5)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('payment-method', function (Request $request) {
            return Limit::perMinute(15)->by($request->user()?->id ?: $request->ip());
        });
    }
}
