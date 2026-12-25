<script setup lang="ts">
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';

const emit = defineEmits(['changePerPage']);

const perPageNum = defineModel<number>('perPageNum', { required: true });
</script>

<template>
    <Select
        v-model="perPageNum"
        @update:model-value="emit('changePerPage', $event)"
    >
        <SelectTrigger class="w-auto">
            <SelectValue placeholder="Per page" />
        </SelectTrigger>
        <SelectContent>
            <SelectGroup>
                <SelectItem
                    v-for="row in [5, 10, 15, 20]"
                    :key="row"
                    :value="row"
                >
                    {{ row }}
                </SelectItem>
            </SelectGroup>
        </SelectContent>
    </Select>
</template>
