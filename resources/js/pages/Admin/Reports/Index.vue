<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import {
    AlertTriangle,
    Calendar,
    Crown,
    Heart,
    Package,
    Printer,
    ShieldAlert,
    TrendingDown,
    TrendingUp,
    Users,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

const props = defineProps({
    tab: String,
    data: Object,
    filters: Object,
});

// State
const startDate = ref(props.filters.start_date);
const endDate = ref(props.filters.end_date);

// Tabs Configuration
const tabs = [
    {
        id: 'sales',
        label: 'Sales & Revenue',
        icon: TrendingUp,
        color: 'text-emerald-600',
        bg: 'bg-emerald-50',
    },
    {
        id: 'inventory',
        label: 'Inventory Assets',
        icon: Package,
        color: 'text-blue-600',
        bg: 'bg-blue-50',
    },
    {
        id: 'customers',
        label: 'Skin Insights',
        icon: Users,
        color: 'text-rose-600',
        bg: 'bg-rose-50',
    },
    {
        id: 'loyalty',
        label: 'Loyalty Brand',
        icon: Heart,
        color: 'text-pink-600',
        bg: 'bg-pink-50',
    },
    {
        id: 'operations',
        label: 'Operations Quality',
        icon: AlertTriangle,
        color: 'text-amber-600',
        bg: 'bg-amber-50',
    },
    {
        id: 'audit',
        label: 'Audit Log',
        icon: ShieldAlert,
        color: 'text-slate-600',
        bg: 'bg-slate-50',
    },
];

// Letakkan di dalam <script setup lang="ts">, di bawah const formatIDR

const formatDate = (dateString) => {
    if (!dateString) return '-';
    return new Date(dateString).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

// Actions
const switchTab = (tabId) => {
    router.get(
        route('admin.reports.index'),
        { tab: tabId, start_date: startDate.value, end_date: endDate.value },
        { preserveScroll: true },
    );
};

const applyFilter = () => {
    switchTab(props.tab);
};

const formatIDR = (value) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(value);
};

// ==========================================
// LOGIKA CHART (WARNA DINAMIS & SMOOTH)
// ==========================================

const isTrendingUp = computed(() => {
    const data = props.data.chartData || [];
    if (data.length < 2) return true;
    return data[data.length - 1].total >= data[0].total;
});

const trendColor = computed(() => (isTrendingUp.value ? '#10b981' : '#f43f5e'));

const line = (pointA, pointB) => {
    const lengthX = pointB.x - pointA.x;
    const lengthY = pointB.y - pointA.y;
    return {
        length: Math.sqrt(Math.pow(lengthX, 2) + Math.pow(lengthY, 2)),
        angle: Math.atan2(lengthY, lengthX),
    };
};

const controlPoint = (current, previous, next, reverse) => {
    const p = previous || current;
    const n = next || current;
    const smoothing = 0.2;
    const o = line(p, n);
    const angle = o.angle + (reverse ? Math.PI : 0);
    const length = o.length * smoothing;
    const x = current.x + Math.cos(angle) * length;
    const y = current.y + Math.sin(angle) * length;
    return [x, y];
};

const bezierCommand = (point, i, a) => {
    const [cpsX, cpsY] = controlPoint(a[i - 1], a[i - 2], point);
    const [cpeX, cpeY] = controlPoint(point, a[i - 1], a[i + 1], true);
    return `C ${cpsX},${cpsY} ${cpeX},${cpeY} ${point.x},${point.y}`;
};

const chartPoints = computed(() => {
    const data = props.data.chartData || []; // Chart Data hanya ada di Sales Tab
    if (data.length === 0) return [];

    const maxVal = Math.max(...data.map((d) => d.total)) || 1;
    const width = 500;
    const height = 150;
    const paddingX = 10;

    return data.map((d, i) => {
        const x = (i / (data.length - 1)) * (width - paddingX * 2) + paddingX;
        const y = height - 20 - (d.total / maxVal) * (height - 40);
        return { x, y, ...d };
    });
});

const chartPath = computed(() => {
    const points = chartPoints.value;
    if (points.length === 0) return '';
    return points.reduce((acc, point, i, a) => {
        if (i === 0) return `M ${point.x},${point.y}`;
        return `${acc} ${bezierCommand(point, i, a)}`;
    }, '');
});

const areaPath = computed(() => {
    const d = chartPath.value;
    if (!d) return '';
    const height = 150;
    return `${d} L ${chartPoints.value[chartPoints.value.length - 1].x},${height} L ${chartPoints.value[0].x},${height} Z`;
});
</script>

<template>
    <AdminLayout title="Centralized Reports">
        <div class="space-y-8 font-sans">
            <div
                class="flex flex-col items-start justify-between gap-4 rounded-[2rem] border border-slate-50 bg-white p-6 shadow-sm md:flex-row md:items-center"
            >
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">
                        Analytics Center
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Real-time insights for SkinLab operations.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <div
                        class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2"
                    >
                        <Calendar class="h-4 w-4 text-slate-400" />
                        <input
                            v-model="startDate"
                            type="date"
                            class="border-none bg-transparent p-0 text-sm text-slate-600 focus:ring-0"
                        />
                        <span class="text-slate-300">-</span>
                        <input
                            v-model="endDate"
                            type="date"
                            class="border-none bg-transparent p-0 text-sm text-slate-600 focus:ring-0"
                        />
                        <button
                            @click="applyFilter"
                            class="ml-2 text-xs font-bold text-rose-500 hover:text-rose-600"
                        >
                            APPLY
                        </button>
                    </div>

                    <Link
                        :href="
                            route('admin.reports.print', {
                                tab: props.tab,
                                start_date: startDate,
                                end_date: endDate,
                            })
                        "
                        class="flex items-center gap-2 rounded-xl bg-slate-800 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-slate-200 transition-colors hover:bg-slate-700"
                    >
                        <Printer class="h-4 w-4" />
                        Print Preview
                    </Link>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-6">
                <button
                    v-for="t in tabs"
                    :key="t.id"
                    @click="switchTab(t.id)"
                    class="flex flex-col items-center justify-center gap-2 rounded-2xl border p-4 transition-all duration-300"
                    :class="
                        props.tab === t.id
                            ? 'scale-[1.02] border-rose-200 bg-white shadow-md'
                            : 'border-transparent bg-white text-slate-400 hover:bg-slate-50'
                    "
                >
                    <div
                        class="rounded-full p-2"
                        :class="props.tab === t.id ? t.bg : 'bg-slate-100'"
                    >
                        <component
                            :is="t.icon"
                            class="h-5 w-5"
                            :class="
                                props.tab === t.id ? t.color : 'text-slate-400'
                            "
                        />
                    </div>
                    <span
                        class="text-xs font-bold tracking-wide"
                        :class="
                            props.tab === t.id
                                ? 'text-slate-800'
                                : 'text-slate-400'
                        "
                    >
                        {{ t.label }}
                    </span>
                </button>
            </div>

            <div class="space-y-6">
                <div
                    v-if="tab === 'sales'"
                    class="animate-in space-y-6 fade-in"
                >
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                        <div
                            class="rounded-3xl border border-slate-50 bg-white p-6 shadow-sm"
                        >
                            <p
                                class="text-xs font-bold tracking-wider text-slate-400 uppercase"
                            >
                                Gross Revenue
                            </p>
                            <h3 class="mt-2 text-2xl font-black text-slate-800">
                                {{
                                    formatIDR(data.summary?.gross_revenue || 0)
                                }}
                            </h3>
                        </div>
                        <div
                            class="rounded-3xl border border-slate-50 bg-white p-6 shadow-sm"
                        >
                            <p
                                class="text-xs font-bold tracking-wider text-slate-400 uppercase"
                            >
                                Net Revenue
                            </p>
                            <h3
                                class="mt-2 text-2xl font-black text-emerald-600"
                            >
                                {{ formatIDR(data.summary?.net_revenue || 0) }}
                            </h3>
                            <p class="mt-1 text-[10px] text-slate-400">
                                *Excl. Shipping
                            </p>
                        </div>
                        <div
                            class="rounded-3xl border border-slate-50 bg-white p-6 shadow-sm"
                        >
                            <p
                                class="text-xs font-bold tracking-wider text-slate-400 uppercase"
                            >
                                Transactions
                            </p>
                            <h3
                                class="mt-2 text-2xl font-black text-indigo-600"
                            >
                                {{ data.summary?.total_transactions || 0 }}
                            </h3>
                        </div>
                        <div
                            class="rounded-3xl border border-slate-50 bg-white p-6 shadow-sm"
                        >
                            <p
                                class="text-xs font-bold tracking-wider text-slate-400 uppercase"
                            >
                                Avg Order Value
                            </p>
                            <h3 class="mt-2 text-2xl font-black text-slate-600">
                                {{ formatIDR(data.summary?.aov || 0) }}
                            </h3>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                        <div
                            class="rounded-3xl border border-slate-50 bg-white p-8 shadow-sm"
                        >
                            <h3 class="mb-6 font-bold text-slate-800">
                                Top Revenue Generators
                            </h3>
                            <div class="space-y-4">
                                <div
                                    v-for="(prod, i) in data.topProducts"
                                    :key="i"
                                    class="flex items-center justify-between rounded-xl p-3 transition-colors hover:bg-slate-50"
                                >
                                    <div class="flex items-center gap-4">
                                        <span
                                            class="font-mono text-lg font-bold text-slate-300"
                                            >0{{ i + 1 }}</span
                                        >
                                        <div>
                                            <p class="font-bold text-slate-700">
                                                {{ prod.name }}
                                            </p>
                                            <p class="text-xs text-slate-400">
                                                {{ prod.volume }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-emerald-600">
                                            {{ formatIDR(prod.revenue) }}
                                        </p>
                                        <p class="text-xs text-slate-400">
                                            {{ prod.qty_sold }} Sold
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div
                            class="flex flex-col rounded-3xl border border-slate-50 bg-white p-8 shadow-sm"
                        >
                            <div class="mb-6 flex items-center justify-between">
                                <h3 class="font-bold text-slate-800">
                                    Daily Revenue Trend
                                </h3>
                                <div
                                    class="flex items-center gap-1 rounded-full px-3 py-1 text-xs font-bold tracking-wider uppercase"
                                    :class="
                                        isTrendingUp
                                            ? 'bg-emerald-50 text-emerald-600'
                                            : 'bg-rose-50 text-rose-600'
                                    "
                                >
                                    <component
                                        :is="
                                            isTrendingUp
                                                ? TrendingUp
                                                : TrendingDown
                                        "
                                        class="h-4 w-4"
                                    />
                                    {{ isTrendingUp ? 'Uptrend' : 'Downtrend' }}
                                </div>
                            </div>

                            <div
                                class="relative flex h-64 w-full flex-1 items-end"
                            >
                                <svg
                                    viewBox="0 0 500 150"
                                    class="h-full w-full overflow-visible"
                                    style="min-height: 200px"
                                >
                                    <defs>
                                        <linearGradient
                                            id="gradientTrend"
                                            x1="0%"
                                            y1="0%"
                                            x2="0%"
                                            y2="100%"
                                        >
                                            <stop
                                                offset="0%"
                                                :style="{
                                                    stopColor: trendColor,
                                                    stopOpacity: 0.2,
                                                }"
                                            />
                                            <stop
                                                offset="100%"
                                                :style="{
                                                    stopColor: trendColor,
                                                    stopOpacity: 0,
                                                }"
                                            />
                                        </linearGradient>
                                    </defs>

                                    <line
                                        x1="0"
                                        y1="130"
                                        x2="500"
                                        y2="130"
                                        stroke="#f1f5f9"
                                        stroke-width="1"
                                        stroke-dasharray="4 4"
                                    />
                                    <line
                                        x1="0"
                                        y1="75"
                                        x2="500"
                                        y2="75"
                                        stroke="#f1f5f9"
                                        stroke-width="1"
                                        stroke-dasharray="4 4"
                                    />
                                    <line
                                        x1="0"
                                        y1="20"
                                        x2="500"
                                        y2="20"
                                        stroke="#f1f5f9"
                                        stroke-width="1"
                                        stroke-dasharray="4 4"
                                    />

                                    <path
                                        :d="areaPath"
                                        fill="url(#gradientTrend)"
                                        stroke="none"
                                        class="transition-all duration-500"
                                    />
                                    <path
                                        :d="chartPath"
                                        fill="none"
                                        :stroke="trendColor"
                                        stroke-width="3"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="drop-shadow-sm transition-all duration-500"
                                    />

                                    <g
                                        v-for="(point, i) in chartPoints"
                                        :key="i"
                                        class="group cursor-pointer"
                                    >
                                        <rect
                                            :x="point.x - 10"
                                            :y="0"
                                            width="20"
                                            height="150"
                                            fill="transparent"
                                        />

                                        <circle
                                            :cx="point.x"
                                            :cy="point.y"
                                            r="4"
                                            :fill="trendColor"
                                            stroke="white"
                                            stroke-width="2"
                                        />
                                        <circle
                                            :cx="point.x"
                                            :cy="point.y"
                                            r="6"
                                            :fill="trendColor"
                                            stroke="white"
                                            stroke-width="2"
                                            class="opacity-0 transition-opacity group-hover:opacity-100"
                                        />

                                        <foreignObject
                                            :x="point.x - 50"
                                            :y="point.y - 60"
                                            width="100"
                                            height="50"
                                            class="pointer-events-none opacity-0 transition-all group-hover:opacity-100"
                                        >
                                            <div
                                                class="flex flex-col items-center justify-center"
                                            >
                                                <div
                                                    class="z-50 rounded bg-slate-800 px-2 py-1 text-[10px] whitespace-nowrap text-white shadow-lg"
                                                >
                                                    <span
                                                        class="block text-center font-bold"
                                                        >{{ point.date }}</span
                                                    >
                                                    <span
                                                        class="block text-center font-mono"
                                                        :style="{
                                                            color: isTrendingUp
                                                                ? '#6ee7b7'
                                                                : '#fda4af',
                                                        }"
                                                    >
                                                        {{
                                                            formatIDR(
                                                                point.total,
                                                            )
                                                        }}
                                                    </span>
                                                </div>
                                            </div>
                                        </foreignObject>
                                    </g>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    v-if="tab === 'inventory'"
                    class="animate-in space-y-6 fade-in"
                >
                    <div
                        class="flex items-center justify-between rounded-[2rem] bg-gradient-to-br from-slate-800 to-slate-900 p-8 text-white shadow-xl"
                    >
                        <div>
                            <p
                                class="text-sm font-bold tracking-widest text-slate-400 uppercase"
                            >
                                Total Asset Valuation (Warehouse)
                            </p>
                            <h2 class="mt-2 text-5xl font-black tracking-tight">
                                {{ formatIDR(data.assetValue || 0) }}
                            </h2>
                            <p class="mt-4 text-sm text-slate-500">
                                Accumulated value of
                                {{ data.totalStockCount }} physical items.
                            </p>
                        </div>
                        <Package class="h-20 w-20 text-slate-700 opacity-50" />
                    </div>

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div
                            class="rounded-[2rem] border border-slate-50 bg-white p-8 shadow-sm"
                        >
                            <h3
                                class="mb-4 flex items-center gap-2 font-bold text-slate-700"
                            >
                                <ShieldAlert class="h-5 w-5 text-slate-500" />
                                Dead Stock Analysis
                            </h3>
                            <p class="mb-4 text-xs text-slate-500">
                                Items with >50 qty but no sales in this period.
                            </p>

                            <div
                                v-if="data.deadStockItems?.length > 0"
                                class="space-y-2"
                            >
                                <div
                                    v-for="item in data.deadStockItems.slice(
                                        0,
                                        5,
                                    )"
                                    :key="item.sku"
                                    class="flex items-center justify-between rounded border border-slate-100 bg-slate-50 p-2"
                                >
                                    <div>
                                        <p
                                            class="text-sm font-bold text-slate-700"
                                        >
                                            {{ item.name }}
                                        </p>
                                        <p class="text-[10px] text-slate-400">
                                            {{ item.sku }}
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-bold">
                                            {{ item.stock }} pcs
                                        </p>
                                        <p class="text-[10px] text-rose-500">
                                            {{ formatIDR(item.value) }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div
                                v-else
                                class="py-8 text-center text-sm text-slate-400 italic"
                            >
                                Inventory turnover is healthy. No dead stock
                                detected.
                            </div>
                        </div>

                        <div
                            class="rounded-[2rem] border border-slate-50 bg-white p-8 shadow-sm"
                        >
                            <h3
                                class="mb-4 flex items-center gap-2 font-bold text-rose-600"
                            >
                                <AlertTriangle class="h-5 w-5" /> Urgent Restock
                                (Low Stock)
                            </h3>
                            <div class="flex flex-wrap gap-2">
                                <span
                                    v-for="item in data.lowStockItems"
                                    :key="item.sku"
                                    class="rounded-lg border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-bold text-rose-700"
                                >
                                    {{ item.name }}: {{ item.stock }} left
                                </span>
                                <span
                                    v-if="data.lowStockItems?.length === 0"
                                    class="w-full py-8 text-center text-sm text-slate-400 italic"
                                >
                                    All stock levels are sufficient.
                                </span>
                            </div>
                        </div>
                    </div>

                    <div
                        class="overflow-hidden rounded-[2rem] border border-slate-50 bg-white shadow-sm"
                    >
                        <div class="border-b border-slate-50 p-6">
                            <h3 class="font-bold text-slate-800">
                                Recent Stock Movements (Audit Trail)
                            </h3>
                        </div>
                        <table class="w-full text-left text-sm">
                            <thead
                                class="bg-slate-50 text-xs font-bold text-slate-500 uppercase"
                            >
                                <tr>
                                    <th class="px-6 py-4">Date</th>
                                    <th class="px-6 py-4">SKU</th>
                                    <th class="px-6 py-4">Product</th>
                                    <th class="px-6 py-4">Type</th>
                                    <th class="px-6 py-4 text-right">Qty</th>
                                    <th class="px-6 py-4 text-right">
                                        Current Stock
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <tr
                                    v-for="(log, i) in data.mutations"
                                    :key="i"
                                    class="hover:bg-slate-50/50"
                                >
                                    <td
                                        class="px-6 py-4 font-mono text-slate-500"
                                    >
                                        {{ log.date }}
                                    </td>
                                    <td
                                        class="px-6 py-4 font-bold text-slate-700"
                                    >
                                        {{ log.ref }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">
                                        {{ log.item }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <span
                                            class="rounded-md border px-2.5 py-1 text-[10px] font-bold tracking-wide uppercase"
                                            :class="{
                                                'border-emerald-200 bg-emerald-100 text-emerald-700':
                                                    log.type === 'IN',
                                                'border-rose-200 bg-rose-100 text-rose-700':
                                                    log.type === 'OUT',
                                                'border-blue-200 bg-blue-100 text-blue-700':
                                                    log.type === 'MATCH',
                                            }"
                                        >
                                            {{ log.type }}
                                        </span>
                                    </td>

                                    <td
                                        class="px-6 py-4 text-right font-mono font-bold"
                                        :class="{
                                            'text-emerald-600':
                                                log.type === 'IN',
                                            'text-rose-600': log.type === 'OUT',
                                            'text-blue-600':
                                                log.type === 'MATCH',
                                        }"
                                    >
                                        {{ log.change }}
                                    </td>
                                    <td
                                        class="px-6 py-4 text-right font-mono text-slate-500"
                                    >
                                        {{ log.current_stock }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div
                    v-if="tab === 'customers'"
                    class="animate-in space-y-6 fade-in"
                >
                    <div
                        class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3"
                    >
                        <div
                            class="rounded-[2rem] border border-slate-50 bg-white p-8 shadow-sm"
                        >
                            <h3 class="mb-4 font-bold text-slate-800">
                                Skin Profile Distribution
                            </h3>
                            <div class="space-y-4">
                                <div
                                    v-for="stat in data.skinStats"
                                    :key="stat.skin_type"
                                >
                                    <div
                                        class="mb-1 flex justify-between text-sm"
                                    >
                                        <span class="text-slate-600">{{
                                            stat.skin_type || 'Unspecified'
                                        }}</span>
                                        <span
                                            class="font-bold text-slate-800"
                                            >{{ stat.count }}</span
                                        >
                                    </div>
                                    <div
                                        class="h-2 w-full overflow-hidden rounded-full bg-slate-100"
                                    >
                                        <div
                                            class="h-full bg-rose-400"
                                            :style="{
                                                width: `${(stat.count / (data.skinStats[0]?.count || 1)) * 100}%`,
                                            }"
                                        ></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div
                            class="rounded-[2rem] border border-slate-50 bg-white p-8 shadow-sm"
                        >
                            <h3 class="mb-4 font-bold text-slate-800">
                                Top Skin Concerns
                            </h3>
                            <div class="flex flex-col gap-2">
                                <div
                                    v-for="(count, concern) in data.topConcerns"
                                    :key="concern"
                                    class="flex items-center justify-between rounded-xl bg-slate-50 p-3"
                                >
                                    <span
                                        class="text-sm font-medium text-slate-600"
                                        >{{ concern }}</span
                                    >
                                    <span
                                        class="rounded bg-white px-2 py-1 text-xs font-bold text-slate-800 shadow-sm"
                                        >{{ count }} Cases</span
                                    >
                                </div>
                            </div>
                        </div>

                        <div
                            class="rounded-[2rem] border border-slate-50 bg-white p-8 shadow-sm"
                        >
                            <h3 class="mb-4 font-bold text-slate-800">
                                Top Locations
                            </h3>
                            <ul class="space-y-2">
                                <li
                                    v-for="city in data.topCities"
                                    :key="city.name"
                                    class="flex justify-between border-b border-slate-50 p-2 text-sm last:border-0"
                                >
                                    <span class="text-slate-600">{{
                                        city.name
                                    }}</span>
                                    <span class="font-bold text-slate-800"
                                        >{{ city.total }} Users</span
                                    >
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div
                    v-if="tab === 'loyalty'"
                    class="animate-in space-y-6 fade-in"
                >
                    <div
                        class="rounded-[2rem] bg-gradient-to-r from-rose-500 to-pink-600 p-8 text-white shadow-lg"
                    >
                        <div class="mb-6 flex items-center justify-between">
                            <h3
                                class="flex items-center gap-2 text-xl font-bold"
                            >
                                <Crown class="h-6 w-6" /> The Sultan List (Top
                                Spenders)
                            </h3>
                            <p class="text-sm opacity-80">
                                High Value Customers Analysis
                            </p>
                        </div>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div
                                v-for="(user, i) in data.topSpenders"
                                :key="user.id"
                                class="flex items-center justify-between rounded-xl border border-white/10 bg-white/10 p-4 backdrop-blur-sm transition-colors hover:bg-white/20"
                            >
                                <div class="flex items-center gap-3">
                                    <div
                                        class="flex h-8 w-8 items-center justify-center rounded-full bg-white/20 text-xs font-bold"
                                    >
                                        {{ i + 1 }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold">
                                            {{ user.name }}
                                        </p>
                                        <p class="text-xs opacity-70">
                                            {{ user.freq }}x Orders
                                        </p>
                                    </div>
                                </div>
                                <span class="font-bold text-amber-300">{{
                                    formatIDR(user.total_spent)
                                }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    v-if="tab === 'operations'"
                    class="animate-in space-y-6 fade-in"
                >
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div
                            class="flex items-center gap-6 rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm"
                        >
                            <div
                                class="rounded-full border border-rose-100 bg-rose-50 p-4"
                            >
                                <ShieldAlert class="h-8 w-8 text-rose-600" />
                            </div>
                            <div>
                                <p
                                    class="mb-1 text-xs font-bold tracking-wider text-slate-500 uppercase"
                                >
                                    Potential Revenue Loss (Cancelled)
                                </p>
                                <h2
                                    class="text-4xl font-black tracking-tight text-rose-600"
                                >
                                    {{ formatIDR(data.potentialLoss || 0) }}
                                </h2>
                                <p class="mt-1 text-sm text-slate-500">
                                    Value of orders cancelled in this period.
                                </p>
                            </div>
                        </div>

                        <div
                            class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm"
                        >
                            <h3
                                class="mb-6 flex items-center gap-2 font-bold text-slate-800"
                            >
                                <AlertTriangle class="h-5 w-5 text-amber-500" />
                                Cancellation Reasons
                            </h3>
                            <div class="space-y-4">
                                <div
                                    v-for="c in data.cancellations"
                                    :key="c.reason"
                                    class="flex items-center gap-3"
                                >
                                    <div class="flex-1">
                                        <div
                                            class="mb-1 flex justify-between text-sm"
                                        >
                                            <span
                                                class="font-bold text-slate-700 capitalize"
                                            >
                                                {{
                                                    c.reason
                                                        ? c.reason.replace(
                                                              /_/g,
                                                              ' ',
                                                          )
                                                        : 'No Reason'
                                                }}
                                            </span>
                                            <span
                                                class="font-bold text-slate-800"
                                                >{{ c.total }}x</span
                                            >
                                        </div>
                                        <div
                                            class="h-2 w-full overflow-hidden rounded-full bg-slate-100"
                                        >
                                            <div
                                                class="h-full bg-rose-500"
                                                style="width: 50%"
                                            ></div>
                                        </div>
                                    </div>
                                </div>

                                <div
                                    v-if="!data.cancellations?.length"
                                    class="py-4 text-center text-sm text-slate-400 italic"
                                >
                                    No cancellations recorded.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm"
                    >
                        <h3 class="mb-6 font-bold text-slate-800">
                            Recent Product Returns
                        </h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead
                                    class="border-b border-slate-100 bg-slate-50 text-xs font-bold text-slate-500 uppercase"
                                >
                                    <tr>
                                        <th class="px-4 py-3">Date</th>
                                        <th class="px-4 py-3">Customer</th>
                                        <th class="px-4 py-3">Reason</th>
                                        <th class="px-4 py-3 text-center">
                                            Status
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <tr
                                        v-for="ret in data.returns"
                                        :key="ret.id"
                                        class="transition-colors hover:bg-slate-50"
                                    >
                                        <td
                                            class="px-4 py-3 font-mono text-slate-600"
                                        >
                                            {{ formatDate(ret.created_at) }}
                                        </td>
                                        <td
                                            class="px-4 py-3 font-bold text-slate-800"
                                        >
                                            {{
                                                ret.order?.user?.name || 'Guest'
                                            }}
                                        </td>
                                        <td class="px-4 py-3 text-slate-700">
                                            {{ ret.reason }}
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <span
                                                class="rounded border px-2 py-1 text-[10px] font-bold tracking-wide uppercase"
                                                :class="
                                                    ret.status === 'approved'
                                                        ? 'border-emerald-200 bg-emerald-100 text-emerald-700'
                                                        : 'border-slate-200 bg-slate-100 text-slate-600'
                                                "
                                            >
                                                {{ ret.status }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr v-if="!data.returns?.length">
                                        <td
                                            colspan="4"
                                            class="p-8 text-center text-slate-400 italic"
                                        >
                                            No returns found in this period.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div
                    v-if="tab === 'audit'"
                    class="animate-in space-y-6 fade-in"
                >
                    <div
                        class="flex items-center justify-between rounded-[2rem] bg-slate-800 p-8 text-white shadow-xl"
                    >
                        <div>
                            <p
                                class="text-xs font-bold tracking-widest text-slate-400 uppercase"
                            >
                                Inventory Loss Value (Opname)
                            </p>
                            <h2 class="mt-2 text-4xl font-black tracking-tight">
                                {{ formatIDR(data.opnameLoss || 0) }}
                            </h2>
                            <p class="mt-2 text-sm text-slate-500">
                                Discrepancy found during physical stock check.
                            </p>
                        </div>
                        <Package class="h-16 w-16 text-slate-600 opacity-50" />
                    </div>

                    <div
                        class="overflow-hidden rounded-[2rem] border border-slate-50 bg-white shadow-sm"
                    >
                        <div
                            class="flex items-center gap-2 border-b border-slate-50 p-6"
                        >
                            <ShieldAlert class="h-5 w-5 text-rose-500" />
                            <h3 class="font-bold text-slate-800">
                                Security Audit: Banned Users
                            </h3>
                        </div>
                        <table class="w-full text-left text-sm">
                            <thead
                                class="bg-slate-50 text-xs font-bold text-slate-500 uppercase"
                            >
                                <tr>
                                    <th class="px-6 py-4">Date</th>
                                    <th class="px-6 py-4">User</th>
                                    <th class="px-6 py-4">Reason</th>
                                    <th class="px-6 py-4">Requested By</th>
                                    <th class="px-6 py-4 text-center">
                                        Status
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <tr
                                    v-for="ban in data.bannedUsers"
                                    :key="ban.id"
                                    class="hover:bg-slate-50"
                                >
                                    <td
                                        class="px-6 py-4 font-mono text-slate-500"
                                    >
                                        {{ ban.created_at }}
                                    </td>
                                    <td
                                        class="px-6 py-4 font-bold text-slate-800"
                                    >
                                        {{ ban.user?.name }}
                                    </td>
                                    <td class="px-6 py-4 text-rose-600">
                                        {{ ban.reason }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-500">
                                        {{ ban.requester?.name || 'System' }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span
                                            class="rounded-md border px-2.5 py-1 text-[10px] font-bold tracking-wide uppercase"
                                            :class="
                                                ban.status === 'approved'
                                                    ? 'border-rose-200 bg-rose-100 text-rose-700'
                                                    : 'border-slate-200 bg-slate-100 text-slate-600'
                                            "
                                        >
                                            {{ ban.status }}
                                        </span>
                                    </td>
                                </tr>
                                <tr
                                    v-if="
                                        !data.bannedUsers ||
                                        data.bannedUsers.length === 0
                                    "
                                >
                                    <td
                                        colspan="5"
                                        class="px-6 py-8 text-center text-slate-400 italic"
                                    >
                                        No security incidents found.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
