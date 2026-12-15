<script setup lang="ts">
import MemberCardModal from '@/components/rewards/MemberCardModal.vue';
import type { SidebarBadges } from '@/lib/admin-types';
import type { OrderUser } from '@/lib/order-types';
import { router, usePage } from '@inertiajs/vue3';
import {
    Calendar,
    Crown,
    Gift,
    Heart,
    LayoutDashboard,
    Package,
    Scan,
    ShoppingCart,
    User,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

const page = usePage();

// --- 1. DATA USER ---
const user = computed(
    () =>
        (page.props.auth as { user?: OrderUser | null } | undefined)?.user ??
        null,
);
const userTier = computed(() => user.value?.membership?.tier || 'Bronze');

// Helper Warna Membership
const membershipColor = computed(() => {
    switch (userTier.value) {
        case 'Gold':
            return 'bg-yellow-100 text-yellow-700 border border-yellow-300';
        case 'Silver':
            return 'bg-slate-100 text-slate-600 border border-slate-300';
        default:
            return 'bg-orange-50 text-orange-700 border border-orange-200';
    }
});

const showCard = ref(false);

// --- 2. DATA BADGES (Dari Middleware) ---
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

// --- 3. LOGIC ORDER BADGE (BENTUK PILL / LONJONG) ---
const getOrderBadge = () => {
    const status = badges.value.order_status;
    if (!status) return null;

    // Style dasar Pill
    const baseClass =
        'px-2 py-0.5 rounded-full font-extrabold uppercase tracking-wider border shadow-sm text-[9px]';

    if (status === 'shipped') {
        return {
            text: 'ON WAY',
            class: `${baseClass} bg-emerald-100 text-emerald-700 border-emerald-200`,
        };
    }
    if (status === 'pickup_scheduled' || status === 'processing') {
        return {
            text: 'PACKING',
            class: `${baseClass} bg-blue-100 text-blue-700 border-blue-200`,
        };
    }
    if (status === 'pending') {
        return {
            text: 'UNPAID',
            class: `${baseClass} bg-orange-100 text-orange-700 border-orange-200`,
        };
    }
    return null;
};

// --- 4. LOGIKA CART BADGE (BENTUK BULAT MERAH - ANGKA) ---
const getCartBadge = () => {
    const count = badges.value.cart_count;
    if (count > 0) {
        return {
            text: count,
            class: 'bg-rose-600 text-white font-bold text-[10px] min-w-[18px] h-[18px] flex items-center justify-center rounded-full shadow-sm px-1',
        };
    }
    return null;
};

// --- 5. LOGIKA WISHLIST BADGE (BENTUK BULAT PINK - ANGKA) ---
const getWishlistBadge = () => {
    const count = badges.value.wishlist_count;
    if (count > 0) {
        return {
            text: count,
            class: 'bg-pink-500 text-white font-bold text-[10px] min-w-[18px] h-[18px] flex items-center justify-center rounded-full shadow-sm px-1',
        };
    }
    return null;
};

// --- 6. LOGIKA ROUTINE BADGE (PILL VIOLET - SETUP) ---
const getRoutineBadge = () => {
    // Jika TRUE (sudah punya), return null (badge hilang)
    // Jika FALSE (belum punya), tampilkan "SETUP"
    if (badges.value.has_routine) return null;

    return {
        text: 'SETUP',
        class: 'px-2 py-0.5 rounded-full font-extrabold uppercase tracking-wider border shadow-sm text-[9px] bg-violet-100 text-violet-700 border-violet-200',
    };
};

// --- 7. LOGIKA SKIN ANALYSIS BADGE (PILL INDIGO - START) ---
const getAnalysisBadge = () => {
    // Jika TRUE (sudah analisa), return null
    if (badges.value.has_skin_analysis) return null;

    return {
        text: 'START',
        class: 'px-2 py-0.5 rounded-full font-extrabold uppercase tracking-wider border shadow-sm text-[9px] bg-indigo-100 text-indigo-700 border-indigo-200',
    };
};

// --- 8. LOGIKA REWARD BADGE (BENTUK DOT / TITIK) ---
const getRewardBadge = () => {
    if (badges.value.has_rewards) {
        return {
            text: '',
            class: 'bg-amber-400 w-2.5 h-2.5 rounded-full shadow-sm',
        };
    }
    return null;
};

// --- 9. MENU DEFINITION ---
const userMenu = computed(() => [
    { label: 'Dashboard', icon: LayoutDashboard, route: '/dashboard' },

    {
        label: 'My Orders',
        icon: Package,
        route: '/orders',
        badge: getOrderBadge(),
    },

    {
        label: 'Shopping Cart',
        icon: ShoppingCart,
        route: '/cart',
        badge: getCartBadge(),
    },

    {
        label: 'My Wishlist',
        icon: Heart,
        route: '/wishlist',
        badge: getWishlistBadge(),
    },

    {
        label: 'Skincare Routine',
        icon: Calendar,
        route: '/my-routine',
        badge: getRoutineBadge(),
    },

    {
        label: 'Skin Analysis',
        icon: Scan,
        route: '/skin-analysis',
        badge: getAnalysisBadge(),
    },

    {
        label: 'Points & Rewards',
        icon: Gift,
        route: '/rewards',
        badge: getRewardBadge(),
    },

    { label: 'My Profile', icon: User, route: '/settings/profile' },
]);

const currentPath = computed(() => page.url);
const isActive = (route: string) => {
    if (route === '/dashboard') return currentPath.value === '/dashboard';
    return currentPath.value.startsWith(route);
};
const navigateTo = (route: string) => router.get(route);
</script>

<template>
    <aside
        class="sticky top-0 hidden h-screen w-64 flex-col border-r border-rose-200 bg-white shadow-sm lg:flex"
    >
        <div class="border-b border-rose-100 p-6">
            <div class="cursor-pointer text-center" @click="router.get('/')">
                <div
                    class="bg-gradient-to-r from-rose-600 to-pink-600 bg-clip-text text-2xl font-light text-rose-800 text-transparent"
                >
                    SkinLab
                </div>
                <div
                    class="mt-1 text-xs font-medium tracking-wider text-rose-500 uppercase"
                >
                    BEAUTY
                </div>
            </div>

            <div
                class="group relative mt-4 cursor-pointer rounded-lg border border-rose-200 bg-rose-50 p-3 transition-all hover:bg-rose-100 hover:shadow-sm"
                @click="showCard = true"
            >
                <div
                    class="pointer-events-none absolute -top-8 left-1/2 z-10 -translate-x-1/2 rounded bg-gray-800 px-2 py-1 text-[10px] whitespace-nowrap text-white opacity-0 transition-opacity group-hover:opacity-100"
                >
                    Klik untuk lihat kartu
                    <div
                        class="absolute top-full left-1/2 -translate-x-1/2 border-4 border-transparent border-t-gray-800"
                    ></div>
                </div>

                <div class="flex items-center gap-3">
                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gradient-to-r from-rose-500 to-pink-500 text-lg font-medium text-white"
                    >
                        {{
                            user?.name ? user.name.charAt(0).toUpperCase() : 'U'
                        }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium text-rose-800">
                            {{ user?.name || 'Guest User' }}
                        </p>
                        <p class="mb-1 truncate text-xs text-rose-600">
                            {{ user?.email || '' }}
                        </p>

                        <span
                            class="inline-flex w-fit items-center gap-1 rounded-full px-2 py-0.5 text-[10px] font-bold tracking-wide uppercase"
                            :class="membershipColor"
                        >
                            <Crown class="h-3 w-3" /> {{ userTier }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <nav class="flex flex-1 flex-col space-y-1 overflow-y-auto p-4">
            <button
                v-for="item in userMenu"
                :key="item.label"
                @click="navigateTo(item.route)"
                :class="[
                    'relative flex w-full items-center gap-3 rounded-lg px-3 py-3 text-left text-sm font-medium transition-colors',
                    isActive(item.route)
                        ? 'border border-rose-200 bg-rose-50 text-rose-600'
                        : 'text-gray-700 hover:bg-rose-50 hover:text-rose-600',
                ]"
            >
                <component
                    :is="item.icon"
                    class="h-5 w-5"
                    :class="
                        isActive(item.route) ? 'text-rose-600' : 'text-gray-500'
                    "
                />

                <span>{{ item.label }}</span>

                <div
                    v-if="item.badge"
                    class="ml-auto animate-in duration-300 fade-in zoom-in"
                    :class="item.badge.class"
                >
                    {{ item.badge.text }}
                </div>

                <div
                    v-if="isActive(item.route) && !item.badge"
                    class="ml-auto h-2 w-2 rounded-full bg-rose-500"
                ></div>
            </button>
        </nav>

        <MemberCardModal
            v-if="user"
            :show="showCard"
            :user="user"
            :tier="userTier"
            @close="showCard = false"
        />
    </aside>
</template>
