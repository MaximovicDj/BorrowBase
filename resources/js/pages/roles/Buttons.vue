<script setup lang="ts">
import roles from '@/routes/roles';
import { Button } from '@/components/ui/button';
import { Link } from '@inertiajs/vue3';

defineProps({
    form: { type: Object, required: true },
    edit: {
        type: Boolean,
        default: false,
    },
});
</script>

<template>
    <Button
        :disabled="form.processing"
        @click="form.save_another = false"
        class="mt-3"
        :class="{ 'mr-3': edit }"
    >
        Create
    </Button>
    <Button
        v-if="!edit"
        :disabled="form.processing"
        @click="form.save_another = true"
        variant="secondary"
        class="mr-3 ml-3"
    >
        Create Another One
    </Button>
    <Button variant="outline" as-child>
        <Link :href="roles.index.url()">Back to the List</Link>
    </Button>
</template>
