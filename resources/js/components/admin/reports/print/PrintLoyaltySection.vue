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
            class="mb-6 rounded-2xl bg-amber-200 p-5 text-amber-900 shadow-lg sm:p-8 md:mb-8"
        >
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p
                        class="text-sm font-bold tracking-widest uppercase opacity-70"
                    >
                        Laporan Eksklusif
                    </p>
                    <h2 class="mt-1 font-serif text-2xl font-bold sm:text-3xl">
                        Daftar Sultan (Pembelanja Teratas)
                    </h2>
                    <p class="mt-2 text-sm font-medium">
                        Fokus mempertahankan pelanggan bernilai tinggi ini.
                    </p>
                </div>
                <Heart
                    class="h-10 w-10 shrink-0 text-amber-900 opacity-20 sm:h-16 sm:w-16"
                />
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="w-12 p-4 text-left text-gray-500">
                            Peringkat
                        </th>
                        <th class="p-4 text-left text-gray-500">
                            Detail Pelanggan
                        </th>
                        <th class="p-4 text-center text-gray-500">Frekuensi</th>
                        <th class="p-4 text-right text-gray-500">
                            Lifetime Value (Period)
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="(user, i) in data.topSpenders"
                        :key="user.id"
                        class="border-b border-gray-50"
                    >
                        <td class="p-4">
                            <div
                                class="flex h-8 w-8 items-center justify-center rounded-full border border-amber-200 bg-amber-100 text-xs font-bold text-amber-700"
                            >
                                {{ Number(i) + 1 }}
                            </div>
                        </td>
                        <td class="p-4">
                            <p class="text-base font-bold text-gray-800">
                                {{ user.name }}
                            </p>
                            <p class="text-xs text-gray-400">
                                {{ user.email }}
                            </p>
                        </td>
                        <td class="p-4 text-center font-bold text-gray-600">
                            {{ user.freq }}x Order
                        </td>
                        <td
                            class="p-4 text-right text-lg font-bold text-brand-600"
                        >
                            {{ formatIDR(user.total_spent) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
