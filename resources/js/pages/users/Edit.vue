<script setup lang="ts">
import {Head, useForm, Link, usePage, router} from '@inertiajs/vue3';
import users from "@/routes/users";
import {Label} from "@/components/ui/label";
import {Input} from "@/components/ui/input";
import { Switch } from '@/components/ui/switch'
import { Button } from '@/components/ui/button';
import InputError from "@/components/InputError.vue";
import {computed, ref} from "vue";
import {toast} from "vue-sonner";
import DeleteAlert from "@/components/DeleteAlert.vue";
import {Checkbox} from "@/components/ui/checkbox";

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Edit User',
                href: users.edit,
            },
        ],
    },
});

const userData = defineProps({
    user: Object,
    roles: Object
})
const data = computed(() => userData.user.data)
const allRoles = computed(() => userData.roles.data);
const open = ref(false)


const form = useForm({
    name: data.value.name,
    status: Boolean(data.value.status),
    role: data.value.roles.map(role => role.id)
})

const submit = () => {
    form.patch(users.update.url(data.value.id), {
        onSuccess: () => {
            toast.success(usePage().props.flash?.success)
        }
    })
}

const deleteUser = () => {
    router.delete(users.destroy.url(data.value.id), {
        onSuccess: () => {
            toast.success(usePage().props.flash?.success)
        }
    })
}

</script>

<template>
    <Head title="Edit User" />

    <div class="w-[50%] mt-5 pl-15 pr-15">
        <form @submit.prevent="submit">
            <div>
                <Label for="name">Name:</Label>
                <Input
                    v-model="form.name"
                    name="name"
                    id="name"
                    class="mt-2 block w-full"
                    placeholder="John Doe..."
                />
                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div class="my-4">
                <Label for="name">Email:</Label>
                <Input
                    v-model="data.email"
                    name="name"
                    id="name"
                    class="mt-2 block w-full"
                    placeholder="John Doe..."
                    disabled
                />
            </div>

            <div class="mb-5 flex gap-2">
                <Switch v-model="form.status" id="status" name="status" />
                <Label for="status">Active</Label>
            </div>

            <div class="flex gap-2 mb-4">
                <div v-for="(role, index) in allRoles" :key="role.id">
                    <div class="flex gap-1">
                        <Checkbox
                            :id="`role-${role.id}`"
                            :model-value="form.role.includes(role.id)"
                            @update:model-value="
                                (checked) => {
                                    form.role = checked
                                        ? [...form.role, role.id]
                                        : form.role.filter(
                                              (id) => id !== role.id,
                                          );
                                }
                            "
                        />
                        <Label :for="`role-${role.id}`" class="mr-2">
                            {{ role.name }}
                        </Label>
                    </div>
                </div>
            </div>

            <Button :disabled="form.processing" class="cursor-pointer">
                Update
            </Button>
            <Button class="mr-3 ml-3" variant="outline" as-child>
                <Link :href="users.index.url()">Back to the List</Link>
            </Button>
            <Button
                @click="open = true"
                variant="destructive"
                class="mr-3 cursor-pointer"
                type="button">
                Delete User
            </Button>
        </form>

        <DeleteAlert v-model:open="open" @delete="deleteUser" table="user" />
    </div>
</template>
