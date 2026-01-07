<?php

namespace App\Providers;
use Carbon\Carbon;
use Illuminate\Support\Facades\View;
use App\Models\Sosmed;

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
        View::composer('components.cta', function ($view) {
        $view->with('socials', Sosmed::first());
    });
        View::composer('components.footer', function ($view) {
        $view->with('socials', Sosmed::first());
    });
        Carbon::setLocale('id');
    }
}
