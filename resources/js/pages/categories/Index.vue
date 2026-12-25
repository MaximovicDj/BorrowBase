<script setup lang="ts">
import InventoryDeleteButton from '@/components/InventoryDeleteButton.vue';
import { Head, Link } from '@inertiajs/vue3';
import categories from '@/routes/categories';
import type { Category, Paginated } from '@/types';
import { Button } from '@/components/ui/button';
import { RefreshCw, Eye, Pencil } from '@lucide/vue';
import Pagination from '@/components/Pagination.vue';
import { useGlobalFilters } from '@/composables/useGlobalFilters';
import { useModelActions } from '@/composables/useModelActions';
import ClearNameSearch from '@/components/filters/ClearNameSearch.vue';
import StatusFilter from '@/components/filters/StatusFilter.vue';
import InputNameFilter from '@/components/filters/InputNameFilter.vue';
import StatusIcons from '@/components/StatusIcons.vue';
import ToggleIcons from '@/components/ToggleIcons.vue';
import PerPageSelect from '@/components/PerPageSelect.vue';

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
                title: 'Categories',
                href: categories.index.url(),
            },
        ],
    },
});

const props = defineProps<{
    categories: Paginated<Category>;
    name: string | null;
    status: string | null;
}>();

const {
    nameSearch,
    statusSearch,
    perPageNum,
    clearAllSearch,
    clearNameSearch,
    changePage,
    changePerPage,
} = useGlobalFilters({
    name: props.name ?? '',
    status: props.status ?? '',
    routePath: categories,
    perPage: props.categories.meta.per_page,
});

const { toggleStatus } = useModelActions(categories);
</script>

<template>
    <div>
        <Head title="Categories" />

        <div class="mt-5 flex items-center justify-end gap-3 pr-15 pl-15">
            <RefreshCw @click="clearAllSearch" class="cursor-pointer" />

            <StatusFilter v-model:status-search="statusSearch" />

            <div class="relative w-full max-w-sm">
                <InputNameFilter v-model:name-search="nameSearch" />

                <ClearNameSearch
                    @clear="clearNameSearch"
                    :nameSearch="nameSearch"
                />
            </div>
            <Button as-child>
                <Link :href="categories.create.url()">Create Category</Link>
            </Button>
        </div>

        <div class="flex min-h-96 flex-col gap-8 rounded-xl p-15 pt-10">
            <Table class="rounded-lg border">
                <TableHeader>
                    <TableRow>
                        <TableHead>Name</TableHead>
                        <TableHead class="w-[300px]">Description</TableHead>
                        <TableHead>Created</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead>Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow
                        v-for="category in props.categories.data"
                        :key="category.id"
                    >
                        <TableCell
                            class="max-w-[300px] font-medium break-words whitespace-normal"
                        >
                            {{ category.name }}
                        </TableCell>
                        <TableCell
                            class="max-w-[300px] break-words whitespace-normal"
                        >
                            {{ category.description }}
                        </TableCell>
                        <TableCell>{{ category.created }}</TableCell>
                        <TableCell>
                            <StatusIcons :status="category.status" />
                        </TableCell>
                        <TableCell>
                            <div class="flex items-center gap-2">
                                <Link :href="categories.edit.url(category)">
                                    <Pencil
                                        class="shrink-0 text-blue-500 hover:text-blue-800"
                                        :size="20"
                                    />
                                </Link>
                                <ToggleIcons
                                    @toggle-status="toggleStatus(category)"
                                    :status="category.status"
                                />
                                <Link :href="categories.show.url(category)">
                                    <Eye
                                        class="shrink-0 cursor-pointer text-slate-600 hover:text-slate-800"
                                        :size="20"
                                    />
                                </Link>
                                <InventoryDeleteButton
                                    icon-only
                                    resource="categories"
                                    :name="category.name"
                                    :url="categories.destroy.url(category)"
                                />
                            </div>
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>

            <div class="mt-10 flex flex-col items-center gap-3">
                <Pagination
                    :meta="props.categories.meta"
                    @change-page="changePage"
                />

                <PerPageSelect
                    v-model:perPageNum="perPageNum"
                    @changePerPage="changePerPage"
                />
            </div>
        </div>
    </div>
</template>
