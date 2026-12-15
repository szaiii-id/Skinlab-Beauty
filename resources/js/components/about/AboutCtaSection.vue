<script setup lang="ts">
/**
 * Closing call-to-action section of the About page.
 * Extracted verbatim from pages/About.vue.
 */
</script>

<template>
    <section
        class="bg-gradient-to-r from-rose-600 to-pink-600 py-16 text-white lg:py-20"
    >
        <div class="mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
            <div class="animate-on-scroll">
                <h2 class="mb-4 text-3xl font-light lg:mb-6 lg:text-4xl">
                    Ready to Transform Your Skin?
                </h2>
                <p
                    class="mx-auto mb-8 max-w-2xl text-lg text-rose-100 lg:text-xl"
                >
                    Join thousands of customers who have discovered their
                    perfect skincare routine with SkinLab Beauty.
                </p>
                <div class="flex flex-col justify-center gap-4 sm:flex-row">
                    <button
                        class="w-full transform rounded-full bg-white px-8 py-4 font-semibold text-rose-600 shadow-lg transition-all duration-300 hover:scale-105 hover:bg-rose-50 sm:w-auto"
                    >
                        Shop Our Collection
                    </button>
                    <button
                        class="w-full rounded-full border border-white px-8 py-4 font-semibold text-white transition-all duration-300 hover:bg-white hover:text-rose-600 sm:w-auto"
                    >
                        Get Personalized Advice
                    </button>
                </div>
            </div>
        </div>
    </section>
</template>
