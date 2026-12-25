<script setup lang="ts">
import { Checkbox } from '@/components/ui/checkbox';
import { Label } from '@/components/ui/label';

defineProps<{
    props: { permissions: { id: number }[] };
    form: { permissions: number[] };
}>();
</script>

<template>
    <div class="mt-5 flex gap-3">
        <Checkbox
            id="check-all"
            :model-value="
                props.permissions.length > 0 &&
                props.permissions.every((permission) =>
                    form.permissions.includes(permission.id),
                )
            "
            @update:model-value="
                (checked) => {
                    form.permissions = checked
                        ? props.permissions.map((permission) => permission.id)
                        : [];
                }
            "
        />
        <Label for="check-all">Check All</Label>
    </div>
</template>
