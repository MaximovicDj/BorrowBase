<script setup lang="ts">
import categories from '@/routes/categories';
import { Button } from '@/components/ui/button';
import { Link } from '@inertiajs/vue3';

defineProps({
    form: { type: Object, required: true },
});
</script>

<template>
    <Button
        @click="form.save_another = false"
        :disabled="form.processing"
        class="mt-4 mr-3"
    >
        Save
    </Button>
    <Button
        :disabled="form.processing"
        @click="form.save_another = true"
        variant="secondary"
        class="mr-3"
    >
        Create Another One
    </Button>
    <Button as-child variant="outline">
        <Link :href="categories.index.url()">Back to the list</Link>
    </Button>
</template>
