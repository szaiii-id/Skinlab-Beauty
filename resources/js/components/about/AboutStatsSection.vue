<script setup lang="ts">
/**
 * Animated counter statistics band (products/customers/years).
 * Extracted verbatim from pages/About.vue.
 */
defineProps<{
    counters: Record<string, number>;
}>();
</script>

<template>
    <section class="bg-white py-12 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div
                class="grid grid-cols-1 gap-8 divide-y divide-gray-100 text-center md:grid-cols-3 md:divide-y-0"
            >
                <div class="animate-on-scroll p-6">
                    <div
                        class="mb-2 text-4xl font-bold text-brand-600 lg:text-5xl"
                    >
                        {{ counters.products }}+
                    </div>
                    <div class="font-medium text-gray-600">
                        Curated Products
                    </div>
                    <p class="mt-2 text-sm text-gray-500">
                        Meticulously selected for quality
                    </p>
                </div>
                <div class="animate-on-scroll p-6">
                    <div
                        class="mb-2 text-4xl font-bold text-brand-600 lg:text-5xl"
                    >
                        {{ counters.customers.toLocaleString() }}+
                    </div>
                    <div class="font-medium text-gray-600">Happy Customers</div>
                    <p class="mt-2 text-sm text-gray-500">
                        Transforming skincare routines
                    </p>
                </div>
                <div class="animate-on-scroll p-6">
                    <div
                        class="mb-2 text-4xl font-bold text-brand-600 lg:text-5xl"
                    >
                        {{ counters.years }}+
                    </div>
                    <div class="font-medium text-gray-600">
                        Years of Excellence
                    </div>
                    <p class="mt-2 text-sm text-gray-500">
                        Dedicated to beauty innovation
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>
