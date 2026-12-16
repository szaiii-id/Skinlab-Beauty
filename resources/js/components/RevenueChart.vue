<script setup lang="ts">
import type { RevenueChartData } from '@/lib/admin-types';
import { formatIDR } from '@/lib/format';
import { router } from '@inertiajs/vue3';
import type { ChartOptions, ScriptableContext, TooltipItem } from 'chart.js';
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

// Fungsi Ganti Filter (Tanpa Refresh Halaman Penuh)
const updateRange = (range: string) => {
    router.visit(route('admin.dashboard'), {
        method: 'get',
        data: { range: range },
        preserveState: true,
        preserveScroll: true,
        only: ['revenueChart'], // Hanya update chart, bagian lain diam
    });
};

// Konfigurasi Data & Warna
const computedChartData = computed(() => ({
    labels: props.chartData.labels,
    datasets: [
        {
            label: 'Revenue',
            data: props.chartData.data.map((v) => Number(v)),
            borderColor: '#e11d48', // Brand rose (selaras token --color-brand-600)
            backgroundColor: (context: ScriptableContext<'line'>) => {
                const ctx = context.chart.ctx;
                const gradient = ctx.createLinearGradient(0, 0, 0, 300);
                gradient.addColorStop(0, 'rgba(225, 29, 72, 0.35)'); // Rose pekat di atas
                gradient.addColorStop(1, 'rgba(225, 29, 72, 0.0)'); // Transparan di bawah
                return gradient;
            },
            borderWidth: 3,
            tension: 0.4, // Garis melengkung halus
            pointRadius: props.chartData.range === '1d' ? 4 : 0, // Titik muncul cuma di mode 1 Hari
            pointHoverRadius: 6,
            fill: true,
        },
    ],
}));

// Opsi Tampilan Grafik (Hilangkan Grid Kasar)
const chartOptions: ChartOptions<'line'> = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { display: false },
        tooltip: {
            mode: 'index',
            intersect: false,
            backgroundColor: 'rgba(255, 255, 255, 0.95)',
            titleColor: '#1e293b',
            bodyColor: '#1e293b',
            borderColor: '#e2e8f0',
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
            ticks: { color: '#94a3b8', font: { size: 10 }, maxTicksLimit: 8 },
        },
        y: {
            border: { display: false },
            grid: { color: '#f1f5f9' },
            ticks: {
                color: '#94a3b8',
                font: { size: 10 },
                callback: (v: string | number) =>
                    Number(v) >= 1000 ? `${Number(v) / 1000}k` : v,
            },
        },
    },
    interaction: { mode: 'nearest', axis: 'x', intersect: false },
};

// Daftar Tombol Filter
const filters = [
    { id: '1d', label: '1 Day' },
    { id: '1w', label: '1 Week' },
    { id: '1m', label: '1 Month' },
    { id: '1y', label: '1 Year' },
];
</script>

<template>
    <div
        class="w-full rounded-[2rem] border border-slate-50 bg-white p-6 shadow-sm transition-all hover:shadow-md"
    >
        <div
            class="mb-6 flex flex-col items-center justify-between gap-4 sm:flex-row"
        >
            <div class="flex rounded-xl bg-slate-100 p-1.5">
                <button
                    v-for="filter in filters"
                    :key="filter.id"
                    @click="updateRange(filter.id)"
                    class="rounded-lg px-4 py-1.5 text-xs font-bold transition-all duration-300"
                    :class="
                        props.chartData.range === filter.id
                            ? 'scale-105 bg-white text-blue-600 shadow-sm'
                            : 'text-slate-400 hover:text-slate-600'
                    "
                >
                    {{ filter.label }}
                </button>
            </div>

            <div class="flex items-center gap-2">
                <div
                    class="h-2 w-2 animate-pulse rounded-full bg-blue-500"
                ></div>
                <h3
                    class="text-xs font-bold tracking-widest text-slate-500 uppercase"
                >
                    Revenue Trend
                </h3>
            </div>
        </div>

        <div class="relative h-[320px] w-full">
            <div
                v-if="props.chartData.data.length === 0"
                class="absolute inset-0 flex flex-col items-center justify-center text-slate-400"
            >
                <p class="text-sm font-medium">No sales data found.</p>
                <p class="mt-1 text-xs opacity-70">
                    Try selecting a wider date range.
                </p>
            </div>
            <Line v-else :data="computedChartData" :options="chartOptions" />
        </div>
    </div>
</template>
