<script setup lang="ts">
import InventoryDeleteButton from '@/components/InventoryDeleteButton.vue';
import { Head, Link } from '@inertiajs/vue3';
import equipments from '@/routes/equipments';
import { Button } from '@/components/ui/button';
import { computed, ref } from 'vue';
import { Eye, Pencil, RefreshCw } from '@lucide/vue';
import Pagination from '@/components/Pagination.vue';
import ClearNameSearch from '@/components/filters/ClearNameSearch.vue';
import { useGlobalFilters } from '@/composables/useGlobalFilters';
import StatusFilter from '@/components/filters/StatusFilter.vue';
import InputNameFilter from '@/components/filters/InputNameFilter.vue';
import ToggleIcons from '@/components/ToggleIcons.vue';
import StatusIcons from '@/components/StatusIcons.vue';
import { useModelActions } from '@/composables/useModelActions';
import PerPageSelect from '../../components/PerPageSelect.vue';
import CategoryFilter from '@/components/filters/CategoryFilter.vue';
import type { CategoryOption, Equipment, Paginated } from '@/types';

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
                title: 'Equipments',
                href: equipments.index(),
            },
        ],
    },
});

const props = defineProps<{
    equipments: Paginated<Equipment & { unitsCount: number }>;
    categories: CategoryOption[];
    status: string | null;
    name: string | null;
    category: string | null;
}>();
const eqData = computed(() => props.equipments.data);
const meta = computed(() => props.equipments.meta);

const selectedCategory = ref(
    props.categories.find((category) => String(category.id) === props.category),
);

const {
    clearAllSearch,
    nameSearch,
    statusSearch,
    clearNameSearch,
    changePage,
    searchByCategory,
    perPageNum,
    changePerPage,
} = useGlobalFilters({
    name: props.name ?? '',
    status: props.status ?? '',
    routePath: equipments,
    category: selectedCategory,
    perPage: meta.value.per_page,
});

const { toggleStatus } = useModelActions(equipments);
</script>

<template>
    <Head title="Equipments" />

    <div class="mt-5 flex items-center justify-end gap-3 pr-15 pl-15">
        <RefreshCw @click="clearAllSearch" class="cursor-pointer" />

        <StatusFilter v-model:status-search="statusSearch" />

        <CategoryFilter
            :categories="categories"
            v-model:selected-category="selectedCategory"
            @searchByCategory="searchByCategory"
        />

        <div class="relative w-full max-w-sm">
            <InputNameFilter v-model:name-search="nameSearch" />

            <ClearNameSearch
                @clear="clearNameSearch"
                :nameSearch="nameSearch"
            />
        </div>

        <Button as-child>
            <Link :href="equipments.create.url()">Create new Equipment</Link>
        </Button>
    </div>

    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-15 pt-10"
    >
        <Table class="rounded-lg border">
            <TableHeader>
                <TableRow>
                    <TableHead>Name</TableHead>
                    <TableHead class="w-[400px]">Description</TableHead>
                    <TableHead>Category</TableHead>
                    <TableHead class="text-center">Units</TableHead>
                    <TableHead>Status</TableHead>
                    <TableHead>Actions</TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <TableRow v-for="equipment in eqData" :key="equipment.id">
                    <TableCell>{{ equipment.name }}</TableCell>
                    <TableCell
                        class="max-w-[400px] break-words whitespace-normal"
                    >
                        {{ equipment.description }}
                    </TableCell>
                    <TableCell>{{ equipment.category?.name ?? '—' }}</TableCell>
                    <TableCell class="text-center tabular-nums">
                        {{ equipment.unitsCount }}
                    </TableCell>
                    <TableCell>
                        <StatusIcons :status="equipment.status" />
                    </TableCell>
                    <TableCell>
                        <div class="flex items-center gap-2">
                            <Link :href="equipments.edit.url(equipment)">
                                <Pencil
                                    class="shrink-0 text-blue-500 hover:text-blue-800"
                                    :size="20"
                                />
                            </Link>
                            <ToggleIcons
                                @toggle-status="toggleStatus(equipment)"
                                :status="equipment.status"
                            />
                            <Link :href="equipments.show.url(equipment)">
                                <Eye
                                    class="shrink-0 cursor-pointer text-slate-600 hover:text-slate-800"
                                    :size="20"
                                />
                            </Link>
                            <InventoryDeleteButton
                                icon-only
                                resource="equipment"
                                :name="equipment.name"
                                :url="equipments.destroy.url(equipment)"
                            />
                        </div>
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
