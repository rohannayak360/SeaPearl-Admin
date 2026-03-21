<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Setting;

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
        View::composer('layouts.admin', function ($view) {
            $user = Auth::user();
            $vendorSetting = null;
            if ($user) {
                $vendorSetting = Setting::where('role_id', $user->role_id)->first();
            }
            $view->with('vendorSetting', $vendorSetting);
            $view->with('authUser', $user);
        });
    }
}
