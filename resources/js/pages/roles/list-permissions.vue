<script setup lang="ts">
import { Checkbox } from '@/components/ui/checkbox';
import { Label } from '@/components/ui/label';

defineProps({
    permissionGroups: Object,
    permissions: Array,
    form: { type: Object, required: true },
});
</script>

<template>
    <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">
        <fieldset
            v-for="(permissions, group) in permissionGroups"
            :key="group"
            class="space-y-3 rounded-md border p-4"
        >
            <legend class="px-1 text-sm font-semibold">{{ group }}</legend>
            <div
                v-for="permission in permissions"
                :key="permission.id"
                class="flex items-center gap-2"
            >
                <Checkbox
                    :id="`permission-${permission.id}`"
                    :model-value="form.permissions.includes(permission.id)"
                    @update:model-value="
                        (checked) => {
                            form.permissions = checked
                                ? [...form.permissions, permission.id]
                                : form.permissions.filter(
                                      (id: number) => id !== permission.id,
                                  );
                        }
                    "
                />
                <Label :for="`permission-${permission.id}`">
                    {{ permission.name }}
                </Label>
            </div>
        </fieldset>
        <p v-if="!permissions?.length" class="text-sm text-muted-foreground">
            No permissions available.
        </p>
    </div>
</template>
