<script setup lang="ts">
import type { DashboardOrderStats } from '@/lib/admin-types';
import { Link } from '@inertiajs/vue3';
import { Loader2, Package, Truck } from 'lucide-vue-next';

/**
 * Order pipeline shortcut cards (processing/pickup/shipped counts).
 * Extracted verbatim from pages/Admin/Dashboard.vue.
 */
defineProps<{
    orderStats: DashboardOrderStats;
}>();
</script>

<template>
    <div class="grid grid-cols-3 gap-4">
        <Link
            :href="
                route('admin.orders.index', {
                    status: 'processing',
                })
            "
            class="group cursor-pointer rounded-2xl border border-blue-100 bg-blue-50/50 p-4 text-center transition hover:bg-blue-100"
        >
            <h4
                class="text-2xl font-black text-blue-700 transition-transform group-hover:scale-110"
            >
                {{ orderStats.processing }}
            </h4>
            <div
                class="mt-1 flex items-center justify-center gap-1.5 text-[10px] font-bold tracking-wider text-blue-400 uppercase"
            >
                <Loader2 class="h-3 w-3 animate-spin" />
                Processing
            </div>
        </Link>

        <Link
            :href="
                route('admin.orders.index', {
                    status: 'schedule_pickup',
                })
            "
            class="group cursor-pointer rounded-2xl border border-amber-100 bg-amber-50/50 p-4 text-center transition hover:bg-amber-100"
        >
            <h4
                class="text-2xl font-black text-amber-700 transition-transform group-hover:scale-110"
            >
                {{ orderStats.pickup }}
            </h4>
            <div
                class="mt-1 flex items-center justify-center gap-1.5 text-[10px] font-bold tracking-wider text-amber-400 uppercase"
            >
                <Package class="h-3 w-3" /> Ready Pickup
            </div>
        </Link>

        <Link
            :href="
                route('admin.orders.index', {
                    status: 'shipped',
                })
            "
            class="group cursor-pointer rounded-2xl border border-emerald-100 bg-emerald-50/50 p-4 text-center transition hover:bg-emerald-100"
        >
            <h4
                class="text-2xl font-black text-emerald-700 transition-transform group-hover:scale-110"
            >
                {{ orderStats.shipped }}
            </h4>
            <div
                class="mt-1 flex items-center justify-center gap-1.5 text-[10px] font-bold tracking-wider text-emerald-400 uppercase"
            >
                <Truck class="h-3 w-3" /> Shipped
            </div>
        </Link>
    </div>
</template>
