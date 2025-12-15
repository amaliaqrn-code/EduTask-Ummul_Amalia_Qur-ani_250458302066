<?php

namespace App\Providers;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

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
    View::composer('*', function ($view) {
        if (Auth::check()) {
            $count = Notification::where('user_id', Auth::id())
                ->where('is_read', false)
                ->count();

            $view->with('unreadNotifications', $count);
        }
    });

    if (app()->environment('local')) {
            URL::forceScheme('http');
        }
    }
}
