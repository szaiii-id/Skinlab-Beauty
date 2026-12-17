<script setup lang="ts">
import { PackageCheck, ScanFace, Truck } from 'lucide-vue-next';

/**
 * Story and values section of the About page.
 */
const values = [
    { icon: PackageCheck, label: 'Produk terkurasi' },
    { icon: ScanFace, label: 'Analisis kulit gratis' },
    { icon: Truck, label: 'Kirim ke seluruh Indonesia' },
];
</script>

<template>
    <section class="bg-surface py-12 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div
                class="grid grid-cols-1 items-center gap-10 lg:grid-cols-2 lg:gap-16"
            >
                <div class="animate-on-scroll">
                    <div class="space-y-6 text-center lg:text-left">
                        <div
                            class="mb-4 inline-flex items-center rounded-full bg-brand-50 px-4 py-2 text-sm font-medium text-brand-700"
                        >
                            Cerita kami
                        </div>
                        <h2 class="font-serif text-3xl text-ink lg:text-4xl">
                            Perawatan yang bisa dipahami
                        </h2>
                        <p
                            class="text-base leading-relaxed text-ink-soft lg:text-lg"
                        >
                            SkinLab Beauty lahir dari keyakinan sederhana:
                            setiap orang berhak mendapat produk yang tepat tanpa
                            harus menebak-nebak. Kami menggabungkan kurasi
                            produk dengan analisis kulit agar rekomendasi bisa
                            dipertanggungjawabkan.
                        </p>
                        <p
                            class="text-base leading-relaxed text-ink-soft lg:text-lg"
                        >
                            Tim kami memeriksa kategori, bahan aktif, dan
                            kecocokan tipe kulit sebelum produk masuk katalog.
                            Yang tidak jelas manfaatnya tidak kami jual.
                        </p>
                        <div class="pt-6">
                            <ul
                                class="flex flex-wrap justify-center gap-3 text-sm text-ink-soft lg:justify-start"
                            >
                                <li
                                    v-for="value in values"
                                    :key="value.label"
                                    class="flex items-center gap-1.5 rounded-lg border border-line bg-surface-warm px-3 py-1.5"
                                >
                                    <component
                                        :is="value.icon"
                                        class="h-4 w-4 text-brand-600"
                                        aria-hidden="true"
                                    />
                                    <span>{{ value.label }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="animate-on-scroll">
                    <div class="grid grid-cols-2 gap-3 lg:gap-4">
                        <div class="space-y-3 lg:space-y-4">
                            <img
                                src="/images/about-1.webp"
                                alt="Produk skincare SkinLab Beauty"
                                class="h-32 w-full rounded-2xl object-cover shadow-card sm:h-48"
                            />
                            <img
                                src="/images/about-2.webp"
                                alt="Kemasan produk perawatan kulit"
                                class="h-24 w-full rounded-2xl object-cover shadow-card sm:h-32"
                            />
                        </div>
                        <div class="space-y-3 pt-4 lg:space-y-4 lg:pt-8">
                            <img
                                src="/images/about-3.webp"
                                alt="Tekstur produk pelembap"
                                class="h-24 w-full rounded-2xl object-cover shadow-card sm:h-32"
                            />
                            <img
                                src="/images/about-4.webp"
                                alt="Rangkaian perawatan harian"
                                class="h-32 w-full rounded-2xl object-cover shadow-card sm:h-48"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
