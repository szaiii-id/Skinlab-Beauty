<script setup lang="ts">
import type { WishlistStockStatus } from '@/composables/useWishlistPage';
import { formatIDR } from '@/lib/format';
import type { CartItemRow } from '@/lib/order-types';
import { Link, router } from '@inertiajs/vue3';
import { Eye, ShoppingCart, Store, Trash2 } from 'lucide-vue-next';

/**
 * Mobile (<sm) wishlist item card.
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
        class="relative block overflow-hidden rounded-2xl border border-gray-100 bg-white p-4 shadow-sm transition-all hover:shadow-md sm:hidden"
        :class="{
            'opacity-80 grayscale-[0.5]': item.stock <= 0,
        }"
    >
        <div class="flex gap-3">
            <div
                class="relative h-20 w-20 shrink-0 overflow-hidden rounded-xl border border-gray-100 bg-[#F9FAFB]"
            >
                <img
                    :src="getImageUrl(item.image_url)"
                    :alt="item.name"
                    class="h-full w-full object-contain mix-blend-multiply"
                />
                <div
                    v-if="item.stock <= 0"
                    class="absolute inset-0 flex items-center justify-center bg-black/50"
                >
                    <span
                        class="text-[9px] font-bold tracking-wider text-white uppercase"
                        >Sold Out</span
                    >
                </div>
            </div>

            <div class="flex min-w-0 flex-1 flex-col justify-between">
                <div>
                    <div class="mb-1 flex items-center gap-1">
                        <Store class="h-3 w-3 text-rose-400" />
                        <span
                            v-if="item.brand_name"
                            class="truncate text-[9px] font-bold text-gray-400 uppercase"
                            >{{ item.brand_name }}</span
                        >
                    </div>
                    <h3
                        class="mb-1 line-clamp-2 text-sm leading-tight font-bold text-gray-900"
                        @click="
                            router.get(
                                `/products/${item.product_slug}/${item.product_id}`,
                            )
                        "
                    >
                        {{ item.name }}
                    </h3>
                    <span
                        class="inline-flex items-center rounded border border-gray-200 bg-gray-100 px-1.5 py-0.5 text-[9px] font-medium text-gray-600"
                    >
                        {{ item.volume }}
                    </span>
                </div>

                <div class="mt-1">
                    <div
                        v-if="
                            Number(item.final_price) < Number(item.price) &&
                            Number(item.final_price) > 0
                        "
                    >
                        <div class="flex items-center gap-1">
                            <span
                                class="text-[10px] text-gray-400 line-through"
                                >{{ formatIDR(item.price) }}</span
                            >
                            <span
                                class="rounded bg-rose-50 px-1 text-[9px] font-bold text-rose-600"
                                >-{{ getDiscountPercent(item) }}%</span
                            >
                        </div>
                        <div class="text-sm font-black text-rose-600">
                            {{ formatIDR(item.final_price) }}
                        </div>
                    </div>
                    <div v-else class="text-sm font-black text-gray-900">
                        {{ formatIDR(item.price) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="my-3 h-px bg-gray-100"></div>

        <div class="flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <div
                    class="flex items-center gap-1 rounded border px-2 py-1 text-[9px] font-bold uppercase"
                    :class="[
                        getStockStatus(item.stock).color,
                        getStockStatus(item.stock).bg,
                    ]"
                >
                    <component
                        :is="getStockStatus(item.stock).icon"
                        class="h-3 w-3"
                    />
                    {{ getStockStatus(item.stock).label }}
                </div>
                <button
                    @click="$emit('remove', item)"
                    class="flex items-center gap-1 text-xs font-medium text-gray-400 hover:text-red-500"
                >
                    <Trash2 class="h-3.5 w-3.5" /> Remove
                </button>
            </div>

            <div class="flex gap-2">
                <Link
                    :href="`/products/${item.product_slug}/${item.product_id}`"
                    class="rounded-xl border border-gray-200 bg-white p-2.5 text-gray-500 shadow-sm transition-colors hover:bg-gray-50 hover:text-blue-600"
                >
                    <Eye class="h-4 w-4" />
                </Link>
                <button
                    @click="$emit('move-to-cart', item)"
                    :disabled="item.stock <= 0"
                    class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-rose-500 to-pink-600 text-xs font-bold text-white shadow-md shadow-rose-200 transition-all active:scale-95 disabled:from-gray-300 disabled:to-gray-400 disabled:shadow-none"
                >
                    <ShoppingCart class="h-3.5 w-3.5" /> Move to Cart
                </button>
            </div>
        </div>
    </div>
</template>
