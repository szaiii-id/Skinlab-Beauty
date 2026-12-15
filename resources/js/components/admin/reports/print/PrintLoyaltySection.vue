<script setup lang="ts">
import { formatIDR } from '@/lib/format';
import type { ReportData } from '@/lib/report-types';
import { Heart } from 'lucide-vue-next';

/**
 * 'loyalty' section of the printable sales report.
 * Extracted verbatim from pages/Admin/Reports/Print/SalesPrint.vue.
 */
defineProps<{
    data: ReportData;
}>();
</script>

<template>
    <div>
        <div
            class="mb-8 rounded-2xl bg-gradient-to-r from-amber-200 to-yellow-400 p-8 text-amber-900 shadow-lg"
        >
            <div class="flex items-center justify-between">
                <div>
                    <p
                        class="text-sm font-bold tracking-widest uppercase opacity-70"
                    >
                        Exclusive Report
                    </p>
                    <h2 class="mt-1 font-serif text-3xl font-bold">
                        The Sultan List (Top Spenders)
                    </h2>
                    <p class="mt-2 text-sm font-medium">
                        Focus on retaining these high-value customers.
                    </p>
                </div>
                <Heart class="h-16 w-16 text-amber-900 opacity-20" />
            </div>
        </div>

        <table class="w-full text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="w-12 p-4 text-left text-slate-500">Rank</th>
                    <th class="p-4 text-left text-slate-500">
                        Customer Details
                    </th>
                    <th class="p-4 text-center text-slate-500">Frequency</th>
                    <th class="p-4 text-right text-slate-500">
                        Lifetime Value (Period)
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr
                    v-for="(user, i) in data.topSpenders"
                    :key="user.id"
                    class="border-b border-slate-50"
                >
                    <td class="p-4">
                        <div
                            class="flex h-8 w-8 items-center justify-center rounded-full border border-amber-200 bg-amber-100 text-xs font-bold text-amber-700"
                        >
                            {{ Number(i) + 1 }}
                        </div>
                    </td>
                    <td class="p-4">
                        <p class="text-base font-bold text-slate-800">
                            {{ user.name }}
                        </p>
                        <p class="text-xs text-slate-400">
                            {{ user.email }}
                        </p>
                    </td>
                    <td class="p-4 text-center font-bold text-slate-600">
                        {{ user.freq }}x Order
                    </td>
                    <td
                        class="p-4 text-right text-lg font-bold text-emerald-600"
                    >
                        {{ formatIDR(user.total_spent) }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
