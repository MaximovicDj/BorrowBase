<script setup lang="ts">
import { Input } from '@/components/ui/input';

const nameSearch = defineModel<string>('nameSearch');
</script>

<template>
    <Input
        v-model="nameSearch"
        type="text"
        class="block w-full rounded-lg border border-gray-300 bg-gray-50 py-2.5 pr-4 pl-5 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none"
        placeholder="Search..."
    />
</template>
