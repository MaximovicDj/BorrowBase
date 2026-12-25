<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import roles from '@/routes/roles';
import { computed } from 'vue';
import {
    type Permission,
    usePermissionGroups,
} from '@/composables/usePermissionGroups';

const props = defineProps<{
    role: {
        data: {
            id: number;
            name: string;
            created: string;
            permissions: Permission[];
        };
    };
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Role details',
            },
        ],
    },
});

const roleData = computed(() => props.role.data);
const permissionGroups = usePermissionGroups(
    computed(() => roleData.value.permissions ?? []),
);
</script>

<template>
    <div>
        <Head :title="roleData.name" />

        <div class="mt-5 w-full max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="space-y-5 rounded-lg border bg-card p-6 shadow-sm">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-sm text-muted-foreground">Name</p>
                        <p class="mt-1 font-medium">{{ roleData.name }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-muted-foreground">Created</p>
                        <p class="mt-1 font-medium">{{ roleData.created }}</p>
                    </div>
                </div>

                <div class="border-t pt-4">
                    <p class="mb-3 text-sm text-muted-foreground">
                        Permissions
                    </p>
                    <div
                        v-if="Object.keys(permissionGroups).length"
                        class="grid gap-4 sm:grid-cols-2"
                    >
                        <section
                            v-for="(permissions, group) in permissionGroups"
                            :key="group"
                            class="space-y-3 rounded-md border p-4"
                        >
                            <h3 class="text-sm font-semibold">{{ group }}</h3>
                            <div class="flex flex-wrap gap-2">
                                <Badge
                                    v-for="permission in permissions"
                                    :key="permission.id"
                                    variant="secondary"
                                >
                                    {{ permission.name }}
                                </Badge>
                            </div>
                        </section>
                    </div>
                    <p v-else class="text-sm text-muted-foreground">
                        No permissions assigned
                    </p>
                </div>
            </div>

            <div class="mt-5 flex flex-wrap gap-3">
                <Button>
                    <Link :href="roles.edit.url(roleData)">Edit</Link>
                </Button>

                <Button variant="outline" as-child>
                    <Link :href="roles.index.url()">Back to the list</Link>
                </Button>
            </div>
        </div>
    </div>
</template>
