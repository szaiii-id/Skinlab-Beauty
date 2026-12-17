<script setup lang="ts">
import type { ReportData } from '@/lib/report-types';
defineProps<{
    data: ReportData;
}>();
</script>

<template>
    <div class="animate-in space-y-6 fade-in">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            <div
                class="rounded-2xl border border-gray-50 bg-white p-8 shadow-sm"
            >
                <h3 class="mb-4 font-bold text-gray-800">
                    Distribusi Profil Kulit
                </h3>
                <div class="space-y-4">
                    <div v-for="stat in data.skinStats" :key="stat.skin_type">
                        <div class="mb-1 flex justify-between text-sm">
                            <span class="text-gray-600">{{
                                stat.skin_type || 'Unspecified'
                            }}</span>
                            <span class="font-bold text-gray-800">{{
                                stat.count
                            }}</span>
                        </div>
                        <div
                            class="h-2 w-full overflow-hidden rounded-full bg-gray-100"
                        >
                            <div
                                class="h-full bg-rose-400"
                                :style="{
                                    width: `${(stat.count / (data.skinStats[0]?.count || 1)) * 100}%`,
                                }"
                            ></div>
                        </div>
                    </div>
                </div>
            </div>

            <div
                class="rounded-2xl border border-gray-50 bg-white p-8 shadow-sm"
            >
                <h3 class="mb-4 font-bold text-gray-800">
                    Keluhan Kulit Teratas
                </h3>
                <div class="flex flex-col gap-2">
                    <div
                        v-for="(count, concern) in data.topConcerns"
                        :key="concern"
                        class="flex items-center justify-between rounded-xl bg-gray-50 p-3"
                    >
                        <span class="text-sm font-medium text-gray-600">{{
                            concern
                        }}</span>
                        <span
                            class="rounded bg-white px-2 py-1 text-xs font-bold text-gray-800 shadow-sm"
                            >{{ count }} Cases</span
                        >
                    </div>
                </div>
            </div>

            <div
                class="rounded-2xl border border-gray-50 bg-white p-8 shadow-sm"
            >
                <h3 class="mb-4 font-bold text-gray-800">Lokasi Teratas</h3>
                <ul class="space-y-2">
                    <li
                        v-for="city in data.topCities"
                        :key="city.name"
                        class="flex justify-between border-b border-gray-50 p-2 text-sm last:border-0"
                    >
                        <span class="text-gray-600">{{ city.name }}</span>
                        <span class="font-bold text-gray-800"
                            >{{ city.total }} Users</span
                        >
                    </li>
                </ul>
            </div>
        </div>
    </div>
</template>
