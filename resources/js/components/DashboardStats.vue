<script setup lang="ts">
import type { CustomerDashboardStats } from '@/lib/admin-types';
import { skinTypeLabel } from '@/lib/skin-types';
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
    <div class="mb-6 grid grid-cols-1 gap-4 md:mb-8 md:grid-cols-3 md:gap-6">
        <div
            class="flex h-full flex-col justify-between rounded-2xl border border-line bg-surface p-5 shadow-card md:p-6"
        >
            <div>
                <div class="mb-4 flex items-start justify-between gap-3">
                    <div class="rounded-xl bg-brand-50 p-2.5 text-brand-700">
                        <ScanFace class="h-5 w-5" />
                    </div>
                    <span
                        v-if="stats.skin_type"
                        class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-800"
                    >
                        Terdeteksi
                    </span>
                </div>
                <p
                    class="mb-1 text-xs font-semibold tracking-wide text-ink-soft uppercase"
                >
                    Kondisi Kulit
                </p>
                <h3
                    class="truncate text-lg font-semibold text-ink"
                    :title="skinTypeLabel(stats.skin_type)"
                >
                    {{ skinTypeLabel(stats.skin_type) }}
                </h3>
            </div>

            <Link
                href="/skin-analysis"
                class="mt-4 inline-flex items-center text-sm font-semibold text-brand-700 hover:text-brand-600"
            >
                {{
                    stats.skin_type ? 'Lihat detail & produk' : 'Mulai analisis'
                }}
                <ChevronRight class="ml-1 h-4 w-4" />
            </Link>
        </div>

        <div
            class="flex h-full flex-col justify-between rounded-2xl border border-line bg-surface p-5 shadow-card md:p-6"
        >
            <div>
                <div class="mb-4 flex items-start justify-between gap-3">
                    <div class="rounded-xl bg-brand-50 p-2.5 text-brand-700">
                        <CheckCircle2 class="h-5 w-5" />
                    </div>
                    <span
                        class="text-xl font-semibold text-ink tabular-nums md:text-2xl"
                    >
                        {{ stats.routine_progress }}%
                    </span>
                </div>
                <p
                    class="mb-2 text-xs font-semibold tracking-wide text-ink-soft uppercase"
                >
                    Progres Hari Ini
                </p>
                <div
                    class="h-2 w-full overflow-hidden rounded-full bg-brand-50"
                    role="progressbar"
                    :aria-valuenow="stats.routine_progress"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    :aria-label="`Progres rutinitas ${stats.routine_progress} persen`"
                >
                    <div
                        class="h-full rounded-full bg-emerald-600 transition-all duration-500"
                        :style="{ width: stats.routine_progress + '%' }"
                    ></div>
                </div>
            </div>

            <Link
                href="/my-routine"
                class="mt-4 inline-flex items-center text-sm font-semibold text-brand-700 hover:text-brand-600"
            >
                Lanjutkan checklist ({{ stats.routine_count }})
                <ChevronRight class="ml-1 h-4 w-4" />
            </Link>
        </div>

        <div
            class="flex h-full flex-col justify-between rounded-2xl border border-line bg-surface p-5 shadow-card md:p-6"
        >
            <div>
                <div class="mb-4 flex items-start justify-between gap-3">
                    <div class="rounded-xl bg-brand-50 p-2.5 text-brand-700">
                        <Ticket class="h-5 w-5" />
                    </div>
                    <span
                        class="rounded-full bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-700"
                    >
                        {{ stats.voucher_count }} aktif
                    </span>
                </div>
                <p
                    class="mb-1 text-xs font-semibold tracking-wide text-ink-soft uppercase"
                >
                    Dompet Voucher
                </p>
                <h3 class="text-lg font-semibold text-ink">
                    {{ stats.voucher_count }} voucher tersedia
                </h3>
            </div>

            <Link
                href="/rewards"
                class="mt-4 inline-flex items-center text-sm font-semibold text-brand-700 hover:text-brand-600"
            >
                Lihat katalog reward
                <ChevronRight class="ml-1 h-4 w-4" />
            </Link>
        </div>
    </div>
</template>
