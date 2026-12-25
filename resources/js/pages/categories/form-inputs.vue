<script setup lang="ts">
import { Label } from '@/components/ui/label';
import { Input } from '@/components/ui/input';
import InputError from '@/components/InputError.vue';
import { Switch } from '@/components/ui/switch';
import { Textarea } from '@/components/ui/textarea';

defineProps({
    form: { type: Object, required: true },
});
</script>

<template>
    <div>
        <Label for="name">Name</Label>
        <Input
            v-model="form.name"
            class="mt-2 block w-full"
            placeholder="Skiing equipment..."
        />
        <InputError class="mt-2" :message="form.errors.name" />
    </div>

    <div class="my-4">
        <Label for="description">Description</Label>
        <Textarea
            id="description"
            v-model="form.description"
            class="mt-2 block w-full"
            placeholder="Basic ski gear, winter gear, boots and all sorts of shit..."
        />
        <InputError class="mt-2" :message="form.errors.description" />
    </div>

    <div class="flex items-center space-x-2">
        <Switch v-model="form.status" id="status" />
        <Label for="status">Active</Label>
    </div>
</template>
