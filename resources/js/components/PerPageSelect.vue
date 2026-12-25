<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';

const page = usePage();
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
                    v-for="row in page.props.perPageOptions"
                    :key="row"
                    :value="row"
                >
                    {{ row }}
                </SelectItem>
            </SelectGroup>
        </SelectContent>
    </Select>
</template>
