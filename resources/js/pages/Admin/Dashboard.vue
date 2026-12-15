<script setup lang="ts">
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
import { formatIDR } from '@/lib/format';
import { Link } from '@inertiajs/vue3';
import {
    Activity,
    ArrowRight,
    CheckCircle2,
    Loader2,
    Megaphone,
    Package,
    RotateCcw,
    ShieldAlert,
    Star,
    TrendingUp,
    Truck,
    Users,
} from 'lucide-vue-next';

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

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                <div
                    class="group relative overflow-hidden rounded-[2rem] border border-slate-100 bg-white p-6 shadow-sm transition-all duration-300 hover:scale-[1.02] hover:shadow-md"
                >
                    <div
                        class="absolute top-0 right-0 p-6 opacity-5 transition-opacity group-hover:opacity-10"
                    >
                        <TrendingUp class="h-24 w-24 text-emerald-600" />
                    </div>
                    <div>
                        <p
                            class="text-[10px] font-bold tracking-widest text-slate-400 uppercase"
                        >
                            Total Revenue
                        </p>
                        <h3
                            class="mt-2 text-3xl font-black tracking-tight text-slate-800"
                        >
                            {{ formatIDR(summary.revenue_total) }}
                        </h3>
                        <p
                            class="mt-2 flex items-center gap-1 text-xs font-bold text-emerald-600"
                        >
                            <CheckCircle2 class="h-3 w-3" />
                            {{ summary.orders_total }} Orders Completed
                        </p>
                    </div>
                </div>

                <div
                    class="group relative overflow-hidden rounded-[2rem] border border-slate-100 bg-white p-6 shadow-sm transition-all duration-300 hover:scale-[1.02] hover:shadow-md"
                >
                    <div
                        class="absolute top-0 right-0 p-6 opacity-5 transition-opacity group-hover:opacity-10"
                    >
                        <Users class="h-24 w-24 text-blue-600" />
                    </div>
                    <div>
                        <p
                            class="text-[10px] font-bold tracking-widest text-slate-400 uppercase"
                        >
                            Customer Base
                        </p>
                        <h3
                            class="mt-2 text-3xl font-black tracking-tight text-slate-800"
                        >
                            {{ summary.total_customers }}
                        </h3>
                        <Link
                            :href="route('admin.customers.index')"
                            class="mt-2 block text-xs font-bold text-blue-600 hover:underline"
                        >
                            Manage Users &rarr;
                        </Link>
                    </div>
                </div>

                <div
                    class="group relative overflow-hidden rounded-[2rem] border border-slate-100 bg-white p-6 shadow-sm transition-all duration-300 hover:scale-[1.02] hover:shadow-md"
                >
                    <div
                        class="absolute top-0 right-0 p-6 opacity-5 transition-opacity group-hover:opacity-10"
                    >
                        <Megaphone class="h-24 w-24 text-purple-600" />
                    </div>
                    <div>
                        <p
                            class="text-[10px] font-bold tracking-widest text-slate-400 uppercase"
                        >
                            Active Promos
                        </p>
                        <h3
                            class="mt-2 text-3xl font-black tracking-tight text-slate-800"
                        >
                            {{ summary.total_campaigns }}
                        </h3>
                        <Link
                            :href="route('admin.banners.index')"
                            class="mt-2 block text-xs font-bold text-purple-600 hover:underline"
                        >
                            View Banners &rarr;
                        </Link>
                    </div>
                </div>

                <div
                    class="relative overflow-hidden rounded-[2rem] p-6 text-white shadow-sm transition-all duration-300 hover:scale-[1.02] hover:shadow-md"
                    :class="
                        actions.low_stock > 0 ? 'bg-brand-600' : 'bg-slate-800'
                    "
                >
                    <div>
                        <p
                            class="text-[10px] font-bold tracking-widest uppercase opacity-70"
                        >
                            Inventory Status
                        </p>
                        <h3 class="mt-2 text-3xl font-black tracking-tight">
                            {{ actions.low_stock }}
                            <span class="text-lg font-medium opacity-80"
                                >Low Items</span
                            >
                        </h3>
                        <p class="mt-2 text-xs opacity-80">
                            {{
                                actions.low_stock > 0
                                    ? 'Requires immediate restocking.'
                                    : 'Stock levels are healthy.'
                            }}
                        </p>
                    </div>
                    <Link
                        :href="
                            route('admin.reports.index', { tab: 'inventory' })
                        "
                        class="absolute right-6 bottom-6 rounded-full bg-white/20 p-2 backdrop-blur-sm transition hover:bg-white/30"
                    >
                        <ArrowRight class="h-4 w-4 text-white" />
                    </Link>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                <div class="space-y-8 lg:col-span-2">
                    <RevenueChart :chartData="revenueChart" />

                    <div class="grid grid-cols-3 gap-4">
                        <Link
                            :href="
                                route('admin.orders.index', {
                                    status: 'processing',
                                })
                            "
                            class="group cursor-pointer rounded-2xl border border-blue-100 bg-blue-50/50 p-4 text-center transition hover:bg-blue-100"
                        >
                            <h4
                                class="text-2xl font-black text-blue-700 transition-transform group-hover:scale-110"
                            >
                                {{ orderStats.processing }}
                            </h4>
                            <div
                                class="mt-1 flex items-center justify-center gap-1.5 text-[10px] font-bold tracking-wider text-blue-400 uppercase"
                            >
                                <Loader2 class="h-3 w-3 animate-spin" />
                                Processing
                            </div>
                        </Link>

                        <Link
                            :href="
                                route('admin.orders.index', {
                                    status: 'schedule_pickup',
                                })
                            "
                            class="group cursor-pointer rounded-2xl border border-amber-100 bg-amber-50/50 p-4 text-center transition hover:bg-amber-100"
                        >
                            <h4
                                class="text-2xl font-black text-amber-700 transition-transform group-hover:scale-110"
                            >
                                {{ orderStats.pickup }}
                            </h4>
                            <div
                                class="mt-1 flex items-center justify-center gap-1.5 text-[10px] font-bold tracking-wider text-amber-400 uppercase"
                            >
                                <Package class="h-3 w-3" /> Ready Pickup
                            </div>
                        </Link>

                        <Link
                            :href="
                                route('admin.orders.index', {
                                    status: 'shipped',
                                })
                            "
                            class="group cursor-pointer rounded-2xl border border-emerald-100 bg-emerald-50/50 p-4 text-center transition hover:bg-emerald-100"
                        >
                            <h4
                                class="text-2xl font-black text-emerald-700 transition-transform group-hover:scale-110"
                            >
                                {{ orderStats.shipped }}
                            </h4>
                            <div
                                class="mt-1 flex items-center justify-center gap-1.5 text-[10px] font-bold tracking-wider text-emerald-400 uppercase"
                            >
                                <Truck class="h-3 w-3" /> Shipped
                            </div>
                        </Link>
                    </div>

                    <div
                        class="rounded-[2rem] border border-slate-100 bg-white p-8 shadow-sm"
                    >
                        <div class="mb-6 flex items-center justify-between">
                            <h3 class="font-bold text-slate-800">
                                Customer Skin Profiles
                            </h3>
                            <Link
                                :href="route('admin.skin-analysis.index')"
                                class="text-xs font-bold text-slate-400 transition hover:text-slate-600"
                            >
                                View Analysis
                            </Link>
                        </div>
                        <div class="space-y-5">
                            <div
                                v-for="skin in skinStats"
                                :key="skin.skin_type"
                                class="group"
                            >
                                <div
                                    class="mb-1.5 flex justify-between text-sm"
                                >
                                    <span class="font-bold text-slate-700">{{
                                        skin.skin_type
                                    }}</span>
                                    <span
                                        class="text-xs font-bold text-slate-400 transition group-hover:text-brand-600"
                                        >{{ skin.total }} Users</span
                                    >
                                </div>
                                <div
                                    class="h-2.5 w-full overflow-hidden rounded-full bg-slate-50"
                                >
                                    <div
                                        class="h-full rounded-full bg-brand-600 transition-all duration-500 group-hover:bg-brand-600"
                                        :style="{
                                            width: `${(skin.total / (skinStats[0]?.total || 1)) * 100}%`,
                                        }"
                                    ></div>
                                </div>
                            </div>
                            <div
                                v-if="skinStats.length === 0"
                                class="py-4 text-center text-sm text-slate-400 italic"
                            >
                                No skin profile data collected yet.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-8">
                    <div
                        class="h-fit rounded-[2rem] border border-slate-100 bg-white p-6 shadow-sm"
                    >
                        <div class="mb-6 flex items-center justify-between">
                            <h3
                                class="flex items-center gap-2 font-bold text-slate-800"
                            >
                                <Package class="h-4 w-4 text-slate-400" /> Live
                                Stock Activity
                            </h3>
                            <span
                                class="rounded bg-slate-100 px-2 py-1 text-[10px] font-bold text-slate-500"
                                >REALTIME</span
                            >
                        </div>
                        <div class="space-y-0">
                            <div
                                v-for="(log, i) in stockLog"
                                :key="i"
                                class="group relative flex gap-4 pb-6 last:pb-0"
                            >
                                <div
                                    v-if="i !== stockLog.length - 1"
                                    class="absolute top-8 bottom-0 left-[19px] w-0.5 bg-slate-100 transition group-hover:bg-slate-200"
                                ></div>

                                <div
                                    class="z-10 flex h-10 w-10 shrink-0 items-center justify-center rounded-full border-2 bg-white transition-all group-hover:scale-110"
                                    :class="{
                                        'border-emerald-100 text-emerald-600':
                                            log.type === 'IN',
                                        'border-brand-100 text-brand-700':
                                            log.type === 'OUT',
                                        'border-blue-100 text-blue-600':
                                            log.type === 'MATCH',
                                    }"
                                >
                                    <span class="text-[10px] font-black">{{
                                        log.type === 'MATCH'
                                            ? '='
                                            : log.type === 'IN'
                                              ? '+'
                                              : '-'
                                    }}</span>
                                </div>

                                <div>
                                    <p
                                        class="font-mono text-[10px] text-slate-400"
                                    >
                                        {{ log.time }}
                                    </p>
                                    <p
                                        class="mt-0.5 text-sm leading-tight font-bold text-slate-700"
                                    >
                                        {{ log.item }}
                                    </p>
                                    <p
                                        class="mt-1 text-[10px] font-bold tracking-wide uppercase"
                                        :class="{
                                            'text-emerald-600':
                                                log.type === 'IN',
                                            'text-brand-700':
                                                log.type === 'OUT',
                                            'text-blue-600':
                                                log.type === 'MATCH',
                                        }"
                                    >
                                        {{ log.type }}
                                        {{
                                            log.change !== 0
                                                ? Math.abs(log.change) + ' pcs'
                                                : '(Opname Verified)'
                                        }}
                                    </p>
                                </div>
                            </div>
                            <div
                                v-if="stockLog.length === 0"
                                class="py-8 text-center text-sm text-slate-400 italic"
                            >
                                No stock movement recorded recently.
                            </div>
                        </div>
                    </div>

                    <div
                        class="rounded-[2rem] bg-gradient-to-br from-slate-800 to-slate-900 p-6 text-white shadow-lg"
                    >
                        <div class="flex items-start justify-between">
                            <div>
                                <p
                                    class="text-[10px] font-bold tracking-widest uppercase opacity-60"
                                >
                                    Global Rating
                                </p>
                                <h3 class="mt-2 text-4xl font-black">
                                    {{ summary.avg_rating }}
                                </h3>
                                <div class="mt-2 flex gap-1 text-yellow-400">
                                    <Star
                                        v-for="n in 5"
                                        :key="n"
                                        class="h-4 w-4"
                                        :class="
                                            n <=
                                            Math.round(
                                                Number(summary.avg_rating),
                                            )
                                                ? 'fill-current'
                                                : 'opacity-30'
                                        "
                                    />
                                </div>
                            </div>
                            <div
                                class="rounded-full bg-white/10 p-3 backdrop-blur-sm"
                            >
                                <Star class="h-6 w-6 text-yellow-400" />
                            </div>
                        </div>
                        <Link
                            :href="route('admin.reviews.index')"
                            class="mt-6 block w-full rounded-xl bg-white/10 py-2 text-center text-xs font-bold transition hover:bg-white/20"
                        >
                            Read Reviews
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
