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
            class="flex items-center justify-between rounded-[2rem] bg-gradient-to-br from-slate-800 to-slate-900 p-8 text-white shadow-xl"
        >
            <div>
                <p
                    class="text-sm font-bold tracking-widest text-slate-400 uppercase"
                >
                    Total Asset Valuation (Warehouse)
                </p>
                <h2 class="mt-2 text-2xl font-black tracking-tight md:text-3xl">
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

                <div v-if="data.deadStockItems?.length > 0" class="space-y-2">
                    <div
                        v-for="item in data.deadStockItems.slice(0, 5)"
                        :key="item.sku"
                        class="flex items-center justify-between rounded border border-slate-100 bg-slate-50 p-2"
                    >
                        <div>
                            <p class="text-sm font-bold text-slate-700">
                                {{ item.name }}
                            </p>
                            <p class="text-xs text-slate-400">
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
                    class="py-8 text-center text-sm text-slate-400 italic"
                >
                    Inventory turnover is healthy. No dead stock detected.
                </div>
            </div>

            <div
                class="rounded-[2rem] border border-slate-50 bg-white p-8 shadow-sm"
            >
                <h3
                    class="mb-4 flex items-center gap-2 font-bold text-rose-600"
                >
                    <AlertTriangle class="h-5 w-5" /> Urgent Restock (Low Stock)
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
            <table class="responsive-table w-full text-left text-sm">
                <thead
                    class="bg-slate-50 text-xs font-bold text-slate-500 uppercase"
                >
                    <tr>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">SKU</th>
                        <th class="px-6 py-4">Product</th>
                        <th class="px-6 py-4">Type</th>
                        <th class="px-6 py-4 text-right">Qty</th>
                        <th class="px-6 py-4 text-right">Current Stock</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <tr
                        v-for="(log, i) in data.mutations"
                        :key="i"
                        class="hover:bg-slate-50/50"
                    >
                        <td
                            data-label="Date"
                            class="px-6 py-4 font-mono text-slate-500"
                        >
                            {{ log.date }}
                        </td>
                        <td
                            data-label="SKU"
                            class="px-6 py-4 font-bold text-slate-700"
                        >
                            {{ log.ref }}
                        </td>
                        <td
                            data-label="Product"
                            class="px-6 py-4 text-slate-600"
                        >
                            {{ log.item }}
                        </td>

                        <td data-label="Type" class="px-6 py-4">
                            <span
                                class="rounded-md border px-2.5 py-1 text-xs font-bold tracking-wide uppercase"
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
                            data-label="Qty"
                            class="px-6 py-4 text-right font-mono font-bold"
                            :class="{
                                'text-emerald-600': log.type === 'IN',
                                'text-rose-600': log.type === 'OUT',
                                'text-blue-600': log.type === 'MATCH',
                            }"
                        >
                            {{ log.change }}
                        </td>
                        <td
                            data-label="Current Stock"
                            class="px-6 py-4 text-right font-mono text-slate-500"
                        >
                            {{ log.current_stock }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
