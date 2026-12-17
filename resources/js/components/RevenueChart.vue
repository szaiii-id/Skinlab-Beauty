<script setup lang="ts">
import type { RevenueChartData } from '@/lib/admin-types';
import { chartPalette, withAlpha } from '@/lib/design-tokens';
import { formatIDR } from '@/lib/format';
import { router } from '@inertiajs/vue3';
import type { ChartOptions, TooltipItem } from 'chart.js';
import {
    CategoryScale,
    Chart as ChartJS,
    Filler,
    Legend,
    LinearScale,
    LineElement,
    PointElement,
    Title,
    Tooltip,
} from 'chart.js';
import { computed } from 'vue';
import { Line } from 'vue-chartjs';

// Registrasi modul Chart.js
ChartJS.register(
    CategoryScale,
    LinearScale,
    PointElement,
    LineElement,
    Title,
    Tooltip,
    Legend,
    Filler,
);

const props = withDefaults(
    defineProps<{
        chartData?: RevenueChartData;
    }>(),
    { chartData: () => ({ labels: [], data: [], range: '1w' }) },
);

const palette = chartPalette();

// Fungsi ganti rentang (tanpa refresh halaman penuh)
const updateRange = (range: string) => {
    router.visit(route('admin.dashboard'), {
        method: 'get',
        data: { range: range },
        preserveState: true,
        preserveScroll: true,
        only: ['revenueChart'],
    });
};

const computedChartData = computed(() => ({
    labels: props.chartData.labels,
    datasets: [
        {
            label: 'Pendapatan',
            data: props.chartData.data.map((v) => Number(v)),
            borderColor: palette.brand,
            backgroundColor: withAlpha(palette.brand, 0.08),
            borderWidth: 2,
            tension: 0.35,
            pointRadius: props.chartData.range === '1d' ? 4 : 0,
            pointHoverRadius: 6,
            pointBackgroundColor: palette.brand,
            fill: true,
        },
    ],
}));

const chartOptions: ChartOptions<'line'> = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { display: false },
        tooltip: {
            mode: 'index',
            intersect: false,
            backgroundColor: palette.surface,
            titleColor: palette.ink,
            bodyColor: palette.ink,
            borderColor: palette.line,
            borderWidth: 1,
            padding: 12,
            displayColors: false,
            callbacks: {
                label: (context: TooltipItem<'line'>) =>
                    formatIDR(context.raw as number),
            },
        },
    },
    scales: {
        x: {
            grid: { display: false },
            ticks: {
                color: palette.inkSoft,
                font: { size: 10 },
                maxTicksLimit: 8,
            },
        },
        y: {
            border: { display: false },
            grid: { color: palette.line },
            ticks: {
                color: palette.inkSoft,
                font: { size: 10 },
                callback: (v: string | number) =>
                    Number(v) >= 1000 ? `${Number(v) / 1000}k` : v,
            },
        },
    },
    interaction: { mode: 'nearest', axis: 'x', intersect: false },
};

const filters = [
    { id: '1d', label: '1 Hari' },
    { id: '1w', label: '1 Minggu' },
    { id: '1m', label: '1 Bulan' },
    { id: '1y', label: '1 Tahun' },
];
</script>

<template>
    <div class="w-full rounded-2xl border border-line bg-surface p-4 sm:p-6">
        <div
            class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"
        >
            <div>
                <h3 class="text-sm font-semibold text-ink">Tren Pendapatan</h3>
                <p class="text-xs text-ink-soft">
                    Total penjualan pada rentang waktu terpilih.
                </p>
            </div>

            <div
                class="flex w-fit rounded-xl border border-line bg-surface-warm p-1"
                role="group"
                aria-label="Rentang waktu laporan"
            >
                <button
                    v-for="filter in filters"
                    :key="filter.id"
                    type="button"
                    class="rounded-lg px-3 py-1.5 text-xs font-medium transition-colors"
                    :class="
                        props.chartData.range === filter.id
                            ? 'bg-brand-600 text-white'
                            : 'text-ink-soft hover:text-brand-700'
                    "
                    @click="updateRange(filter.id)"
                >
                    {{ filter.label }}
                </button>
            </div>
        </div>

        <div class="relative h-[280px] w-full sm:h-[320px]">
            <div
                v-if="props.chartData.data.length === 0"
                class="absolute inset-0 flex flex-col items-center justify-center text-center text-ink-soft"
            >
                <p class="text-sm font-medium">Belum ada data penjualan.</p>
                <p class="mt-1 text-xs">
                    Coba pilih rentang waktu yang lebih panjang.
                </p>
            </div>
            <Line
                v-else
                :data="computedChartData"
                :options="chartOptions"
                aria-label="Grafik tren pendapatan penjualan pada rentang waktu terpilih"
            />
        </div>
    </div>
</template>
