<?php

namespace App\Providers;

use App\Models\Discussion;
use Illuminate\Support\ServiceProvider;
use View;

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
        View::share('latestDiscussions', Discussion::latest()->take(5)->get());
    }
}
