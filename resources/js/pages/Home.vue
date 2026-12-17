<script setup lang="ts">
import ProductCard from '@/components/catalog/ProductCard.vue';
import PromoCarousel from '@/components/PromoCarousel.vue';
import AppNavbarLayout from '@/layouts/app/AppNavbarLayout.vue';
import type { PromoBannerSlide } from '@/lib/admin-types';
import type { CatalogProduct } from '@/lib/catalog-types';
import { skinTypeLabel } from '@/lib/skin-types';
import { Head, Link } from '@inertiajs/vue3'; // Head & Link digabung importnya
import { Flame, ScanFace, Sparkles } from 'lucide-vue-next';

defineOptions({ layout: AppNavbarLayout });

withDefaults(
    defineProps<{
        newReleases?: CatalogProduct[];
        bestSellers?: CatalogProduct[];
        promoBanners?: PromoBannerSlide[];
        recommendedProducts?: CatalogProduct[];
        userSkinType?: string | null;
    }>(),
    {
        newReleases: () => [],
        bestSellers: () => [],
        promoBanners: () => [],
        recommendedProducts: () => [],
        userSkinType: null,
    },
);
</script>

<template>
    <Head title="Beranda" />
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 md:py-10 lg:px-8">
        <div class="mb-8 md:mb-12">
            <PromoCarousel
                v-if="promoBanners && promoBanners.length > 0"
                :slides="promoBanners"
            />
        </div>

        <div
            v-if="recommendedProducts && recommendedProducts.length > 0"
            class="relative mb-12 rounded-card border border-line bg-brand-50 p-5 md:mb-16 md:p-8"
        >
            <div class="relative z-10">
                <div
                    class="mb-6 flex flex-col items-start gap-3 sm:flex-row sm:items-center"
                >
                    <div
                        class="rounded-full border border-brand-100 bg-surface p-2 text-brand-700"
                    >
                        <Sparkles class="h-5 w-5 md:h-6 md:w-6" />
                    </div>
                    <div>
                        <h2
                            class="text-xl leading-tight font-bold text-gray-900 md:text-2xl"
                        >
                            {{
                                userSkinType
                                    ? `Pilihan untuk kulit ${skinTypeLabel(userSkinType)}`
                                    : 'Pilihan untukmu'
                            }}
                        </h2>
                        <p class="mt-1 text-xs text-gray-500 md:text-sm">
                            Dikurasi berdasarkan
                            <Link
                                href="/skin-analysis"
                                class="font-medium text-brand-700 decoration-brand-600/40 decoration-2 underline-offset-2 hover:underline"
                                >analisis kulitmu</Link
                            >.
                        </p>
                    </div>
                </div>

                <div
                    class="grid grid-cols-2 gap-3 sm:grid-cols-2 md:grid-cols-4 md:gap-6"
                >
                    <ProductCard
                        v-for="product in recommendedProducts"
                        :key="product.id"
                        :product="product"
                    />
                </div>
            </div>
        </div>

        <div
            v-else-if="$page.props.auth.user && !recommendedProducts.length"
            class="mb-12 rounded-2xl border border-dashed border-gray-300 bg-white p-6 text-center shadow-sm md:mb-16 md:p-8"
        >
            <div
                class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-gray-50"
            >
                <ScanFace class="h-8 w-8 text-gray-400" />
            </div>
            <h3 class="text-lg font-semibold text-gray-900">
                Mau rekomendasi yang personal?
            </h3>
            <p class="mb-5 text-sm text-gray-500">
                Kenali tipe kulitmu hanya dalam 2 menit.
            </p>
            <Link
                href="/skin-analysis"
                class="inline-flex min-h-11 items-center rounded-full bg-brand-600 px-6 text-sm font-semibold text-white transition-colors hover:bg-brand-700"
            >
                Mulai analisis kulit
            </Link>
        </div>

        <div class="mt-4 mb-10 px-4 text-center md:mt-8 md:mb-16">
            <h1
                class="font-serif text-4xl leading-tight tracking-tight text-ink md:text-5xl"
            >
                Terpilih untuk
                <span class="text-brand-600 italic">kulit bercahayamu</span>
            </h1>
            <p
                class="mx-auto mt-2 max-w-2xl text-sm text-gray-500 md:mt-4 md:text-lg"
            >
                Temukan produk terbaru dan terlaris yang dipilih khusus untuk
                kulit bercahayamu.
            </p>
        </div>

        <div class="mb-12 md:mb-16">
            <div
                class="mb-6 flex items-center justify-between border-b border-gray-100 pb-2"
            >
                <h2
                    class="flex items-center gap-2 text-xl font-bold text-gray-800 md:text-3xl"
                >
                    <Sparkles
                        class="size-5 text-brand-600"
                        aria-hidden="true"
                    />
                    Produk Terbaru
                </h2>
                <Link
                    href="/search?q=new"
                    class="inline-flex min-h-11 items-center text-xs font-semibold text-brand-700 hover:text-brand-600 md:text-sm"
                    >Lihat Semua</Link
                >
            </div>

            <div
                v-if="newReleases.length === 0"
                class="rounded-xl bg-gray-50 py-8 text-center"
            >
                <p class="text-sm text-gray-500">Belum ada produk terbaru.</p>
            </div>
            <div
                v-else
                class="grid grid-cols-2 gap-3 sm:grid-cols-2 md:grid-cols-4 md:gap-6"
            >
                <ProductCard
                    v-for="product in newReleases"
                    :key="product.id"
                    :product="product"
                />
            </div>
        </div>

        <div class="mb-16">
            <div
                class="mb-6 flex items-center justify-between border-b border-gray-100 pb-2"
            >
                <h2
                    class="flex items-center gap-2 text-xl font-bold text-gray-800 md:text-3xl"
                >
                    <Flame class="size-5 text-brand-600" aria-hidden="true" />
                    Terlaris
                </h2>
                <Link
                    href="/search?q=best"
                    class="inline-flex min-h-11 items-center text-xs font-semibold text-brand-700 hover:text-brand-600 md:text-sm"
                    >Lihat Semua</Link
                >
            </div>

            <div
                v-if="bestSellers.length === 0"
                class="rounded-xl bg-gray-50 py-8 text-center"
            >
                <p class="text-sm text-gray-500">Belum ada produk terlaris.</p>
            </div>
            <div
                v-else
                class="grid grid-cols-2 gap-3 sm:grid-cols-2 md:grid-cols-4 md:gap-6"
            >
                <ProductCard
                    v-for="product in bestSellers"
                    :key="product.id"
                    :product="product"
                />
            </div>
        </div>

        <div class="mt-8 pb-8 text-center md:mt-12">
            <Link
                href="/catalog"
                class="inline-flex min-h-11 items-center rounded-full border border-line bg-surface px-8 text-sm font-semibold text-ink shadow-card transition-colors hover:border-brand-600 hover:text-brand-700 md:text-base"
            >
                Lihat Katalog Lengkap
            </Link>
        </div>
    </div>
</template>
