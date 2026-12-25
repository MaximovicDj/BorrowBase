<script setup lang="ts">
import AuthLayout from '@/layouts/auth/AuthSimpleLayout.vue';
import Header from '@/components/welcome/Header.vue';

const { title = '', description = '' } = defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div class="auth-page flex min-h-svh flex-col bg-white text-black">
        <Header />
        <AuthLayout :title="title" :description="description">
            <slot />
        </AuthLayout>
    </div>
</template>

<style scoped>
.auth-page {
    color-scheme: light;
    --background: #fff;
    --foreground: #000;
    --primary: #000;
    --primary-foreground: #fff;
    --secondary: #f1f5f9;
    --secondary-foreground: #000;
    --muted: #f1f5f9;
    --muted-foreground: #000;
    --accent: #f1f5f9;
    --accent-foreground: #000;
    --border: #cbd5e1;
    --input: #cbd5e1;
    --ring: #000;
}

.auth-page :deep([data-slot='input']) {
    background-color: #fff;
    color: #000;
}
</style>
