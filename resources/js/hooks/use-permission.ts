import { usePage } from '@inertiajs/react';

// We avoid importing SharedData type since its shape may vary; infer at runtime.
export function usePermission() {
    const { auth } = usePage().props as any;

    // Try to normalize roles and permissions from different possible shapes
    const roles: string[] = Array.from(
        new Set(
            [
                ...(auth?.roles ?? []),
                ...(auth?.user?.roles ?? []),
            ]
                .map((r: any) => (typeof r === 'string' ? r : r?.name))
                .filter(Boolean)
        )
    );

    const permissions: string[] = Array.from(
        new Set(
            [
                ...(auth?.can ?? []),
                ...(auth?.permissions ?? []),
                ...(auth?.user?.permissions ?? []),
            ]
                .map((p: any) => (typeof p === 'string' ? p : p?.name))
                .filter(Boolean)
        )
    );

    const isSuperAdmin = roles.includes('super-admin');

    const hasRole = (role: string): boolean => roles.includes(role);

    const hasAnyRole = (required: string[]): boolean => required.some((r) => roles.includes(r));

    const hasPermission = (permission: string): boolean => {
        // Super admin bypass
        if (isSuperAdmin) return true;
        return permissions.includes(permission);
    };

    const hasAnyPermission = (perms: string[]): boolean => {
        if (isSuperAdmin) return true;
        return perms.some((p) => permissions.includes(p));
    };

    const hasAllPermissions = (perms: string[]): boolean => {
        if (isSuperAdmin) return true;
        return perms.every((p) => permissions.includes(p));
    };

    // Convenience: allow either role OR permission
    const canAccess = (opts: { anyRoles?: string[]; anyPermissions?: string[] }): boolean => {
        const byRole = opts.anyRoles?.length ? hasAnyRole(opts.anyRoles) : false;
        const byPerm = opts.anyPermissions?.length ? hasAnyPermission(opts.anyPermissions) : false;
        return byRole || byPerm || isSuperAdmin;
    };

    return { hasRole, hasAnyRole, hasPermission, hasAnyPermission, hasAllPermissions, canAccess };
}
