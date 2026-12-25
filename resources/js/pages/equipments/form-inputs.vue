<script setup lang="ts">
import type { InertiaForm } from '@inertiajs/vue3';
import { Label } from '@/components/ui/label';
import { Input } from '@/components/ui/input';
import { Textarea } from '@/components/ui/textarea';
import { CheckIcon, ChevronsUpDownIcon } from '@lucide/vue';
import { Switch } from '@/components/ui/switch';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import {
    Combobox,
    ComboboxAnchor,
    ComboboxEmpty,
    ComboboxGroup,
    ComboboxInput,
    ComboboxItem,
    ComboboxItemIndicator,
    ComboboxList,
    ComboboxTrigger,
} from '@/components/ui/combobox';

import type { CategoryOption } from '@/types';

type EquipmentFields = {
    name: string;
    category_id: string | number;
    description: string;
    status: boolean;
};

const props = defineProps<{
    form: Pick<
        InertiaForm<EquipmentFields>,
        keyof EquipmentFields | 'errors' | 'clearErrors'
    >;
    categories: CategoryOption[];
}>();
</script>

<template>
    <div>
        <div>
            <Label for="name">Name:</Label>
            <Input
                v-model="form.name"
                @input="form.clearErrors('name')"
                name="name"
                id="name"
                placeholder="Laptop Dell 5500"
                class="mt-2 block w-full"
            />
            <InputError
                v-if="form.errors.name"
                :message="form.errors.name"
                class="mt-2"
            />
        </div>

        <div class="my-3">
            <Label for="categories" class="mb-3">Category:</Label>
            <Combobox
                v-model="form.category_id"
                @update:model-value="form.clearErrors('category_id')"
            >
                <ComboboxAnchor as-child>
                    <ComboboxTrigger as-child>
                        <Button
                            variant="outline"
                            class="w-[300px] justify-between"
                        >
                            {{
                                props.categories.find(
                                    (category) =>
                                        String(category.id) ===
                                        String(form.category_id),
                                )?.name ?? 'Select category...'
                            }}
                            <ChevronsUpDownIcon class="opacity-50" />
                        </Button>
                    </ComboboxTrigger>
                </ComboboxAnchor>
                <ComboboxList>
                    <ComboboxInput
                        placeholder="Search category..."
                        :display-value="
                            (value) =>
                                props.categories.find(
                                    (category) =>
                                        String(category.id) === String(value),
                                )?.name ?? ''
                        "
                    />
                    <ComboboxEmpty>No category found.</ComboboxEmpty>
                    <ComboboxGroup class="max-h-[350px] overflow-y-auto">
                        <ComboboxItem
                            v-for="category in props.categories"
                            :key="category.id"
                            :value="String(category.id)"
                        >
                            {{ category.name }}
                            <ComboboxItemIndicator>
                                <CheckIcon />
                            </ComboboxItemIndicator>
                        </ComboboxItem>
                    </ComboboxGroup>
                </ComboboxList>
            </Combobox>

            <InputError
                v-if="form.errors.category_id"
                :message="form.errors.category_id"
                class="mt-2"
            />
        </div>

        <div>
            <Label for="description">Description:</Label>
            <Textarea
                v-model="form.description"
                id="description"
                name="description"
                class="mt-2 block w-full"
                placeholder="Brand new Dell laptop 500. 8gb Ram and NVME memory. SSD.."
            />

            <InputError :message="form.errors.description" class="mt-2" />
        </div>

        <div class="my-3 flex items-center space-x-2">
            <Switch v-model="form.status" id="status" />
            <Label for="status">Active</Label>
            <InputError :message="form.errors.status" class="mt-2" />
        </div>
    </div>
</template>
