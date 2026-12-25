<script setup lang="ts">
import { CircleCheck, CircleX } from '@lucide/vue';

defineProps({
    status: Boolean,
});
</script>

<template>
    <CircleCheck
        v-if="status"
        class="shrink-0 cursor-pointer text-green-600 hover:text-green-800"
        :size="20"
    />
    <CircleX
        v-else
        class="shrink-0 cursor-pointer text-red-600 hover:text-red-800"
        :size="20"
    />
</template>
