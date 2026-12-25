<script setup lang="ts"></script>

<template>
    <div class="mb-6">
        <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">
            Browse equipment
        </h2>
        <p class="mt-2 text-sm text-slate-500">
            Find the right equipment for your next task.
        </p>
    </div>

    <div class="mb-6 grid items-center gap-4 md:grid-cols-[1fr_220px_auto]">
        <div class="relative">
            <label for="equipment-search" class="sr-only">
                Search equipment
            </label>
            <svg
                class="pointer-events-none absolute top-1/2 left-4 h-5 w-5 -translate-y-1/2 text-slate-400"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                aria-hidden="true"
            >
                <circle cx="11" cy="11" r="7" />
                <path d="m16 16 4 4" />
            </svg>
            <input
                id="equipment-search"
                type="search"
                placeholder="Search equipment..."
                class="w-full rounded-lg border border-slate-300 bg-white py-3 pr-4 pl-12 text-sm transition outline-none placeholder:text-slate-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100"
            />
        </div>

        <div>
            <label for="equipment-category" class="sr-only">
                Equipment category
            </label>
            <select
                id="equipment-category"
                class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100"
            >
                <option value="">All categories</option>
                <option value="laptops">Laptops</option>
                <option value="cameras">Cameras</option>
                <option value="tools">Tools</option>
                <option value="projectors">Projectors</option>
            </select>
        </div>

        <label
            class="flex cursor-pointer items-center gap-3 text-sm whitespace-nowrap"
        >
            <input type="checkbox" class="h-4 w-4 accent-emerald-700" />
            Available only
        </label>
    </div>
</template>
