<script setup lang="ts">
import AppMobileMenu from '@/components/AppMobileMenu.vue';
import AppNavbarMobileNav from '@/components/AppNavbarMobileNav.vue';
import NotificationDropdown from '@/components/NotificationDropdown.vue';
import Searchbar from '@/components/catalog/Searchbar.vue';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuGroup,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { useAppNavbar } from '@/composables/useAppNavbar';
import {
    ChevronDown,
    Heart,
    Home,
    Info,
    Menu,
    ShoppingBag,
    ShoppingCart,
    User,
} from 'lucide-vue-next';

const {
    categories,
    brands,
    cartCount,
    user,
    pendingOrdersCount,
    wishlistCount,
    isActive,
    accountHref,
    isMobileMenuOpen,
    isMobileCategoryOpen,
    isMobileBrandOpen,
} = useAppNavbar();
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

    <AppNavbarMobileNav
        :cart-count="cartCount"
        :wishlist-count="wishlistCount"
        :pending-orders-count="pendingOrdersCount"
        :user="user"
        :account-href="accountHref"
        :is-active="isActive"
    />

    <AppMobileMenu
        :show="isMobileMenuOpen"
        :categories="categories"
        :brands="brands"
        :category-open="isMobileCategoryOpen"
        :brand-open="isMobileBrandOpen"
        @close="isMobileMenuOpen = false"
        @update:category-open="(v) => (isMobileCategoryOpen = v)"
        @update:brand-open="(v) => (isMobileBrandOpen = v)"
    />
</template>
