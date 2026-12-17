<script setup lang="ts">
import { useSalesChart } from '@/composables/useSalesChart';
import { formatIDR } from '@/lib/format';
import type { ReportData } from '@/lib/report-types';
import { TrendingDown, TrendingUp } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps<{
    data: ReportData;
}>();

const { isTrendingUp, trendColor, chartPoints, chartPath, areaPath } =
    useSalesChart(() => props.data);

const series = computed<Array<{ total: number; date?: string }>>(
    () => props.data.chartData ?? [],
);

const maxTotal = computed(() =>
    Math.max(1, ...series.value.map((point) => Number(point.total))),
);

const axisLabels = computed(() => {
    const points = series.value;

    if (points.length === 0) {
        return [];
    }

    const indexes = [0, Math.floor(points.length / 2), points.length - 1];

    return [...new Set(indexes)].map((index) => points[index]?.date ?? '');
});
</script>

<template>
    <div class="space-y-6">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-line bg-surface p-5">
                <p
                    class="text-xs font-semibold tracking-wide text-ink-soft uppercase"
                >
                    Pendapatan Kotor
                </p>
                <p class="mt-2 text-xl font-semibold text-ink tabular-nums">
                    {{ formatIDR(data.summary?.gross_revenue || 0) }}
                </p>
            </div>
            <div class="rounded-2xl border border-line bg-surface p-5">
                <p
                    class="text-xs font-semibold tracking-wide text-ink-soft uppercase"
                >
                    Pendapatan Bersih
                </p>
                <p
                    class="mt-2 text-xl font-semibold text-brand-700 tabular-nums"
                >
                    {{ formatIDR(data.summary?.net_revenue || 0) }}
                </p>
                <p class="mt-1 text-xs text-ink-soft">Tidak termasuk ongkir</p>
            </div>
            <div class="rounded-2xl border border-line bg-surface p-5">
                <p
                    class="text-xs font-semibold tracking-wide text-ink-soft uppercase"
                >
                    Transaksi
                </p>
                <p class="mt-2 text-xl font-semibold text-ink tabular-nums">
                    {{ data.summary?.total_transactions || 0 }}
                </p>
            </div>
            <div class="rounded-2xl border border-line bg-surface p-5">
                <p
                    class="text-xs font-semibold tracking-wide text-ink-soft uppercase"
                >
                    Rata-rata Nilai Pesanan
                </p>
                <p class="mt-2 text-xl font-semibold text-ink tabular-nums">
                    {{ formatIDR(data.summary?.aov || 0) }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="rounded-2xl border border-line bg-surface p-5 sm:p-6">
                <h3 class="mb-4 text-sm font-semibold text-ink">
                    Produk Pendapatan Tertinggi
                </h3>
                <div class="space-y-1">
                    <div
                        v-for="(prod, i) in data.topProducts"
                        :key="i"
                        class="flex items-center justify-between gap-4 rounded-xl p-3 transition-colors hover:bg-surface-warm"
                    >
                        <div class="flex min-w-0 items-center gap-3">
                            <span
                                class="font-mono text-sm font-medium text-ink-soft"
                                >0{{ Number(i) + 1 }}</span
                            >
                            <div class="min-w-0">
                                <p
                                    class="truncate text-sm font-medium text-ink"
                                >
                                    {{ prod.name }}
                                </p>
                                <p
                                    v-if="prod.volume && prod.volume !== '-'"
                                    class="text-xs text-ink-soft"
                                >
                                    {{ prod.volume }}
                                </p>
                            </div>
                        </div>
                        <div class="shrink-0 text-right">
                            <p
                                class="text-sm font-semibold text-brand-700 tabular-nums"
                            >
                                {{ formatIDR(prod.revenue) }}
                            </p>
                            <p class="text-xs text-ink-soft">
                                {{ prod.qty_sold }} terjual
                            </p>
                        </div>
                    </div>

                    <p
                        v-if="!data.topProducts?.length"
                        class="py-6 text-center text-sm text-ink-soft"
                    >
                        Belum ada produk terjual pada periode ini.
                    </p>
                </div>
            </div>

            <div class="rounded-2xl border border-line bg-surface p-5 sm:p-6">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <h3 class="text-sm font-semibold text-ink">
                        Tren Pendapatan Harian
                    </h3>
                    <span
                        class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-medium"
                        :class="
                            isTrendingUp
                                ? 'bg-emerald-50 text-emerald-800'
                                : 'bg-red-50 text-red-700'
                        "
                    >
                        <component
                            :is="isTrendingUp ? TrendingUp : TrendingDown"
                            class="h-3.5 w-3.5"
                            aria-hidden="true"
                        />
                        {{ isTrendingUp ? 'Naik' : 'Turun' }}
                    </span>
                </div>

                <p
                    v-if="chartPoints.length === 0"
                    class="py-16 text-center text-sm text-ink-soft"
                >
                    Belum ada data penjualan untuk periode ini.
                </p>

                <template v-else>
                    <div class="flex gap-3">
                        <div
                            class="flex h-[170px] flex-col justify-between text-right text-[11px] text-ink-soft tabular-nums"
                        >
                            <span>{{ formatIDR(maxTotal) }}</span>
                            <span>0</span>
                        </div>

                        <div class="relative min-w-0 flex-1">
                            <svg
                                viewBox="0 0 500 150"
                                class="h-[170px] w-full"
                                preserveAspectRatio="none"
                                role="img"
                                :aria-label="`Grafik tren pendapatan harian, ${axisLabels.join(' sampai ')}`"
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
                                                stopOpacity: 0.18,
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
                                    v-for="y in [20, 75, 130]"
                                    :key="y"
                                    x1="0"
                                    :y1="y"
                                    x2="500"
                                    :y2="y"
                                    stroke="var(--color-line)"
                                    stroke-width="1"
                                    stroke-dasharray="4 4"
                                    vector-effect="non-scaling-stroke"
                                />

                                <path
                                    :d="areaPath"
                                    fill="url(#gradientTrend)"
                                />

                                <path
                                    :d="chartPath"
                                    fill="none"
                                    :stroke="trendColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    vector-effect="non-scaling-stroke"
                                />
                            </svg>

                            <div
                                class="pointer-events-none absolute inset-0"
                                aria-hidden="true"
                            >
                                <div
                                    v-for="(point, i) in chartPoints"
                                    :key="i"
                                    class="group absolute"
                                    :style="{
                                        left: `${(point.x / 500) * 100}%`,
                                        top: `${(point.y / 150) * 100}%`,
                                    }"
                                >
                                    <span
                                        class="absolute h-2 w-2 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-white"
                                        :style="{ backgroundColor: trendColor }"
                                    ></span>
                                    <span
                                        class="absolute bottom-3 left-1/2 hidden -translate-x-1/2 rounded bg-ink px-2 py-1 text-[11px] whitespace-nowrap text-white group-hover:block"
                                    >
                                        {{ point.date }} ·
                                        {{ formatIDR(Number(point.total)) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="mt-2 flex justify-between pl-3 text-[11px] text-ink-soft"
                    >
                        <span
                            v-for="(label, i) in axisLabels"
                            :key="i"
                            :class="
                                i === 0
                                    ? 'text-left'
                                    : i === axisLabels.length - 1
                                      ? 'text-right'
                                      : 'text-center'
                            "
                        >
                            {{ label }}
                        </span>
                    </div>
                </template>
            </div>
        </div>
    </div>
</template>
