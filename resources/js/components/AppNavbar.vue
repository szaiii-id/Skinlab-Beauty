<script setup lang="ts">
import NotificationDropdown from '@/components/NotificationDropdown.vue';
import Searchbar from '@/components/catalog/Searchbar.vue';
import { requestPermission } from '@/firebase';
import type { CatalogBrandRef, CatalogCategoryRef } from '@/lib/catalog-types';
import type { OrderUser } from '@/lib/order-types';
import { Link, usePage } from '@inertiajs/vue3';
import { computed, onMounted, ref, watch } from 'vue';

import {
    ChevronDown,
    Heart,
    Home,
    Info,
    LayoutGrid, // Icon untuk Catalog Mobile
    Menu,
    ShoppingBag,
    ShoppingCart,
    User,
    X,
} from 'lucide-vue-next';

import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuGroup,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';

const page = usePage();
const categories = computed<CatalogCategoryRef[]>(
    () => (page.props.categories as CatalogCategoryRef[] | undefined) || [],
);
const brands = computed<CatalogBrandRef[]>(
    () => (page.props.brands as CatalogBrandRef[] | undefined) || [],
);
const cartCount = computed(
    () => (page.props.cartCount as number | undefined) || 0,
);
const user = computed(
    () =>
        (page.props.auth as { user?: OrderUser | null } | undefined)?.user ??
        null,
);
const pendingOrdersCount = computed(
    () => (page.props.pendingOrdersCount as number | undefined) || 0,
);

const wishlistCount = ref(
    (page.props.wishlistCount as number | undefined) || 0,
);
watch(
    () => page.props.wishlistCount,
    (newCount) => {
        wishlistCount.value = (newCount as number | undefined) || 0;
    },
);

onMounted(() => {
    requestPermission();
});

// Helper Active State
const isActive = (url: string) => page.url === url || page.url.startsWith(url);

const accountHref = computed(() => (user.value ? '/dashboard' : '/login'));

// State Mobile Menu (Drawer Kiri)
const isMobileMenuOpen = ref(false);
const isMobileCategoryOpen = ref(false);
const isMobileBrandOpen = ref(false);

// --- [LOGIC AUTO-CLOSE] ---
// Memantau perubahan URL. Jika user pindah halaman (klik link apapun), menu akan tertutup.
watch(
    () => page.url,
    () => {
        isMobileMenuOpen.value = false;
        // Reset accordion juga agar rapi saat dibuka kembali
        isMobileCategoryOpen.value = false;
        isMobileBrandOpen.value = false;
    },
);
</script>

