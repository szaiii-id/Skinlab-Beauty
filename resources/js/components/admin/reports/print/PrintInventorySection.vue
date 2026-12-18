<script setup lang="ts">
import { formatIDR } from '@/lib/format';
import type { ReportData } from '@/lib/report-types';
import { AlertTriangle, Package, ShieldAlert } from 'lucide-vue-next';

/**
 * 'inventory' section of the printable sales report.
 * Extracted verbatim from pages/Admin/Reports/Print/SalesPrint.vue.
 */
defineProps<{
    data: ReportData;
}>();
</script>

<template>
    <div>
        <div
            class="mb-6 rounded-2xl bg-gray-800 p-5 text-white shadow-lg sm:p-8 md:mb-8"
        >
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p
                        class="mb-1 text-sm font-bold tracking-widest text-gray-400 uppercase"
                    >
                        Total Asset Valuation (Gudang)
                    </p>
                    <h2
                        class="font-serif text-3xl tracking-tight sm:text-4xl md:text-5xl"
                    >
                        {{ formatIDR(data.assetValue || 0) }}
                    </h2>
                    <p class="mt-2 text-sm text-gray-400">
                        Total nilai dari
                        {{ data.totalStockCount }} item fisik.
                    </p>
                </div>
                <Package
                    class="h-10 w-10 shrink-0 text-gray-600 opacity-50 sm:h-16 sm:w-16"
                />
            </div>
        </div>

        <div
            class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-8 md:mb-12"
        >
            <div class="overflow-hidden rounded-2xl border border-gray-200">
                <div class="border-b border-gray-100 bg-gray-50 px-6 py-4">
                    <h3
                        class="flex items-center gap-2 text-xs font-bold tracking-wide text-gray-700 uppercase"
                    >
                        <ShieldAlert class="h-4 w-4 text-gray-500" />
                        Dead Stock (Slow Moving > 50 Qty)
                    </h3>
                </div>
                <div class="bg-white p-6">
                    <div v-if="data.deadStockItems?.length > 0">
                        <table class="w-full text-xs">
                            <tr
                                v-for="item in data.deadStockItems.slice(0, 5)"
                                :key="item.sku"
                                class="border-b border-gray-50 last:border-0"
                            >
                                <td class="py-2 text-gray-600">
                                    {{ item.name }}
                                </td>
                                <td class="py-2 text-right font-bold">
                                    {{ item.stock }} pcs
                                </td>
                                <td class="py-2 text-right text-gray-400">
                                    {{ formatIDR(item.value) }}
                                </td>
                            </tr>
                        </table>
                        <p class="mt-2 text-center text-xs text-gray-400">
                            Recommended Action: Discount / Bundle
                        </p>
                    </div>
                    <p
                        v-else
                        class="py-4 text-center text-sm text-gray-400 italic"
                    >
                        Perputaran inventaris sehat.
                    </p>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-brand-100">
                <div class="border-b border-brand-100 bg-brand-50 px-6 py-4">
                    <h3
                        class="flex items-center gap-2 text-xs font-bold tracking-wide text-brand-700 uppercase"
                    >
                        <AlertTriangle class="h-4 w-4" /> Urgent Restock (Low
                        Stock &lt; 10)
                    </h3>
                </div>
                <div class="bg-white p-6">
                    <div v-if="data.lowStockItems?.length > 0">
                        <div class="flex flex-wrap gap-2">
                            <span
                                v-for="item in data.lowStockItems"
                                :key="item.sku"
                                class="rounded border border-brand-100 bg-white px-2 py-1 text-xs font-bold text-brand-700 shadow-sm"
                            >
                                {{ item.name }} ({{ item.stock }})
                            </span>
                        </div>
                    </div>
                    <p
                        v-else
                        class="py-4 text-center text-sm text-gray-400 italic"
                    >
                        Level stok mencukupi.
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>
