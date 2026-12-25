<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import routes from '@/routes/equipment_units';
import type {
    EquipmentUnit,
    EquipmentUnitOptions,
} from '@/types/equipment-unit';
import FormInputs from './form-inputs.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Equipment Units', href: routes.index() },
            { title: 'Edit Equipment Unit' },
        ],
    },
});
defineProps<
    EquipmentUnitOptions & { equipmentUnit: { data: EquipmentUnit } }
>();
</script>
<template>
    <div class="mt-5 w-full max-w-3xl px-4 pb-10 sm:px-8 lg:px-15">
        <Head title="Edit Equipment Unit" />

        <FormInputs
            :equipments="equipments"
            :statuses="statuses"
            :unit="equipmentUnit.data"
        />
    </div>
</template>
