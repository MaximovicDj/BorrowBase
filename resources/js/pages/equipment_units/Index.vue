<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import Pagination from '@/components/Pagination.vue';
import PerPageSelect from '@/components/PerPageSelect.vue';
import { Badge } from '@/components/ui/badge';
import {
    Table,
    TableBody,
    TableCell,
    TableEmpty,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { useGlobalFilters } from '@/composables/useGlobalFilters';
import { Eye, Pencil, RefreshCw, Trash2 } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import ClearNameSearch from '@/components/filters/ClearNameSearch.vue';
import StatusFilter from '@/components/filters/StatusFilter.vue';
import InputNameFilter from '@/components/filters/InputNameFilter.vue';
import DeleteAlert from '@/components/DeleteAlert.vue';
import UnitAttributes from './UnitAttributes.vue';
import { useEquipmentUnitActions } from '@/composables/useEquipmentUnitActions';
import { usePermissions } from '@/composables/usePermissions';
import equipmentUnitRoutes from '@/routes/equipment_units';
import type { EquipmentUnit, Paginated } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Equipment Units',
                href: equipmentUnitRoutes.index(),
            },
        ],
    },
});

const props = defineProps<{
    equipmentUnits: Paginated<EquipmentUnit>;
    name: string;
    status: string;
    statuses: string[];
}>();

const {
    nameSearch,
    statusSearch,
    clearNameSearch,
    clearAllSearch,
    changePage,
    changePerPage,
    perPageNum,
} = useGlobalFilters({
    routePath: equipmentUnitRoutes,
    perPage: props.equipmentUnits.meta.per_page,
    name: props.name,
    status: props.status,
});
const { can, permissions } = usePermissions();
const { open, pendingDelete, confirmDelete, deleteUnit } =
    useEquipmentUnitActions();
const hasActions = () =>
    can(permissions.EquipmentUnitView) ||
    can(permissions.EquipmentUnitUpdate) ||
    can(permissions.EquipmentUnitDelete);
</script>

<template>
    <div class="flex min-w-0 flex-1 flex-col gap-4 p-4 sm:p-8 lg:p-15 lg:pt-10">
        <Head title="Equipment Units" />

        <div class="flex flex-wrap items-center justify-end gap-3">
            <Button
                variant="ghost"
                size="icon"
                aria-label="Reset filters"
                @click="clearAllSearch"
            >
                <RefreshCw />
            </Button>

            <StatusFilter
                v-model:status-search="statusSearch"
                :statuses="statuses"
            />

            <div class="relative w-full max-w-sm">
                <InputNameFilter
                    v-model:name-search="nameSearch"
                    placeholder="Search by asset tag or serial number..."
                    aria-label="Search by asset tag or serial number"
                />

                <ClearNameSearch
                    :name-search="nameSearch"
                    @clear="clearNameSearch"
                />
            </div>
            <Button v-if="can(permissions.EquipmentUnitCreate)" as-child>
                <Link :href="equipmentUnitRoutes.create()">
                    Create new Equipment Unit
                </Link>
            </Button>
        </div>

        <Table class="rounded-lg border">
            <TableHeader>
                <TableRow>
                    <TableHead>Asset Tag</TableHead>
                    <TableHead>Equipment</TableHead>
                    <TableHead>Serial Number</TableHead>
                    <TableHead>Status</TableHead>
                    <TableHead>Attributes</TableHead>
                    <TableHead>Condition Notes</TableHead>
                    <TableHead v-if="hasActions()">Actions</TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <TableEmpty
                    v-if="!equipmentUnits.data.length"
                    :colspan="hasActions() ? 7 : 6"
                >
                    No equipment units found.
                </TableEmpty>
                <TableRow v-for="unit in equipmentUnits.data" :key="unit.id">
                    <TableCell class="font-medium">
                        {{ unit.asset_tag }}
                    </TableCell>
                    <TableCell>{{ unit.equipment_name }}</TableCell>
                    <TableCell>{{ unit.serial_number ?? '—' }}</TableCell>
                    <TableCell>
                        <Badge variant="secondary" class="capitalize">
                            {{ unit.status }}
                        </Badge>
                    </TableCell>
                    <TableCell class="max-w-md min-w-56 whitespace-normal">
                        <UnitAttributes :attributes="unit.attributes" />
                    </TableCell>
                    <TableCell
                        class="max-w-[400px] break-words whitespace-normal"
                    >
                        {{ unit.condition_notes || '—' }}
                    </TableCell>
                    <TableCell v-if="hasActions()">
                        <div class="flex items-center gap-2">
                            <Link
                                v-if="can(permissions.EquipmentUnitUpdate)"
                                :href="equipmentUnitRoutes.edit(unit.id)"
                                :aria-label="'Edit ' + unit.asset_tag"
                            >
                                <Pencil
                                    class="text-blue-500 hover:text-blue-800"
                                    :size="20"
                                />
                            </Link>
                            <Link
                                v-if="can(permissions.EquipmentUnitView)"
                                :href="equipmentUnitRoutes.show(unit.id)"
                                :aria-label="'View ' + unit.asset_tag"
                            >
                                <Eye
                                    class="text-slate-600 hover:text-slate-800"
                                    :size="20"
                                />
                            </Link>
                            <button
                                v-if="can(permissions.EquipmentUnitDelete)"
                                class="cursor-pointer text-red-500 hover:text-red-800"
                                :aria-label="'Delete ' + unit.asset_tag"
                                @click="confirmDelete(unit)"
                            >
                                <Trash2 :size="20" />
                            </button>
                        </div>
                    </TableCell>
                </TableRow>
            </TableBody>
        </Table>

        <div
            v-if="equipmentUnits.meta.total"
            class="mt-10 flex flex-col items-center gap-3"
        >
            <Pagination :meta="equipmentUnits.meta" @change-page="changePage" />

            <PerPageSelect
                v-model:per-page-num="perPageNum"
                @change-per-page="changePerPage"
            />
        </div>

        <DeleteAlert
            v-model:open="open"
            :table="'equipment unit ' + pendingDelete?.asset_tag"
            @delete="deleteUnit"
        />
    </div>
</template>
