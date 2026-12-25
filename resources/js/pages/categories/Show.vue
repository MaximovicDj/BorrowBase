<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import categories from '@/routes/categories';

import type { Category } from '@/types';

const props = defineProps<{ category: { data: Category } }>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Category details',
            },
        ],
    },
});

const cat = props.category.data;
</script>

<template>
    <Head :title="cat.name" />

    <div class="mt-5 w-full max-w-3xl px-4 sm:px-6 lg:px-8">
        <div class="space-y-5 rounded-lg border bg-card p-6 shadow-sm">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-sm text-muted-foreground">Name</p>
                    <p class="mt-1 font-medium">{{ cat.name }}</p>
                </div>

                <div>
                    <p class="text-sm text-muted-foreground">Status</p>
                    <p class="mt-1 font-medium">
                        {{ cat.status ? 'Active' : 'Inactive' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-muted-foreground">Created</p>
                    <p class="mt-1 font-medium">{{ cat.created }}</p>
                </div>
            </div>

            <div class="border-t pt-4">
                <p class="text-sm text-muted-foreground">Description</p>
                <p class="mt-1">
                    {{ cat.description || 'No description provided.' }}
                </p>
            </div>
        </div>

        <div class="mt-5 flex flex-wrap gap-3">
            <Button>
                <Link :href="categories.edit.url(cat)">Edit</Link>
            </Button>

            <Button variant="outline" as-child>
                <Link :href="categories.index.url()">Back to the list</Link>
            </Button>
        </div>
    </div>
</template>
