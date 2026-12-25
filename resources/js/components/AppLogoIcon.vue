<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

type Props = {
    className?: HTMLAttributes['class'];
};

defineProps<Props>();
</script>

<template>
    <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 32 32"
        fill="currentColor"
        :class="className"
        v-bind="$attrs"
    >

        <path d="M16 3 2 10h28L16 3Z" />
        <rect x="5" y="12" width="22" height="2" rx="0.5" />
        <rect x="6" y="15" width="4" height="11" rx="0.5" />
        <rect x="14" y="15" width="4" height="11" rx="0.5" />
        <rect x="22" y="15" width="4" height="11" rx="0.5" />
        <rect x="4" y="27" width="24" height="2" rx="0.5" />
        <rect x="2" y="30" width="28" height="2" rx="0.5" />
    </svg>
</template>
