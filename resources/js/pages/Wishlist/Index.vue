<script setup lang="ts">
import WishlistItemDesktopCard from '@/components/wishlist/WishlistItemDesktopCard.vue';
import WishlistItemMobileCard from '@/components/wishlist/WishlistItemMobileCard.vue';
import { useWishlistPage } from '@/composables/useWishlistPage';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import type { CartItemRow } from '@/lib/order-types';
import { Head, router } from '@inertiajs/vue3';
import { ArrowRight, HeartOff } from 'lucide-vue-next';

defineOptions({ layout: DashboardLayout });

const props = withDefaults(
    defineProps<{
        wishlist?: Record<string, CartItemRow>;
    }>(),
    { wishlist: () => ({}) },
);

const {
    observerTarget,
    visibleWishlist,
    hasMoreItems,
    wishlistItemsCount,
    getImageUrl,
    getDiscountPercent,
    getSavedAmount,
    getStockStatus,
    removeFromWishlist,
    moveToCart,
} = useWishlistPage(() => props.wishlist);
</script>

<template>
    <Head title="My Wishlist" />

    <div class="min-h-screen bg-[#F8F9FA] py-6 pb-24 sm:py-12 sm:pb-12">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div
                class="mb-6 flex items-end justify-between border-b border-gray-200 pb-4 sm:mb-10 sm:pb-6"
            >
                <div>
                    <h1
                        class="mb-0.5 text-2xl font-black tracking-tight text-gray-900 sm:mb-1 sm:text-3xl"
                    >
                        My Wishlist
                    </h1>
                    <p class="text-xs font-medium text-gray-500 sm:text-sm">
                        {{ wishlistItemsCount }} items saved for later
                    </p>
                </div>
            </div>

            <div
                v-if="wishlistItemsCount === 0"
                class="rounded-[2rem] border border-gray-100 bg-white p-10 text-center shadow-sm sm:p-20"
            >
                <div
                    class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-rose-50 sm:h-24 sm:w-24"
                >
                    <HeartOff class="h-8 w-8 text-rose-400 sm:h-10 sm:w-10" />
                </div>
                <h3 class="mb-2 text-xl font-bold text-gray-900 sm:text-2xl">
                    Your wishlist is empty
                </h3>
                <button
                    @click="router.get('/catalog')"
                    class="mt-4 inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-rose-500 to-pink-600 px-6 py-3 text-sm font-bold text-white transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-rose-200 sm:px-8 sm:py-3 sm:text-base"
                >
                    Browse Products <ArrowRight class="h-4 w-4" />
                </button>
            </div>

            <div v-else class="space-y-4 sm:space-y-6">
                <div v-for="(item, key) in visibleWishlist" :key="key">
                    <WishlistItemMobileCard
                        :item="item"
                        :get-image-url="getImageUrl"
                        :get-stock-status="getStockStatus"
                        :get-discount-percent="getDiscountPercent"
                        :get-saved-amount="getSavedAmount"
                        @remove="removeFromWishlist"
                        @move-to-cart="moveToCart"
                    />
                    <WishlistItemDesktopCard
                        :item="item"
                        :get-image-url="getImageUrl"
                        :get-stock-status="getStockStatus"
                        :get-discount-percent="getDiscountPercent"
                        :get-saved-amount="getSavedAmount"
                        @remove="removeFromWishlist"
                        @move-to-cart="moveToCart"
                    />
                </div>
                <div
                    v-if="hasMoreItems"
                    ref="observerTarget"
                    class="py-12 text-center"
                >
                    <span
                        class="inline-block animate-pulse rounded-full bg-gray-100 px-4 py-1 text-[10px] font-bold tracking-widest text-gray-400 uppercase"
                        >Loading...</span
                    >
                </div>
            </div>
        </div>
    </div>
</template>
