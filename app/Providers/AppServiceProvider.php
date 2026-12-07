<?php

namespace App\Providers;

use Illuminate\Support\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // أسماء الأيام والشهور بالعربي في كل translatedFormat()
        Carbon::setLocale(config('app.locale', 'ar'));
    }
}
