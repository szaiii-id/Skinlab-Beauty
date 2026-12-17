<script setup lang="ts">
import AppFooter from '@/components/AppFooter.vue';
import AppNavbar from '@/components/AppNavbar.vue';
import ScrollToTop from '@/components/ScrollToTop.vue';
</script>

<template>
    <div class="min-h-screen bg-surface-warm pb-20 md:pb-0">
        <AppNavbar />

        <main>
            <slot />
        </main>

        <AppFooter />
        <ScrollToTop />
    </div>
</template>
