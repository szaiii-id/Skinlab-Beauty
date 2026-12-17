<script setup lang="ts">
import AppNavbarLayout from '@/layouts/app/AppNavbarLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ChevronDown, FileText, Info } from 'lucide-vue-next';
import { ref } from 'vue';

defineOptions({
    layout: AppNavbarLayout,
});

const openItem = ref<string | null>('item-1');

// Isi syarat layanan
const terms = [
    {
        value: 'item-1',
        title: '1. Akunmu',
        summary:
            'Kamu bertanggung jawab atas keamanan akun dan kata sandimu. Berikan informasi yang akurat.',
        details:
            'Saat membuat akun, kamu wajib memberikan informasi yang akurat, lengkap, dan terkini. Ketidakpatuhan terhadap ketentuan ini merupakan pelanggaran Syarat Layanan dan dapat berakibat pada penonaktifan akunmu. Kamu bertanggung jawab menjaga kerahasiaan kata sandi serta seluruh aktivitas yang terjadi melalui akunmu.',
    },
    {
        value: 'item-2',
        title: '2. Produk dan Layanan',
        summary:
            'Kami berupaya menampilkan warna dan foto produk seakurat mungkin. Kami berhak menolak atau membatalkan pesanan kapan saja.',
        details:
            'Kami berhak menolak atau membatalkan pesanan tertentu atas pertimbangan kami sendiri. Kami telah berupaya semaksimal mungkin menampilkan warna dan foto produk secara akurat; namun tampilan di layarmu dapat sedikit berbeda dan kami tidak dapat menjamin kesamaannya persis. Kami juga berhak membatasi penjualan produk atau layanan kepada orang, wilayah, atau yurisdiksi tertentu.',
    },
    {
        value: 'item-3',
        title: '3. Tautan ke Situs Lain',
        summary:
            'Layanan kami dapat memuat tautan ke situs pihak ketiga. SkinLab Beauty tidak mengendalikan dan tidak bertanggung jawab atas isi atau kebijakan privasi situs tersebut.',
        details:
            'Layanan kami dapat memuat tautan ke situs web atau layanan pihak ketiga yang tidak dimiliki atau dikendalikan SkinLab Beauty. Kami tidak mengendalikan dan tidak bertanggung jawab atas isi, kebijakan privasi, atau praktik situs pihak ketiga mana pun. Kamu memahami dan menyetujui bahwa SkinLab Beauty tidak bertanggung jawab, langsung maupun tidak langsung, atas segala kerugian yang timbul dari penggunaan atau ketergantunganmu pada isi, barang, atau layanan yang tersedia melalui situs pihak ketiga tersebut.',
    },
    {
        value: 'item-4',
        title: '4. Hubungi Kami',
        summary:
            'Jika ada pertanyaan tentang syarat ini, silakan hubungi kami.',
        details:
            'Jika ada pertanyaan tentang Syarat Layanan ini, silakan buka <a href="/contact" class="text-brand-700 font-semibold hover:underline">halaman kontak</a> kami atau tulis ke legal@skinlab.beauty.',
    },
];
</script>

<template>
    <Head title="Syarat Layanan" />

    <div class="min-h-screen bg-brand-50/30 py-10 md:py-20">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <section class="mb-10 text-center md:mb-16">
                <div
                    class="mb-5 inline-flex items-center justify-center rounded-2xl border border-line bg-surface p-3 text-brand-600"
                    aria-hidden="true"
                >
                    <FileText class="h-8 w-8" />
                </div>
                <h1
                    class="mb-4 font-serif text-3xl tracking-tight text-ink md:text-4xl"
                >
                    Syarat Layanan
                </h1>
                <p
                    class="mx-auto max-w-2xl text-base leading-relaxed text-ink-soft md:text-lg"
                >
                    Baca syarat ini dengan saksama sebelum menggunakan layanan
                    kami. Dengan mengakses atau menggunakan layanan ini, kamu
                    menyetujui seluruh ketentuan di dalamnya.
                </p>
                <p
                    class="mt-4 text-xs font-semibold tracking-widest text-ink-soft uppercase"
                >
                    Berlaku sejak 1 Januari 2025
                </p>
            </section>

            <section
                class="overflow-hidden rounded-2xl border border-line bg-surface"
            >
                <div class="divide-y divide-line">
                    <div v-for="term in terms" :key="term.value" class="group">
                        <button
                            type="button"
                            :aria-expanded="openItem === term.value"
                            class="flex w-full items-center justify-between px-6 py-5 text-left transition-colors hover:bg-surface-warm md:px-8 md:py-6"
                            :class="
                                openItem === term.value
                                    ? 'bg-brand-50/50'
                                    : 'bg-surface'
                            "
                            @click="
                                openItem =
                                    openItem === term.value ? null : term.value
                            "
                        >
                            <span
                                class="text-lg font-semibold transition-colors md:text-xl"
                                :class="
                                    openItem === term.value
                                        ? 'text-brand-700'
                                        : 'text-ink group-hover:text-brand-700'
                                "
                            >
                                {{ term.title }}
                            </span>

                            <span
                                class="ml-4 rounded-full p-2 transition-transform"
                                :class="
                                    openItem === term.value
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
                                v-if="openItem === term.value"
                                class="overflow-hidden"
                            >
                                <div class="px-6 pt-0 pb-6 md:px-8 md:pb-8">
                                    <div
                                        class="mb-4 rounded-xl border border-brand-100 bg-brand-50 p-4 md:p-5"
                                    >
                                        <div class="flex gap-3">
                                            <Info
                                                class="mt-0.5 h-5 w-5 shrink-0 text-brand-600"
                                                aria-hidden="true"
                                            />
                                            <p
                                                class="text-sm leading-snug font-medium text-ink italic md:text-base"
                                            >
                                                "{{ term.summary }}"
                                            </p>
                                        </div>
                                    </div>

                                    <div
                                        class="prose prose-sm md:prose-base max-w-none border-l-2 border-line pl-2 leading-relaxed text-ink-soft md:pl-4"
                                        v-html="term.details"
                                    ></div>
                                </div>
                            </div>
                        </Transition>
                    </div>
                </div>
            </section>

            <div class="mt-10 text-center">
                <p class="text-sm text-ink-soft">
                    Masih ada pertanyaan tentang syarat ini?
                    <Link
                        href="/contact"
                        class="font-semibold text-brand-700 decoration-2 hover:underline"
                        >Hubungi dukungan</Link
                    >.
                </p>
            </div>
        </div>
    </div>
</template>
