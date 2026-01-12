<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use App\Models\Announcement;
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
        // Share 'globalAnnouncement' with ALL views
        // We use a closure so the database query only runs when needed
        View::composer('*', function ($view) {
            $view->with('globalAnnouncement', Announcement::where('is_active', true)->latest()->first());
        });
    }
}
