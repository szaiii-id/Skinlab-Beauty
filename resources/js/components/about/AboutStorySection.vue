<script setup lang="ts">
import { FlaskConical, ScanFace, ShieldCheck } from 'lucide-vue-next';

/**
 * Promise section of the About page.
 */
const promises = [
    {
        icon: FlaskConical,
        title: 'Kurasi berbasis bahan aktif',
        body: 'Setiap produk dicatat kategori, bahan aktif, dan kecocokan tipe kulitnya supaya kamu bisa memilih dengan sadar.',
    },
    {
        icon: ScanFace,
        title: 'Rekomendasi yang dipersonalisasi',
        body: 'Analisis kulit gratis membantu menyusun rutinitas pagi dan malam sesuai kondisi kulitmu, bukan tren sesaat.',
    },
    {
        icon: ShieldCheck,
        title: 'Transparan soal stok dan harga',
        body: 'Harga, volume, dan ketersediaan ditampilkan apa adanya. Kalau stok habis, kami tidak menutupinya dengan tombol palsu.',
    },
];
</script>

<template>
    <section class="bg-surface py-12 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="animate-on-scroll mb-10 text-center lg:mb-16">
                <div
                    class="mb-4 inline-flex items-center rounded-full bg-brand-50 px-4 py-2 text-sm font-medium text-brand-700"
                >
                    Janji kami
                </div>
                <h2 class="mb-6 font-serif text-3xl text-ink lg:text-4xl">
                    Yang membuat kami berbeda
                </h2>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-3 lg:gap-8">
                <div
                    v-for="promise in promises"
                    :key="promise.title"
                    class="animate-on-scroll rounded-2xl border border-line bg-surface-warm p-6 lg:p-8"
                >
                    <div
                        class="mb-6 flex h-11 w-11 items-center justify-center rounded-xl bg-brand-600"
                    >
                        <component
                            :is="promise.icon"
                            class="h-5 w-5 text-white"
                            aria-hidden="true"
                        />
                    </div>
                    <h3 class="mb-3 text-lg font-semibold text-ink">
                        {{ promise.title }}
                    </h3>
                    <p
                        class="text-sm leading-relaxed text-ink-soft lg:text-base"
                    >
                        {{ promise.body }}
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>
