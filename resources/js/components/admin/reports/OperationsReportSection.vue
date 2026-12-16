<script setup lang="ts">
import { formatDateTime as formatDate, formatIDR } from '@/lib/format';
import type { ReportData } from '@/lib/report-types';
import { AlertTriangle, ShieldAlert } from 'lucide-vue-next';

defineProps<{
    data: ReportData;
}>();
</script>

<template>
    <div class="animate-in space-y-6 fade-in">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div
                class="flex items-center gap-6 rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm"
            >
                <div class="rounded-full border border-rose-100 bg-rose-50 p-4">
                    <ShieldAlert class="h-8 w-8 text-rose-600" />
                </div>
                <div>
                    <p
                        class="mb-1 text-xs font-bold tracking-wider text-slate-500 uppercase"
                    >
                        Potential Revenue Loss (Cancelled)
                    </p>
                    <h2
                        class="text-3xl font-black tracking-tight text-brand-600"
                    >
                        {{ formatIDR(data.potentialLoss || 0) }}
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Value of orders cancelled in this period.
                    </p>
                </div>
            </div>

            <div
                class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm"
            >
                <h3
                    class="mb-6 flex items-center gap-2 font-bold text-slate-800"
                >
                    <AlertTriangle class="h-5 w-5 text-amber-500" />
                    Cancellation Reasons
                </h3>
                <div class="space-y-4">
                    <div
                        v-for="c in data.cancellations"
                        :key="c.reason"
                        class="flex items-center gap-3"
                    >
                        <div class="flex-1">
                            <div class="mb-1 flex justify-between text-sm">
                                <span
                                    class="font-bold text-slate-700 capitalize"
                                >
                                    {{
                                        c.reason
                                            ? c.reason.replace(/_/g, ' ')
                                            : 'No Reason'
                                    }}
                                </span>
                                <span class="font-bold text-slate-800"
                                    >{{ c.total }}x</span
                                >
                            </div>
                            <div
                                class="h-2 w-full overflow-hidden rounded-full bg-slate-100"
                            >
                                <div
                                    class="h-full bg-rose-500"
                                    style="width: 50%"
                                ></div>
                            </div>
                        </div>
                    </div>

                    <div
                        v-if="!data.cancellations?.length"
                        class="py-4 text-center text-sm text-slate-400 italic"
                    >
                        No cancellations recorded.
                    </div>
                </div>
            </div>
        </div>

        <div
            class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm"
        >
            <h3 class="mb-6 font-bold text-slate-800">
                Recent Product Returns
            </h3>
            <div class="overflow-x-auto">
                <table class="responsive-table w-full text-left text-sm">
                    <thead
                        class="border-b border-slate-100 bg-slate-50 text-xs font-bold text-slate-500 uppercase"
                    >
                        <tr>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Customer</th>
                            <th class="px-4 py-3">Reason</th>
                            <th class="px-4 py-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr
                            v-for="ret in data.returns"
                            :key="ret.id"
                            class="transition-colors hover:bg-slate-50"
                        >
                            <td
                                data-label="Date"
                                class="px-4 py-3 font-mono text-slate-600"
                            >
                                {{ formatDate(ret.created_at) }}
                            </td>
                            <td
                                data-label="Customer"
                                class="px-4 py-3 font-bold text-slate-800"
                            >
                                {{ ret.order?.user?.name || 'Guest' }}
                            </td>
                            <td
                                data-label="Reason"
                                class="px-4 py-3 text-slate-700"
                            >
                                {{ ret.reason }}
                            </td>
                            <td
                                data-label="Status"
                                class="px-4 py-3 text-center"
                            >
                                <span
                                    class="rounded border px-2 py-1 text-xs font-bold tracking-wide uppercase"
                                    :class="
                                        ret.status === 'approved'
                                            ? 'border-emerald-200 bg-emerald-100 text-emerald-700'
                                            : 'border-slate-200 bg-slate-100 text-slate-600'
                                    "
                                >
                                    {{ ret.status }}
                                </span>
                            </td>
                        </tr>
                        <tr v-if="!data.returns?.length">
                            <td
                                colspan="4"
                                class="p-8 text-center text-slate-400 italic"
                            >
                                No returns found in this period.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
