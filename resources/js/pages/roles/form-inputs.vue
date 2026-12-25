<script setup lang="ts">
import { Label } from '@/components/ui/label';
import { Input } from '@/components/ui/input';
import InputError from '@/components/InputError.vue';

defineProps({
    form: { type: Object, required: true },
});
</script>

<template>
    <div>
        <Label for="name">Role Name:</Label>
        <Input
            v-model="form.name"
            @input="form.clearErrors('name')"
            id="name"
            class="mt-2 block w-full"
            placeholder="Sales manager..."
        />
        <InputError class="mt-2" :message="form.errors.name" />
    </div>
</template>
