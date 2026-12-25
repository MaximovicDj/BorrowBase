<script setup lang="ts">

defineProps({
    nameSearch: String
})

const emit = defineEmits(['clear'])

</script>

<template>
    <div
        v-if="nameSearch"
        @click="emit('clear')"
        class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer"
    >
        <svg
            class="h-4 w-4 text-gray-400 hover:text-gray-600"
            aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="1.5"
            stroke="currentColor"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M6 18 18 6M6 6l12 12"
            />
        </svg>
    </div>
</template>

