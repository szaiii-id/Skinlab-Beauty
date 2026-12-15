<script setup lang="ts">
import { formatIDR } from '@/lib/format';
import type { ReportData } from '@/lib/report-types';
import { Crown } from 'lucide-vue-next';

defineProps<{
    data: ReportData;
}>();
</script>

<template>
    <div class="animate-in space-y-6 fade-in">
        <div
            class="rounded-[2rem] bg-gradient-to-r from-rose-500 to-pink-600 p-8 text-white shadow-lg"
        >
            <div class="mb-6 flex items-center justify-between">
                <h3 class="flex items-center gap-2 text-xl font-bold">
                    <Crown class="h-6 w-6" /> The Sultan List (Top Spenders)
                </h3>
                <p class="text-sm opacity-80">High Value Customers Analysis</p>
            </div>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div
                    v-for="(user, i) in data.topSpenders"
                    :key="user.id"
                    class="flex items-center justify-between rounded-xl border border-white/10 bg-white/10 p-4 backdrop-blur-sm transition-colors hover:bg-white/20"
                >
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-8 w-8 items-center justify-center rounded-full bg-white/20 text-xs font-bold"
                        >
                            {{ Number(i) + 1 }}
                        </div>
                        <div>
                            <p class="text-sm font-bold">
                                {{ user.name }}
                            </p>
                            <p class="text-xs opacity-70">
                                {{ user.freq }}x Orders
                            </p>
                        </div>
                    </div>
                    <span class="font-bold text-amber-300">{{
                        formatIDR(user.total_spent)
                    }}</span>
                </div>
            </div>
        </div>
    </div>
</template>
