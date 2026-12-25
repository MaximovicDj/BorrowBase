<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Footer from '@/components/welcome/Footer.vue';
import HowItWorks from '@/components/welcome/HowItWorks.vue';
import EquipmentCard from '@/components/welcome/equipment/EquipmentCard.vue';
import EquipmentCatalog from '@/components/welcome/equipment/EquipmentCatalog.vue';
import Hero from '@/components/welcome/Hero.vue';
import Header from '@/components/welcome/Header.vue';
</script>

<template>
    <Head title="Welcome">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>

    <div
        class="flex min-h-screen flex-col bg-white text-[#1b1b18] lg:justify-center"
    >
        <Header />

        <div
            class="opacity-100 transition-opacity duration-750 lg:grow starting:opacity-0"
        >
            <main>
                <Hero />

                <section
                    id="equipment"
                    class="mx-auto max-w-7xl scroll-mt-6 bg-white px-6 py-10"
                >
                    <EquipmentCatalog />
                    <EquipmentCard />
                </section>

                <HowItWorks />
            </main>

            <Footer />
        </div>

        <div class="hidden h-14.5 lg:block"></div>
    </div>
</template>
