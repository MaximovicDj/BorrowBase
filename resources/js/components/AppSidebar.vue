<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import {
    Boxes,
    LayoutGrid,
    SquareText,
    Users,
    UserShield,
    Package,
} from '@lucide/vue';
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarSeparator,
} from '@/components/ui/sidebar';
import { usePermissions } from '@/composables/usePermissions';
import { dashboard } from '@/routes';
import type { NavItem } from '@/types';
import categories from '@/routes/categories';
import users from '@/routes/users';
import roles from '@/routes/roles';
import equipments from '@/routes/equipments';
import equipment_units from '@/routes/equipment_units';

const { can, permissions } = usePermissions();

const dashboardItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
        show: true,
    },
];

const inventoryItems = computed<NavItem[]>(() => [
    {
        title: 'Categories',
        href: categories.index(),
        icon: SquareText,
        show: can(permissions.CategoryViewAny),
    },
    {
        title: 'Equipment',
        href: equipments.index(),
        icon: Package,
        show: can(permissions.EquipmentViewAny),
    },
    {
        title: 'Equipment Units',
        href: equipment_units.index(),
        icon: Boxes,
        show: can(permissions.EquipmentUnitViewAny),
    },
]);

const administrationItems = computed<NavItem[]>(() => [
    {
        title: 'Users',
        href: users.index(),
        icon: Users,
        show: can(permissions.UserViewAny),
    },
    {
        title: 'Roles',
        href: roles.index(),
        icon: UserShield,
        show: can(permissions.RoleViewAny),
    },
]);
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain title="Overview" :items="dashboardItems" />
            <SidebarSeparator class="data-[orientation=horizontal]:w-auto" />
            <NavMain title="Inventory" :items="inventoryItems" />
            <NavMain
                title="Administration"
                :items="administrationItems"
                class="mt-auto"
            />
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
</template>
