<script setup lang="ts">
import { formatIDR } from '@/lib/format';
import type { ReportData } from '@/lib/report-types';
import { AlertTriangle, Package, ShieldAlert } from 'lucide-vue-next';

defineProps<{
    data: ReportData;
}>();
</script>

<template>
    <div class="animate-in space-y-6 fade-in">
        <div
            class="flex items-center justify-between rounded-2xl bg-gray-800 p-8 text-white shadow-xl"
        >
            <div>
                <p
                    class="text-sm font-bold tracking-widest text-gray-400 uppercase"
                >
                    Total Asset Valuation (Warehouse)
                </p>
                <h2 class="mt-2 text-2xl font-black tracking-tight md:text-3xl">
                    {{ formatIDR(data.assetValue || 0) }}
                </h2>
                <p class="mt-4 text-sm text-gray-500">
                    Total nilai dari
                    {{ data.totalStockCount }} item fisik.
                </p>
            </div>
            <Package class="h-20 w-20 text-gray-700 opacity-50" />
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div
                class="rounded-2xl border border-gray-50 bg-white p-8 shadow-sm"
            >
                <h3
                    class="mb-4 flex items-center gap-2 font-bold text-gray-700"
                >
                    <ShieldAlert class="h-5 w-5 text-gray-500" />
                    Analisis Stok Mati
                </h3>
                <p class="mb-4 text-xs text-gray-500">
                    Items with >50 kuantitas tetapi tidak ada penjualan pada
                    periode ini.
                </p>

                <div v-if="data.deadStockItems?.length > 0" class="space-y-2">
                    <div
                        v-for="item in data.deadStockItems.slice(0, 5)"
                        :key="item.sku"
                        class="flex items-center justify-between rounded border border-gray-100 bg-gray-50 p-2"
                    >
                        <div>
                            <p class="text-sm font-bold text-gray-700">
                                {{ item.name }}
                            </p>
                            <p class="text-xs text-gray-400">
                                {{ item.sku }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold">
                                {{ item.stock }} pcs
                            </p>
                            <p class="text-xs text-rose-500">
                                {{ formatIDR(item.value) }}
                            </p>
                        </div>
                    </div>
                </div>
                <div
                    v-else
                    class="py-8 text-center text-sm text-gray-400 italic"
                >
                    Perputaran inventaris sehat. Tidak terdeteksi stok mati.
                </div>
            </div>

            <div
                class="rounded-2xl border border-gray-50 bg-white p-8 shadow-sm"
            >
                <h3
                    class="mb-4 flex items-center gap-2 font-bold text-rose-600"
                >
                    <AlertTriangle class="h-5 w-5" /> Restok Mendesak (Stok
                    Rendah)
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
                        class="w-full py-8 text-center text-sm text-gray-400 italic"
                    >
                        Semua level stok mencukupi.
                    </span>
                </div>
            </div>
        </div>

        <div
            class="overflow-hidden rounded-2xl border border-gray-50 bg-white shadow-sm"
        >
            <div class="border-b border-gray-50 p-6">
                <h3 class="font-bold text-gray-800">
                    Pergerakan Stok Terbaru (Jejak Audit)
                </h3>
            </div>
            <table class="responsive-table w-full text-left text-sm">
                <thead
                    class="bg-gray-50 text-xs font-bold text-gray-500 uppercase"
                >
                    <tr>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">SKU</th>
                        <th class="px-6 py-4">Produk</th>
                        <th class="px-6 py-4">Jenis</th>
                        <th class="px-6 py-4 text-right">Jumlah</th>
                        <th class="px-6 py-4 text-right">Stok Saat Ini</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <tr
                        v-for="(log, i) in data.mutations"
                        :key="i"
                        class="hover:bg-gray-50/50"
                    >
                        <td
                            data-label="Tanggal"
                            class="px-6 py-4 font-mono text-gray-500"
                        >
                            {{ log.date }}
                        </td>
                        <td
                            data-label="SKU"
                            class="px-6 py-4 font-bold text-gray-700"
                        >
                            {{ log.ref }}
                        </td>
                        <td data-label="Produk" class="px-6 py-4 text-gray-600">
                            {{ log.item }}
                        </td>

                        <td data-label="Jenis" class="px-6 py-4">
                            <span
                                class="rounded-md border px-2.5 py-1 text-xs font-bold tracking-wide uppercase"
                                :class="{
                                    'border-emerald-200 bg-emerald-100 text-emerald-700':
                                        log.type === 'IN',
                                    'border-rose-200 bg-rose-100 text-rose-700':
                                        log.type === 'OUT',
                                    'border-brand-200 bg-brand-100 text-brand-700':
                                        log.type === 'MATCH',
                                }"
                            >
                                {{ log.type }}
                            </span>
                        </td>

                        <td
                            data-label="Jumlah"
                            class="px-6 py-4 text-right font-mono font-bold"
                            :class="{
                                'text-emerald-600': log.type === 'IN',
                                'text-rose-600': log.type === 'OUT',
                                'text-brand-600': log.type === 'MATCH',
                            }"
                        >
                            {{ log.change }}
                        </td>
                        <td
                            data-label="Current Stock"
                            class="px-6 py-4 text-right font-mono text-gray-500"
                        >
                            {{ log.current_stock }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
