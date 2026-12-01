<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('components.navbar', function ($view) {
            $actor = Auth::guard('organizer')->user() ?? Auth::guard('web')->user();
            $unreadNotificationsCount = $actor ? $actor->unreadNotifications()->count() : 0;

            $view->with('unreadNotificationsCount', $unreadNotificationsCount);
        });
    }
}
