<script setup lang="ts">
import AboutCtaSection from '@/components/about/AboutCtaSection.vue';
import AboutHeroSection from '@/components/about/AboutHeroSection.vue';
import AboutStatsSection from '@/components/about/AboutStatsSection.vue';
import AboutStorySection from '@/components/about/AboutStorySection.vue';
import AboutValuesSection from '@/components/about/AboutValuesSection.vue';
import { useAboutPage } from '@/composables/useAboutPage';
import AppNavbarLayout from '@/layouts/app/AppNavbarLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({
    layout: AppNavbarLayout,
});

const { counters } = useAboutPage();
</script>

<template>
    <Head title="About SkinLab Beauty" />

    <AboutHeroSection />

    <AboutStatsSection :counters="counters" />

    <AboutValuesSection />

    <AboutStorySection />

    <AboutCtaSection />
</template>

<style>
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
