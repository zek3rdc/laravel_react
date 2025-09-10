import { NavFooter } from '@/components/nav-footer';
import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { usePermission } from '@/hooks/use-permission'; 
import { dashboard } from '@/routes';
import { type NavItem, type SharedData } from '@/types';
import { Link, usePage } from '@inertiajs/react';
import { BookOpen, Folder, GraduationCap, LayoutGrid, Shield } from 'lucide-react'; 
import AppLogo from './app-logo';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'Cursos',
        href: '/cursos', // O idealmente una función de ruta como `courses()`
        icon: GraduationCap,
        permission: 'view admin',
    },
];

const footerNavItems: NavItem[] = [

];

export function AppSidebar() {
    const { auth } = usePage<SharedData>().props;
 

    const { hasPermission, canAccess } = usePermission(); // Usar el hook mejorado

    // Filtrar o construir los items del menú basados en permisos
    const filteredNavItems = mainNavItems.filter((item) => {
        // Soportar tanto permisos como roles opcionales en el item
        const anyPermissions = (item as any).anyPermissions as string[] | undefined;
        const anyRoles = (item as any).anyRoles as string[] | undefined;

        if (item.permission || anyPermissions || anyRoles) {
            return canAccess({
                anyPermissions: item.permission ? [item.permission] : anyPermissions,
                anyRoles,
            });
        }
        return true;
    });

    // Ejemplo de cómo agregar un item condicionalmente
    if (canAccess({ anyPermissions: ['view admin'], anyRoles: ['admin', 'super-admin'] })) {
        filteredNavItems.push({
            title: 'Administración',
            href: '/admin', // Reemplazar con tu ruta
            icon: Shield,
        });
    }
    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <Link href={dashboard()} prefetch>
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain items={filteredNavItems} />
            </SidebarContent>

            <SidebarFooter>
                <NavFooter items={footerNavItems} className="mt-auto" />
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
