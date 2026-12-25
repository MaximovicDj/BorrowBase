<script setup lang="ts">
import equipments from '@/routes/equipments';
import { Button } from '@/components/ui/button';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import { toast } from 'vue-sonner';
import FormInputs from '@/pages/equipments/form-inputs.vue';
import type { CategoryOption, Equipment } from '@/types';
import InventoryDeleteButton from '@/components/InventoryDeleteButton.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Edit Equipment',
            },
        ],
    },
});

const props = defineProps<{
    equipment: { data: Equipment };
    categories: CategoryOption[];
}>();

const eqData = computed(() => props.equipment.data);
const categoryOptions = computed(() => {
    const current = eqData.value.category;
    if (
        current &&
        !props.categories.some((category) => category.id === current.id)
    ) {
        return [current, ...props.categories];
    }

    return props.categories;
});

const form = useForm({
    name: eqData.value.name,
    description: eqData.value.description ?? '',
    status: eqData.value.status,
    category_id: String(eqData.value.category?.id ?? ''),
});

const submit = () => {
    form.patch(equipments.update.url(eqData.value), {
        onSuccess: (page) => {
            if (page.props.flash?.success) {
                toast.success(page.props.flash.success);
            }
        },
    });
};
</script>

<template>
    <Head :title="`${eqData.name}`" />

    <div class="mt-5 w-[50%] pr-15 pl-15">
        <form @submit.prevent="submit">
            <form-inputs :form="form" :categories="categoryOptions" />

            <div class="mt-3 flex flex-wrap items-center gap-3">
                <Button :disabled="form.processing">Save</Button>
                <Button as-child variant="secondary">
                    <Link :href="equipments.index.url()">Back to List</Link>
                </Button>
                <InventoryDeleteButton
                    resource="equipment"
                    :name="eqData.name"
                    :url="equipments.destroy.url(eqData)"
                />
            </div>
        </form>
    </div>
</template>
