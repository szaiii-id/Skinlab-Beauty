<script setup lang="ts">
import type { WishlistStockStatus } from '@/composables/useWishlistPage';
import { formatIDR } from '@/lib/format';
import type { CartItemRow } from '@/lib/order-types';
import { Link, router } from '@inertiajs/vue3';
import {
    Eye,
    Package,
    ShoppingCart,
    Store,
    Tag,
    Trash2,
} from 'lucide-vue-next';

/**
 * Desktop (>=sm) wishlist item card.
 * Extracted verbatim from pages/Wishlist/Index.vue.
 */
defineProps<{
    item: CartItemRow;
    getImageUrl: (path?: string | null) => string;
    getStockStatus: (stock: number) => WishlistStockStatus;
    getDiscountPercent: (item: CartItemRow) => number;
    getSavedAmount: (item: CartItemRow) => number;
}>();

defineEmits<{
    remove: [item: CartItemRow];
    'move-to-cart': [item: CartItemRow];
}>();
</script>

<template>
    <div
        class="group relative hidden flex-col overflow-hidden rounded-3xl border border-gray-100 bg-white p-4 shadow-sm transition-all duration-300 hover:border-rose-100 hover:shadow-lg sm:flex sm:flex-row"
        :class="{ 'opacity-80': item.stock <= 0 }"
    >
        <div class="relative aspect-square w-48 shrink-0">
            <div
                class="relative flex h-full w-full items-center justify-center overflow-hidden rounded-2xl border border-gray-50 bg-[#F9FAFB] p-4"
            >
                <img
                    :src="getImageUrl(item.image_url)"
                    :alt="item.name"
                    class="h-full w-full object-contain mix-blend-multiply transition-transform duration-500 group-hover:scale-110"
                    :class="{ grayscale: item.stock <= 0 }"
                />
                <div
                    v-if="item.stock <= 0"
                    class="absolute inset-0 z-10 flex items-center justify-center bg-white/60 backdrop-blur-[1px]"
                >
                    <span
                        class="rounded-full bg-gray-800 px-4 py-1.5 text-xs font-bold tracking-wider text-white uppercase shadow-lg"
                        >Sold Out</span
                    >
                </div>
            </div>
        </div>

        <div class="flex min-w-0 flex-1 flex-col justify-center p-4">
            <div class="mb-1.5 flex items-center gap-2">
                <Store class="h-3 w-3 text-rose-400" />
                <span
                    v-if="item.brand_name"
                    class="truncate text-[10px] font-extrabold tracking-widest text-rose-500 uppercase"
                >
                    {{ item.brand_name }}
                </span>
                <span
                    v-if="item.category_name"
                    class="truncate border-l border-gray-200 pl-2 text-[10px] font-bold tracking-wide text-gray-400 uppercase"
                >
                    {{ item.category_name }}
                </span>
            </div>

            <h3
                class="mb-3 cursor-pointer text-lg leading-snug font-bold text-gray-900 transition-colors hover:text-rose-600"
                @click="
                    router.get(
                        `/products/${item.product_slug}/${item.product_id}`,
                    )
                "
            >
                {{ item.name }}
            </h3>

            <div class="mb-4 flex flex-wrap items-center gap-3">
                <div
                    class="flex items-center gap-1.5 rounded-lg border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs font-medium text-gray-700"
                >
                    <Package class="h-3.5 w-3.5 text-gray-400" />
                    {{ item.volume }}
                </div>

                <div
                    class="flex items-center gap-1.5 rounded-lg border px-2.5 py-1 text-[10px] font-bold tracking-wide uppercase"
                    :class="[
                        getStockStatus(item.stock).color,
                        getStockStatus(item.stock).bg,
                    ]"
                >
                    <component
                        :is="getStockStatus(item.stock).icon"
                        class="h-3.5 w-3.5"
                    />
                    {{ getStockStatus(item.stock).label }}
                </div>
            </div>

            <div
                v-if="item.tags && item.tags.length"
                class="mt-auto flex flex-wrap gap-2"
            >
                <span
                    v-for="tag in item.tags.slice(0, 3)"
                    :key="tag"
                    class="flex items-center gap-1 rounded border border-indigo-100 bg-indigo-50 px-2 py-0.5 text-[9px] font-bold text-indigo-600 uppercase"
                >
                    <Tag class="h-3 w-3" /> {{ tag }}
                </span>
            </div>
        </div>

        <div
            class="flex w-64 flex-col justify-center gap-4 rounded-r-3xl border-l border-gray-50 bg-gray-50/30 p-4"
        >
            <div class="text-left">
                <p class="mb-0.5 text-[10px] font-bold text-gray-400 uppercase">
                    Price
                </p>

                <div
                    v-if="
                        Number(item.final_price) < Number(item.price) &&
                        Number(item.final_price) > 0
                    "
                    class="flex flex-col items-start"
                >
                    <div class="mb-1 flex items-center gap-2">
                        <span
                            v-if="item.discount_type === 'fixed'"
                            class="rounded bg-blue-600 px-2 py-0.5 text-[9px] font-bold text-white shadow-sm"
                        >
                            SAVE
                            {{ formatIDR(getSavedAmount(item)) }}
                        </span>
                        <span
                            v-else-if="getDiscountPercent(item) > 0"
                            class="animate-pulse rounded bg-rose-500 px-2 py-0.5 text-[9px] font-bold text-white shadow-sm"
                        >
                            {{ getDiscountPercent(item) }}% OFF
                        </span>
                        <span
                            class="text-xs text-gray-400 line-through decoration-rose-300"
                            >{{ formatIDR(item.price) }}</span
                        >
                    </div>
                    <div
                        class="text-2xl font-black tracking-tight text-rose-600"
                    >
                        {{ formatIDR(item.final_price) }}
                    </div>
                </div>

                <div v-else>
                    <div
                        class="text-2xl font-black tracking-tight text-gray-900"
                    >
                        {{ formatIDR(item.price) }}
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-2.5">
                <button
                    @click="$emit('move-to-cart', item)"
                    :disabled="item.stock <= 0"
                    class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-rose-500 to-pink-600 px-4 py-3 text-xs font-bold tracking-wide text-white uppercase shadow-md shadow-rose-200 transition-all hover:scale-[1.02] hover:shadow-lg active:scale-95 disabled:cursor-not-allowed disabled:from-gray-300 disabled:to-gray-400 disabled:shadow-none"
                >
                    <ShoppingCart class="h-3.5 w-3.5" /> Move to Cart
                </button>

                <div class="flex gap-2">
                    <Link
                        :href="`/products/${item.product_slug}/${item.product_id}`"
                        class="flex flex-1 items-center justify-center rounded-xl border border-rose-100 bg-white p-2.5 text-rose-400 shadow-sm transition-all hover:border-rose-200 hover:bg-rose-400 hover:text-white"
                        title="View Details"
                    >
                        <Eye class="h-4 w-4" />
                    </Link>
                    <button
                        @click="$emit('remove', item)"
                        class="flex flex-1 items-center justify-center rounded-xl border border-rose-100 bg-white p-2.5 text-rose-400 shadow-sm transition-all hover:border-rose-200 hover:bg-rose-400 hover:text-white"
                        title="Remove"
                    >
                        <Trash2 class="h-4 w-4" />
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
