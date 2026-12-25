<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { CheckIcon, ChevronsUpDownIcon, PlusIcon, XIcon } from '@lucide/vue';
import { attributeRows, collectAttributes } from '@/lib/unitAttributes';
import { toast } from 'vue-sonner';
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
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import InputError from '@/components/InputError.vue';
import DeleteAlert from '@/components/DeleteAlert.vue';
import { useEquipmentUnitActions } from '@/composables/useEquipmentUnitActions';
import { usePermissions } from '@/composables/usePermissions';
import routes from '@/routes/equipment_units';
import type {
    EquipmentUnit,
    EquipmentUnitOptions,
} from '@/types/equipment-unit';

const props = defineProps<EquipmentUnitOptions & { unit?: EquipmentUnit }>();
const { can, permissions } = usePermissions();
const { open, confirmDelete, deleteUnit } = useEquipmentUnitActions();
const form = useForm({
    equipment_id: props.unit?.equipment_id,
    asset_tag: props.unit?.asset_tag ?? '',
    serial_number: props.unit?.serial_number ?? '',
    status: props.unit?.status ?? 'available',
    attributes: attributeRows(props.unit?.attributes),
    condition_notes: props.unit?.condition_notes ?? '',
    create_another: false,
});

let nextAttributeId = form.attributes.length;

function addAttribute() {
    form.attributes.push({ id: nextAttributeId++, key: '', value: '' });
}

function removeAttribute(index: number) {
    form.attributes.splice(index, 1);
    form.clearErrors('attributes');
}

function submit(another = false) {
    const result = collectAttributes(form.attributes, props.unit?.attributes);
    if (result.error) {
        form.setError('attributes', result.error);
        return;
    }

    form.transform((data) => ({ ...data, attributes: result.attributes }));
    form.create_another = another;
    const action = props.unit
        ? routes.update.patch(props.unit.id)
        : routes.store();
    form.submit(action, {
        onSuccess: ({ props }) => {
            if (another) form.reset();
            if (props.flash.success) toast.success(props.flash.success);
        },
    });
}
</script>
<template>
    <form class="space-y-4" @submit.prevent="submit()">
        <div class="space-y-2">
            <Label for="equipment">Equipment</Label>
            <Combobox
                v-model="form.equipment_id"
                @update:model-value="form.clearErrors('equipment_id')"
            >
                <ComboboxAnchor as-child>
                    <ComboboxTrigger as-child>
                        <Button
                            id="equipment"
                            type="button"
                            variant="outline"
                            class="w-full justify-between"
                        >
                            <span class="truncate">
                                {{
                                    equipments.find(
                                        (equipment) =>
                                            equipment.id === form.equipment_id,
                                    )?.name ?? 'Select equipment...'
                                }}
                            </span>
                            <ChevronsUpDownIcon class="opacity-50" />
                        </Button>
                    </ComboboxTrigger>
                </ComboboxAnchor>
                <ComboboxList class="w-(--reka-combobox-trigger-width)">
                    <ComboboxInput
                        placeholder="Search equipment..."
                        :display-value="() => ''"
                    />
                    <ComboboxEmpty>No equipment found.</ComboboxEmpty>
                    <ComboboxGroup class="max-h-[350px] overflow-y-auto">
                        <ComboboxItem
                            v-for="equipment in equipments"
                            :key="equipment.id"
                            :value="equipment.id"
                            :text-value="equipment.name"
                        >
                            {{ equipment.name }}
                            <ComboboxItemIndicator>
                                <CheckIcon />
                            </ComboboxItemIndicator>
                        </ComboboxItem>
                    </ComboboxGroup>
                </ComboboxList>
            </Combobox>
            <InputError :message="form.errors.equipment_id" />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="space-y-2">
                <Label for="asset_tag">Asset Tag</Label>
                <Input
                    id="asset_tag"
                    v-model="form.asset_tag"
                    placeholder="EQ-001-01"
                    maxlength="255"
                />
                <InputError :message="form.errors.asset_tag" />
            </div>

            <div class="space-y-2">
                <Label for="serial_number">Serial Number</Label>
                <Input
                    id="serial_number"
                    v-model="form.serial_number"
                    placeholder="SN-001-01"
                    maxlength="255"
                />
                <InputError :message="form.errors.serial_number" />
            </div>
        </div>

        <div class="space-y-2">
            <Label for="status">Status</Label>
            <Select v-model="form.status">
                <SelectTrigger id="status" class="w-full capitalize">
                    <SelectValue />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem
                        v-for="status in statuses"
                        :key="status"
                        :value="status"
                        class="capitalize"
                    >
                        {{ status }}
                    </SelectItem>
                </SelectContent>
            </Select>
            <InputError :message="form.errors.status" />
        </div>

        <fieldset class="space-y-2" @input="form.clearErrors('attributes')">
            <legend class="mb-2 text-sm font-medium">Attributes</legend>
            <div
                v-for="(row, index) in form.attributes"
                :key="row.id"
                class="flex items-center gap-2"
            >
                <div class="flex min-w-0 flex-1">
                    <Input
                        v-model="row.key"
                        :aria-label="`Attribute key ${index + 1}`"
                        placeholder="RAM"
                        class="rounded-r-none focus-visible:z-10"
                    />
                    <Input
                        v-model="row.value"
                        :aria-label="`Attribute value ${index + 1}`"
                        placeholder="128gb"
                        class="-ml-px rounded-l-none focus-visible:z-10"
                    />
                </div>
                <Button
                    v-if="index === 0"
                    type="button"
                    variant="outline"
                    size="icon"
                    aria-label="Add attribute"
                    @click="addAttribute"
                >
                    <PlusIcon />
                </Button>
                <Button
                    v-else
                    type="button"
                    variant="outline"
                    size="icon"
                    :aria-label="`Remove attribute ${index + 1}`"
                    @click="removeAttribute(index)"
                >
                    <XIcon />
                </Button>
            </div>
            <InputError :message="form.errors.attributes" />
        </fieldset>

        <div class="space-y-2">
            <Label for="condition_notes">Condition Notes</Label>
            <Textarea
                id="condition_notes"
                v-model="form.condition_notes"
                rows="3"
            />
            <InputError :message="form.errors.condition_notes" />
        </div>

        <div class="flex flex-wrap gap-3">
            <Button type="submit" :disabled="form.processing">
                {{ unit ? 'Save' : 'Create' }}
            </Button>
            <Button
                v-if="!unit"
                type="button"
                variant="secondary"
                :disabled="form.processing"
                @click="submit(true)"
            >
                Create Another One
            </Button>
            <Button as-child variant="outline">
                <Link :href="routes.index()">Back to the List</Link>
            </Button>
            <Button
                v-if="unit && can(permissions.EquipmentUnitDelete)"
                type="button"
                variant="destructive"
                :disabled="form.processing"
                @click="confirmDelete(unit)"
            >
                Delete
            </Button>
        </div>

        <DeleteAlert
            v-if="unit"
            v-model:open="open"
            :table="'equipment unit ' + unit.asset_tag"
            @delete="deleteUnit"
        />
    </form>
</template>
