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
                class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm"
            >
                <p
                    class="mb-2 text-xs font-bold tracking-widest text-gray-400 uppercase"
                >
                    Pendapatan Bersih
                </p>
                <p class="font-serif text-3xl text-brand-600">
                    {{ formatIDR(data.summary?.net_revenue || 0) }}
                </p>
                <p class="mt-1 text-xs text-gray-400">*Tidak termasuk ongkir</p>
            </div>
            <div
                class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm"
            >
                <p
                    class="mb-2 text-xs font-bold tracking-widest text-gray-400 uppercase"
                >
                    Transaksi
                </p>
                <p class="font-serif text-3xl text-gray-700">
                    {{ data.summary?.total_transactions || 0 }}
                </p>
            </div>
            <div
                class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm"
            >
                <p
                    class="mb-2 text-xs font-bold tracking-widest text-gray-400 uppercase"
                >
                    Rata-rata Nilai Pesanan
                </p>
                <p class="font-serif text-3xl text-brand-600">
                    {{ formatIDR(data.summary?.aov || 0) }}
                </p>
            </div>
            <div
                class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm"
            >
                <p
                    class="mb-2 text-xs font-bold tracking-widest text-gray-400 uppercase"
                >
                    Pendapatan Kotor
                </p>
                <p class="font-serif text-3xl text-gray-700">
                    {{ formatIDR(data.summary?.gross_revenue || 0) }}
                </p>
            </div>
        </div>

        <div class="mb-8">
            <h3
                class="mb-6 border-b border-gray-100 pb-4 text-lg font-bold tracking-widest text-gray-800 uppercase"
            >
                Top Revenue Generators
            </h3>
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="w-16 p-3 text-left">Peringkat</th>
                        <th class="p-3 text-left">Nama Produk</th>
                        <th class="p-3 text-left">Varian</th>
                        <th class="p-3 text-right">Terjual</th>
                        <th class="p-3 text-right">Kontribusi Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="(prod, i) in data.topProducts"
                        :key="i"
                        class="border-b border-gray-50"
                    >
                        <td
                            class="p-3 pl-4 font-serif text-lg text-gray-400 italic"
                        >
                            #{{ Number(i) + 1 }}
                        </td>
                        <td class="p-3 font-bold text-gray-800">
                            {{ prod.name }}
                        </td>
                        <td class="p-3 text-gray-500">
                            {{ prod.volume }}
                        </td>
                        <td class="p-3 text-right font-bold">
                            {{ prod.qty_sold }}
                        </td>
                        <td
                            class="p-3 pr-4 text-right font-mono text-brand-600"
                        >
                            {{ formatIDR(prod.revenue) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
