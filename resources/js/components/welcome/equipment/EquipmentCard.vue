<script setup lang="ts"></script>

<template>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Laptop -->
        <article
            class="flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white transition hover:border-emerald-200 hover:shadow-md"
        >
            <div class="bg-slate-100 p-5">
                <img
                    src="/images/laptop.png"
                    alt="Dell Latitude laptop"
                    width="400"
                    height="300"
                    loading="lazy"
                    class="aspect-[4/3] w-full object-contain"
                />
            </div>

            <div class="flex flex-1 flex-col p-5">
                <p
                    class="text-xs font-semibold tracking-wide text-slate-500 uppercase"
                >
                    Laptops
                </p>
                <h3 class="mt-2 text-lg font-bold">Dell Latitude Laptop</h3>
                <span
                    class="mt-3 inline-flex items-center gap-2 self-start rounded-md bg-emerald-100 px-2.5 py-1 text-xs font-medium text-emerald-800"
                >
                    <span
                        class="h-2 w-2 rounded-full bg-emerald-600"
                        aria-hidden="true"
                    ></span>
                    3 available
                </span>
                <a
                    href="/equipment/dell-latitude"
                    aria-label="View Dell Latitude Laptop details"
                    class="mt-5 block rounded-lg border border-slate-300 px-4 py-2.5 text-center text-sm font-semibold transition hover:border-emerald-600 hover:bg-emerald-50 hover:text-emerald-800"
                >
                    View details
                </a>
            </div>
        </article>

        <!-- Camera -->
        <article
            class="flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white transition hover:border-emerald-200 hover:shadow-md"
        >
            <div class="bg-slate-100 p-5">
                <img
                    src="/images/camera.png"
                    alt="Canon camera"
                    width="400"
                    height="300"
                    loading="lazy"
                    class="aspect-[4/3] w-full object-contain"
                />
            </div>

            <div class="flex flex-1 flex-col p-5">
                <p
                    class="text-xs font-semibold tracking-wide text-slate-500 uppercase"
                >
                    Cameras
                </p>
                <h3 class="mt-2 text-lg font-bold">Canon Camera</h3>
                <span
                    class="mt-3 inline-flex items-center gap-2 self-start rounded-md bg-emerald-100 px-2.5 py-1 text-xs font-medium text-emerald-800"
                >
                    <span
                        class="h-2 w-2 rounded-full bg-emerald-600"
                        aria-hidden="true"
                    ></span>
                    1 available
                </span>
                <a
                    href="/equipment/canon-camera"
                    aria-label="View Canon Camera details"
                    class="mt-5 block rounded-lg border border-slate-300 px-4 py-2.5 text-center text-sm font-semibold transition hover:border-emerald-600 hover:bg-emerald-50 hover:text-emerald-800"
                >
                    View details
                </a>
            </div>
        </article>

        <!-- Drill -->
        <article
            class="flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white transition hover:border-emerald-200 hover:shadow-md"
        >
            <div class="bg-slate-100 p-5">
                <img
                    src="/images/drill.png"
                    alt="Bosch cordless drill"
                    width="400"
                    height="300"
                    loading="lazy"
                    class="aspect-[4/3] w-full object-contain"
                />
            </div>

            <div class="flex flex-1 flex-col p-5">
                <p
                    class="text-xs font-semibold tracking-wide text-slate-500 uppercase"
                >
                    Tools
                </p>
                <h3 class="mt-2 text-lg font-bold">Bosch Cordless Drill</h3>
                <span
                    class="mt-3 inline-flex items-center gap-2 self-start rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600"
                >
                    <span
                        class="h-2 w-2 rounded-full bg-slate-400"
                        aria-hidden="true"
                    ></span>
                    Unavailable
                </span>
                <a
                    href="/equipment/bosch-drill"
                    aria-label="View Bosch Cordless Drill details"
                    class="mt-5 block rounded-lg border border-slate-300 px-4 py-2.5 text-center text-sm font-semibold transition hover:border-emerald-600 hover:bg-emerald-50 hover:text-emerald-800"
                >
                    View details
                </a>
            </div>
        </article>

        <!-- Projector -->
        <article
            class="flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white transition hover:border-emerald-200 hover:shadow-md"
        >
            <div class="bg-slate-100 p-5">
                <img
                    src="/images/projector.png"
                    alt="Portable projector"
                    width="400"
                    height="300"
                    loading="lazy"
                    class="aspect-[4/3] w-full object-contain"
                />
            </div>

            <div class="flex flex-1 flex-col p-5">
                <p
                    class="text-xs font-semibold tracking-wide text-slate-500 uppercase"
                >
                    Projectors
                </p>
                <h3 class="mt-2 text-lg font-bold">Portable Projector</h3>
                <span
                    class="mt-3 inline-flex items-center gap-2 self-start rounded-md bg-emerald-100 px-2.5 py-1 text-xs font-medium text-emerald-800"
                >
                    <span
                        class="h-2 w-2 rounded-full bg-emerald-600"
                        aria-hidden="true"
                    ></span>
                    2 available
                </span>
                <a
                    href="/equipment/portable-projector"
                    aria-label="View Portable Projector details"
                    class="mt-5 block rounded-lg border border-slate-300 px-4 py-2.5 text-center text-sm font-semibold transition hover:border-emerald-600 hover:bg-emerald-50 hover:text-emerald-800"
                >
                    View details
                </a>
            </div>
        </article>
    </div>
</template>
