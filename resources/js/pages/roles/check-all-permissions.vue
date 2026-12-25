<script setup lang="ts">

import {Checkbox} from "@/components/ui/checkbox";
import {Label} from "@/components/ui/label";

defineProps({
    props: Object,
    form: Object
})

</script>

<template>
    <div class="flex gap-3 mt-5">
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
