<script setup lang="ts">
import AppNavbarLayout from '@/layouts/app/AppNavbarLayout.vue';
import { Head } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';

defineOptions({
    layout: AppNavbarLayout,
});

// State untuk animasi counter
const counters = ref<Record<string, number>>({
    products: 0,
    customers: 0,
    years: 0,
});

const targetCounters: Record<string, number> = {
    products: 150,
    customers: 10000,
    years: 2,
};

// Animasi counter
const animateCounters = () => {
    const duration = 2000; // 2 detik
    const steps = 60;
    const stepDuration = duration / steps;

    Object.keys(targetCounters).forEach((key) => {
        let current = 0;
        const increment = targetCounters[key] / steps;

        const timer = setInterval(() => {
            current += increment;
            if (current >= targetCounters[key]) {
                current = targetCounters[key];
                clearInterval(timer);
            }
            counters.value[key] = Math.floor(current);
        }, stepDuration);
    });
};

// Intersection Observer untuk animasi scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px',
};

onMounted(() => {
    // Start counter animation
    animateCounters();

    // Setup intersection observer untuk animasi scroll
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fade-in-up');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observe semua elements dengan class animate-on-scroll
    document.querySelectorAll('.animate-on-scroll').forEach((el) => {
        observer.observe(el);
    });
});
</script>

<template>
    <Head title="About SkinLab Beauty" />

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

    <section class="bg-white py-12 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div
                class="grid grid-cols-1 gap-8 divide-y divide-gray-100 text-center md:grid-cols-3 md:divide-y-0"
            >
                <div class="animate-on-scroll p-6">
                    <div
                        class="mb-2 text-4xl font-bold text-rose-600 lg:text-5xl"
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
                        class="mb-2 text-4xl font-bold text-rose-600 lg:text-5xl"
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
                        class="mb-2 text-4xl font-bold text-rose-600 lg:text-5xl"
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

    <section class="bg-gray-50 py-12 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div
                class="grid grid-cols-1 items-center gap-10 lg:grid-cols-2 lg:gap-16"
            >
                <div class="animate-on-scroll">
                    <div class="space-y-6 text-center lg:text-left">
                        <div
                            class="mb-4 inline-flex items-center rounded-full bg-rose-100 px-4 py-2 text-sm font-medium text-rose-600"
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
                                        class="h-4 w-4 text-rose-500"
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
                                        class="h-4 w-4 text-rose-500"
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
                                        class="h-4 w-4 text-rose-500"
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

<style scoped>
/* Animasi untuk scroll */
.animate-on-scroll {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.6s ease-out;
}

.animate-fade-in-up {
    opacity: 1;
    transform: translateY(0);
}

/* Smooth transitions untuk hover effects */
.group:hover .group-hover\:scale-110 {
    transform: scale(1.1);
}
</style>
