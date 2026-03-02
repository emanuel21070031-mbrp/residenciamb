<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\View;
use App\Models\Announcement;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            if (auth()->check()) {
                $latestAnnouncement = Announcement::where('is_active', true)
                    ->orderBy('created_at', 'desc')
                    ->first();
                $view->with('latestAnnouncement', $latestAnnouncement);
            }
        });
    }
}
