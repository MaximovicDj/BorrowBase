<script setup lang="ts">
import { useForm, usePage } from '@inertiajs/vue3';
import { Head, Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { toast } from 'vue-sonner';
import FormInputs from '@/pages/categories/form-inputs.vue';
import categories from '@/routes/categories';
import InventoryDeleteButton from '@/components/InventoryDeleteButton.vue';
import type { Category } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Update Category',
            },
        ],
    },
});

const page = usePage();

const props = defineProps<{
    category: Pick<Category, 'id' | 'slug' | 'name' | 'description' | 'status'>;
}>();

const form = useForm({
    name: props.category.name,
    description: props.category.description,
    status: props.category.status,
});

const submitForm = () => {
    form.patch(categories.update.url(props.category), {
        onSuccess: () => {
            if (page.props.flash?.success) {
                toast.success(page.props.flash.success);
            }
        },
    });
};
</script>

<template>
    <Head title="Update Category" />

    <div class="mt-5 w-[50%] pr-15 pl-15">
        <form @submit.prevent="submitForm">
            <form-inputs :form="form" />

            <div class="mt-3 flex flex-wrap items-center gap-3">
                <Button :disabled="form.processing">Save</Button>
                <Button as-child variant="outline">
                    <Link :href="categories.index.url()">Back to the list</Link>
                </Button>
                <InventoryDeleteButton
                    resource="categories"
                    :name="props.category.name"
                    :url="categories.destroy.url(props.category)"
                />
            </div>
        </form>
    </div>
</template>