<template>
    <header
        class="sticky top-0 z-40 border-b border-gray-100 bg-white font-sans shadow-sm"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <div class="flex items-center gap-3">
                    <button
                        @click="isMobileMenuOpen = true"
                        class="-ml-2 rounded-full p-2 text-gray-600 hover:text-brand-700 active:bg-brand-50 md:hidden"
                    >
                        <Menu class="h-6 w-6" />
                    </button>

                    <Link
                        href="/"
                        class="group flex flex-col items-start justify-center"
                    >
                        <div
                            class="text-xl leading-none font-bold tracking-tight text-brand-700 transition-transform group-hover:scale-105 md:text-2xl"
                        >
                            SkinLab
                        </div>
                        <div
                            class="mt-0.5 ml-0.5 text-[8px] font-bold tracking-[0.3em] text-brand-600 uppercase md:text-[9px]"
                        >
                            BEAUTY
                        </div>
                    </Link>

                    <nav class="ml-6 hidden items-center space-x-1 md:flex">
                        <Link
                            href="/"
                            class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium transition-all"
                            :class="
                                isActive('/')
                                    ? 'bg-brand-50 text-gray-900'
                                    : 'text-gray-700 hover:bg-gray-50'
                            "
                        >
                            <Home class="h-4 w-4 text-brand-600" /> Home
                        </Link>
                        <Link
                            href="/catalog"
                            class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium transition-all"
                            :class="
                                isActive('/catalog')
                                    ? 'bg-brand-50 text-gray-900'
                                    : 'text-gray-700 hover:bg-gray-50'
                            "
                        >
                            <ShoppingBag class="h-4 w-4 text-brand-600" />
                            Catalog
                        </Link>

                        <DropdownMenu>
                            <DropdownMenuTrigger as-child>
                                <button
                                    class="group flex items-center gap-1 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 transition-all outline-none hover:bg-gray-50 data-[state=open]:bg-brand-50"
                                >
                                    Category
                                    <ChevronDown
                                        class="h-3 w-3 text-brand-600 group-data-[state=open]:rotate-180"
                                    />
                                </button>
                            </DropdownMenuTrigger>
                            <DropdownMenuContent
                                class="z-[60] w-56 rounded-xl border border-gray-100 !bg-white p-1 shadow-xl"
                                align="start"
                            >
                                <DropdownMenuGroup>
                                    <DropdownMenuItem
                                        v-for="category in categories"
                                        :key="category.id"
                                        as-child
                                    >
                                        <Link
                                            :href="`/categories/${category.slug}`"
                                            class="block w-full rounded-lg px-3 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-brand-50 hover:text-brand-700"
                                        >
                                            {{ category.name }}
                                        </Link>
                                    </DropdownMenuItem>
                                </DropdownMenuGroup>
                            </DropdownMenuContent>
                        </DropdownMenu>

                        <DropdownMenu>
                            <DropdownMenuTrigger as-child>
                                <button
                                    class="group flex items-center gap-1 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 transition-all outline-none hover:bg-gray-50 data-[state=open]:bg-brand-50"
                                >
                                    Brand
                                    <ChevronDown
                                        class="h-3 w-3 text-brand-600 group-data-[state=open]:rotate-180"
                                    />
                                </button>
                            </DropdownMenuTrigger>
                            <DropdownMenuContent
                                class="z-[60] w-56 rounded-xl border border-gray-100 !bg-white p-1 shadow-xl"
                                align="start"
                            >
                                <DropdownMenuGroup>
                                    <DropdownMenuItem
                                        v-for="brand in brands"
                                        :key="brand.id"
                                        as-child
                                    >
                                        <Link
                                            :href="`/brands/${brand.slug}`"
                                            class="block w-full rounded-lg px-3 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-brand-50 hover:text-brand-700"
                                        >
                                            {{ brand.name }}
                                        </Link>
                                    </DropdownMenuItem>
                                </DropdownMenuGroup>
                            </DropdownMenuContent>
                        </DropdownMenu>

                        <Link
                            href="/about"
                            class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium transition-all"
                            :class="
                                isActive('/about')
                                    ? 'bg-brand-50 text-gray-900'
                                    : 'text-gray-700 hover:bg-gray-50'
                            "
                        >
                            <Info class="h-4 w-4 text-brand-600" /> About
                        </Link>
                    </nav>
                </div>

                <div class="mx-auto max-w-md flex-1 px-4">
                    <Searchbar />
                </div>

                <div class="flex items-center space-x-2">
                    <NotificationDropdown />

                    <div class="hidden items-center space-x-2 md:flex">
                        <Link
                            href="/wishlist"
                            aria-label="Wishlist"
                            class="group relative rounded-full p-2.5 text-gray-500 transition-all hover:bg-brand-50 hover:text-brand-700"
                            :class="
                                isActive('/wishlist')
                                    ? 'bg-brand-50 text-brand-700'
                                    : ''
                            "
                        >
                            <Heart
                                class="h-5 w-5 transition-transform group-hover:scale-110"
                            />
                            <span
                                v-if="wishlistCount > 0"
                                class="absolute top-0.5 right-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-brand-600 text-[9px] font-bold text-white ring-2 ring-white"
                                >{{ wishlistCount }}</span
                            >
                        </Link>

                        <Link
                            href="/cart"
                            aria-label="Cart"
                            class="group relative rounded-full p-2.5 text-gray-500 transition-all hover:bg-brand-50 hover:text-brand-700"
                            :class="
                                isActive('/cart')
                                    ? 'bg-brand-50 text-brand-700'
                                    : ''
                            "
                        >
                            <ShoppingCart
                                class="h-5 w-5 transition-transform group-hover:scale-110"
                            />
                            <span
                                v-if="cartCount > 0"
                                class="absolute top-0.5 right-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-brand-600 text-[9px] font-bold text-white ring-2 ring-white"
                                >{{ cartCount }}</span
                            >
                        </Link>

                        <Link
                            :href="accountHref"
                            :aria-label="user ? 'Dashboard' : 'Login'"
                            class="relative ml-2 border-l border-gray-200 pl-2"
                        >
                            <div
                                v-if="user"
                                class="flex items-center gap-2 transition-opacity hover:opacity-80"
                            >
                                <span
                                    class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-600 text-sm font-bold text-white shadow-md ring-2 ring-white"
                                    >{{
                                        user.name.charAt(0).toUpperCase()
                                    }}</span
                                >
                            </div>
                            <div
                                v-else
                                class="rounded-full p-2 text-gray-500 transition-colors hover:bg-gray-100 hover:text-brand-700"
                            >
                                <User class="h-5 w-5" />
                            </div>
                            <span
                                v-if="user && pendingOrdersCount > 0"
                                class="absolute -top-1 right-0 flex h-4 w-4 animate-pulse items-center justify-center rounded-full bg-orange-500 text-[9px] font-bold text-white ring-2 ring-white"
                                >{{ pendingOrdersCount }}</span
                            >
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </header>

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

    <div
        v-if="isMobileMenuOpen"
        class="fixed inset-0 z-[60] font-sans md:hidden"
    >
        <div
            class="absolute inset-0 bg-black/50 backdrop-blur-sm transition-opacity"
            @click="isMobileMenuOpen = false"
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
                    @click="isMobileMenuOpen = false"
                    class="p-1 text-gray-400 transition-colors hover:text-red-500"
                >
                    <X class="h-6 w-6" />
                </button>
            </div>

            <div class="flex-1 space-y-4 overflow-y-auto p-4">
                <div>
                    <button
                        @click="isMobileCategoryOpen = !isMobileCategoryOpen"
                        class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-sm font-bold text-gray-800 hover:bg-gray-50"
                    >
                        <span>Shop by Category</span>
                        <ChevronDown
                            class="h-4 w-4 text-gray-400 transition-transform duration-300"
                            :class="{ 'rotate-180': isMobileCategoryOpen }"
                        />
                    </button>
                    <div
                        v-show="isMobileCategoryOpen"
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
                        @click="isMobileBrandOpen = !isMobileBrandOpen"
                        class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-sm font-bold text-gray-800 hover:bg-gray-50"
                    >
                        <span>Shop by Brand</span>
                        <ChevronDown
                            class="h-4 w-4 text-gray-400 transition-transform duration-300"
                            :class="{ 'rotate-180': isMobileBrandOpen }"
                        />
                    </button>
                    <div
                        v-show="isMobileBrandOpen"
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

<style scoped>
.pb-safe {
    padding-bottom: env(safe-area-inset-bottom);
}
</style>
