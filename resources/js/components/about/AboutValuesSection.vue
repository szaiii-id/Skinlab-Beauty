<script setup lang="ts">
/**
 * Brand values / features grid section of the About page.
 * Extracted verbatim from pages/About.vue.
 */
</script>

<template>
    <section class="bg-gray-50 py-12 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div
                class="grid grid-cols-1 items-center gap-10 lg:grid-cols-2 lg:gap-16"
            >
                <div class="animate-on-scroll">
                    <div class="space-y-6 text-center lg:text-left">
                        <div
                            class="mb-4 inline-flex items-center rounded-full bg-brand-100 px-4 py-2 text-sm font-medium text-brand-600"
                        >
                            Our Journey
                        </div>
                        <h2
                            class="text-3xl font-light text-gray-900 lg:text-4xl"
                        >
                            Redefining Beauty Standards
                        </h2>
                        <p
                            class="text-base leading-relaxed text-gray-600 lg:text-lg"
                        >
                            Founded with a vision to bridge the gap between
                            scientific innovation and holistic beauty care,
                            SkinLab Beauty emerged from a simple belief:
                            everyone deserves access to effective, safe, and
                            luxurious skincare.
                        </p>
                        <p
                            class="text-base leading-relaxed text-gray-600 lg:text-lg"
                        >
                            Our team of skincare experts, chemists, and beauty
                            enthusiasts work tirelessly to curate products that
                            deliver real results while embracing the joy of
                            self-care rituals.
                        </p>
                        <div class="pt-6">
                            <div
                                class="flex flex-wrap justify-center gap-4 text-sm text-gray-500 lg:justify-start"
                            >
                                <div
                                    class="flex items-center space-x-1 rounded-lg bg-white px-3 py-1.5 shadow-sm"
                                >
                                    <svg
                                        class="h-4 w-4 text-brand-500"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                    <span>Science-Backed</span>
                                </div>
                                <div
                                    class="flex items-center space-x-1 rounded-lg bg-white px-3 py-1.5 shadow-sm"
                                >
                                    <svg
                                        class="h-4 w-4 text-brand-500"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                    <span>Cruelty-Free</span>
                                </div>
                                <div
                                    class="flex items-center space-x-1 rounded-lg bg-white px-3 py-1.5 shadow-sm"
                                >
                                    <svg
                                        class="h-4 w-4 text-brand-500"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                    <span>Clean Ingredients</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="animate-on-scroll">
                    <div class="grid grid-cols-2 gap-3 lg:gap-4">
                        <div class="space-y-3 lg:space-y-4">
                            <img
                                src="/images/about-1.jpg"
                                alt="Skincare Laboratory"
                                class="h-32 w-full rounded-2xl object-cover shadow-lg sm:h-48"
                            />
                            <img
                                src="/images/about-2.jpg"
                                alt="Product Testing"
                                class="h-24 w-full rounded-2xl object-cover shadow-lg sm:h-32"
                            />
                        </div>
                        <div class="space-y-3 pt-4 lg:space-y-4 lg:pt-8">
                            <img
                                src="/images/about-3.jpg"
                                alt="Natural Ingredients"
                                class="h-24 w-full rounded-2xl object-cover shadow-lg sm:h-32"
                            />
                            <img
                                src="/images/about-4.jpg"
                                alt="Beauty Routine"
                                class="h-32 w-full rounded-2xl object-cover shadow-lg sm:h-48"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
