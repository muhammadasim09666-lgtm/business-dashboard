<?php

namespace App\Providers;

use App\Models\ActivityLog;
use App\Models\User;
use App\Observers\UserObserver;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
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

        // Activity log: user create/update/delete are logged by the observer,
        // logins are logged here.
        User::observe(UserObserver::class);

        Event::listen(function (Login $event) {
            ActivityLog::record('logged-in', null, "Logged in as {$event->user->name} ({$event->user->email}).", $event->user);
        });
    }
}
