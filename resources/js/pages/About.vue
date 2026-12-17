<script setup lang="ts">
import AboutCtaSection from '@/components/about/AboutCtaSection.vue';
import AboutHeroSection from '@/components/about/AboutHeroSection.vue';
import AboutStatsSection from '@/components/about/AboutStatsSection.vue';
import AboutStorySection from '@/components/about/AboutStorySection.vue';
import AboutValuesSection from '@/components/about/AboutValuesSection.vue';
import { useAboutPage, type AboutStats } from '@/composables/useAboutPage';
import AppNavbarLayout from '@/layouts/app/AppNavbarLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({
    layout: AppNavbarLayout,
});

const props = defineProps<{
    stats: AboutStats;
}>();

const { counters } = useAboutPage(props.stats);
</script>

<template>
    <Head title="Tentang SkinLab Beauty" />

    <AboutHeroSection />

    <AboutStatsSection :counters="counters" />

    <AboutValuesSection />

    <AboutStorySection />

    <AboutCtaSection />
</template>

<style>
.animate-on-scroll {
    opacity: 0;
    transform: translateY(20px);
    transition:
        opacity 0.5s ease-out,
        0.5s ease-out;
}

.animate-fade-in-up {
    opacity: 1;
    transform: translateY(0);
}

@media (prefers-reduced-motion: reduce) {
    .animate-on-scroll {
        opacity: 1;
        transform: none;
        transition: none;
    }
}
</style>
