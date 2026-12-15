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
    <AdminLayout title="Command Center">
        <div class="space-y-8 pb-10 font-sans">
            <div
                class="flex animate-in flex-col justify-between gap-4 duration-500 fade-in slide-in-from-bottom-4 md:flex-row md:items-end"
            >
                <div>
                    <h1
                        class="text-3xl font-black tracking-tight text-slate-800"
                    >
                        Executive Dashboard
                    </h1>
                    <p class="mt-1 font-medium text-slate-500">
                        Real-time overview of business performance.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <Link
                        v-if="actions.active_opname"
                        :href="route('admin.stock-opname.index')"
                        class="flex animate-pulse items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-xs font-bold text-white shadow-lg shadow-indigo-200 transition hover:bg-indigo-700"
                    >
                        <Activity class="h-4 w-4" /> Live Opname
                    </Link>

                    <Link
                        v-if="actions.pending_returns > 0"
                        :href="route('admin.returns.index')"
                        class="flex items-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-2 text-xs font-bold text-amber-700 transition hover:bg-amber-100"
                    >
                        <RotateCcw class="h-4 w-4" />
                        {{ actions.pending_returns }} Returns
                    </Link>

                    <Link
                        v-if="actions.pending_bans > 0"
                        :href="route('admin.ban-requests.index')"
                        class="flex items-center gap-2 rounded-xl border border-brand-100 bg-brand-50 px-4 py-2 text-xs font-bold text-brand-700 transition hover:bg-brand-100"
                    >
                        <ShieldAlert class="h-4 w-4" />
                        {{ actions.pending_bans }} Bans
                    </Link>
                </div>
            </div>

            <DashboardKpiCards :summary="summary" :actions="actions" />

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                <div class="space-y-8 lg:col-span-2">
                    <RevenueChart :chartData="revenueChart" />

                    <DashboardOrderPipeline :order-stats="orderStats" />

                    <DashboardSkinProfiles :skin-stats="skinStats" />
                </div>

                <DashboardRightRail :stock-log="stockLog" :summary="summary" />
            </div>
        </div>
    </AdminLayout>
</template>
