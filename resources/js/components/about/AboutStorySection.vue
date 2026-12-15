<script setup lang="ts">
/**
 * Story and mission section of the About page.
 * Extracted verbatim from pages/About.vue.
 */
</script>

<template>
    <section class="bg-white py-12 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="animate-on-scroll mb-10 text-center lg:mb-16">
                <div
                    class="mb-4 inline-flex items-center rounded-full bg-rose-100 px-4 py-2 text-sm font-medium text-rose-600"
                >
                    Our Promise
                </div>
                <h2 class="mb-6 text-3xl font-light text-gray-900 lg:text-4xl">
                    Values That Define Us
                </h2>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-3 lg:gap-8">
                <div
                    class="animate-on-scroll group cursor-pointer rounded-2xl bg-gradient-to-br from-rose-50 to-pink-50 p-6 transition-all duration-300 hover:from-rose-100 hover:to-pink-100 lg:p-8"
                >
                    <div
                        class="mb-6 flex h-12 w-12 items-center justify-center rounded-lg bg-rose-600 transition-transform duration-300 group-hover:scale-110"
                    >
                        <svg
                            class="h-6 w-6 text-white"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"
                            />
                        </svg>
                    </div>
                    <h3 class="mb-4 text-xl font-semibold text-gray-900">
                        Scientific Innovation
                    </h3>
                    <p
                        class="text-sm leading-relaxed text-gray-600 lg:text-base"
                    >
                        We combine cutting-edge research with proven ingredients
                        to create products that deliver visible, lasting
                        results.
                    </p>
                </div>

                <div
                    class="animate-on-scroll group cursor-pointer rounded-2xl bg-gradient-to-br from-rose-50 to-pink-50 p-6 transition-all duration-300 hover:from-rose-100 hover:to-pink-100 lg:p-8"
                >
                    <div
                        class="mb-6 flex h-12 w-12 items-center justify-center rounded-lg bg-rose-600 transition-transform duration-300 group-hover:scale-110"
                    >
                        <svg
                            class="h-6 w-6 text-white"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"
                            />
                        </svg>
                    </div>
                    <h3 class="mb-4 text-xl font-semibold text-gray-900">
                        Personalized Care
                    </h3>
                    <p
                        class="text-sm leading-relaxed text-gray-600 lg:text-base"
                    >
                        Your skin is unique. We provide personalized
                        recommendations and support to help you find your
                        perfect routine.
                    </p>
                </div>

                <div
                    class="animate-on-scroll group cursor-pointer rounded-2xl bg-gradient-to-br from-rose-50 to-pink-50 p-6 transition-all duration-300 hover:from-rose-100 hover:to-pink-100 lg:p-8"
                >
                    <div
                        class="mb-6 flex h-12 w-12 items-center justify-center rounded-lg bg-rose-600 transition-transform duration-300 group-hover:scale-110"
                    >
                        <svg
                            class="h-6 w-6 text-white"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9v-9m0-9v9"
                            />
                        </svg>
                    </div>
                    <h3 class="mb-4 text-xl font-semibold text-gray-900">
                        Sustainable Beauty
                    </h3>
                    <p
                        class="text-sm leading-relaxed text-gray-600 lg:text-base"
                    >
                        Committed to eco-friendly practices, from responsibly
                        sourced ingredients to sustainable packaging solutions.
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>
