<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;
use App\Models\SiteSetting;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $settings = Cache::remember('all_settings', 3600, function () {
                return SiteSetting::all()->pluck('value', 'key');
            });
            $view->with('globalSettings', $settings);
        });
    }
}
