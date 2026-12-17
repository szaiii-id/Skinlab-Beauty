<script setup lang="ts">
import DashboardKpiCards from '@/components/admin/dashboard/DashboardKpiCards.vue';
import DashboardOrderPipeline from '@/components/admin/dashboard/DashboardOrderPipeline.vue';
import DashboardRightRail from '@/components/admin/dashboard/DashboardRightRail.vue';
import DashboardSkinProfiles from '@/components/admin/dashboard/DashboardSkinProfiles.vue';
import RevenueChart from '@/components/RevenueChart.vue'; // Import Chart Baru
import AdminLayout from '@/layouts/AdminLayout.vue';
import type {
    DashboardActions,
    DashboardOrderStats,
    DashboardSummary,
    RevenueChartData,
    SkinStatRow,
    StockLogRow,
} from '@/lib/admin-types';
import { Link } from '@inertiajs/vue3';
import { Activity, RotateCcw, ShieldAlert } from 'lucide-vue-next';

// Definisikan Props dengan Nilai Default (Anti-Blank)
withDefaults(
    defineProps<{
        summary?: DashboardSummary;
        actions?: DashboardActions;
        revenueChart?: RevenueChartData;
        skinStats?: SkinStatRow[];
        stockLog?: StockLogRow[];
        orderStats?: DashboardOrderStats;
    }>(),
    {
        summary: () => ({
            revenue_total: 0,
            orders_total: 0,
            total_campaigns: 0,
            avg_rating: 0,
            total_customers: 0,
            total_reviews: 0,
        }),
        actions: () => ({
            active_opname: false,
            pending_returns: 0,
            pending_bans: 0,
            low_stock: 0,
        }),
        revenueChart: () => ({ labels: [], data: [], range: '1w' }),
        skinStats: () => [],
        stockLog: () => [],
        orderStats: () => ({ processing: 0, pickup: 0, shipped: 0 }),
    },
);
</script>

<template>
    <AdminLayout title="Ringkasan Bisnis">
        <div class="space-y-6 pb-4">
            <div
                class="flex flex-col justify-between gap-4 md:flex-row md:items-end"
            >
                <div>
                    <h2 class="text-2xl font-semibold tracking-tight text-ink">
                        Ringkasan Bisnis
                    </h2>
                    <p class="mt-1 text-sm text-ink-soft">
                        Pantau performa toko dan aktivitas terbaru.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <Link
                        v-if="actions.active_opname"
                        :href="route('admin.stock-opname.index')"
                        class="inline-flex items-center gap-2 rounded-xl border border-brand-200 bg-brand-50 px-3 py-2 text-xs font-semibold text-brand-700 transition-colors hover:bg-brand-100"
                    >
                        <Activity class="h-4 w-4" /> Opname berjalan
                    </Link>

                    <Link
                        v-if="actions.pending_returns > 0"
                        :href="route('admin.returns.index')"
                        class="inline-flex items-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-800 transition-colors hover:bg-amber-100"
                    >
                        <RotateCcw class="h-4 w-4" />
                        {{ actions.pending_returns }} pengembalian
                    </Link>

                    <Link
                        v-if="actions.pending_bans > 0"
                        :href="route('admin.ban-requests.index')"
                        class="inline-flex items-center gap-2 rounded-xl border border-brand-200 bg-brand-50 px-3 py-2 text-xs font-semibold text-brand-700 transition-colors hover:bg-brand-100"
                    >
                        <ShieldAlert class="h-4 w-4" />
                        {{ actions.pending_bans }} permintaan blokir
                    </Link>
                </div>
            </div>

            <DashboardKpiCards :summary="summary" :actions="actions" />

            <div class="grid grid-cols-1 gap-4 lg:grid-cols-3 lg:gap-6">
                <div class="space-y-4 lg:col-span-2 lg:space-y-6">
                    <RevenueChart :chartData="revenueChart" />

                    <DashboardOrderPipeline :order-stats="orderStats" />

                    <DashboardSkinProfiles :skin-stats="skinStats" />
                </div>

                <DashboardRightRail :stock-log="stockLog" :summary="summary" />
            </div>
        </div>
    </AdminLayout>
</template>
