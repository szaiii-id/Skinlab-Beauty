<script setup lang="ts">
import { formatIDR } from '@/lib/format';
import type { ReportData } from '@/lib/report-types';
import { Package, ShieldAlert } from 'lucide-vue-next';

defineProps<{
    data: ReportData;
}>();
</script>

<template>
    <div class="animate-in space-y-6 fade-in">
        <div
            class="flex items-center justify-between rounded-[2rem] bg-slate-800 p-8 text-white shadow-xl"
        >
            <div>
                <p
                    class="text-xs font-bold tracking-widest text-slate-400 uppercase"
                >
                    Inventory Loss Value (Opname)
                </p>
                <h2 class="mt-2 text-2xl font-black tracking-tight md:text-3xl">
                    {{ formatIDR(data.opnameLoss || 0) }}
                </h2>
                <p class="mt-2 text-sm text-slate-500">
                    Discrepancy found during physical stock check.
                </p>
            </div>
            <Package class="h-16 w-16 text-slate-600 opacity-50" />
        </div>

        <div
            class="overflow-hidden rounded-[2rem] border border-slate-50 bg-white shadow-sm"
        >
            <div class="flex items-center gap-2 border-b border-slate-50 p-6">
                <ShieldAlert class="h-5 w-5 text-rose-500" />
                <h3 class="font-bold text-slate-800">
                    Security Audit: Banned Users
                </h3>
            </div>
            <table class="responsive-table w-full text-left text-sm">
                <thead
                    class="bg-slate-50 text-xs font-bold text-slate-500 uppercase"
                >
                    <tr>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">User</th>
                        <th class="px-6 py-4">Reason</th>
                        <th class="px-6 py-4">Requested By</th>
                        <th class="px-6 py-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <tr
                        v-for="ban in data.bannedUsers"
                        :key="ban.id"
                        class="hover:bg-slate-50"
                    >
                        <td
                            data-label="Date"
                            class="px-6 py-4 font-mono text-slate-500"
                        >
                            {{ ban.created_at }}
                        </td>
                        <td
                            data-label="User"
                            class="px-6 py-4 font-bold text-slate-800"
                        >
                            {{ ban.user?.name }}
                        </td>
                        <td data-label="Reason" class="px-6 py-4 text-rose-600">
                            {{ ban.reason }}
                        </td>
                        <td
                            data-label="Requested By"
                            class="px-6 py-4 text-slate-500"
                        >
                            {{ ban.requester?.name || 'System' }}
                        </td>
                        <td data-label="Status" class="px-6 py-4 text-center">
                            <span
                                class="rounded-md border px-2.5 py-1 text-xs font-bold tracking-wide uppercase"
                                :class="
                                    ban.status === 'approved'
                                        ? 'border-rose-200 bg-rose-100 text-rose-700'
                                        : 'border-slate-200 bg-slate-100 text-slate-600'
                                "
                            >
                                {{ ban.status }}
                            </span>
                        </td>
                    </tr>
                    <tr
                        v-if="
                            !data.bannedUsers || data.bannedUsers.length === 0
                        "
                    >
                        <td
                            colspan="5"
                            class="px-6 py-8 text-center text-slate-400 italic"
                        >
                            No security incidents found.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
