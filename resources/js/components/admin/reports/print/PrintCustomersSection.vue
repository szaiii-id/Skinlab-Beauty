<script setup lang="ts">
import type { ReportData } from '@/lib/report-types';
import { MapPin } from 'lucide-vue-next';

/**
 * 'customers' section of the printable sales report.
 * Extracted verbatim from pages/Admin/Reports/Print/SalesPrint.vue.
 */
defineProps<{
    data: ReportData;
}>();
</script>

<template>
    <div>
        <div
            class="mb-6 grid grid-cols-1 gap-6 sm:grid-cols-2 sm:gap-10 md:mb-8"
        >
            <div>
                <h3
                    class="mb-6 border-b pb-2 font-bold tracking-widest text-gray-800 uppercase"
                >
                    Analisis Profil Kulit
                </h3>
                <div class="space-y-4">
                    <div v-for="stat in data.skinStats" :key="stat.skin_type">
                        <div class="mb-1 flex justify-between text-sm">
                            <span class="font-bold text-gray-700">{{
                                stat.skin_type || 'Unspecified'
                            }}</span>
                            <span class="text-gray-500"
                                >{{ stat.count }} Users</span
                            >
                        </div>
                        <div
                            class="h-2 w-full overflow-hidden rounded-full bg-gray-100"
                        >
                            <div
                                class="h-full bg-brand-600"
                                :style="{
                                    width: `${(stat.count / (data.skinStats[0]?.count || 1)) * 100}%`,
                                }"
                            ></div>
                        </div>
                    </div>
                </div>
            </div>
            <div>
                <h3
                    class="mb-6 border-b pb-2 font-bold tracking-widest text-gray-800 uppercase"
                >
                    Marketing Insight: Top Concerns
                </h3>
                <div class="flex flex-wrap gap-3">
                    <div
                        v-for="(count, concern) in data.topConcerns"
                        :key="concern"
                        class="flex items-center gap-2 rounded-lg border border-gray-200 bg-gray-50 px-4 py-2"
                    >
                        <div class="h-2 w-2 rounded-full bg-brand-600"></div>
                        <span class="text-sm font-medium text-gray-700">{{
                            concern
                        }}</span>
                        <span class="ml-1 text-xs font-bold text-gray-400"
                            >({{ count }})</span
                        >
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-8 border-t border-gray-100 pt-8">
            <h3
                class="mb-4 flex items-center gap-2 font-bold tracking-widest text-gray-800 uppercase"
            >
                <MapPin class="h-4 w-4" /> Top Cities Distribution
            </h3>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-4">
                <div
                    v-for="city in data.topCities"
                    :key="city.name"
                    class="flex items-center justify-between rounded border border-gray-100 bg-white p-3 shadow-sm"
                >
                    <span class="truncate text-xs font-medium text-gray-600">{{
                        city.name
                    }}</span>
                    <span class="text-sm font-bold text-gray-800">{{
                        city.total
                    }}</span>
                </div>
            </div>
        </div>
    </div>
</template>
