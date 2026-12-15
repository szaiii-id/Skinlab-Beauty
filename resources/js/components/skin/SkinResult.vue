<script setup lang="ts">
import ProductCard from '@/components/catalog/ProductCard.vue';
import type { CatalogProduct } from '@/lib/catalog-types';
import type { SkinProfileRow } from '@/lib/skin-types';
import { RefreshCw, ScanFace, ShoppingBag, Sparkles } from 'lucide-vue-next';

defineProps<{
    profile?: SkinProfileRow | null;
    products?: CatalogProduct[];
}>();

defineEmits(['retake']);
</script>

<template>
    <div class="animate-fade-in">
        <div class="hidden space-y-8 md:block">
            <div
                class="relative overflow-hidden rounded-2xl border border-gray-100 bg-white shadow"
            >
                <div
                    class="bg-gradient-to-r from-rose-500 to-pink-600 p-8 text-white md:p-10"
                >
                    <div
                        class="relative z-10 flex flex-col items-start justify-between gap-6 md:flex-row md:items-center"
                    >
                        <div>
                            <div
                                class="mb-2 flex items-center gap-2 text-rose-100"
                            >
                                <Sparkles class="h-5 w-5" />
                                <span
                                    class="text-sm font-bold tracking-wider uppercase"
                                    >Analysis Result</span
                                >
                            </div>
                            <h2 class="mb-4 text-4xl font-bold md:text-5xl">
                                {{ profile?.skin_type }}
                            </h2>
                            <div class="flex flex-wrap gap-2">
                                <span
                                    v-for="c in profile?.skin_concerns"
                                    :key="c"
                                    class="rounded-full border border-white/30 bg-white/20 px-4 py-1.5 text-sm font-medium backdrop-blur-sm"
                                >
                                    {{ c }}
                                </span>
                            </div>
                        </div>

                        <button
                            @click="$emit('retake')"
                            class="flex items-center gap-2 rounded-xl border border-white/40 bg-white/20 px-5 py-2.5 text-sm font-bold text-white shadow-lg backdrop-blur-md transition-all hover:scale-105 hover:bg-white/30"
                        >
                            <RefreshCw class="h-4 w-4" /> Retake Analysis
                        </button>
                    </div>

                    <div
                        class="absolute top-0 right-0 -mt-16 -mr-16 h-64 w-64 rounded-full bg-white opacity-10 blur-3xl"
                    ></div>
                    <div
                        class="absolute bottom-0 left-0 h-32 w-32 rounded-full bg-rose-900 opacity-20 blur-2xl"
                    ></div>
                </div>
            </div>

            <div class="space-y-4">
                <h3
                    class="flex items-center gap-2 text-2xl font-light text-gray-900"
                >
                    <ShoppingBag class="h-6 w-6 text-rose-600" /> Personalized
                    Recommendations
                </h3>

                <div
                    v-if="products && products.length > 0"
                    class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4"
                >
                    <ProductCard
                        v-for="product in products"
                        :key="product.id"
                        :product="product"
                    />
                </div>

                <div
                    v-else
                    class="rounded-2xl border border-gray-100 bg-white p-12 text-center shadow"
                >
                    <div
                        class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-gray-50 text-gray-300"
                    >
                        <ScanFace class="h-10 w-10" />
                    </div>
                    <p class="mb-6 text-gray-500">
                        No specific products found for your combination. Try
                        updating your concerns.
                    </p>
                </div>
            </div>
        </div>

        <div class="space-y-6 md:hidden">
            <div
                class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-rose-500 to-pink-600 p-6 text-white shadow-lg ring-1 ring-black/5"
            >
                <div
                    class="absolute top-0 right-0 -mt-10 -mr-10 h-32 w-32 rounded-full bg-white opacity-10 blur-2xl"
                ></div>

                <div
                    class="relative z-10 flex flex-col items-center text-center"
                >
                    <div
                        class="mb-4 inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/20 px-3 py-1 text-[10px] font-bold tracking-widest uppercase shadow-sm backdrop-blur-md"
                    >
                        <Sparkles class="h-3 w-3" /> Result
                    </div>

                    <h2
                        class="mb-4 text-3xl leading-none font-black tracking-tight"
                    >
                        {{ profile?.skin_type }}
                    </h2>

                    <div class="mb-6 flex flex-wrap justify-center gap-2">
                        <span
                            v-for="c in profile?.skin_concerns"
                            :key="c"
                            class="rounded-lg border border-white/10 bg-black/10 px-3 py-1 text-[10px] font-bold backdrop-blur-sm"
                        >
                            {{ c }}
                        </span>
                    </div>

                    <button
                        @click="$emit('retake')"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-white py-3 text-xs font-bold text-rose-600 shadow-sm transition-transform active:scale-95"
                    >
                        <RefreshCw class="h-3.5 w-3.5" /> Retake Analysis
                    </button>
                </div>
            </div>

            <div class="space-y-4">
                <h3
                    class="flex items-center gap-2 px-1 text-lg font-bold text-gray-900"
                >
                    <ShoppingBag class="h-5 w-5 text-rose-500" />
                    Recommendations
                </h3>

                <div
                    v-if="products && products.length > 0"
                    class="grid grid-cols-2 gap-3"
                >
                    <ProductCard
                        v-for="product in products"
                        :key="product.id"
                        :product="product"
                    />
                </div>

                <div
                    v-else
                    class="rounded-2xl border border-gray-100 bg-white p-8 text-center shadow-sm"
                >
                    <ScanFace class="mx-auto mb-3 h-12 w-12 text-gray-300" />
                    <p class="text-xs font-medium text-gray-500">
                        No products found. Try updating your concerns.
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>
