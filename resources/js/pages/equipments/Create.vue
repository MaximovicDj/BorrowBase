<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import equipments from '@/routes/equipments';
import { Button } from '@/components/ui/button';
import { useForm } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import FormInputs from '@/pages/equipments/form-inputs.vue';
import type { CategoryOption } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Create Equipment',
                href: equipments.create(),
            },
        ],
    },
});

defineProps<{ categories: CategoryOption[] }>();

const form = useForm({
    name: '',
    category_id: '',
    description: '',
    status: false,
    create_another: false,
});

const submit = () => {
    form.post(equipments.store.url(), {
        onSuccess: (page) => {
            form.reset();
            if (page.props.flash?.success) {
                toast.success(page.props.flash.success);
            }
        },
    });
};
</script>

<template>
    <Head title="Create Equipment" />

    <div class="mt-5 w-[50%] pr-15 pl-15">
        <form @submit.prevent="submit">
            <form-inputs :form="form" :categories="categories" />

            <Button
                :disabled="form.processing"
                @click="form.create_another = false"
                class="mt-3"
            >
                Create
            </Button>
            <Button
                :disabled="form.processing"
                @click="form.create_another = true"
                variant="secondary"
                class="mr-3 ml-3"
            >
                Create Another One
            </Button>
            <Button variant="outline" as-child>
                <Link :href="equipments.index.url()">Back to the List</Link>
            </Button>
        </form>
    </div>
</template>
