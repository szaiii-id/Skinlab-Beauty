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
        <div class="mb-8 rounded-2xl bg-gray-800 p-6 text-white shadow-sm">
            <p
                class="mb-1 text-xs font-bold tracking-widest text-gray-400 uppercase opacity-70"
            >
                Kehilangan Inventaris (Opname)
            </p>
            <h2 class="font-serif text-4xl text-white">
                {{ formatIDR(data.opnameLoss || 0) }}
            </h2>
            <p class="mt-2 text-xs text-gray-400">
                Dampak finansial dari stok hilang (Fisik &lt; Sistem).
            </p>
        </div>

        <h3
            class="mb-4 flex items-center gap-2 border-b pb-2 font-bold tracking-widest text-gray-800 uppercase"
        >
            <ShieldAlert class="h-4 w-4" /> Audit Keamanan: Pengguna
            Diblokir/Ditandai
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full border border-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3 text-left">Tanggal</th>
                        <th class="p-3 text-left">Pengguna Target</th>
                        <th class="p-3 text-left">Alasan</th>
                        <th class="p-3 text-left">Diajukan Oleh</th>
                        <th class="p-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="ban in data.bannedUsers"
                        :key="ban.id"
                        class="border-b border-gray-100"
                    >
                        <td class="p-3 font-mono text-xs text-gray-500">
                            {{ formatDate(ban.created_at) }}
                        </td>
                        <td class="p-3 font-bold text-gray-800">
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
                                class="rounded border px-2 py-1 text-xs font-bold uppercase"
                                :class="
                                    ban.status === 'approved'
                                        ? 'border-brand-100 bg-brand-100 text-brand-700'
                                        : 'bg-gray-100 text-gray-600'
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
                            class="p-8 text-center text-gray-400 italic"
                        >
                            No security incidents or ban requests found in this
                            period.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
