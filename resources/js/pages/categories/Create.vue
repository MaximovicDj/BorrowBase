<script setup lang="ts">
import categories from '@/routes/categories';
import { useForm, usePage } from '@inertiajs/vue3';
import { Head } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import FormInputs from '@/pages/categories/form-inputs.vue';
import Buttons from './Buttons.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Create Category',
                href: categories.create.url(),
            },
        ],
    },
});

const page = usePage();

const form = useForm({
    name: '',
    description: '',
    status: '',
    save_another: false,
});

const submitForm = () => {
    form.post(categories.store.url(), {
        onSuccess: () => {
            form.reset();
            if (page.props.flash?.success) {
                toast.success(page.props.flash.success);
            }
        },
    });
};
</script>

<template>
    <Head title="Create Category" />

    <div class="mt-5 w-[50%] pr-15 pl-15">
        <form @submit.prevent="submitForm">
            <FormInputs :form="form" />
            <Buttons :form="form" />
        </form>
    </div>
</template>
