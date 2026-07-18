<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Http\Request;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Services\Donation\PaymentGatewayInterface::class,
            config('services.payment.gateway') === 'razorpay'
                ? \App\Services\Donation\RazorpayPaymentGateway::class
                : \App\Services\Donation\SimulatedPaymentGateway::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\Gate::before(function ($user, $ability) {
            return $user->hasRole('Super Admin') ? true : null;
        });

        \App\Models\BloodRequest::observe(\App\Observers\BloodRequestObserver::class);

        // Rate limit for contact form (3 per minute)
        \Illuminate\Support\Facades\RateLimiter::for('contact', function (Request $request) {
            return \Illuminate\Cache\RateLimiting\Limit::perMinute(3)->by($request->ip());
        });

        // Rate limit for blood requests (5 per hour)
        \Illuminate\Support\Facades\RateLimiter::for('blood-request', function (Request $request) {
            return \Illuminate\Cache\RateLimiting\Limit::perHour(5)->by($request->ip());
        });
    }
}
