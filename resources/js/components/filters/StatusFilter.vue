<script setup lang="ts">
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';

const statusSearch = defineModel<string>('statusSearch');
const { statuses = ['active', 'inactive'] } = defineProps<{
    statuses?: string[];
}>();
</script>

<template>
    <Select v-model="statusSearch">
        <SelectTrigger class="w-[180px]">
            <SelectValue placeholder="Status" />
        </SelectTrigger>
        <SelectContent>
            <SelectGroup>
                <SelectItem value="all"> All </SelectItem>
                <SelectItem
                    v-for="status in statuses"
                    :key="status"
                    :value="status"
                >
                    {{ status.charAt(0).toUpperCase() + status.slice(1) }}
                </SelectItem>
            </SelectGroup>
        </SelectContent>
    </Select>
</template>
