<script setup lang="ts">
import type { DashboardOrderStats } from '@/lib/admin-types';
import { Link } from '@inertiajs/vue3';
import { PackageCheck, Truck, Wrench } from 'lucide-vue-next';

/**
 * Order pipeline shortcut cards (processing/pickup/shipped counts).
 * Extracted verbatim from pages/Admin/Dashboard.vue.
 */
defineProps<{
    orderStats: DashboardOrderStats;
}>();
</script>

<template>
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
        <Link
            :href="route('admin.orders.index', { status: 'processing' })"
            class="rounded-2xl border border-line bg-surface p-4 transition-colors hover:border-brand-200 hover:bg-brand-50/50"
        >
            <div class="flex items-center justify-between gap-2">
                <p
                    class="text-xs font-semibold tracking-wide text-ink-soft uppercase"
                >
                    Diproses
                </p>
                <Wrench class="h-4 w-4 text-brand-700" aria-hidden="true" />
            </div>
            <p class="mt-2 text-2xl font-semibold text-ink tabular-nums">
                {{ orderStats.processing }}
            </p>
        </Link>

        <Link
            :href="route('admin.orders.index', { status: 'schedule_pickup' })"
            class="rounded-2xl border border-line bg-surface p-4 transition-colors hover:border-amber-200 hover:bg-amber-50/50"
        >
            <div class="flex items-center justify-between gap-2">
                <p
                    class="text-xs font-semibold tracking-wide text-ink-soft uppercase"
                >
                    Siap pickup
                </p>
                <PackageCheck
                    class="h-4 w-4 text-amber-700"
                    aria-hidden="true"
                />
            </div>
            <p class="mt-2 text-2xl font-semibold text-ink tabular-nums">
                {{ orderStats.pickup }}
            </p>
        </Link>

        <Link
            :href="route('admin.orders.index', { status: 'shipped' })"
            class="rounded-2xl border border-line bg-surface p-4 transition-colors hover:border-emerald-200 hover:bg-emerald-50/50"
        >
            <div class="flex items-center justify-between gap-2">
                <p
                    class="text-xs font-semibold tracking-wide text-ink-soft uppercase"
                >
                    Dikirim
                </p>
                <Truck class="h-4 w-4 text-emerald-700" aria-hidden="true" />
            </div>
            <p class="mt-2 text-2xl font-semibold text-ink tabular-nums">
                {{ orderStats.shipped }}
            </p>
        </Link>
    </div>
</template>
