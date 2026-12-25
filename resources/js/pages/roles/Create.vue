<script setup lang="ts">
import { Head, useForm, usePage } from '@inertiajs/vue3';
import roles from '@/routes/roles';
import { toast } from 'vue-sonner';
import FormInputs from '@/pages/roles/form-inputs.vue';
import Buttons from './Buttons.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Create new Role',
                href: roles.create.url(),
            },
        ],
    },
});

const page = usePage();

const form = useForm({
    name: '',
    save_another: false,
});

const submit = () => {
    form.post(roles.store.url(), {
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
    <Head title="Create Role" />

    <div class="mt-5 w-[50%] pr-15 pl-15">
        <form @submit.prevent="submit">
            <FormInputs :form="form" />
            <Buttons :form="form" />
        </form>
    </div>
</template>
