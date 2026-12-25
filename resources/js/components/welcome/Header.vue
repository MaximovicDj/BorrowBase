<script setup lang="ts">
import { dashboard, login, register } from '@/routes';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <header class="border-b border-slate-300 bg-white">
        <div
            class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-6 py-5"
        >
            <a
                href="/"
                class="flex shrink-0 items-center gap-3 text-2xl font-bold tracking-tight"
            >
                <svg
                    class="h-8 w-8 text-slate-900"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    aria-hidden="true"
                >
                    <path d="M3 9h18L12 3 3 9Z" />
                    <path d="M5 10v9m5-9v9m4-9v9m5-9v9M3 21h18M4 19h16" />
                </svg>
                BorrowBase
            </a>

            <nav
                aria-label="Main navigation"
                class="absolute left-1/2 hidden -translate-x-1/2 items-center gap-8 text-sm font-medium md:flex"
            >
                <a href="#equipment" class="transition hover:text-emerald-700">
                    Browse equipment
                </a>
                <a
                    href="#how-it-works"
                    class="transition hover:text-emerald-700"
                >
                    How it works
                </a>
            </nav>

            <div class="flex shrink-0 items-center gap-3">
                <Link
                    v-if="$page.props.auth.user"
                    :href="dashboard()"
                    class="inline-block rounded-sm bg-slate-900 px-5 py-2 text-sm leading-normal font-medium text-white transition hover:bg-slate-700"
                >
                    Dashboard
                </Link>

                <template v-else>
                    <Link
                        :href="login()"
                        class="inline-block rounded-sm border border-slate-300 px-5 py-2 text-sm leading-normal font-medium text-slate-900 transition hover:border-slate-900 hover:bg-slate-50"
                    >
                        Log in
                    </Link>
                    <Link
                        :href="register()"
                        class="inline-block rounded-sm bg-emerald-600 px-5 py-2 text-sm leading-normal font-medium text-white transition hover:bg-emerald-700"
                    >
                        Register
                    </Link>
                </template>
            </div>
        </div>
    </header>
</template>
