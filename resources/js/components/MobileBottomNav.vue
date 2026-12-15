<script setup lang="ts">
import type { SidebarBadges } from '@/lib/admin-types';
import { Link, usePage } from '@inertiajs/vue3';
import {
    Calendar,
    Gift,
    Heart,
    Home,
    LogOut,
    Menu as MenuIcon,
    Package,
    Scan,
    ShoppingCart,
    UserCircle,
    X,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

const page = usePage();
const currentPath = computed(() => page.url);
const badges = computed<SidebarBadges>(
    () =>
        (page.props.sidebar_badges as SidebarBadges | undefined) || {
            cart_count: 0,
            wishlist_count: 0,
            order_status: null,
            has_rewards: false,
            has_routine: false,
            has_skin_analysis: false,
        },
);

const isMenuOpen = ref(false);

const isActive = (route: string) => {
    if (route === '/') return currentPath.value === '/';
    return currentPath.value.startsWith(route);
};

// --- MAIN MENU (High Priority) ---
const mainMenus = [
    { label: 'Home', icon: Home, route: '/dashboard' },
    {
        label: 'Routine',
        icon: Calendar,
        route: '/my-routine',
        badge: !badges.value.has_routine ? '!' : null,
    },
    {
        label: 'Cart',
        icon: ShoppingCart,
        route: '/cart',
        badge: badges.value.cart_count,
    },
    {
        label: 'Orders',
        icon: Package,
        route: '/orders',
        badge: badges.value.order_status ? '!' : null,
    },
];

// --- SECONDARY MENU (Drawer) ---
const secondaryMenus = [
    {
        label: 'Profile',
        icon: UserCircle,
        route: '/settings/profile',
        color: 'text-gray-600 bg-gray-50 border-gray-100',
    },
    {
        label: 'Wishlist',
        icon: Heart,
        route: '/wishlist',
        color: 'text-brand-700 bg-brand-50 border-brand-100',
        badge: badges.value.wishlist_count,
    },
    {
        label: 'Analysis',
        icon: Scan,
        route: '/skin-analysis',
        color: 'text-violet-600 bg-violet-50 border-violet-100',
        badge: !badges.value.has_skin_analysis ? '!' : null,
    },
    {
        label: 'Rewards',
        icon: Gift,
        route: '/rewards',
        color: 'text-amber-600 bg-amber-50 border-amber-100',
        badge: badges.value.has_rewards ? '•' : null,
    },
];
</script>

<template>
    <div>
        <Transition
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="translate-y-full"
            enter-to-class="translate-y-0"
            leave-active-class="transition duration-200 ease-in"
            leave-from-class="translate-y-0"
            leave-to-class="translate-y-full"
        >
            <div
                v-if="isMenuOpen"
                class="fixed inset-0 z-[60] flex flex-col justify-end lg:hidden"
            >
                <div
                    class="absolute inset-0 bg-black/40 backdrop-blur-sm"
                    @click="isMenuOpen = false"
                ></div>

                <div
                    class="relative z-50 rounded-t-[2.5rem] border-t border-brand-50 bg-white p-8 pb-32 shadow-2xl"
                >
                    <div class="mb-6 flex justify-center">
                        <div class="h-1.5 w-12 rounded-full bg-gray-200"></div>
                    </div>

                    <div class="mb-8 flex items-center justify-between">
                        <h3 class="text-xl font-black text-gray-900">
                            Other Services
                        </h3>
                        <button
                            @click="isMenuOpen = false"
                            class="rounded-full bg-gray-50 p-2 text-gray-400"
                        >
                            <X class="h-5 w-5" />
                        </button>
                    </div>

                    <div class="grid grid-cols-4 gap-x-4 gap-y-8">
                        <Link
                            v-for="item in secondaryMenus"
                            :key="item.label"
                            :href="item.route"
                            @click="isMenuOpen = false"
                            class="group flex flex-col items-center gap-3"
                        >
                            <div
                                :class="`relative flex h-16 w-16 items-center justify-center rounded-[1.5rem] border shadow-sm transition-all group-active:scale-90 ${item.color}`"
                            >
                                <component :is="item.icon" class="h-7 w-7" />
                                <div
                                    v-if="item.badge"
                                    class="absolute -top-1 -right-1 flex h-[20px] min-w-[20px] items-center justify-center rounded-full border-2 border-white bg-brand-600 text-[10px] font-black text-white shadow-sm"
                                >
                                    {{ item.badge }}
                                </div>
                            </div>
                            <span
                                class="text-[11px] font-bold tracking-tight text-gray-500 uppercase"
                                >{{ item.label }}</span
                            >
                        </Link>
                    </div>

                    <div class="mt-10 border-t border-gray-100 pt-6">
                        <Link
                            href="/logout"
                            method="post"
                            as="button"
                            class="flex w-full items-center justify-center gap-3 rounded-2xl bg-brand-50 py-4 font-black text-brand-700 transition-transform active:scale-[0.98]"
                        >
                            <LogOut class="h-5 w-5" /> SIGN OUT
                        </Link>
                    </div>
                </div>
            </div>
        </Transition>

        <nav
            class="pb-safe fixed bottom-0 left-0 z-50 w-full border-t border-gray-100 bg-white/90 px-4 shadow-[0_-5px_25px_-10px_rgba(0,0,0,0.1)] backdrop-blur-lg lg:hidden"
        >
            <div
                class="mx-auto flex h-[75px] max-w-md items-center justify-between"
            >
                <Link
                    v-for="item in mainMenus"
                    :key="item.label"
                    :href="item.route"
                    @click="isMenuOpen = false"
                    class="relative flex h-full flex-1 flex-col items-center justify-center"
                >
                    <div
                        class="relative rounded-2xl p-2 transition-all duration-300"
                        :class="
                            isActive(item.route)
                                ? '-translate-y-1 bg-brand-600 text-white shadow-raised'
                                : 'text-gray-400'
                        "
                    >
                        <component
                            :is="item.icon"
                            class="h-6 w-6"
                            :stroke-width="isActive(item.route) ? 2.5 : 2"
                        />

                        <div
                            v-if="
                                typeof item.badge === 'number' && item.badge > 0
                            "
                            class="bg-brand-500 absolute -top-1 -right-1 flex h-[18px] min-w-[18px] items-center justify-center rounded-full border-2 border-white text-[9px] font-black text-white shadow-sm"
                        >
                            {{ item.badge }}
                        </div>
                        <div
                            v-else-if="item.badge === '!'"
                            class="bg-brand-500 absolute top-0 right-0 h-3 w-3 rounded-full border-2 border-white"
                        ></div>
                    </div>

                    <span
                        class="mt-1.5 text-[10px] font-black tracking-tighter uppercase transition-colors"
                        :class="
                            isActive(item.route)
                                ? 'text-brand-700'
                                : 'text-gray-400'
                        "
                    >
                        {{ item.label }}
                    </span>
                </Link>

                <button
                    @click="isMenuOpen = !isMenuOpen"
                    class="relative flex h-full flex-1 flex-col items-center justify-center"
                >
                    <div
                        class="rounded-2xl p-2 transition-all duration-300"
                        :class="
                            isMenuOpen
                                ? '-translate-y-1 bg-gray-900 text-white shadow-xl'
                                : 'text-gray-400'
                        "
                    >
                        <MenuIcon class="h-6 w-6" />
                    </div>
                    <span
                        class="mt-1.5 text-[10px] font-black tracking-tighter uppercase transition-colors"
                        :class="isMenuOpen ? 'text-gray-900' : 'text-gray-400'"
                    >
                        Menu
                    </span>
                </button>
            </div>
        </nav>
    </div>
</template>

<style scoped>
.pb-safe {
    padding-bottom: env(safe-area-inset-bottom, 12px);
}
</style>
