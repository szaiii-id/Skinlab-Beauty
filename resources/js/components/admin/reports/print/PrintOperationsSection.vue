<script setup lang="ts">
import { formatIDR } from '@/lib/format';
import type { ReportData } from '@/lib/report-types';

/**
 * 'operations' section of the printable sales report.
 * Extracted verbatim from pages/Admin/Reports/Print/SalesPrint.vue.
 */
defineProps<{
    data: ReportData;
    formatDate: (dateString?: string | null) => string;
}>();
</script>

<template>
    <div class="space-y-8">
        <div
            class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-8 md:mb-8"
        >
            <div
                class="rounded-2xl border border-red-100 bg-red-50 p-6 text-red-900"
            >
                <p
                    class="mb-1 text-xs font-bold tracking-widest uppercase opacity-70"
                >
                    Opportunity Loss
                </p>
                <h2 class="font-serif text-4xl">
                    {{ formatIDR(data.potentialLoss || 0) }}
                </h2>
                <p class="mt-2 text-xs opacity-70">
                    Pendapatan hilang akibat pembatalan.
                </p>
            </div>
        </div>

        <h3
            class="mb-4 border-b pb-2 font-bold tracking-widest text-gray-800 uppercase"
        >
            Cancellation Reasons
        </h3>
        <div class="overflow-x-auto">
            <table class="mb-8 w-full border border-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3 text-left">Alasan</th>
                        <th class="p-3 text-right">Jumlah Kejadian</th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="c in data.cancellations"
                        :key="c.reason"
                        class="border-b border-gray-100"
                    >
                        <td class="p-3 font-medium text-gray-700 capitalize">
                            {{
                                c.reason
                                    ? c.reason.replace(/_/g, ' ')
                                    : 'No Reason'
                            }}
                        </td>
                        <td class="p-3 text-right font-bold">{{ c.total }}x</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h3
            class="mb-4 border-b pb-2 font-bold tracking-widest text-gray-800 uppercase"
        >
            Product Returns
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full border border-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3 text-left">Tanggal</th>
                        <th class="p-3 text-left">Pelanggan</th>
                        <th class="p-3 text-left">Alasan</th>
                        <th class="p-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="ret in data.returns"
                        :key="ret.id"
                        class="border-b border-gray-100"
                    >
                        <td class="p-3 text-gray-500">
                            {{ formatDate(ret.created_at) }}
                        </td>
                        <td class="p-3 font-bold">
                            {{ ret.order?.user?.name || 'Guest' }}
                        </td>
                        <td class="p-3">{{ ret.reason }}</td>
                        <td class="p-3 text-center text-xs font-bold uppercase">
                            {{ ret.status }}
                        </td>
                    </tr>
                    <tr v-if="!data.returns || data.returns.length === 0">
                        <td
                            colspan="4"
                            class="p-4 text-center text-gray-400 italic"
                        >
                            Tidak ada pengembalian pada periode ini.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
