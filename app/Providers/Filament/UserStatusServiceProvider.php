<?php

namespace App\Providers\Filament;

use App\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class UserStatusServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot()
    {
        // Listen for login events
        Event::listen(Login::class, function ($event) {
            $guard = $event->guard;
            $user = $event->user;
            
            if ($guard === 'admin') {
                $user->update([
                    'last_seen_at' => now(),
                    'is_online_filament' => true
                ]);
            } elseif ($guard === 'web') {
                $user->update([
                    'last_seen_at' => now(),
                    'is_online_laravel' => true
                ]);
            }
        });

        // Listen for logout events
        Event::listen(Logout::class, function ($event) {
            $guard = $event->guard;
            $user = $event->user;
            
            if ($user) {
                if ($guard === 'admin') {
                    $user->update(['is_online_filament' => false]);
                } elseif ($guard === 'web') {
                    $user->update(['is_online_laravel' => false]);
                }
            }
        });
    }
}
