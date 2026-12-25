<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import { Button } from '@/components/ui/button';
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
    attributes:
        props.unit?.attributes && Object.keys(props.unit.attributes).length
            ? JSON.stringify(props.unit.attributes, null, 2)
            : '',
    condition_notes: props.unit?.condition_notes ?? '',
    create_another: false,
});

function submit(another = false) {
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
            <Select v-model="form.equipment_id">
                <SelectTrigger id="equipment" class="w-full">
                    <SelectValue placeholder="Select equipment..." />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem
                        v-for="equipment in equipments"
                        :key="equipment.id"
                        :value="equipment.id">
                        {{ equipment.name }}
                    </SelectItem>
                </SelectContent>
            </Select>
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
                    <SelectValue/>
                </SelectTrigger>
                <SelectContent>
                    <SelectItem
                        v-for="status in statuses"
                        :key="status"
                        :value="status"
                        class="capitalize">
                        {{ status }}
                    </SelectItem>
                </SelectContent>
            </Select>
            <InputError :message="form.errors.status" />
        </div>

        <div class="space-y-2">
            <Label for="attributes">Attributes (JSON)</Label>
            <Textarea
                id="attributes"
                v-model="form.attributes"
                rows="5"
                spellcheck="false"
                class="font-mono"
                placeholder='{ "color": "Black", "ram": "16 GB" }'
            />
            <InputError :message="form.errors.attributes" />
        </div>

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
                @click="submit(true)">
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
                @click="confirmDelete(unit)">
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
