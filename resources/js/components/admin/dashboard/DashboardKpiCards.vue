<script setup lang="ts">
import type { DashboardActions, DashboardSummary } from '@/lib/admin-types';
import { formatIDR } from '@/lib/format';
import { Link } from '@inertiajs/vue3';
import {
    AlertTriangle,
    ArrowRight,
    Megaphone,
    TrendingUp,
    Users,
} from 'lucide-vue-next';

/**
 * KPI stat cards row (revenue, orders, campaigns, low stock).
 * Extracted verbatim from pages/Admin/Dashboard.vue.
 */
defineProps<{
    summary: DashboardSummary;
    actions: DashboardActions;
}>();
</script>

<template>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-line bg-surface p-5">
            <div class="flex items-start justify-between gap-3">
                <p
                    class="text-xs font-semibold tracking-wide text-ink-soft uppercase"
                >
                    Total Pendapatan
                </p>
                <span
                    class="rounded-lg bg-brand-50 p-1.5 text-brand-700"
                    aria-hidden="true"
                >
                    <TrendingUp class="h-4 w-4" />
                </span>
            </div>
            <p class="mt-3 text-2xl font-semibold text-ink tabular-nums">
                {{ formatIDR(summary.revenue_total) }}
            </p>
            <p class="mt-1 text-xs text-ink-soft">
                {{ summary.orders_total }} pesanan selesai
            </p>
        </div>

        <div class="rounded-2xl border border-line bg-surface p-5">
            <div class="flex items-start justify-between gap-3">
                <p
                    class="text-xs font-semibold tracking-wide text-ink-soft uppercase"
                >
                    Pelanggan
                </p>
                <span
                    class="rounded-lg bg-brand-50 p-1.5 text-brand-700"
                    aria-hidden="true"
                >
                    <Users class="h-4 w-4" />
                </span>
            </div>
            <p class="mt-3 text-2xl font-semibold text-ink tabular-nums">
                {{ summary.total_customers }}
            </p>
            <Link
                :href="route('admin.customers.index')"
                class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-brand-700 hover:text-brand-600"
            >
                Kelola pelanggan
                <ArrowRight class="h-3 w-3" />
            </Link>
        </div>

        <div class="rounded-2xl border border-line bg-surface p-5">
            <div class="flex items-start justify-between gap-3">
                <p
                    class="text-xs font-semibold tracking-wide text-ink-soft uppercase"
                >
                    Promo Aktif
                </p>
                <span
                    class="rounded-lg bg-brand-50 p-1.5 text-brand-700"
                    aria-hidden="true"
                >
                    <Megaphone class="h-4 w-4" />
                </span>
            </div>
            <p class="mt-3 text-2xl font-semibold text-ink tabular-nums">
                {{ summary.total_campaigns }}
            </p>
            <Link
                :href="route('admin.banners.index')"
                class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-brand-700 hover:text-brand-600"
            >
                Lihat banner
                <ArrowRight class="h-3 w-3" />
            </Link>
        </div>

        <div
            class="rounded-2xl border p-5"
            :class="
                actions.low_stock > 0
                    ? 'border-amber-200 bg-amber-50'
                    : 'border-line bg-surface'
            "
        >
            <div class="flex items-start justify-between gap-3">
                <p
                    class="text-xs font-semibold tracking-wide text-ink-soft uppercase"
                >
                    Status Stok
                </p>
                <span
                    class="rounded-lg p-1.5"
                    :class="
                        actions.low_stock > 0
                            ? 'bg-amber-100 text-amber-700'
                            : 'bg-brand-50 text-brand-700'
                    "
                    aria-hidden="true"
                >
                    <AlertTriangle class="h-4 w-4" />
                </span>
            </div>
            <p class="mt-3 text-2xl font-semibold text-ink tabular-nums">
                {{ actions.low_stock }}
            </p>
            <p class="mt-1 text-xs text-ink-soft">
                {{
                    actions.low_stock > 0
                        ? 'Produk perlu segera diisi ulang.'
                        : 'Stok dalam kondisi aman.'
                }}
            </p>
            <Link
                :href="route('admin.reports.index', { tab: 'inventory' })"
                class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-brand-700 hover:text-brand-600"
            >
                Lihat laporan stok
                <ArrowRight class="h-3 w-3" />
            </Link>
        </div>
    </div>
</template>
