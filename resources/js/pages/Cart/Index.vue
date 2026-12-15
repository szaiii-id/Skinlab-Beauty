<script setup lang="ts">
import CartCheckoutBar from '@/components/cart/CartCheckoutBar.vue';
import CartItemDesktopCard from '@/components/cart/CartItemDesktopCard.vue';
import CartItemMobileCard from '@/components/cart/CartItemMobileCard.vue';
import CartSummaryBar from '@/components/cart/CartSummaryBar.vue';
import { useCartPage } from '@/composables/useCartPage';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import type { CartItemRow } from '@/lib/order-types';
import { Head, router } from '@inertiajs/vue3';
import { ArrowRight, ShoppingCart } from 'lucide-vue-next';

defineOptions({ layout: DashboardLayout });

const props = withDefaults(
    defineProps<{
        cart?: Record<string, CartItemRow>;
    }>(),
    { cart: () => ({}) },
);

const {
    observerTarget,
    visibleCart,
    hasMoreItems,
    getImageUrl,
    cartTotal,
    cartItemsCount,
    selectedItemsCount,
    isAllSelected,
    getStockStatus,
    getDiscountPercent,
    getSavedAmount,
    toggleSelectAll,
    toggleSelectItem,
    isSelected,
    updateQuantity,
    removeFromCart,
    checkout,
} = useCartPage(() => props.cart);
</script>

<template>
    <Head title="Shopping Cart" />

    <div class="min-h-screen bg-[#F8F9FA] py-6 pb-40 sm:py-12 sm:pb-12">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div
                class="mb-6 flex items-end justify-between border-b border-gray-200 pb-4 sm:mb-8"
            >
                <div>
                    <h1
                        class="text-2xl font-black tracking-tight text-gray-900 sm:text-3xl"
                    >
                        Shopping Cart
                    </h1>
                    <p class="text-xs font-medium text-gray-500 sm:text-base">
                        {{ cartItemsCount }} items ready for checkout
                    </p>
                </div>
            </div>

            <div
                v-if="cartItemsCount === 0"
                class="rounded-[2.5rem] border border-gray-100 bg-white p-10 text-center shadow-sm sm:p-20"
            >
                <div
                    class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-rose-50 sm:h-24 sm:w-24"
                >
                    <ShoppingCart
                        class="h-8 w-8 text-rose-400 sm:h-10 sm:w-10"
                    />
                </div>
                <h3 class="mb-2 text-xl font-bold text-gray-900 sm:text-2xl">
                    Your cart is empty
                </h3>
                <button
                    @click="router.get('/catalog')"
                    class="mt-6 inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-rose-500 to-pink-600 px-6 py-3 text-sm font-bold text-white transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-rose-200 sm:px-8 sm:py-3.5 sm:text-base"
                >
                    Start Shopping <ArrowRight class="h-4 w-4" />
                </button>
            </div>

            <div v-else class="space-y-4 sm:space-y-6">
                <CartSummaryBar
                    :cart-total="cartTotal"
                    :selected-items-count="selectedItemsCount"
                    :is-all-selected="isAllSelected"
                    @toggle-all="toggleSelectAll"
                />

                <div class="space-y-4 sm:space-y-5">
                    <div
                        v-for="(item, variantId) in visibleCart"
                        :key="variantId"
                    >
                        <CartItemMobileCard
                            :item="item"
                            :variant-id="variantId"
                            :selected="isSelected(variantId)"
                            :get-image-url="getImageUrl"
                            :get-stock-status="getStockStatus"
                            :get-discount-percent="getDiscountPercent"
                            :get-saved-amount="getSavedAmount"
                            @toggle-select="toggleSelectItem"
                            @update-quantity="updateQuantity"
                            @remove="removeFromCart"
                        />
                        <CartItemDesktopCard
                            :item="item"
                            :variant-id="variantId"
                            :selected="isSelected(variantId)"
                            :get-image-url="getImageUrl"
                            :get-stock-status="getStockStatus"
                            :get-discount-percent="getDiscountPercent"
                            :get-saved-amount="getSavedAmount"
                            @toggle-select="toggleSelectItem"
                            @update-quantity="updateQuantity"
                            @remove="removeFromCart"
                        />
                    </div>
                </div>

                <div
                    v-if="hasMoreItems"
                    ref="observerTarget"
                    class="py-6 text-center sm:py-8"
                >
                    <span
                        class="inline-block animate-pulse rounded-full border border-gray-100 bg-white px-3 py-1 text-[10px] font-bold tracking-widest text-gray-400 uppercase shadow-sm sm:px-4 sm:py-1"
                        >Loading...</span
                    >
                </div>

                <CartCheckoutBar
                    :cart-total="cartTotal"
                    :selected-items-count="selectedItemsCount"
                    @checkout="checkout"
                />
            </div>
        </div>
    </div>
</template>
