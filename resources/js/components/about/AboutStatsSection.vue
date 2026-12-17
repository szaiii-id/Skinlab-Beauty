<script setup lang="ts">
/**
 * Statistics band on the public About page.
 *
 * Values are measured by AboutController. When the store is small the page
 * shows the real figures instead of marketing placeholders.
 */
defineProps<{
    counters: Record<string, number>;
}>();
</script>

<template>
    <section class="border-y border-line bg-surface py-12 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div
                class="grid grid-cols-1 gap-8 divide-y divide-line text-center md:grid-cols-3 md:divide-y-0"
            >
                <div class="animate-on-scroll p-6">
                    <div
                        class="mb-2 text-4xl font-semibold text-brand-700 tabular-nums lg:text-5xl"
                    >
                        {{ counters.products }}
                    </div>
                    <div class="font-medium text-ink">Produk terkurasi</div>
                    <p class="mt-2 text-sm text-ink-soft">
                        Dipilih untuk kualitas dan keamanan kulit.
                    </p>
                </div>
                <div class="animate-on-scroll p-6">
                    <div
                        class="mb-2 text-4xl font-semibold text-brand-700 tabular-nums lg:text-5xl"
                    >
                        {{ counters.customers.toLocaleString('id-ID') }}
                    </div>
                    <div class="font-medium text-ink">Pelanggan terdaftar</div>
                    <p class="mt-2 text-sm text-ink-soft">
                        Merawat kulit bersama SkinLab Beauty.
                    </p>
                </div>
                <div class="animate-on-scroll p-6">
                    <div
                        class="mb-2 text-4xl font-semibold text-brand-700 tabular-nums lg:text-5xl"
                    >
                        {{ counters.skin_analyses }}
                    </div>
                    <div class="font-medium text-ink">Analisis kulit</div>
                    <p class="mt-2 text-sm text-ink-soft">
                        Rekomendasi rutinitas yang dipersonalisasi.
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>
