<script setup lang="ts">
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';

const roleSearch = defineModel<string>('roleSearch');

defineProps({
    roles: Object,
});
</script>

<template>
    <Select v-model="roleSearch">
        <SelectTrigger class="w-[180px]">
            <SelectValue placeholder="Role" />
        </SelectTrigger>
        <SelectContent>
            <SelectGroup>
                <SelectItem value="all">All</SelectItem>
                <SelectItem
                    v-for="role in roles"
                    :value="role.name"
                    :key="role.id"
                >
                    {{ role.name }}
                </SelectItem>
            </SelectGroup>
        </SelectContent>
    </Select>
</template>
