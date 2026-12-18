<script setup lang="ts">
import type { ReportData } from '@/lib/report-types';

/**
 * Page-2 inventory audit table of the printable sales report.
 * Extracted verbatim from pages/Admin/Reports/Print/SalesPrint.vue.
 */
defineProps<{
    data: ReportData;
}>();
</script>

<template>
    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-gray-300 text-xs">
            <thead class="bg-gray-100 print:bg-gray-200">
                <tr>
                    <th class="w-24 border border-gray-300 px-3 py-2 text-left">
                        Date Time
                    </th>
                    <th class="w-32 border border-gray-300 px-3 py-2 text-left">
                        Sku
                    </th>
                    <th class="border border-gray-300 px-3 py-2 text-left">
                        Item Details
                    </th>
                    <th
                        class="w-20 border border-gray-300 px-3 py-2 text-center"
                    >
                        Type
                    </th>
                    <th
                        class="w-16 border border-gray-300 px-3 py-2 text-right"
                    >
                        Change
                    </th>
                    <th
                        class="w-16 border border-gray-300 px-3 py-2 text-right"
                    >
                        Stock
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr
                    v-for="(log, i) in data.mutations"
                    :key="i"
                    class="odd:bg-white even:bg-gray-50"
                >
                    <td
                        class="border border-gray-300 px-3 py-2 font-mono text-gray-500"
                    >
                        {{ log.date }}
                    </td>
                    <td
                        class="border border-gray-300 px-3 py-2 font-bold text-gray-700"
                    >
                        {{ log.ref }}
                    </td>
                    <td class="border border-gray-300 px-3 py-2 text-gray-600">
                        {{ log.item }}
                    </td>

                    <td class="border border-gray-300 px-3 py-2 text-center">
                        <span
                            class="rounded border px-2 py-0.5 text-xs font-bold uppercase"
                            :class="{
                                'border-emerald-200 bg-emerald-100 text-emerald-800':
                                    log.type === 'IN',
                                'border-brand-100 bg-brand-100 text-brand-700':
                                    log.type === 'OUT',
                                'text-brand-800 border-brand-200 bg-brand-100':
                                    log.type === 'MATCH',
                            }"
                        >
                            {{ log.type }}
                        </span>
                    </td>

                    <td
                        class="border border-gray-300 px-3 py-2 text-right font-mono font-bold"
                        :class="{
                            'text-emerald-600': log.type === 'IN',
                            'text-brand-700': log.type === 'OUT',
                            'text-brand-600': log.type === 'MATCH',
                        }"
                    >
                        {{ log.change }}
                    </td>

                    <td
                        class="border border-gray-300 px-3 py-2 text-right font-mono text-gray-500"
                    >
                        {{ log.current_stock }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
