<script setup lang="ts">
import { formatIDR } from '@/lib/format';
import type { ReportData } from '@/lib/report-types';

/**
 * 'sales' section of the printable sales report.
 * Extracted verbatim from pages/Admin/Reports/Print/SalesPrint.vue.
 */
defineProps<{
    data: ReportData;
}>();
</script>

<template>
    <div>
        <div class="mb-12 grid grid-cols-4 gap-6">
            <div
                class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm"
            >
                <p
                    class="mb-2 text-xs font-bold tracking-widest text-slate-400 uppercase"
                >
                    Net Revenue
                </p>
                <p class="font-serif text-3xl text-emerald-600">
                    {{ formatIDR(data.summary?.net_revenue || 0) }}
                </p>
                <p class="mt-1 text-[10px] text-slate-400">*Excl. Shipping</p>
            </div>
            <div
                class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm"
            >
                <p
                    class="mb-2 text-xs font-bold tracking-widest text-slate-400 uppercase"
                >
                    Transactions
                </p>
                <p class="font-serif text-3xl text-slate-700">
                    {{ data.summary?.total_transactions || 0 }}
                </p>
            </div>
            <div
                class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm"
            >
                <p
                    class="mb-2 text-xs font-bold tracking-widest text-slate-400 uppercase"
                >
                    Avg. Order Value
                </p>
                <p class="font-serif text-3xl text-indigo-600">
                    {{ formatIDR(data.summary?.aov || 0) }}
                </p>
            </div>
            <div
                class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm"
            >
                <p
                    class="mb-2 text-xs font-bold tracking-widest text-slate-400 uppercase"
                >
                    Gross Revenue
                </p>
                <p class="font-serif text-3xl text-slate-700">
                    {{ formatIDR(data.summary?.gross_revenue || 0) }}
                </p>
            </div>
        </div>

        <div class="mb-8">
            <h3
                class="mb-6 border-b border-slate-100 pb-4 text-lg font-bold tracking-widest text-slate-800 uppercase"
            >
                Top Revenue Generators
            </h3>
            <table class="w-full text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="w-16 p-3 text-left">Rank</th>
                        <th class="p-3 text-left">Product Name</th>
                        <th class="p-3 text-left">Variant</th>
                        <th class="p-3 text-right">Qty Sold</th>
                        <th class="p-3 text-right">Revenue Contrib.</th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="(prod, i) in data.topProducts"
                        :key="i"
                        class="border-b border-slate-50"
                    >
                        <td
                            class="p-3 pl-4 font-serif text-lg text-slate-400 italic"
                        >
                            #{{ Number(i) + 1 }}
                        </td>
                        <td class="p-3 font-bold text-slate-800">
                            {{ prod.name }}
                        </td>
                        <td class="p-3 text-slate-500">
                            {{ prod.volume }}
                        </td>
                        <td class="p-3 text-right font-bold">
                            {{ prod.qty_sold }}
                        </td>
                        <td
                            class="p-3 pr-4 text-right font-mono text-emerald-600"
                        >
                            {{ formatIDR(prod.revenue) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
