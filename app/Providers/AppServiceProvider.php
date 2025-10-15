<?php

namespace App\Providers;

use App\Models\MenuModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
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
    public function boot()
    {
        // Pass notifications to every view
        View::composer('*', function ($view) {
            if (Auth::check())
            {
                // Assuming the admin is authenticated
                $admin = auth()->user();

                $roleId = auth()->user()->roleUser->role_id;

                // ini yang
                $menus = MenuModel::whereNull('parent_id')
                    ->whereHas('roles', function ($query) use ($roleId) {
                        $query->where('role_id', $roleId);
                    })
                    ->with(['children' => function ($query) use ($roleId) {
                        $query->whereHas('roles', function ($q) use ($roleId) {
                            $q->where('role_id', $roleId);
                        })->orderBy('order');
                    }])
                    ->orderBy('order')
                    ->get();

                // Check if admin is authenticated and fetch unread notifications
                if ($admin) {
                    $notifications = $admin->unreadNotifications()->limit(25)->get();
                    $view->with([
                        'notifications' => $notifications,
                        'menus' => $menus,
                    ]);
                }
            }

        });
    }

}
