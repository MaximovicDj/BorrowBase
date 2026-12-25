<script setup lang="ts">

import { useForm, usePage } from '@inertiajs/vue3'
import {Head, Link} from "@inertiajs/vue3";
import { Button } from '@/components/ui/button';
import {toast} from "vue-sonner";
import FormInputs from "@/pages/categories/form-inputs.vue";
import categories from "@/routes/categories";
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
    status: props.category.status
})

const submitForm = () => {
    form.patch(categories.update.url(props.category), {
        onSuccess: () => {
            if (page.props.flash?.success) {
                toast.success(page.props.flash.success)
            }
        }
    })
}

</script>

<template>
    <Head title="Update Category" />

    <div class="w-[50%] mt-5 pl-15 pr-15">
        <form @submit.prevent="submitForm">
            <form-inputs :form="form" />

            <Button :disabled="form.processing" class="mr-3 mt-3">Save</Button>
            <Button class="mr-3" as-child variant="outline">
                <Link :href="categories.index.url()">Back to the list</Link>
            </Button>
            <InventoryDeleteButton
                class="mr-3 mt-3"
                resource="categories"
                :name="props.category.name"
                :url="categories.destroy.url(props.category)"
            />
        </form>
    </div>
</template>
