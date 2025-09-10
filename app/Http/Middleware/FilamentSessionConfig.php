<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;

class FilamentSessionConfig
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->is('admin*')) {
            Config::set('session.path', '/');
            Config::set('session.cookie', Str::slug(env('APP_NAME', 'filament'), '_').'_admin_session');
        }

        return $next($request);
    }
}
