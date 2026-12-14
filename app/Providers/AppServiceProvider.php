<?php

namespace App\Providers;

use App\Support\SystemIdentity;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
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
        View::share('appName', SystemIdentity::name());
        View::share('systemIdentity', SystemIdentity::class);
    }
}
