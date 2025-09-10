<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UpdateUserOnlineStatus
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            // Update if last_seen_at is null or if more than 1 minute has passed
            if (!$user->last_seen_at || now()->diffInMinutes($user->last_seen_at) >= 1) {
                $user->update([
                    'last_seen_at' => now(),
                    'is_online_laravel' => true
                ]);
            }
        }

        return $next($request);
    }

    /**
     * Handle tasks after the response has been sent to the browser.
     */
    public function terminate($request, $response)
    {
        if (Auth::check()) {
            $user = Auth::user();
            // Only update if last_seen_at exists and more than 2 minutes have passed
            if ($user->last_seen_at && $user->last_seen_at->diffInMinutes(now()) >= 2) {
                $user->update(['is_online_laravel' => false]);
            }
        }
    }
}
