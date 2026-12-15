<script setup lang="ts">
import { formatIDR } from '@/lib/format';
import type { ReportData } from '@/lib/report-types';
import { ShieldAlert } from 'lucide-vue-next';

/**
 * 'audit' section of the printable sales report.
 * Extracted verbatim from pages/Admin/Reports/Print/SalesPrint.vue.
 */
defineProps<{
    data: ReportData;
    formatDate: (dateString?: string | null) => string;
}>();
</script>

<template>
    <div class="space-y-8">
        <div class="mb-8 rounded-2xl bg-slate-800 p-6 text-white shadow-sm">
            <p
                class="mb-1 text-xs font-bold tracking-widest text-slate-400 uppercase opacity-70"
            >
                Inventory Loss (Opname)
            </p>
            <h2 class="font-serif text-4xl text-white">
                {{ formatIDR(data.opnameLoss || 0) }}
            </h2>
            <p class="mt-2 text-xs text-slate-400">
                Financial impact from missing stock (Physical &lt; System).
            </p>
        </div>

        <h3
            class="mb-4 flex items-center gap-2 border-b pb-2 font-bold tracking-widest text-slate-800 uppercase"
        >
            <ShieldAlert class="h-4 w-4" /> Security Audit: Banned/Flagged Users
        </h3>
        <table class="w-full border border-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="p-3 text-left">Date</th>
                    <th class="p-3 text-left">User Targeted</th>
                    <th class="p-3 text-left">Reason</th>
                    <th class="p-3 text-left">Requested By</th>
                    <th class="p-3 text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr
                    v-for="ban in data.bannedUsers"
                    :key="ban.id"
                    class="border-b border-slate-100"
                >
                    <td class="p-3 font-mono text-xs text-slate-500">
                        {{ formatDate(ban.created_at) }}
                    </td>
                    <td class="p-3 font-bold text-slate-800">
                        {{ ban.user?.name }}
                    </td>
                    <td class="p-3 text-brand-700">
                        {{ ban.reason }}
                    </td>
                    <td class="p-3 text-xs">
                        {{ ban.requester?.name || 'System' }}
                    </td>
                    <td class="p-3 text-center">
                        <span
                            class="rounded border px-2 py-1 text-[10px] font-bold uppercase"
                            :class="
                                ban.status === 'approved'
                                    ? 'border-brand-100 bg-brand-100 text-brand-700'
                                    : 'bg-slate-100 text-slate-600'
                            "
                        >
                            {{ ban.status }}
                        </span>
                    </td>
                </tr>
                <tr v-if="!data.bannedUsers || data.bannedUsers.length === 0">
                    <td
                        colspan="5"
                        class="p-8 text-center text-slate-400 italic"
                    >
                        No security incidents or ban requests found in this
                        period.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
