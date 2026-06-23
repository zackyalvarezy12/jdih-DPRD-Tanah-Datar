<?php

namespace App\Providers;

use App\Models\ContactMessage;
use App\Models\GuestBook;
use App\Models\Notification;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Paginator::defaultView('pagination.custom');
        Paginator::defaultSimpleView('pagination.simple');

        View::composer('layouts.admin', function ($view) {
            $view->with('adminBadgeCounts', Cache::remember('admin.layout.badge_counts', 60, function () {
                return [
                    'pending_guests' => GuestBook::where('is_approved', false)->count(),
                    'unread_contacts' => ContactMessage::where('is_read', false)->count(),
                    'unread_notifications' => Notification::unread()->count(),
                ];
            }));
        });
    }
}
