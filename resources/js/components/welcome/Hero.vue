<script setup lang="ts"></script>

<template>
    <section class="bg-gradient-to-br from-slate-50 to-slate-100">
        <div
            class="mx-auto grid max-w-7xl items-center gap-10 px-6 py-14 lg:grid-cols-2 lg:py-16"
        >
            <div>
                <p
                    class="mb-4 text-xs font-bold tracking-widest text-emerald-700 uppercase"
                >
                    Your shared equipment library
                </p>

                <h1
                    class="max-w-xl text-4xl leading-tight font-bold tracking-tight sm:text-5xl"
                >
                    Find and borrow the equipment you need.
                </h1>

                <p class="mt-5 max-w-lg text-lg leading-relaxed text-slate-600">
                    Laptops, cameras, tools, and more. Reserve online, collect
                    in person.
                </p>

                <a
                    href="#equipment"
                    class="mt-7 inline-flex items-center gap-2 rounded-lg bg-emerald-700 px-6 py-3 font-semibold text-white transition hover:bg-emerald-800"
                >
                    Explore equipment
                    <span aria-hidden="true">→</span>
                </a>
            </div>

            <!-- Replace with your hero equipment photo -->
            <div class="overflow-hidden rounded-2xl bg-slate-200">
                <img
                    src="/images/equipment-hero.png"
                    alt="A selection of laptops, cameras, projectors, and tools available to borrow"
                    width="640"
                    height="360"
                    class="aspect-video w-full object-cover"
                />
            </div>
        </div>
    </section>
</template>
