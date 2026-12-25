<script setup lang="ts">
import { formatAttribute } from '@/lib/formatters';
import type { EquipmentUnit } from '@/types';
defineProps<{ attributes: EquipmentUnit['attributes'] }>();
</script>
<template>
    <div>
        <dl
            v-if="attributes && Object.keys(attributes).length"
            class="flex flex-wrap gap-x-4 gap-y-1 text-sm"
        >
            <div
                v-for="(value, key) in attributes"
                :key="key"
                class="min-w-0 wrap-anywhere"
            >
                <dt class="inline font-medium capitalize">
                    {{ key === 'ram' ? 'RAM' : key.replace(/_/g, ' ') }}:
                </dt>
                <dd class="ml-1 inline text-muted-foreground">
                    {{ formatAttribute(value) }}
                </dd>
            </div>
        </dl>
        <span v-else>—</span>
    </div>
</template>
