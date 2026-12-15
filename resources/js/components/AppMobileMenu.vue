<script setup lang="ts">
import type { CatalogBrandRef, CatalogCategoryRef } from '@/lib/catalog-types';
import { Link } from '@inertiajs/vue3';
import { ChevronDown, Info, X } from 'lucide-vue-next';

/**
 * Mobile slide-over menu: category and brand accordions.
 * Extracted verbatim from components/AppNavbar.vue.
 */
defineProps<{
    show: boolean;
    categories: CatalogCategoryRef[];
    brands: CatalogBrandRef[];
    categoryOpen: boolean;
    brandOpen: boolean;
}>();

defineEmits<{
    close: [];
    'update:category-open': [value: boolean];
    'update:brand-open': [value: boolean];
}>();
</script>

<template>
    <div v-if="show" class="fixed inset-0 z-[60] font-sans md:hidden">
        <div
            class="absolute inset-0 bg-black/50 backdrop-blur-sm transition-opacity"
            @click="$emit('close')"
        ></div>
        <div
            class="absolute inset-y-0 left-0 flex w-3/4 max-w-xs transform animate-in flex-col bg-white shadow-2xl transition-transform duration-300 slide-in-from-left"
        >
            <div
                class="flex items-center justify-between border-b border-gray-100 bg-brand-50 p-5"
            >
                <span class="text-lg font-bold tracking-tight text-gray-800"
                    >Categories & Menu</span
                >
                <button
                    @click="$emit('close')"
                    class="p-1 text-gray-400 transition-colors hover:text-red-500"
                >
                    <X class="h-6 w-6" />
                </button>
            </div>

            <div class="flex-1 space-y-4 overflow-y-auto p-4">
                <div>
                    <button
                        @click="$emit('update:category-open', !categoryOpen)"
                        class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-sm font-bold text-gray-800 hover:bg-gray-50"
                    >
                        <span>Shop by Category</span>
                        <ChevronDown
                            class="h-4 w-4 text-gray-400 transition-transform duration-300"
                            :class="{ 'rotate-180': categoryOpen }"
                        />
                    </button>
                    <div
                        v-show="categoryOpen"
                        class="mt-2 ml-3 space-y-2 border-l-2 border-brand-100 pl-4"
                    >
                        <Link
                            v-for="cat in categories"
                            :key="cat.id"
                            :href="`/categories/${cat.slug}`"
                            class="block py-1 text-sm text-gray-600 hover:text-brand-700"
                        >
                            {{ cat.name }}
                        </Link>
                    </div>
                </div>

                <div>
                    <button
                        @click="$emit('update:brand-open', !brandOpen)"
                        class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-sm font-bold text-gray-800 hover:bg-gray-50"
                    >
                        <span>Shop by Brand</span>
                        <ChevronDown
                            class="h-4 w-4 text-gray-400 transition-transform duration-300"
                            :class="{ 'rotate-180': brandOpen }"
                        />
                    </button>
                    <div
                        v-show="brandOpen"
                        class="mt-2 ml-3 space-y-2 border-l-2 border-brand-100 pl-4"
                    >
                        <Link
                            v-for="brand in brands"
                            :key="brand.id"
                            :href="`/brands/${brand.slug}`"
                            class="block py-1 text-sm text-gray-600 hover:text-brand-700"
                        >
                            {{ brand.name }}
                        </Link>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-4">
                    <Link
                        href="/about"
                        class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                    >
                        <Info class="h-5 w-5 text-gray-400" /> About SkinLab
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>
