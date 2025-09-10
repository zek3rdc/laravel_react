<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Observers\UserObserver;
use App\Models\User;
use App\Models\UserPermissionGrant;
use Filament\Facades\Filament;
use Symfony\Component\HttpFoundation\Response;

class UpdateFilamentOnlineStatus
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Skip middleware for login page to prevent redirect loops
        if ($request->is('admin/login')) {
            return $next($request);
        }

        if (Auth::guard('admin')->check()) {
            $user = Auth::guard('admin')->user();
            if ($user) {
                // Marcar online en Filament y actualizar last_seen_at
                UserObserver::markOnlineFilament($user);

                // Revocar permisos temporales expirados
                $now = now();
                $expired = UserPermissionGrant::query()
                    ->where('user_id', $user->id)
                    ->whereNull('revoked_at')
                    ->whereNotNull('expires_at')
                    ->where('expires_at', '<=', $now)
                    ->get();

                foreach ($expired as $grant) {
                    // Revocar permiso usando spatie
                    try {
                        $user->revokePermissionTo($grant->permission->name);
                    } catch (\Throwable $e) {
                        // Ignorar si ya no lo tiene
                    }
                    $grant->update(['revoked_at' => $now]);
                }
            }
        }

        return $next($request);
    }

    /**
     * Handle tasks after the response has been sent to the browser.
     */
    public function terminate($request, $response)
    {
        // Nota: no marcamos offline aquí para evitar oscilaciones; se puede manejar por scheduler
    }
}
