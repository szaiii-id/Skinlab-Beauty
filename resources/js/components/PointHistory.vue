<script setup lang="ts">
import type { PointHistoryRow } from '@/lib/reward-types';
import { ArrowDownLeft, ArrowUpRight, Clock, Wallet } from 'lucide-vue-next';

withDefaults(
    defineProps<{
        history?: PointHistoryRow[];
    }>(),
    { history: () => [] },
);
</script>

<template>
    <div
        v-if="history.length > 0"
        class="animate-fade-in overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm"
    >
        <div
            class="border-b border-gray-100 bg-gray-50 px-5 py-3 text-xs font-bold tracking-wider text-gray-400 uppercase"
        >
            Last Transactions
        </div>

        <div
            v-for="(log, index) in history"
            :key="index"
            class="flex items-center justify-between border-b border-gray-50 p-5 transition-colors last:border-0 hover:bg-gray-50/50"
        >
            <div class="flex items-center gap-4">
                <div
                    :class="
                        log.is_positive
                            ? 'bg-emerald-100 text-emerald-600'
                            : 'bg-brand-100 text-brand-600'
                    "
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full shadow-sm"
                >
                    <component
                        :is="log.is_positive ? ArrowUpRight : ArrowDownLeft"
                        class="h-5 w-5"
                    />
                </div>
                <div>
                    <p class="mb-0.5 text-sm font-bold text-gray-900">
                        {{ log.description }}
                    </p>
                    <p
                        class="flex w-fit items-center gap-1 rounded bg-gray-50 px-2 py-0.5 text-xs font-medium text-gray-400"
                    >
                        <Clock class="h-3 w-3" /> {{ log.date }}
                    </p>
                </div>
            </div>

            <span
                :class="log.is_positive ? 'text-emerald-600' : 'text-brand-600'"
                class="text-lg font-black tracking-tight"
            >
                {{ log.is_positive ? '+' : '' }}{{ log.amount }}
            </span>
        </div>
    </div>

    <div
        v-else
        class="rounded-2xl border-2 border-dashed border-gray-200 bg-gray-50/50 py-24 text-center"
    >
        <div
            class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-white shadow-sm"
        >
            <Wallet class="h-8 w-8 text-gray-300" />
        </div>
        <h3 class="font-bold text-gray-900">Belum ada riwayat</h3>
        <p class="mt-1 text-sm text-gray-500">
            Riwayat transaksimu akan muncul di sini.
        </p>
    </div>
</template>

<style scoped>
.animate-fade-in {
    animation: fadeIn 0.5s ease-out;
}
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
