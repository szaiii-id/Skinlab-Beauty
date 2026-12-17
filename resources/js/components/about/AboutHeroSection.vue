<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

/**
 * Hero section of the public About page (headline, copy, CTAs, visual).
 */
</script>

<template>
    <section class="relative overflow-hidden bg-surface-warm py-12 lg:py-20">
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div
                class="grid grid-cols-1 items-center gap-8 lg:grid-cols-2 lg:gap-12"
            >
                <div
                    class="animate-on-scroll order-2 text-center lg:order-1 lg:text-left"
                >
                    <h1
                        class="mb-4 font-serif text-4xl leading-tight text-ink lg:mb-6 lg:text-5xl xl:text-6xl"
                    >
                        Perawatan kulit berbasis<br />
                        <span class="text-brand-600 italic"
                            >ilmu &amp; empati</span
                        >
                    </h1>
                    <p
                        class="mx-auto mb-6 max-w-2xl text-base leading-relaxed text-ink-soft lg:mx-0 lg:mb-8 lg:text-xl"
                    >
                        SkinLab Beauty mempertemukan produk yang terkurasi
                        dengan analisis kulit yang dipersonalisasi, supaya
                        rutinitas harianmu terasa sederhana dan terukur.
                    </p>
                    <div
                        class="flex flex-col flex-wrap justify-center gap-3 sm:flex-row lg:justify-start lg:gap-4"
                    >
                        <Link
                            href="/catalog"
                            class="inline-flex w-full items-center justify-center rounded-xl bg-brand-600 px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-brand-700 sm:w-auto lg:px-8 lg:text-base"
                        >
                            Lihat katalog
                        </Link>
                        <Link
                            href="/skin-analysis"
                            class="inline-flex w-full items-center justify-center rounded-xl border border-brand-600 px-6 py-3 text-sm font-semibold text-brand-700 transition-colors hover:bg-brand-50 sm:w-auto lg:px-8 lg:text-base"
                        >
                            Mulai analisis kulit
                        </Link>
                    </div>
                </div>
                <div class="animate-on-scroll order-1 mb-8 lg:order-2 lg:mb-0">
                    <img
                        src="/images/about-hero.webp"
                        alt="Produk perawatan kulit SkinLab Beauty"
                        class="h-64 w-full rounded-2xl object-cover shadow-card sm:h-80 lg:h-96"
                    />
                </div>
            </div>
        </div>
    </section>
</template>
