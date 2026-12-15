<script setup lang="ts">
import { useSalesChart } from '@/composables/useSalesChart';
import { formatIDR } from '@/lib/format';
import type { ReportData } from '@/lib/report-types';
import { TrendingDown, TrendingUp } from 'lucide-vue-next';

const props = defineProps<{
    data: ReportData;
}>();

const { isTrendingUp, trendColor, chartPoints, chartPath, areaPath } =
    useSalesChart(() => props.data);
</script>

<template>
    <div class="animate-in space-y-6 fade-in">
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
                    {{ formatIDR(data.summary?.gross_revenue || 0) }}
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
                <h3 class="mt-2 text-2xl font-black text-emerald-600">
                    {{ formatIDR(data.summary?.net_revenue || 0) }}
                </h3>
                <p class="mt-1 text-[10px] text-slate-400">*Excl. Shipping</p>
            </div>
            <div
                class="rounded-3xl border border-slate-50 bg-white p-6 shadow-sm"
            >
                <p
                    class="text-xs font-bold tracking-wider text-slate-400 uppercase"
                >
                    Transactions
                </p>
                <h3 class="mt-2 text-2xl font-black text-indigo-600">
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
                                >0{{ Number(i) + 1 }}</span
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
                            :is="isTrendingUp ? TrendingUp : TrendingDown"
                            class="h-4 w-4"
                        />
                        {{ isTrendingUp ? 'Uptrend' : 'Downtrend' }}
                    </div>
                </div>

                <div class="relative flex h-64 w-full flex-1 items-end">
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
                                            {{ formatIDR(point.total) }}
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
</template>
