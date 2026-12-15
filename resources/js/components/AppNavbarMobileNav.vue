<script setup lang="ts">
import type { OrderUser } from '@/lib/order-types';
import { Link } from '@inertiajs/vue3';
import { Heart, Home, LayoutGrid, ShoppingCart, User } from 'lucide-vue-next';

/**
 * Mobile bottom navigation bar (fixed, <md): home, catalog,
 * cart/orders, wishlist, and account with count badges.
 * Extracted verbatim from components/AppNavbar.vue.
 */
defineProps<{
    cartCount: number;
    wishlistCount: number;
    pendingOrdersCount: number;
    user: OrderUser | null;
    accountHref: string;
    isActive: (url: string) => boolean;
}>();
</script>

<template>
    <nav
        class="pb-safe fixed right-0 bottom-0 left-0 z-50 border-t border-gray-200 bg-white shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] md:hidden"
    >
        <div class="flex h-16 items-center justify-around">
            <Link
                href="/"
                class="flex h-full w-full flex-col items-center justify-center space-y-1"
                :class="
                    isActive('/')
                        ? 'text-brand-700'
                        : 'text-gray-400 hover:text-gray-600'
                "
            >
                <Home
                    class="h-6 w-6"
                    :class="isActive('/') ? 'fill-brand-100' : ''"
                />
                <span class="text-[10px] font-medium">Home</span>
            </Link>

            <Link
                href="/catalog"
                class="flex h-full w-full flex-col items-center justify-center space-y-1"
                :class="
                    isActive('/catalog')
                        ? 'text-brand-700'
                        : 'text-gray-400 hover:text-gray-600'
                "
            >
                <LayoutGrid
                    class="h-6 w-6"
                    :class="isActive('/catalog') ? 'fill-brand-100' : ''"
                />
                <span class="text-[10px] font-medium">Shop</span>
            </Link>

            <Link
                href="/cart"
                class="group relative flex h-full w-full flex-col items-center justify-center space-y-1"
                :class="
                    isActive('/cart')
                        ? 'text-brand-700'
                        : 'text-gray-400 hover:text-gray-600'
                "
            >
                <div class="relative">
                    <ShoppingCart
                        class="h-6 w-6 transition-transform group-active:scale-90"
                        :class="isActive('/cart') ? 'fill-brand-100' : ''"
                    />
                    <span
                        v-if="cartCount > 0"
                        class="absolute -top-2 -right-2 flex h-4 w-4 animate-in items-center justify-center rounded-full bg-brand-600 text-[9px] font-bold text-white ring-2 ring-white zoom-in"
                    >
                        {{ cartCount }}
                    </span>
                </div>
                <span class="text-[10px] font-medium">Cart</span>
            </Link>

            <Link
                href="/wishlist"
                class="group relative flex h-full w-full flex-col items-center justify-center space-y-1"
                :class="
                    isActive('/wishlist')
                        ? 'text-brand-700'
                        : 'text-gray-400 hover:text-gray-600'
                "
            >
                <div class="relative">
                    <Heart
                        class="h-6 w-6 transition-transform group-active:scale-90"
                        :class="
                            isActive('/wishlist')
                                ? 'fill-brand-600 text-brand-700'
                                : ''
                        "
                    />
                    <span
                        v-if="wishlistCount > 0"
                        class="absolute -top-2 -right-2 flex h-4 w-4 items-center justify-center rounded-full bg-brand-600 text-[9px] font-bold text-white ring-2 ring-white"
                    >
                        {{ wishlistCount }}
                    </span>
                </div>
                <span class="text-[10px] font-medium">Saved</span>
            </Link>

            <Link
                :href="accountHref"
                class="flex h-full w-full flex-col items-center justify-center space-y-1"
                :class="
                    isActive('/dashboard') || isActive('/login')
                        ? 'text-brand-700'
                        : 'text-gray-400 hover:text-gray-600'
                "
            >
                <div
                    v-if="user"
                    class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-600 text-xs font-bold text-white ring-2 ring-transparent"
                    :class="isActive('/dashboard') ? 'ring-brand-100' : ''"
                >
                    {{ user.name.charAt(0).toUpperCase() }}
                </div>
                <User v-else class="h-6 w-6" />
                <span class="text-[10px] font-medium">{{
                    user ? 'Account' : 'Login'
                }}</span>
            </Link>
        </div>
    </nav>
</template>
