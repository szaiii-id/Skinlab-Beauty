<script setup lang="ts">
import AdminSidebarLink from '@/components/Admin/AdminSidebarLink.vue';
import { useAdminSidebar } from '@/composables/useAdminSidebar';
import type { AdminCounts } from '@/lib/admin-types';
import { Link } from '@inertiajs/vue3';
import {
    Award,
    BarChart3,
    ClipboardList,
    Gift,
    Images,
    LayoutDashboard,
    LogOut,
    Mail,
    Package,
    RotateCcw,
    ScanFace,
    ShieldAlert,
    ShoppingBag,
    Star,
    Tags,
    UserCog,
    Users,
} from 'lucide-vue-next';
import type { Component } from 'vue';

interface NavItem {
    label: string;
    route: string;
    icon: Component;
    badge?: keyof AdminCounts;
}

interface NavGroup {
    label: string;
    /** null = visible to every admin role. */
    roles: string[] | null;
    items: NavItem[];
}

const emit = defineEmits<{ navigate: [] }>();

const { counts, can, sidebarNav, handleScroll, isActive } = useAdminSidebar();

const groups: NavGroup[] = [
    {
        label: 'Ringkasan',
        roles: null,
        items: [
            {
                label: 'Dashboard',
                route: 'admin.dashboard',
                icon: LayoutDashboard,
            },
        ],
    },
    {
        label: 'Katalog & Stok',
        roles: ['super_admin', 'warehouse'],
        items: [
            {
                label: 'Kategori',
                route: 'admin.categories.index',
                icon: Tags,
            },
            { label: 'Brand', route: 'admin.brands.index', icon: Award },
            {
                label: 'Produk',
                route: 'admin.products.index',
                icon: Package,
            },
            {
                label: 'Stok Opname',
                route: 'admin.stock-opname.index',
                icon: ClipboardList,
            },
        ],
    },
    {
        label: 'Penjualan',
        roles: ['super_admin', 'warehouse'],
        items: [
            {
                label: 'Pesanan',
                route: 'admin.orders.index',
                icon: ShoppingBag,
                badge: 'open_orders',
            },
            {
                label: 'Pengembalian',
                route: 'admin.returns.index',
                icon: RotateCcw,
                badge: 'pending_returns',
            },
        ],
    },
    {
        label: 'Pemasaran',
        roles: ['super_admin', 'marketing'],
        items: [
            {
                label: 'Banner & Slider',
                route: 'admin.banners.index',
                icon: Images,
            },
            {
                label: 'Reward & Voucher',
                route: 'admin.rewards.index',
                icon: Gift,
            },
            {
                label: 'Ulasan Pelanggan',
                route: 'admin.reviews.index',
                icon: Star,
                badge: 'pending_reviews',
            },
            {
                label: 'Analisis Kulit',
                route: 'admin.skin-analysis.index',
                icon: ScanFace,
            },
        ],
    },
    {
        label: 'Laporan',
        roles: ['super_admin', 'marketing'],
        items: [
            {
                label: 'Laporan Terpusat',
                route: 'admin.reports.index',
                icon: BarChart3,
            },
        ],
    },
    {
        label: 'Pelanggan & Tim',
        roles: ['super_admin', 'marketing'],
        items: [
            {
                label: 'Pelanggan',
                route: 'admin.customers.index',
                icon: Users,
            },
            {
                label: 'Permintaan Blokir',
                route: 'admin.ban-requests.index',
                icon: ShieldAlert,
                badge: 'pending_bans',
            },
            {
                label: 'Staf & Peran',
                route: 'admin.staff.index',
                icon: UserCog,
            },
        ],
    },
    {
        label: 'Pesan Kontak',
        roles: ['super_admin'],
        items: [
            {
                label: 'Kotak Masuk',
                route: 'admin.messages.index',
                icon: Mail,
                badge: 'pending_messages',
            },
        ],
    },
];

const visibleGroups = groups.filter(
    (group) => group.roles === null || can(group.roles),
);
</script>

<template>
    <aside
        class="flex h-full w-72 shrink-0 flex-col border-r border-line bg-surface"
        aria-label="Navigasi admin"
    >
        <div
            class="flex h-16 shrink-0 items-center gap-3 border-b border-line px-5"
        >
            <img
                src="/images/logo.png"
                alt="Skinlab Beauty"
                class="h-9 w-9 rounded-lg object-contain"
                width="36"
                height="36"
            />
            <div class="min-w-0">
                <p class="truncate text-sm font-semibold text-ink">
                    Skinlab Beauty
                </p>
                <p class="text-xs font-medium text-ink-soft">Pusat Kendali</p>
            </div>
        </div>

        <nav
            ref="sidebarNav"
            class="flex-1 space-y-6 overflow-y-auto px-3 py-5"
            aria-label="Menu utama admin"
            @scroll="handleScroll"
        >
            <div v-for="group in visibleGroups" :key="group.label">
                <p
                    class="mb-2 px-3 text-[11px] font-semibold tracking-wider text-ink-soft/70 uppercase"
                >
                    {{ group.label }}
                </p>
                <div class="space-y-1">
                    <AdminSidebarLink
                        v-for="item in group.items"
                        :key="item.route"
                        :href="route(item.route)"
                        :active="isActive(item.route)"
                        :label="item.label"
                        :badge="item.badge ? counts[item.badge] : undefined"
                        @click="emit('navigate')"
                    >
                        <component
                            :is="item.icon"
                            class="mr-3 h-5 w-5 shrink-0"
                            :class="
                                isActive(item.route)
                                    ? 'text-white'
                                    : 'text-ink-soft group-hover:text-brand-700'
                            "
                        />
                    </AdminSidebarLink>
                </div>
            </div>
        </nav>

        <div class="shrink-0 border-t border-line p-3">
            <Link
                :href="route('admin.logout')"
                method="post"
                as="button"
                class="flex w-full items-center justify-center gap-2 rounded-xl border border-red-100 bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-700 transition-colors hover:bg-red-100"
            >
                <LogOut class="h-4 w-4" />
                Keluar
            </Link>
        </div>
    </aside>
</template>
