<script setup lang="ts">
import type { DashboardSummary, StockLogRow } from '@/lib/admin-types';
import { Link } from '@inertiajs/vue3';
import { ArrowRight, Package, Star } from 'lucide-vue-next';
import { computed } from 'vue';

/**
 * Right rail: live stock activity log and global rating card.
 * Extracted verbatim from pages/Admin/Dashboard.vue.
 */
const props = defineProps<{
    stockLog: StockLogRow[];
    summary: DashboardSummary;
}>();

const TYPE_LABELS: Record<string, string> = {
    IN: 'Stok masuk',
    OUT: 'Stok keluar',
    MATCH: 'Hasil opname',
};

const rating = computed(() => Number(props.summary.avg_rating) || 0);
</script>

<template>
    <div class="space-y-4">
        <div class="rounded-2xl border border-line bg-surface p-5 sm:p-6">
            <div class="mb-4 flex items-center justify-between gap-3">
                <h3
                    class="flex items-center gap-2 text-sm font-semibold text-ink"
                >
                    <Package class="h-4 w-4 text-ink-soft" aria-hidden="true" />
                    Aktivitas Stok
                </h3>
                <span
                    class="rounded-full bg-surface-warm px-2 py-0.5 text-xs font-medium text-ink-soft"
                >
                    Waktu nyata
                </span>
            </div>

            <ul class="space-y-3">
                <li
                    v-for="(log, i) in stockLog"
                    :key="i"
                    class="flex items-start gap-3"
                >
                    <span
                        class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-semibold"
                        :class="
                            log.type === 'IN'
                                ? 'bg-emerald-50 text-emerald-700'
                                : log.type === 'OUT'
                                  ? 'bg-brand-50 text-brand-700'
                                  : 'bg-gray-100 text-ink-soft'
                        "
                        aria-hidden="true"
                    >
                        {{
                            log.type === 'IN'
                                ? '+'
                                : log.type === 'OUT'
                                  ? '−'
                                  : '='
                        }}
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium text-ink">
                            {{ log.item }}
                        </p>
                        <p class="text-xs text-ink-soft">
                            {{ log.time }} ·
                            {{ TYPE_LABELS[log.type] ?? log.type }}
                            <template v-if="log.change !== 0">
                                ({{ Math.abs(log.change) }} pcs)
                            </template>
                        </p>
                    </div>
                </li>
            </ul>

            <p
                v-if="stockLog.length === 0"
                class="py-6 text-center text-sm text-ink-soft"
            >
                Belum ada pergerakan stok.
            </p>
        </div>

        <div class="rounded-2xl border border-line bg-surface p-5 sm:p-6">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p
                        class="text-xs font-semibold tracking-wide text-ink-soft uppercase"
                    >
                        Rating Keseluruhan
                    </p>
                    <p
                        class="mt-2 text-2xl font-semibold text-ink tabular-nums"
                    >
                        {{ rating.toFixed(1) }}
                    </p>
                    <div class="mt-1.5 flex items-center gap-0.5">
                        <Star
                            v-for="n in 5"
                            :key="n"
                            class="h-4 w-4"
                            :class="
                                n <= Math.round(rating)
                                    ? 'fill-amber-500 text-amber-500'
                                    : 'text-gray-300'
                            "
                            aria-hidden="true"
                        />
                        <span class="ml-2 text-xs text-ink-soft">
                            {{ summary.total_reviews }} ulasan
                        </span>
                    </div>
                </div>
                <span
                    class="rounded-lg bg-brand-50 p-2 text-brand-700"
                    aria-hidden="true"
                >
                    <Star class="h-5 w-5" />
                </span>
            </div>
            <Link
                :href="route('admin.reviews.index')"
                class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-brand-700 hover:text-brand-600"
            >
                Lihat ulasan
                <ArrowRight class="h-3 w-3" />
            </Link>
        </div>
    </div>
</template>
