<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import roles from '@/routes/roles';
import { Button } from '@/components/ui/button';
import { computed } from 'vue';
import { useGlobalFilters } from '@/composables/useGlobalFilters';
import { Eye, Pencil } from '@lucide/vue';
import InputNameFilter from '@/components/filters/InputNameFilter.vue';
import ClearNameSearch from '@/components/filters/ClearNameSearch.vue';
import { Badge } from '@/components/ui/badge';

import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Roles',
                href: roles.index.url(),
            },
        ],
    },
});

const props = defineProps({
    roles: Object,
    name: String,
});
const allRoles = computed(() => props.roles?.data);
const { nameSearch, clearNameSearch } = useGlobalFilters({
    name: props.name,
    routePath: roles,
});
</script>

<template>
    <Head title="Roles" />

    <div class="mt-5 flex items-center justify-end gap-3 pr-15 pl-15">
        <div class="relative w-full max-w-sm">
            <InputNameFilter v-model:name-search="nameSearch" />

            <ClearNameSearch
                @clear="clearNameSearch"
                :nameSearch="nameSearch"
            />
        </div>
        <Button as-child>
            <Link :href="roles.create.url()">Create New Role</Link>
        </Button>
    </div>

    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-15 pt-10"
    >
        <Table class="rounded-lg border">
            <TableHeader>
                <TableRow>
                    <TableHead>Name</TableHead>
                    <TableHead>Created</TableHead>
                    <TableHead class="w-[700px]">Permissions</TableHead>
                    <TableHead>Actions</TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <TableRow v-for="role in allRoles" :key="role.id">
                    <TableCell>{{ role.name }}</TableCell>
                    <TableCell>{{ role.created }}</TableCell>
                    <TableCell
                        class="max-w-[700px] break-words whitespace-normal"
                    >
                        <div class="flex flex-wrap gap-1">
                            <Badge
                                v-for="permission in role.permissions"
                                :key="permission.id"
                                class="bg-green-500 text-white"
                            >
                                {{ permission.name }}
                            </Badge>
                        </div>
                    </TableCell>
                    <TableCell>
                        <div class="flex items-center gap-2">
                            <Link :href="roles.edit.url(role)">
                                <Pencil
                                    class="shrink-0 text-blue-500 hover:text-blue-800"
                                    :size="20"
                                />
                            </Link>
                            <Link :href="roles.show.url(role)">
                                <Eye
                                    class="shrink-0 cursor-pointer text-slate-600 hover:text-slate-800"
                                    :size="20"
                                />
                            </Link>
                        </div>
                    </TableCell>
                </TableRow>
            </TableBody>
        </Table>
    </div>
</template>
