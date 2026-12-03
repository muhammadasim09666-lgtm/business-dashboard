<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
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
        // Day 16: only admins may manage users (add/edit/delete).
        // Normal users can only view the list.
        Gate::define('manage-users', function (User $user) {
            return $user->role === 'admin';
        });
    }
}
