<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Facebook, Instagram, Twitter, Youtube } from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { ref } from 'vue';

const email = ref('');

const handleNewsletterSubmit = () => {
    // No newsletter endpoint exists yet; say so honestly instead of
    // pretending the address was stored.
    Swal.fire({
        icon: 'info',
        title: 'Buletin belum tersedia',
        text: 'Fitur pendaftaran buletin sedang kami siapkan. Untuk info promo terbaru, pantau katalog dan halaman depan kami.',
        confirmButtonText: 'Mengerti',
    });
    email.value = '';
};
</script>

<template>
    <footer class="border-t border-gray-200 bg-white font-sans">
        <div
            class="mx-auto max-w-7xl px-4 pt-12 pb-24 sm:px-6 md:pb-16 lg:px-8"
        >
            <div class="mb-12 grid grid-cols-2 gap-8 md:grid-cols-4">
                <div>
                    <h4
                        class="mb-4 text-sm font-bold tracking-widest text-gray-900 uppercase"
                    >
                        Belanja
                    </h4>
                    <ul class="space-y-3">
                        <li>
                            <Link
                                href="/catalog"
                                class="text-sm text-gray-500 transition-colors hover:text-brand-700"
                                >Katalog</Link
                            >
                        </li>
                        <li>
                            <Link
                                href="/catalog"
                                class="text-sm text-gray-500 transition-colors hover:text-brand-700"
                                >Semua Produk</Link
                            >
                        </li>
                        <li>
                            <Link
                                href="/search?q=new"
                                class="text-sm text-gray-500 transition-colors hover:text-brand-700"
                                >Produk Terbaru</Link
                            >
                        </li>
                        <li>
                            <Link
                                href="/search?q=best"
                                class="text-sm text-gray-500 transition-colors hover:text-brand-700"
                                >Terlaris</Link
                            >
                        </li>
                    </ul>
                </div>

                <div>
                    <h4
                        class="mb-4 text-sm font-bold tracking-widest text-gray-900 uppercase"
                    >
                        Bantuan
                    </h4>
                    <ul class="space-y-3">
                        <li>
                            <Link
                                href="/faq"
                                class="text-sm text-gray-500 transition-colors hover:text-brand-700"
                                >FAQ</Link
                            >
                        </li>
                        <li>
                            <Link
                                href="/contact"
                                class="text-sm text-gray-500 transition-colors hover:text-brand-700"
                                >Hubungi Kami</Link
                            >
                        </li>
                        <li>
                            <Link
                                href="/orders"
                                class="text-sm text-gray-500 transition-colors hover:text-brand-700"
                                >Pengiriman & Pengembalian</Link
                            >
                        </li>
                        <li>
                            <Link
                                href="/orders"
                                class="text-sm text-gray-500 transition-colors hover:text-brand-700"
                                >Lacak Pesanan</Link
                            >
                        </li>
                    </ul>
                </div>

                <div>
                    <h4
                        class="mb-4 text-sm font-bold tracking-widest text-gray-900 uppercase"
                    >
                        Perusahaan
                    </h4>
                    <ul class="space-y-3">
                        <li>
                            <Link
                                href="/about"
                                class="text-sm text-gray-500 transition-colors hover:text-brand-700"
                                >Tentang Kami</Link
                            >
                        </li>
                        <li>
                            <Link
                                href="/privacy-policy"
                                class="text-sm text-gray-500 transition-colors hover:text-brand-700"
                                >Kebijakan Privasi</Link
                            >
                        </li>
                        <li>
                            <Link
                                href="/terms-of-service"
                                class="text-sm text-gray-500 transition-colors hover:text-brand-700"
                                >Syarat Layanan</Link
                            >
                        </li>
                        <li>
                            <Link
                                href="/careers"
                                class="text-sm text-gray-500 transition-colors hover:text-brand-700"
                                >Karier</Link
                            >
                        </li>
                    </ul>
                </div>

                <div class="col-span-2 mt-4 md:col-span-1 md:mt-0">
                    <h4
                        class="mb-4 text-sm font-bold tracking-widest text-gray-900 uppercase"
                    >
                        Berlangganan
                    </h4>
                    <p class="mb-4 text-sm leading-relaxed text-gray-500">
                        Dapatkan promo terbaru, tips perawatan, dan info produk
                        baru.
                    </p>
                    <form
                        @submit.prevent="handleNewsletterSubmit"
                        class="flex rounded-md shadow-sm"
                    >
                        <input
                            v-model="email"
                            type="email"
                            placeholder="Alamat email kamu"
                            required
                            class="w-full rounded-l-lg border border-gray-300 px-4 py-2 text-sm focus:border-transparent focus:ring-2 focus:ring-brand-600 focus:outline-none"
                        />
                        <button
                            type="submit"
                            class="rounded-r-lg bg-brand-600 px-4 py-2 text-sm font-semibold whitespace-nowrap text-white transition-colors hover:bg-brand-700"
                        >
                            Ikuti
                        </button>
                    </form>
                </div>
            </div>

            <div
                class="flex flex-col items-center justify-between gap-4 border-t border-gray-200 pt-8 md:flex-row"
            >
                <p
                    class="text-center text-xs text-gray-500 md:order-1 md:text-left"
                >
                    © 2025 SkinLab Beauty. Semua hak dilindungi.
                </p>

                <div class="flex space-x-6 md:order-2">
                    <a
                        href="https://instagram.com/skinlabbeauty"
                        target="_blank"
                        class="p-1 text-gray-400 transition-colors hover:text-brand-700"
                    >
                        <span class="sr-only">Instagram</span>
                        <Instagram class="h-5 w-5" />
                    </a>
                    <a
                        href="https://facebook.com/skinlabbeauty"
                        target="_blank"
                        class="p-1 text-gray-400 transition-colors hover:text-brand-700"
                    >
                        <span class="sr-only">Facebook</span>
                        <Facebook class="h-5 w-5" />
                    </a>
                    <a
                        href="https://twitter.com/skinlabbeauty"
                        target="_blank"
                        class="p-1 text-gray-400 transition-colors hover:text-brand-700"
                    >
                        <span class="sr-only">Twitter</span>
                        <Twitter class="h-5 w-5" />
                    </a>
                    <a
                        href="https://youtube.com/skinlabbeauty"
                        target="_blank"
                        class="p-1 text-gray-400 transition-colors hover:text-brand-700"
                    >
                        <span class="sr-only">YouTube</span>
                        <Youtube class="h-5 w-5" />
                    </a>
                </div>
            </div>
        </div>
    </footer>
</template>
