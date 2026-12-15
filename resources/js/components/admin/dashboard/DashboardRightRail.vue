<script setup lang="ts">
import type { DashboardSummary, StockLogRow } from '@/lib/admin-types';
import { Link, Package, Star } from 'lucide-vue-next';

/**
 * Right rail: live stock activity log and global rating card.
 * Extracted verbatim from pages/Admin/Dashboard.vue.
 */
defineProps<{
    stockLog: StockLogRow[];
    summary: DashboardSummary;
}>();
</script>

<template>
    <div class="space-y-8">
        <div
            class="h-fit rounded-[2rem] border border-slate-100 bg-white p-6 shadow-sm"
        >
            <div class="mb-6 flex items-center justify-between">
                <h3 class="flex items-center gap-2 font-bold text-slate-800">
                    <Package class="h-4 w-4 text-slate-400" /> Live Stock
                    Activity
                </h3>
                <span
                    class="rounded bg-slate-100 px-2 py-1 text-[10px] font-bold text-slate-500"
                    >REALTIME</span
                >
            </div>
            <div class="space-y-0">
                <div
                    v-for="(log, i) in stockLog"
                    :key="i"
                    class="group relative flex gap-4 pb-6 last:pb-0"
                >
                    <div
                        v-if="i !== stockLog.length - 1"
                        class="absolute top-8 bottom-0 left-[19px] w-0.5 bg-slate-100 transition group-hover:bg-slate-200"
                    ></div>

                    <div
                        class="z-10 flex h-10 w-10 shrink-0 items-center justify-center rounded-full border-2 bg-white transition-all group-hover:scale-110"
                        :class="{
                            'border-emerald-100 text-emerald-600':
                                log.type === 'IN',
                            'border-brand-100 text-brand-700':
                                log.type === 'OUT',
                            'border-blue-100 text-blue-600':
                                log.type === 'MATCH',
                        }"
                    >
                        <span class="text-[10px] font-black">{{
                            log.type === 'MATCH'
                                ? '='
                                : log.type === 'IN'
                                  ? '+'
                                  : '-'
                        }}</span>
                    </div>

                    <div>
                        <p class="font-mono text-[10px] text-slate-400">
                            {{ log.time }}
                        </p>
                        <p
                            class="mt-0.5 text-sm leading-tight font-bold text-slate-700"
                        >
                            {{ log.item }}
                        </p>
                        <p
                            class="mt-1 text-[10px] font-bold tracking-wide uppercase"
                            :class="{
                                'text-emerald-600': log.type === 'IN',
                                'text-brand-700': log.type === 'OUT',
                                'text-blue-600': log.type === 'MATCH',
                            }"
                        >
                            {{ log.type }}
                            {{
                                log.change !== 0
                                    ? Math.abs(log.change) + ' pcs'
                                    : '(Opname Verified)'
                            }}
                        </p>
                    </div>
                </div>
                <div
                    v-if="stockLog.length === 0"
                    class="py-8 text-center text-sm text-slate-400 italic"
                >
                    No stock movement recorded recently.
                </div>
            </div>
        </div>

        <div
            class="rounded-[2rem] bg-gradient-to-br from-slate-800 to-slate-900 p-6 text-white shadow-lg"
        >
            <div class="flex items-start justify-between">
                <div>
                    <p
                        class="text-[10px] font-bold tracking-widest uppercase opacity-60"
                    >
                        Global Rating
                    </p>
                    <h3 class="mt-2 text-4xl font-black">
                        {{ summary.avg_rating }}
                    </h3>
                    <div class="mt-2 flex gap-1 text-yellow-400">
                        <Star
                            v-for="n in 5"
                            :key="n"
                            class="h-4 w-4"
                            :class="
                                n <= Math.round(Number(summary.avg_rating))
                                    ? 'fill-current'
                                    : 'opacity-30'
                            "
                        />
                    </div>
                </div>
                <div class="rounded-full bg-white/10 p-3 backdrop-blur-sm">
                    <Star class="h-6 w-6 text-yellow-400" />
                </div>
            </div>
            <Link
                :href="route('admin.reviews.index')"
                class="mt-6 block w-full rounded-xl bg-white/10 py-2 text-center text-xs font-bold transition hover:bg-white/20"
            >
                Read Reviews
            </Link>
        </div>
    </div>
</template>
