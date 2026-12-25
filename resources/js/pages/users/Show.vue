<script setup lang="ts">
import type { UserDetails } from '@/types/auth';
import users from '@/routes/users';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { usePermissionGroups } from '@/composables/usePermissionGroups';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'User',
                href: users.index.url(),
            },
        ],
    },
});

const props = defineProps<{ user: { data: UserDetails } }>();
const user = computed(() => props.user.data);
const permissionGroups = usePermissionGroups(
    computed(() => user.value.roles.flatMap((role) => role.permissions ?? [])),
);
</script>

<template>
    <Head :title="user.name" />

    <div class="mt-5 w-full max-w-3xl px-4 sm:px-6 lg:px-8">
        <div class="space-y-5 rounded-lg border bg-card p-6 shadow-sm">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-sm text-muted-foreground">Name</p>
                    <p class="mt-1 font-medium">{{ user.name }}</p>
                </div>

                <div>
                    <p class="text-sm text-muted-foreground">Email</p>
                    <p class="mt-1 font-medium">{{ user.email }}</p>
                </div>

                <div>
                    <p class="text-sm text-muted-foreground">Role</p>
                    <p class="mt-1 font-medium">
                        {{
                            user.roles.map((role) => role.name).join(', ') ||
                            'No role assigned'
                        }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-muted-foreground">Status</p>
                    <Badge
                        :variant="user.status ? 'default' : 'secondary'"
                        class="mt-1"
                    >
                        {{ user.status ? 'Active' : 'Inactive' }}
                    </Badge>
                </div>

                <div>
                    <p class="text-sm text-muted-foreground">Joined</p>
                    <p class="mt-1 font-medium">{{ user.joined }}</p>
                </div>
            </div>

            <div class="border-t pt-4">
                <p class="mb-3 text-sm text-muted-foreground">Permissions</p>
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
                <Link :href="users.edit.url(user)">Edit</Link>
            </Button>

            <Button variant="outline" as-child>
                <Link :href="users.index.url()">Back to the list</Link>
            </Button>
        </div>
    </div>
</template>
