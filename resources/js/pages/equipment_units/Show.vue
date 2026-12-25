<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { usePermissions } from '@/composables/usePermissions';
import routes from '@/routes/equipment_units';
import type { EquipmentUnit } from '@/types';
import UnitAttributes from './UnitAttributes.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Equipment Units', href: routes.index() },
            { title: 'Equipment Unit details' },
        ],
    },
});
const props = defineProps<{ equipmentUnit: { data: EquipmentUnit } }>();
const unit = computed(() => props.equipmentUnit.data);
const { can, permissions } = usePermissions();
</script>
<template>
    <div class="mt-5 w-full max-w-3xl px-4 sm:px-6 lg:px-8">
        <Head :title="unit.asset_tag" />

        <div class="space-y-5 rounded-lg border bg-card p-6 shadow-sm">
            <dl class="grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-sm text-muted-foreground">Asset Tag</dt>
                    <dd class="mt-1 font-medium wrap-anywhere">
                        {{ unit.asset_tag }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-muted-foreground">Equipment</dt>
                    <dd class="mt-1 font-medium">{{ unit.equipment_name }}</dd>
                </div>

                <div>
                    <dt class="text-sm text-muted-foreground">Serial Number</dt>
                    <dd class="mt-1 font-medium wrap-anywhere">
                        {{ unit.serial_number ?? '—' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-muted-foreground">Status</dt>
                    <dd class="mt-1">
                        <Badge variant="secondary" class="capitalize">
                            {{ unit.status }}
                        </Badge>
                    </dd>
                </div>
            </dl>
            <div class="border-t pt-4">
                <p class="mb-2 text-sm text-muted-foreground">Attributes</p>
                <UnitAttributes :attributes="unit.attributes" />
            </div>

            <div class="border-t pt-4">
                <p class="text-sm text-muted-foreground">Condition Notes</p>
                <p class="mt-1 wrap-anywhere whitespace-pre-wrap">
                    {{ unit.condition_notes || '—' }}
                </p>
            </div>
        </div>

        <div class="mt-5 flex flex-wrap gap-3">
            <Button v-if="can(permissions.EquipmentUnitUpdate)" as-child>
                <Link :href="routes.edit(unit.id)">Edit</Link>
            </Button>
            <Button variant="outline" as-child>
                <Link :href="routes.index()">Back to the List</Link>
            </Button>
        </div>
    </div>
</template>
