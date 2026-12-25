<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import routes from '@/routes/equipment_units';
import type { EquipmentUnitOptions } from '@/types/equipment-unit';
import FormInputs from './form-inputs.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Equipment Units',
                href: routes.index(),
            },
            {
                title: 'Create Equipment Unit',
            },
        ],
    },
});
defineProps<EquipmentUnitOptions>();
</script>
<template>
    <div class="mt-5 w-full max-w-3xl px-4 pb-10 sm:px-8 lg:px-15">
        <Head title="Create Equipment Unit" />

        <FormInputs :equipments="equipments" :statuses="statuses" />
    </div>
</template>
