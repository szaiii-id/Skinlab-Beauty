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
            class="flex items-center justify-between rounded-2xl bg-gray-800 p-8 text-white shadow-xl"
        >
            <div>
                <p
                    class="text-xs font-bold tracking-widest text-gray-400 uppercase"
                >
                    Nilai Kehilangan Inventaris (Opname)
                </p>
                <h2 class="mt-2 text-2xl font-black tracking-tight md:text-3xl">
                    {{ formatIDR(data.opnameLoss || 0) }}
                </h2>
                <p class="mt-2 text-sm text-gray-500">
                    Selisih ditemukan saat pengecekan stok fisik.
                </p>
            </div>
            <Package class="h-16 w-16 text-gray-600 opacity-50" />
        </div>

        <div
            class="overflow-hidden rounded-2xl border border-gray-50 bg-white shadow-sm"
        >
            <div class="flex items-center gap-2 border-b border-gray-50 p-6">
                <ShieldAlert class="h-5 w-5 text-rose-500" />
                <h3 class="font-bold text-gray-800">
                    Audit Keamanan: Pengguna Diblokir
                </h3>
            </div>
            <table class="responsive-table w-full text-left text-sm">
                <thead
                    class="bg-gray-50 text-xs font-bold text-gray-500 uppercase"
                >
                    <tr>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Pengguna</th>
                        <th class="px-6 py-4">Alasan</th>
                        <th class="px-6 py-4">Diajukan Oleh</th>
                        <th class="px-6 py-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <tr
                        v-for="ban in data.bannedUsers"
                        :key="ban.id"
                        class="hover:bg-gray-50"
                    >
                        <td
                            data-label="Tanggal"
                            class="px-6 py-4 font-mono text-gray-500"
                        >
                            {{ ban.created_at }}
                        </td>
                        <td
                            data-label="Pengguna"
                            class="px-6 py-4 font-bold text-gray-800"
                        >
                            {{ ban.user?.name }}
                        </td>
                        <td data-label="Alasan" class="px-6 py-4 text-rose-600">
                            {{ ban.reason }}
                        </td>
                        <td
                            data-label="Diajukan Oleh"
                            class="px-6 py-4 text-gray-500"
                        >
                            {{ ban.requester?.name || 'System' }}
                        </td>
                        <td data-label="Status" class="px-6 py-4 text-center">
                            <span
                                class="rounded-md border px-2.5 py-1 text-xs font-bold tracking-wide uppercase"
                                :class="
                                    ban.status === 'approved'
                                        ? 'border-rose-200 bg-rose-100 text-rose-700'
                                        : 'border-gray-200 bg-gray-100 text-gray-600'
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
                            class="px-6 py-8 text-center text-gray-400 italic"
                        >
                            Tidak ada insiden keamanan ditemukan.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
