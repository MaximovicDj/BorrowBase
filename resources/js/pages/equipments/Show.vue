<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import equipments from '@/routes/equipments';

import type { Equipment } from '@/types';

const props = defineProps<{ equipment: { data: Equipment } }>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Equipment details',
            },
        ],
    },
});

const equipment = props.equipment.data;
</script>

<template>
    <Head :title="equipment.name" />

    <div class="mt-5 w-full max-w-3xl px-4 sm:px-6 lg:px-8">
        <div class="space-y-5 rounded-lg border bg-card p-6 shadow-sm">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-sm text-muted-foreground">Name</p>
                    <p class="mt-1 font-medium">{{ equipment.name }}</p>
                </div>

                <div>
                    <p class="text-sm text-muted-foreground">Category</p>
                    <p class="mt-1 font-medium">
                        {{ equipment.category?.name ?? 'No category' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-muted-foreground">Status</p>
                    <p class="mt-1 font-medium">
                        {{ equipment.status ? 'Active' : 'Inactive' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-muted-foreground">Created</p>
                    <p class="mt-1 font-medium">{{ equipment.created }}</p>
                </div>
            </div>

            <div class="border-t pt-4">
                <p class="text-sm text-muted-foreground">Description</p>
                <p class="mt-1">
                    {{ equipment.description || 'No description provided.' }}
                </p>
            </div>
        </div>

        <div class="mt-5 flex flex-wrap gap-3">
            <Button>
                <Link :href="equipments.edit.url(equipment)">Edit</Link>
            </Button>

            <Button variant="outline" as-child>
                <Link :href="equipments.index.url()">Back to the list</Link>
            </Button>
        </div>
    </div>
</template>
