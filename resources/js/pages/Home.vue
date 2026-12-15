<script setup lang="ts">
import ProductCard from '@/components/ProductCard.vue';
import PromoCarousel from '@/components/PromoCarousel.vue';
import AppNavbarLayout from '@/layouts/app/AppNavbarLayout.vue';
import { Head, Link } from '@inertiajs/vue3'; // Head & Link digabung importnya
import { ScanFace, Sparkles } from 'lucide-vue-next';

defineOptions({ layout: AppNavbarLayout });

defineProps({
    newReleases: Array,
    bestSellers: Array,
    promoBanners: Array,
    recommendedProducts: Array,
    userSkinType: String,
});
</script>

<template>
    <Head title="Home" />
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 md:py-10 lg:px-8">
        <div class="mb-8 md:mb-12">
            <PromoCarousel
                v-if="promoBanners && promoBanners.length > 0"
                :slides="promoBanners"
            />
        </div>

        <div
            v-if="recommendedProducts && recommendedProducts.length > 0"
            class="relative mb-12 overflow-hidden rounded-2xl border border-rose-100 bg-gradient-to-br from-rose-50 via-white to-rose-50/30 p-5 shadow-sm md:mb-16 md:rounded-3xl md:p-8"
        >
            <div
                class="absolute top-0 right-0 -mt-10 -mr-10 h-32 w-32 rounded-full bg-rose-200 opacity-30 blur-3xl md:h-40 md:w-40"
            ></div>

            <div class="relative z-10">
                <div
                    class="mb-6 flex flex-col items-start gap-3 sm:flex-row sm:items-center"
                >
                    <div
                        class="rounded-full bg-rose-100 p-2 text-rose-600 shadow-sm"
                    >
                        <Sparkles class="h-5 w-5 md:h-6 md:w-6" />
                    </div>
                    <div>
                        <h2
                            class="text-xl leading-tight font-bold text-gray-900 md:text-2xl"
                        >
                            Picks for Your {{ userSkinType || 'Skin' }}
                        </h2>
                        <p class="mt-1 text-xs text-gray-500 md:text-sm">
                            Curated based on your
                            <Link
                                href="/skin-analysis"
                                class="font-medium text-rose-600 decoration-rose-300 decoration-2 underline-offset-2 hover:underline"
                                >skin analysis</Link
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
                Want personal recommendations?
            </h3>
            <p class="mb-5 text-sm text-gray-500">
                Check your skin type in just 2 minutes.
            </p>
            <Link
                href="/skin-analysis"
                class="inline-flex items-center rounded-full bg-gray-900 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-gray-200 transition-colors hover:bg-rose-600"
            >
                Start Skin Analysis
            </Link>
        </div>

        <div class="mt-4 mb-10 px-4 text-center md:mt-8 md:mb-16">
            <h1
                class="text-3xl leading-tight font-light tracking-tight text-gray-900 md:text-5xl"
            >
                Curated for Your
                <span class="font-normal text-rose-600">Glow</span>
            </h1>
            <p
                class="mx-auto mt-2 max-w-2xl text-sm text-gray-500 md:mt-4 md:text-lg"
            >
                Discover the latest arrivals and our top-selling secrets
                tailored for radiant skin.
            </p>
        </div>

        <div class="mb-12 md:mb-16">
            <div
                class="mb-6 flex items-center justify-between border-b border-gray-100 pb-2"
            >
                <h2
                    class="flex items-center gap-2 text-xl font-bold text-gray-800 md:text-3xl"
                >
                    <span class="text-xl">✨</span> New Releases
                </h2>
                <Link
                    href="/search?q=new"
                    class="text-xs font-semibold text-rose-600 hover:text-rose-700 md:text-sm"
                    >View All</Link
                >
            </div>

            <div
                v-if="newReleases.length === 0"
                class="rounded-xl bg-gray-50 py-8 text-center"
            >
                <p class="text-sm text-gray-500">
                    No new products available yet.
                </p>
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
                    <span class="text-xl">🔥</span> Best Sellers
                </h2>
                <Link
                    href="/search?q=best"
                    class="text-xs font-semibold text-rose-600 hover:text-rose-700 md:text-sm"
                    >View All</Link
                >
            </div>

            <div
                v-if="bestSellers.length === 0"
                class="rounded-xl bg-gray-50 py-8 text-center"
            >
                <p class="text-sm text-gray-500">
                    No best-selling products yet.
                </p>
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
                class="inline-block rounded-full border border-gray-200 bg-white px-8 py-3.5 text-sm font-bold text-gray-900 shadow-sm transition-all duration-300 hover:border-rose-200 hover:text-rose-600 hover:shadow-md md:text-base"
            >
                View Full Catalog
            </Link>
        </div>
    </div>
</template>
