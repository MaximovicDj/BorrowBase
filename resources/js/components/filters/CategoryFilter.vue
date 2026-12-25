<script setup lang="ts">

import {
    Combobox, ComboboxAnchor, ComboboxEmpty,
    ComboboxGroup,
    ComboboxInput,
    ComboboxItem,
    ComboboxItemIndicator,
    ComboboxList, ComboboxTrigger
} from "@/components/ui/combobox";
import {Button} from "@/components/ui/button";
import { CheckIcon, ChevronsUpDownIcon } from '@lucide/vue'

import type { CategoryOption } from '@/types';

defineProps<{ categories: CategoryOption[] }>();
const emit = defineEmits(['searchByCategory'])
const selectedCategory = defineModel<CategoryOption>('selectedCategory')

</script>

<template>
    <Combobox
        v-model="selectedCategory"
        @update:model-value="emit('searchByCategory', $event)"
        by="name"
    >
        <ComboboxAnchor as-child>
            <ComboboxTrigger as-child>
                <Button
                    variant="outline"
                    class="w-[200px] justify-between"
                >
                    {{ selectedCategory?.name ?? 'Select Category...' }}
                    <ChevronsUpDownIcon class="opacity-50" />
                </Button>
            </ComboboxTrigger>
        </ComboboxAnchor>
        <ComboboxList>
            <ComboboxInput placeholder="Search by category..." />
            <ComboboxEmpty>No Category found.</ComboboxEmpty>
            <ComboboxGroup class="max-h-[350px] overflow-y-auto">
                <ComboboxItem
                    v-for="category in categories"
                    :key="category.id"
                    :value="category"
                >
                    {{ category.name }}
                    <ComboboxItemIndicator>
                        <CheckIcon />
                    </ComboboxItemIndicator>
                </ComboboxItem>
            </ComboboxGroup>
        </ComboboxList>
    </Combobox>
</template>

