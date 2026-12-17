<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

/**
 * Closing call-to-action section of the About page.
 */
</script>

<template>
    <section class="bg-brand-600 py-16 lg:py-20">
        <div class="mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
            <div class="animate-on-scroll">
                <h2
                    class="mb-4 font-serif text-3xl text-white lg:mb-6 lg:text-4xl"
                >
                    Siap merawat kulitmu dengan tepat?
                </h2>
                <p
                    class="mx-auto mb-8 max-w-2xl text-lg text-brand-100 lg:text-xl"
                >
                    Mulai dari analisis kulit gratis, lalu belanja produk yang
                    sesuai dengan kebutuhanmu.
                </p>
                <div
                    class="flex flex-col justify-center gap-3 sm:flex-row sm:gap-4"
                >
                    <Link
                        href="/catalog"
                        class="inline-flex w-full items-center justify-center rounded-xl bg-white px-8 py-3.5 text-sm font-semibold text-brand-700 transition-colors hover:bg-brand-50 sm:w-auto"
                    >
                        Lihat katalog
                    </Link>
                    <Link
                        href="/skin-analysis"
                        class="inline-flex w-full items-center justify-center rounded-xl border border-white px-8 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-brand-700 sm:w-auto"
                    >
                        Mulai analisis kulit
                    </Link>
                </div>
            </div>
        </div>
    </section>
</template>
