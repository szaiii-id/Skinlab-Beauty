<script setup lang="ts">
import { formatIDR } from '@/lib/format';
import type { ReportData } from '@/lib/report-types';

/**
 * Page-2 sales audit table of the printable sales report.
 * Extracted verbatim from pages/Admin/Reports/Print/SalesPrint.vue.
 */
defineProps<{
    data: ReportData;
    formatDate: (dateString?: string | null) => string;
}>();
</script>

<template>
    <table class="w-full border-collapse border border-slate-300 text-xs">
        <thead class="bg-slate-100 print:bg-slate-200">
            <tr>
                <th
                    class="w-24 border border-slate-300 px-3 py-2 text-left font-bold"
                >
                    Date
                </th>
                <th
                    class="border border-slate-300 px-3 py-2 text-left font-bold"
                >
                    Invoice #
                </th>
                <th
                    class="border border-slate-300 px-3 py-2 text-left font-bold"
                >
                    Customer
                </th>
                <th
                    class="border border-slate-300 px-3 py-2 text-right font-bold"
                >
                    Total
                </th>
                <th
                    class="border border-slate-300 px-3 py-2 text-center font-bold"
                >
                    Method
                </th>
            </tr>
        </thead>
        <tbody>
            <tr
                v-for="order in data.detailedTransactions"
                :key="order.id"
                class="odd:bg-white even:bg-slate-50"
            >
                <td
                    class="border border-slate-300 px-3 py-2 font-mono text-slate-600"
                >
                    {{ formatDate(order.created_at) }}
                </td>
                <td
                    class="border border-slate-300 px-3 py-2 font-bold text-slate-800"
                >
                    {{ order.order_number }}
                </td>
                <td class="border border-slate-300 px-3 py-2">
                    {{ order.user?.name || 'Guest' }}
                </td>
                <td
                    class="border border-slate-300 px-3 py-2 text-right font-mono"
                >
                    {{ formatIDR(order.total_amount) }}
                </td>
                <td class="border border-slate-300 px-3 py-2 text-center">
                    <span
                        class="rounded-sm border px-2 py-0.5 text-[10px] font-bold uppercase"
                        :class="
                            ['cod', 'cash'].includes(order.payment_method)
                                ? 'border-orange-200 bg-orange-100 text-orange-800'
                                : 'border-blue-200 bg-blue-100 text-blue-800'
                        "
                    >
                        {{ order.payment_method || 'Online' }}
                    </span>
                </td>
            </tr>
        </tbody>
    </table>
</template>
