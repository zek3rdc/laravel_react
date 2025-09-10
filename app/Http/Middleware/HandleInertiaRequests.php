<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Inspiring;
use Illuminate\Http\Request;
use Inertia\Middleware;
use App\Models\UserPermissionGrant;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request)
    {
        $user = $request->user();

        $can = [];
        if ($user) {
            // Base permissions from Spatie (roles + direct)
            $basePerms = $user->getAllPermissions()->pluck('name')->toArray();

            // Active temporary grants (not revoked, and not expired)
            $now = now();
            $tempPerms = UserPermissionGrant::query()
                ->with('permission:id,name')
                ->where('user_id', $user->id)
                ->whereNull('revoked_at')
                ->where(function ($q) use ($now) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>', $now);
                })
                ->get()
                ->pluck('permission.name')
                ->filter()
                ->values()
                ->toArray();

            $can = array_values(array_unique(array_merge($basePerms, $tempPerms)));
        }

        return array_merge(parent::share($request), [
            'auth' => [
                'user' => $user,
                'can' => $can,
            ],
        ]);
    }
}
