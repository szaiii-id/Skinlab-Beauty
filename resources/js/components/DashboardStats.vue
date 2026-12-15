<script setup lang="ts">
import type { CustomerDashboardStats } from '@/lib/admin-types';
import { Link } from '@inertiajs/vue3';
import { CheckCircle2, ChevronRight, ScanFace, Ticket } from 'lucide-vue-next';

withDefaults(
    defineProps<{
        stats?: CustomerDashboardStats;
    }>(),
    {
        stats: () => ({
            points: 0,
            voucher_count: 0,
            skin_type: null,
            routine_progress: 0,
            routine_count: '0/0',
        }),
    },
);
</script>

<template>
    <div
        class="scrollbar-hide -mx-4 mb-6 flex snap-x snap-mandatory gap-4 overflow-x-auto px-4 pb-4 md:mx-0 md:mb-8 md:grid md:grid-cols-3 md:gap-6 md:overflow-visible md:px-0 md:pb-0"
    >
        <div
            class="group flex h-full min-w-[85%] snap-center flex-col justify-between rounded-2xl border border-gray-100 bg-white p-5 shadow-[0_2px_8px_-2px_rgba(0,0,0,0.05)] transition-all duration-300 hover:border-blue-100 hover:shadow-lg hover:shadow-blue-100/50 sm:min-w-[300px] md:min-w-0 md:p-6"
        >
            <div>
                <div class="mb-4 flex items-start justify-between">
                    <div
                        class="rounded-xl bg-blue-50 p-3 text-blue-600 shadow-sm transition-transform duration-300 group-hover:scale-110"
                    >
                        <ScanFace class="h-6 w-6" />
                    </div>
                    <span
                        v-if="stats.skin_type"
                        class="rounded-full bg-blue-100 px-2.5 py-1 text-[10px] font-bold tracking-wide text-blue-700 uppercase"
                    >
                        Detected
                    </span>
                </div>
                <div>
                    <p
                        class="mb-1 text-[10px] font-bold tracking-wider text-gray-400 uppercase md:text-xs"
                    >
                        Skin Condition
                    </p>
                    <h3
                        class="truncate text-lg font-bold tracking-tight text-gray-900 md:text-xl"
                        :title="stats.skin_type || 'Not Analyzed'"
                    >
                        {{ stats.skin_type || 'Not Analyzed' }}
                    </h3>
                </div>
            </div>

            <Link
                href="/skin-analysis"
                class="mt-4 inline-flex items-center text-sm font-bold text-blue-600 transition-colors duration-200 group-hover:translate-x-1 hover:text-blue-700 md:mt-6"
            >
                {{ stats.skin_type ? 'Details & Products' : 'Start Analysis' }}
                <ChevronRight class="ml-1 h-4 w-4 stroke-[3]" />
            </Link>
        </div>

        <div
            class="group flex h-full min-w-[85%] snap-center flex-col justify-between rounded-2xl border border-gray-100 bg-white p-5 shadow-[0_2px_8px_-2px_rgba(0,0,0,0.05)] transition-all duration-300 hover:border-green-100 hover:shadow-lg hover:shadow-green-100/50 sm:min-w-[300px] md:min-w-0 md:p-6"
        >
            <div>
                <div class="mb-4 flex items-start justify-between">
                    <div
                        class="rounded-xl bg-green-50 p-3 text-green-600 shadow-sm transition-transform duration-300 group-hover:scale-110"
                    >
                        <CheckCircle2 class="h-6 w-6" />
                    </div>
                    <div class="text-right">
                        <span
                            class="text-xl font-bold tracking-tight text-gray-900 md:text-2xl"
                            >{{ stats.routine_progress }}%</span
                        >
                    </div>
                </div>
                <div>
                    <p
                        class="mb-2 text-[10px] font-bold tracking-wider text-gray-400 uppercase md:text-xs"
                    >
                        Daily Progress
                    </p>
                    <div
                        class="mb-1 h-2.5 w-full overflow-hidden rounded-full bg-gray-100"
                    >
                        <div
                            class="h-full rounded-full bg-gradient-to-r from-green-400 to-emerald-500 shadow-[0_0_10px_rgba(16,185,129,0.4)] transition-all duration-1000 ease-out"
                            :style="{ width: stats.routine_progress + '%' }"
                        ></div>
                    </div>
                </div>
            </div>

            <Link
                href="/my-routine"
                class="mt-4 inline-flex items-center text-sm font-bold text-green-600 transition-colors duration-200 group-hover:translate-x-1 hover:text-green-700 md:mt-6"
            >
                Continue Checklist ({{ stats.routine_count }})
                <ChevronRight class="ml-1 h-4 w-4 stroke-[3]" />
            </Link>
        </div>

        <div
            class="group flex h-full min-w-[85%] snap-center flex-col justify-between rounded-2xl border border-gray-100 bg-white p-5 shadow-[0_2px_8px_-2px_rgba(0,0,0,0.05)] transition-all duration-300 hover:border-purple-100 hover:shadow-lg hover:shadow-purple-100/50 sm:min-w-[300px] md:min-w-0 md:p-6"
        >
            <div>
                <div class="mb-4 flex items-start justify-between">
                    <div
                        class="rounded-xl bg-purple-50 p-3 text-purple-600 shadow-sm transition-transform duration-300 group-hover:scale-110"
                    >
                        <Ticket class="h-6 w-6" />
                    </div>
                    <span
                        class="rounded-full bg-purple-100 px-2.5 py-1 text-[10px] font-bold tracking-wide text-purple-700 uppercase"
                    >
                        {{ stats.voucher_count }} Active
                    </span>
                </div>
                <div>
                    <p
                        class="mb-1 text-[10px] font-bold tracking-wider text-gray-400 uppercase md:text-xs"
                    >
                        Voucher Wallet
                    </p>
                    <h3
                        class="text-lg font-bold tracking-tight text-gray-900 md:text-xl"
                    >
                        {{ stats.voucher_count }} Vouchers Available
                    </h3>
                </div>
            </div>

            <Link
                href="/rewards"
                class="mt-4 inline-flex items-center text-sm font-bold text-purple-600 transition-colors duration-200 group-hover:translate-x-1 hover:text-purple-700 md:mt-6"
            >
                View Reward Catalog
                <ChevronRight class="ml-1 h-4 w-4 stroke-[3]" />
            </Link>
        </div>
    </div>
</template>

<style scoped>
/* Utility untuk menyembunyikan scrollbar tapi tetap bisa di-scroll */
.scrollbar-hide::-webkit-scrollbar {
    display: none;
}
.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
