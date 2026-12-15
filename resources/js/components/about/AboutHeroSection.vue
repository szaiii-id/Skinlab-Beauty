<script setup lang="ts">
/**
 * Hero section of the public About page (headline, copy, CTAs, visual).
 * Extracted verbatim from pages/About.vue.
 */
</script>

<template>
    <section
        class="relative overflow-hidden bg-gradient-to-br from-rose-50 to-pink-100 py-12 lg:py-20"
    >
        <div class="absolute inset-0 bg-white/20"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div
                class="grid grid-cols-1 items-center gap-8 lg:grid-cols-2 lg:gap-12"
            >
                <div
                    class="animate-on-scroll order-2 text-center lg:order-1 lg:text-left"
                >
                    <h1
                        class="mb-4 text-4xl leading-tight font-light text-gray-900 lg:mb-6 lg:text-5xl xl:text-6xl"
                    >
                        Beauty Through<br />
                        <span class="font-normal text-rose-600"
                            >Science & Care</span
                        >
                    </h1>
                    <p
                        class="mx-auto mb-6 max-w-2xl text-base leading-relaxed text-gray-600 lg:mx-0 lg:mb-8 lg:text-xl"
                    >
                        Where innovative skincare meets personalized beauty
                        experiences. We're committed to transforming your
                        routine into a ritual of self-care.
                    </p>
                    <div
                        class="flex flex-col flex-wrap justify-center gap-3 sm:flex-row lg:justify-start lg:gap-4"
                    >
                        <button
                            class="w-full transform rounded-full bg-rose-600 px-6 py-3 text-sm font-medium text-white shadow-lg transition-all duration-300 hover:scale-105 hover:bg-rose-700 sm:w-auto lg:px-8 lg:text-base"
                        >
                            Discover Our Story
                        </button>
                        <button
                            class="w-full rounded-full border border-rose-600 px-6 py-3 text-sm font-medium text-rose-600 transition-all duration-300 hover:bg-rose-600 hover:text-white sm:w-auto lg:px-8 lg:text-base"
                        >
                            Meet Our Team
                        </button>
                    </div>
                </div>
                <div class="animate-on-scroll order-1 mb-8 lg:order-2 lg:mb-0">
                    <div class="relative">
                        <div
                            class="absolute -inset-4 rounded-2xl bg-gradient-to-r from-rose-400 to-pink-400 opacity-20 blur-lg"
                        ></div>
                        <img
                            src="/images/about-hero.jpg"
                            alt="SkinLab Beauty Products"
                            class="relative h-64 w-full rounded-2xl object-cover shadow-2xl sm:h-80 lg:h-96"
                        />
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
