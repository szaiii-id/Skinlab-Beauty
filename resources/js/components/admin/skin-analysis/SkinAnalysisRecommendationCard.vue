<script setup lang="ts">
import type { SkinRecommendationForm } from '@/composables/useSkinAnalysisShow';
import type { CatalogProduct } from '@/lib/catalog-types';
import { formatIDR } from '@/lib/format';
import {
    Check,
    ChevronDown,
    Package,
    Search,
    Send,
    Sparkles,
} from 'lucide-vue-next';

/**
 * Product prescription card: searchable product dropdown,
 * selected product preview, personal message, and submit.
 * Extracted verbatim from pages/Admin/SkinAnalysis/Show.vue.
 */
defineProps<{
    form: SkinRecommendationForm;
    isDropdownOpen: boolean;
    productSearch: string;
    selectedProductDisplay: CatalogProduct | null;
    filteredProducts: CatalogProduct[];
}>();

defineEmits<{
    'update:dropdown-open': [value: boolean];
    'update:product-search': [value: string];
    'select-product': [product: CatalogProduct];
    'update-message': [value: string];
    submit: [];
}>();
</script>

<template>
    <div
        class="sticky top-6 rounded-2xl border border-brand-100 bg-white p-6 shadow-lg"
    >
        <div
            class="mb-6 flex items-center gap-3 border-b border-slate-100 pb-6"
        >
            <div
                class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-600 text-white shadow-lg shadow-brand-100"
            >
                <Package class="h-6 w-6" />
            </div>
            <div>
                <h3 class="text-lg font-bold text-slate-900">
                    Product Prescription
                </h3>
                <p class="text-xs font-medium text-slate-500">
                    Send personal recommendation
                </p>
            </div>
        </div>

        <div class="space-y-6">
            <div class="relative">
                <label
                    class="mb-2 ml-1 block text-xs font-bold tracking-wider text-slate-500 uppercase"
                    >Select Product</label
                >

                <button
                    @click="$emit('update:dropdown-open', !isDropdownOpen)"
                    type="button"
                    class="group flex w-full items-center justify-between rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-left shadow-sm transition-all hover:border-brand-600 focus:border-brand-600 focus:ring-2 focus:ring-brand-600"
                >
                    <span
                        v-if="selectedProductDisplay"
                        class="flex w-full items-center gap-3 overflow-hidden"
                    >
                        <img
                            :src="
                                selectedProductDisplay.image_url ||
                                '/images/placeholder.png'
                            "
                            class="h-10 w-10 shrink-0 rounded-lg border border-slate-200 bg-slate-100 object-cover"
                            alt="Product"
                        />
                        <span class="block flex-1 truncate">
                            <span
                                class="block truncate text-sm font-bold text-slate-800"
                                >{{ selectedProductDisplay.name }}</span
                            >
                            <span
                                class="block text-xs font-bold text-brand-700"
                                >{{
                                    formatIDR(selectedProductDisplay.price)
                                }}</span
                            >
                        </span>
                    </span>
                    <span
                        v-else
                        class="flex items-center gap-2 text-sm font-medium text-slate-400"
                    >
                        <Search class="h-4 w-4" /> Search product...
                    </span>
                    <ChevronDown
                        class="h-4 w-4 text-slate-400 transition-colors group-hover:text-brand-600"
                    />
                </button>

                <div
                    v-if="isDropdownOpen"
                    class="absolute z-50 mt-2 w-full animate-in overflow-hidden rounded-xl border border-slate-200 bg-white shadow-2xl duration-200 zoom-in-95 fade-in"
                >
                    <div
                        class="sticky top-0 z-10 border-b border-slate-100 bg-slate-50 p-3"
                    >
                        <div class="relative">
                            <Search
                                class="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-slate-400"
                            />
                            <input
                                :value="productSearch"
                                @input="
                                    $emit(
                                        'update:product-search',
                                        ($event.target as HTMLInputElement)
                                            .value,
                                    )
                                "
                                type="text"
                                placeholder="Type product name..."
                                class="w-full rounded-lg border border-slate-300 py-2.5 pr-4 pl-9 text-sm placeholder-slate-400 focus:border-brand-600 focus:ring-brand-600"
                                autofocus
                            />
                        </div>
                    </div>
                    <ul class="custom-scrollbar max-h-72 overflow-y-auto py-2">
                        <li v-for="prod in filteredProducts" :key="prod.id">
                            <button
                                @click="$emit('select-product', prod)"
                                class="group flex w-full items-center gap-3 border-b border-slate-50 px-4 py-3 text-left transition-colors last:border-0 hover:bg-brand-50"
                            >
                                <img
                                    :src="
                                        prod.image_url ||
                                        '/images/placeholder.png'
                                    "
                                    class="h-10 w-10 rounded-lg border border-slate-200 bg-white object-cover"
                                />
                                <div class="min-w-0 flex-1">
                                    <p
                                        class="truncate text-sm font-bold text-slate-800 group-hover:text-brand-700"
                                    >
                                        {{ prod.name }}
                                    </p>
                                    <div
                                        class="mt-1 flex items-center justify-between"
                                    >
                                        <p
                                            class="text-xs font-bold text-slate-600"
                                        >
                                            {{ formatIDR(prod.price) }}
                                        </p>
                                        <span
                                            class="rounded border border-slate-200 bg-slate-100 px-1.5 py-0.5 text-[10px] font-bold text-slate-500"
                                        >
                                            Stock: {{ prod.stock }}
                                        </span>
                                    </div>
                                </div>
                                <Check
                                    v-if="form.product_id === prod.id"
                                    class="h-5 w-5 text-brand-700"
                                />
                            </button>
                        </li>
                        <li
                            v-if="filteredProducts.length === 0"
                            class="px-6 py-8 text-center"
                        >
                            <p class="text-sm font-medium text-slate-400">
                                No products found.
                            </p>
                        </li>
                    </ul>
                </div>
                <div
                    v-if="isDropdownOpen"
                    @click="$emit('update:dropdown-open', false)"
                    class="fixed inset-0 z-40 cursor-default"
                ></div>
            </div>

            <div>
                <label
                    class="mb-2 ml-1 block text-xs font-bold tracking-wider text-slate-500 uppercase"
                    >Consultant Message</label
                >
                <div class="relative">
                    <textarea
                        :value="form.message"
                        @input="
                            $emit(
                                'update-message',
                                ($event.target as HTMLTextAreaElement).value,
                            )
                        "
                        rows="6"
                        class="w-full resize-none rounded-xl border border-slate-300 bg-white p-4 text-sm font-medium text-slate-700 placeholder-slate-400 shadow-sm transition-all focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20"
                        placeholder="Write your personal message here...&#10;Ex: 'Hi, based on your oily skin profile, I recommend this toner for night routine...'"
                    ></textarea>
                    <div
                        class="absolute right-3 bottom-3 rounded-md bg-white/80 px-2 py-0.5 text-[10px] font-bold text-slate-400"
                    >
                        {{ form.message.length }}/500
                    </div>
                </div>
                <p
                    class="mt-2 flex items-center gap-1 text-xs text-slate-400 italic"
                >
                    <Sparkles class="h-3 w-3 text-yellow-500" />
                    This message will appear in user notifications.
                </p>
            </div>

            <button
                @click="$emit('submit')"
                :disabled="form.processing"
                class="flex w-full transform items-center justify-center gap-2 rounded-xl bg-brand-600 py-4 font-bold text-white shadow-lg transition-all hover:bg-brand-700 hover:shadow-brand-100 active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-70"
            >
                <Send class="h-4 w-4" />
                {{ form.processing ? 'Sending...' : 'Send Recommendation' }}
            </button>
        </div>
    </div>
</template>
