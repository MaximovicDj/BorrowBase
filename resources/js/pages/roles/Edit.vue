<script setup lang="ts">
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import roles from '@/routes/roles';
import { toast } from 'vue-sonner';
import { computed, ref, type PropType } from 'vue';
import FormInputs from '@/pages/roles/form-inputs.vue';
import DeleteAlert from '@/components/DeleteAlert.vue';
import CheckAllPermissions from '@/pages/roles/check-all-permissions.vue';
import ListPermissions from '@/pages/roles/list-permissions.vue';
import Buttons from '@/pages/roles/Buttons.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Edit Role',
                href: roles.create.url(),
            },
        ],
    },
});

const props = defineProps({
    role: Object,
    permissions: {
        type: Array as PropType<{ id: number; name: string }[]>,
        default: () => [],
    },
});

const permissionGroups = computed(() => {
    const groups: Record<string, { id: number; name: string }[]> = {};

    for (const permission of props.permissions) {
        const group = permission.name.split('.')[0];
        const title = group.charAt(0).toUpperCase() + group.slice(1);
        if (!groups[title]) {
            groups[title] = [];
        }
        groups[title].push(permission);
    }

    return groups;
});

const roleData = computed(() => props.role?.data);
const page = usePage();
const open = ref(false);

const form = useForm({
    name: roleData.value.name,
    permissions: roleData.value.permissions.map(
        (permission: { id: number }) => permission.id,
    ),
});

const submit = () => {
    form.patch(roles.update.url(roleData.value), {
        onSuccess: () => {
            form.reset();
            if (page.props.flash?.success) {
                toast.success(page.props.flash.success);
            }
        },
    });
};

const deleteRole = () => {
    router.delete(roles.destroy.url(roleData.value), {
        onSuccess: () => {
            if (page.props.flash?.success) {
                toast.success(page.props.flash.success);
            }
        },
    });
};
</script>

<template>
    <Head title="Update Role" />

    <div class="mt-5 w-[50%] pr-15 pl-15">
        <form @submit.prevent="submit">
            <FormInputs :form="form" />

            <CheckAllPermissions :props="props" :form="form" />

            <ListPermissions
                :permission-groups="permissionGroups"
                :permissions="props.permissions"
                :form="form"
            />

            <Buttons :form="form" :edit="true" />
        </form>
    </div>

    <DeleteAlert v-model:open="open" @delete="deleteRole()" table="role" />
</template>
