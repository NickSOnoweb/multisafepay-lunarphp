<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Lunar\Facades\Payments;
use App\Lunar\Payments\MultiSafePay\MultiSafePayDriver;

class LunarServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Register any Lunar-specific bindings here later if needed
    }

    public function boot(): void
    {
        // Register your custom payment driver
        Payments::extend('multisafepay', function () {
            return new MultiSafePayDriver();
        });
    }
}
