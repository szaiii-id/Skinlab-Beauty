<script setup lang="ts">
import AppNavbarLayout from '@/layouts/app/AppNavbarLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ChevronDown, Lock, ShieldCheck } from 'lucide-vue-next';
import { ref } from 'vue';

defineOptions({
    layout: AppNavbarLayout,
});

const openItem = ref<string | null>('item-1');

// Poin kebijakan privasi
const privacyPoints = [
    {
        value: 'item-1',
        title: '1. Informasi yang Kami Kumpulkan',
        summary:
            'Kami mengumpulkan informasi yang kamu berikan (nama & email) dan data log (seperti alamat IP) saat kamu menggunakan situs kami.',
        details:
            'Data log: saat kamu mengunjungi situs kami, server dapat mencatat data standar dari perambanmu secara otomatis — termasuk alamat IP, jenis dan versi peramban, halaman yang dibuka, waktu dan tanggal kunjungan, durasi di setiap halaman, dan detail lain. Kami juga mengumpulkan informasi yang kamu berikan saat mendaftar, berbelanja, atau menghubungi kami.',
    },
    {
        value: 'item-2',
        title: '2. Penggunaan Informasimu',
        summary:
            'Kami memakai informasimu untuk memproses transaksi, mempersonalisasi pengalamanmu, dan meningkatkan situs kami.',
        details:
            'Kami dapat menggunakan informasi untuk: <ul class="list-disc pl-5 mt-2 space-y-1"><li>menjalankan dan memelihara situs web kami;</li><li>meningkatkan, mempersonalisasi, dan memperluas situs web kami;</li><li>memahami dan menganalisis cara kamu menggunakan situs kami;</li><li>memproses transaksimu dan mengelola pesananmu.</li></ul>',
    },
    {
        value: 'item-3',
        title: '3. Keamanan Data',
        summary:
            'Kami mengambil langkah wajar untuk melindungi informasimu. Namun, tidak ada metode transmisi internet yang 100% aman.',
        details:
            'Kami memakai cara yang dapat diterima secara komersial untuk melindungi informasi pribadimu, tetapi kami tidak dapat menjamin keamanan absolutnya. Kami tidak menjual, menukar, atau mengalihkan informasi pribadimu kepada pihak lain, kecuali dengan pemberitahuan terlebih dahulu kepadamu.',
    },
];
</script>

<template>
    <Head title="Kebijakan Privasi" />

    <div class="min-h-screen bg-brand-50/30 py-10 md:py-20">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <section class="mb-10 text-center md:mb-16">
                <div
                    class="mb-5 inline-flex items-center justify-center rounded-2xl border border-line bg-surface p-3 text-brand-600"
                    aria-hidden="true"
                >
                    <ShieldCheck class="h-8 w-8" />
                </div>
                <h1
                    class="mb-4 font-serif text-3xl tracking-tight text-ink md:text-4xl"
                >
                    Kebijakan Privasi
                </h1>
                <p
                    class="mx-auto max-w-2xl text-base leading-relaxed text-ink-soft md:text-lg"
                >
                    Privasi kamu penting bagi kami. Kami berkomitmen melindungi
                    data pribadi yang kamu percayakan kepada kami.
                </p>
                <p
                    class="mt-4 text-xs font-semibold tracking-widest text-ink-soft uppercase"
                >
                    Terakhir diperbarui Januari 2025
                </p>
            </section>

            <section
                class="overflow-hidden rounded-2xl border border-line bg-surface"
            >
                <div class="divide-y divide-line">
                    <div
                        v-for="point in privacyPoints"
                        :key="point.value"
                        class="group"
                    >
                        <button
                            type="button"
                            :aria-expanded="openItem === point.value"
                            class="flex w-full items-center justify-between px-6 py-5 text-left transition-colors hover:bg-surface-warm md:px-8 md:py-6"
                            :class="
                                openItem === point.value
                                    ? 'bg-brand-50/50'
                                    : 'bg-surface'
                            "
                            @click="
                                openItem =
                                    openItem === point.value
                                        ? null
                                        : point.value
                            "
                        >
                            <span
                                class="text-lg font-semibold transition-colors md:text-xl"
                                :class="
                                    openItem === point.value
                                        ? 'text-brand-700'
                                        : 'text-ink group-hover:text-brand-700'
                                "
                            >
                                {{ point.title }}
                            </span>

                            <span
                                class="ml-4 rounded-full p-2 transition-transform"
                                :class="
                                    openItem === point.value
                                        ? 'rotate-180 bg-brand-100 text-brand-700'
                                        : 'bg-surface-warm text-ink-soft group-hover:bg-brand-50 group-hover:text-brand-600'
                                "
                                aria-hidden="true"
                            >
                                <ChevronDown class="h-5 w-5" />
                            </span>
                        </button>

                        <Transition
                            enter-active-class="transition-all duration-300 ease-out"
                            enter-from-class="max-h-0 opacity-0"
                            enter-to-class="max-h-[500px] opacity-100"
                            leave-active-class="transition-all duration-200 ease-in"
                            leave-from-class="max-h-[500px] opacity-100"
                            leave-to-class="max-h-0 opacity-0"
                        >
                            <div
                                v-if="openItem === point.value"
                                class="overflow-hidden"
                            >
                                <div class="px-6 pt-0 pb-6 md:px-8 md:pb-8">
                                    <div
                                        class="mb-4 rounded-xl border border-brand-100 bg-brand-50 p-4 md:p-5"
                                    >
                                        <div class="flex gap-3">
                                            <Lock
                                                class="mt-0.5 h-5 w-5 shrink-0 text-brand-600"
                                                aria-hidden="true"
                                            />
                                            <p
                                                class="text-sm font-medium text-ink italic md:text-base"
                                            >
                                                "{{ point.summary }}"
                                            </p>
                                        </div>
                                    </div>

                                    <div
                                        class="prose prose-sm md:prose-base max-w-none border-l-2 border-line pl-2 leading-relaxed text-ink-soft md:pl-4"
                                        v-html="point.details"
                                    ></div>
                                </div>
                            </div>
                        </Transition>
                    </div>
                </div>
            </section>

            <div class="mt-8 text-center">
                <p class="text-sm text-ink-soft">
                    Jika ada pertanyaan tentang kebijakan ini, silakan
                    <Link
                        href="/contact"
                        class="font-semibold text-brand-700 decoration-2 hover:underline"
                        >hubungi kami</Link
                    >.
                </p>
            </div>
        </div>
    </div>
</template>
