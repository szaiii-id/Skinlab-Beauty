<script setup lang="ts">
import ProductCard from '@/components/catalog/ProductCard.vue';
import type { CatalogProduct } from '@/lib/catalog-types';
import {
    skinConcernLabel,
    skinTypeLabel,
    type SkinProfileRow,
} from '@/lib/skin-types';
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
                class="overflow-hidden rounded-2xl border border-line bg-surface"
            >
                <div class="bg-brand-600 p-8 text-white md:p-10">
                    <div
                        class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center"
                    >
                        <div>
                            <div
                                class="mb-2 flex items-center gap-2 text-white"
                            >
                                <Sparkles class="h-5 w-5" aria-hidden="true" />
                                <span
                                    class="text-sm font-bold tracking-wider uppercase"
                                    >Hasil Analisis</span
                                >
                            </div>
                            <h2 class="mb-4 text-3xl font-semibold md:text-4xl">
                                {{ skinTypeLabel(profile?.skin_type) }}
                            </h2>
                            <div class="flex flex-wrap gap-2">
                                <span
                                    v-for="concern in profile?.skin_concerns"
                                    :key="concern"
                                    class="rounded-full border border-white/30 bg-white/20 px-4 py-1.5 text-sm font-medium"
                                >
                                    {{ skinConcernLabel(concern) }}
                                </span>
                            </div>
                        </div>

                        <button
                            type="button"
                            class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-2.5 text-sm font-semibold text-brand-700 transition-colors hover:bg-brand-50"
                            @click="$emit('retake')"
                        >
                            <RefreshCw class="h-4 w-4" aria-hidden="true" />
                            Ulangi analisis
                        </button>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <h3
                    class="flex items-center gap-2 text-2xl font-light text-ink"
                >
                    <ShoppingBag
                        class="h-6 w-6 text-brand-600"
                        aria-hidden="true"
                    />
                    Rekomendasi untukmu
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
                    class="rounded-2xl border border-line bg-surface p-12 text-center"
                >
                    <div
                        class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-brand-50 text-brand-600"
                        aria-hidden="true"
                    >
                        <ScanFace class="h-10 w-10" />
                    </div>
                    <p class="mb-6 text-ink-soft">
                        Belum ada produk yang cocok dengan kombinasimu. Coba
                        perbarui keluhan kulitmu.
                    </p>
                </div>
            </div>
        </div>

        <div class="space-y-6 md:hidden">
            <div class="rounded-2xl bg-brand-600 p-6 text-white">
                <div class="flex flex-col items-center text-center">
                    <div
                        class="mb-4 inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/20 px-3 py-1 text-xs font-bold tracking-widest uppercase"
                    >
                        <Sparkles class="h-3 w-3" aria-hidden="true" /> Hasil
                    </div>

                    <h2
                        class="mb-4 text-3xl leading-none font-semibold tracking-tight"
                    >
                        {{ skinTypeLabel(profile?.skin_type) }}
                    </h2>

                    <div class="mb-6 flex flex-wrap justify-center gap-2">
                        <span
                            v-for="concern in profile?.skin_concerns"
                            :key="concern"
                            class="rounded-lg border border-white/10 bg-black/10 px-3 py-1 text-xs font-semibold"
                        >
                            {{ skinConcernLabel(concern) }}
                        </span>
                    </div>

                    <button
                        type="button"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-white py-3 text-xs font-semibold text-brand-700 transition-colors hover:bg-brand-50"
                        @click="$emit('retake')"
                    >
                        <RefreshCw class="h-3.5 w-3.5" aria-hidden="true" />
                        Ulangi analisis
                    </button>
                </div>
            </div>

            <div class="space-y-4">
                <h3
                    class="flex items-center gap-2 px-1 text-lg font-semibold text-ink"
                >
                    <ShoppingBag
                        class="h-5 w-5 text-brand-600"
                        aria-hidden="true"
                    />
                    Rekomendasi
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
                    class="rounded-2xl border border-line bg-surface p-8 text-center"
                >
                    <ScanFace
                        class="mx-auto mb-3 h-12 w-12 text-brand-300"
                        aria-hidden="true"
                    />
                    <p class="text-xs font-medium text-ink-soft">
                        Belum ada produk ditemukan. Coba perbarui keluhan
                        kulitmu.
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>
