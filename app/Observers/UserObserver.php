<?php

namespace App\Observers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Events\UserTableShouldRefresh;

class UserObserver
{
    /**
     * Mark user as online in the Laravel application (frontend area).
     */
    public static function markOnlineLaravel(User $user): void
    {
        $user->updateQuietly([
            'is_online_laravel' => true,
            'last_seen_at' => now(),
        ]);
        
        // Broadcasting desactivado - solo polling
    }

    /**
     * Mark user as offline in the Laravel application (frontend area).
     */
    public static function markOfflineLaravel(User $user): void
    {
        $user->updateQuietly([
            'is_online_laravel' => false,
        ]);
        
        // Broadcasting desactivado - solo polling
    }

    /**
     * Mark user as online in the Filament admin panel.
     */
    public static function markOnlineFilament(User $user): void
    {
        $user->updateQuietly([
            'is_online_filament' => true,
            'last_seen_at' => now(),
        ]);
        
        // Broadcasting desactivado - solo polling
    }

    /**
     * Mark user as offline in the Filament admin panel.
     */
    public static function markOfflineFilament(User $user): void
    {
        $user->updateQuietly([
            'is_online_filament' => false,
        ]);
        
        // Broadcasting desactivado - solo polling
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        // Verificar si el usuario fue suspendido (is_active cambió a false)
        if ($user->wasChanged('is_active') && !$user->is_active) {
            // Cerrar sesión del usuario en todos los dispositivos
            $this->forceLogout($user);
        }
    }

    /**
     * Forzar cierre de sesión del usuario en todos los dispositivos
     */
    protected function forceLogout(User $user)
    {
        // Usar updateQuietly para evitar disparar eventos y bucles infinitos
        $user->updateQuietly([
            'is_online_laravel' => false,
            'is_online_filament' => false,
        ]);

        // Si el usuario suspendido es el actual, cerrar su sesión
        if (Auth::check() && Auth::id() === $user->id) {
            Session::flush();
            Auth::logout();
        }
    }
}
