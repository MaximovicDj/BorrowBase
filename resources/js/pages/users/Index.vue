<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import type { Paginated, User } from '@/types';
import users from '@/routes/users';
import { computed } from 'vue';
import { Eye, Pencil, RefreshCw } from '@lucide/vue';
import Pagination from '@/components/Pagination.vue';
import { useGlobalFilters } from '@/composables/useGlobalFilters';
import { useModelActions } from '@/composables/useModelActions';
import StatusFilter from '@/components/filters/StatusFilter.vue';
import InputNameFilter from '@/components/filters/InputNameFilter.vue';
import ClearNameSearch from '@/components/filters/ClearNameSearch.vue';
import RoleFilter from '@/components/filters/RoleFilter.vue';

import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import ToggleIcons from '@/components/ToggleIcons.vue';
import StatusIcons from '@/components/StatusIcons.vue';
import PerPageSelect from '../../components/PerPageSelect.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Users',
                href: users.index.url(),
            },
        ],
    },
});

type RoleOption = { id: number; name: string };
type UserRow = Pick<User, 'id' | 'name' | 'email'> & {
    status: boolean;
    joined: string | null;
    roles: RoleOption[];
    modelName: string;
};

const props = defineProps<{
    users: Paginated<UserRow>;
    status: string | null;
    role: string | null;
    name: string | null;
    roles: RoleOption[];
}>();

const allUsers = computed(() => props.users.data);
const meta = computed(() => props.users.meta);
const allRoles = computed(() => props.roles);

const {
    nameSearch,
    statusSearch,
    roleSearch,
    perPageNum,
    changePerPage,
    clearAllSearch,
    clearNameSearch,
    changePage,
} = useGlobalFilters({
    name: props.name ?? '',
    status: props.status ?? '',
    role: props.role ?? '',
    routePath: users,
    perPage: meta.value.per_page,
});

const { toggleStatus } = useModelActions(users);
</script>

<template>
    <Head title="Users" />

    <div class="mt-5 flex items-center justify-end gap-3 pr-15 pl-15">
        <RefreshCw @click="clearAllSearch" class="cursor-pointer" />

        <StatusFilter v-model:status-search="statusSearch" />

        <RoleFilter v-model:role-search="roleSearch" :roles="allRoles" />

        <div class="relative w-full max-w-sm">
            <InputNameFilter v-model:name-search="nameSearch" />

            <ClearNameSearch
                @clear="clearNameSearch"
                :nameSearch="nameSearch"
            />
        </div>
    </div>

    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-15 pt-10"
    >
        <Table class="rounded-lg border">
            <TableHeader>
                <TableRow>
                    <TableHead>Name</TableHead>
                    <TableHead>Email</TableHead>
                    <TableHead>Role</TableHead>
                    <TableHead>Joined</TableHead>
                    <TableHead>Status</TableHead>
                    <TableHead>Actions</TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <TableRow v-for="user in allUsers" :key="user.id">
                    <TableCell>{{ user.name }}</TableCell>
                    <TableCell>{{ user.email }}</TableCell>
                    <TableCell>
                        {{ user.roles.map((role) => role.name).join(', ') }}
                    </TableCell>
                    <TableCell>{{ user.joined }}</TableCell>
                    <TableCell>
                        <StatusIcons :status="user.status" />
                    </TableCell>
                    <TableCell>
                        <TableCell>
                            <div class="flex items-center gap-2">
                                <Link :href="users.edit.url(user)">
                                    <Pencil
                                        class="shrink-0 text-blue-500 hover:text-blue-800"
                                        :size="20"
                                    />
                                </Link>

                                <ToggleIcons
                                    @toggle-status="toggleStatus(user)"
                                    :status="user.status"
                                />
                                <Link :href="users.show.url(user)">
                                    <Eye
                                        class="shrink-0 cursor-pointer text-slate-600 hover:text-slate-800"
                                        :size="20"
                                    />
                                </Link>
                            </div>
                        </TableCell>
                    </TableCell>
                </TableRow>
            </TableBody>
        </Table>

        <div class="mt-10 flex flex-col items-center gap-3">
            <Pagination :meta="meta" @change-page="changePage" />

            <PerPageSelect
                v-model:perPageNum="perPageNum"
                @changePerPage="changePerPage"
            />
        </div>
    </div>
</template>
