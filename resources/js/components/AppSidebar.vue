<script setup lang="ts">
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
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
import { dashboard } from '@/routes';
import type { NavItem } from '@/types';
import categories from '@/routes/categories';
import users from '@/routes/users';
import roles from '@/routes/roles';
import equipments from '@/routes/equipments';
import equipment_units from '@/routes/equipment_units';

const page = usePage();

const permissions = computed(
    () =>
        new Set(
            page.props.auth.permissions.map((permission) => permission.name),
        ),
);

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
        show: permissions.value.has('categories.viewAny'),
    },
    {
        title: 'Equipment',
        href: equipments.index(),
        icon: Package,
        show: permissions.value.has('equipment.viewAny'),
    },
    {
        title: 'Equipment Units',
        href: equipment_units.index(),
        icon: Boxes,
        show: permissions.value.has('equipment_units.viewAny'),
    },
]);

const administrationItems = computed<NavItem[]>(() => [
    {
        title: 'Users',
        href: users.index(),
        icon: Users,
        show: permissions.value.has('users.viewAny'),
    },
    {
        title: 'Roles',
        href: roles.index(),
        icon: UserShield,
        show: permissions.value.has('roles.viewAny'),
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
