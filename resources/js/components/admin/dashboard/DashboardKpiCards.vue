<script setup lang="ts">
import type { DashboardActions, DashboardSummary } from '@/lib/admin-types';
import { formatIDR } from '@/lib/format';
import { Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    CheckCircle2,
    Megaphone,
    TrendingUp,
    Users,
} from 'lucide-vue-next';

/**
 * KPI stat cards row (revenue, orders, campaigns, low stock).
 * Extracted verbatim from pages/Admin/Dashboard.vue.
 */
defineProps<{
    summary: DashboardSummary;
    actions: DashboardActions;
}>();
</script>

<template>
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
        <div
            class="group relative overflow-hidden rounded-[2rem] border border-slate-100 bg-white p-6 shadow-sm transition-all duration-300 hover:scale-[1.02] hover:shadow-md"
        >
            <div
                class="absolute top-0 right-0 p-6 opacity-5 transition-opacity group-hover:opacity-10"
            >
                <TrendingUp class="h-24 w-24 text-emerald-600" />
            </div>
            <div>
                <p
                    class="text-[10px] font-bold tracking-widest text-slate-400 uppercase"
                >
                    Total Revenue
                </p>
                <h3
                    class="mt-2 text-3xl font-black tracking-tight text-slate-800"
                >
                    {{ formatIDR(summary.revenue_total) }}
                </h3>
                <p
                    class="mt-2 flex items-center gap-1 text-xs font-bold text-emerald-600"
                >
                    <CheckCircle2 class="h-3 w-3" />
                    {{ summary.orders_total }} Orders Completed
                </p>
            </div>
        </div>

        <div
            class="group relative overflow-hidden rounded-[2rem] border border-slate-100 bg-white p-6 shadow-sm transition-all duration-300 hover:scale-[1.02] hover:shadow-md"
        >
            <div
                class="absolute top-0 right-0 p-6 opacity-5 transition-opacity group-hover:opacity-10"
            >
                <Users class="h-24 w-24 text-blue-600" />
            </div>
            <div>
                <p
                    class="text-[10px] font-bold tracking-widest text-slate-400 uppercase"
                >
                    Customer Base
                </p>
                <h3
                    class="mt-2 text-3xl font-black tracking-tight text-slate-800"
                >
                    {{ summary.total_customers }}
                </h3>
                <Link
                    :href="route('admin.customers.index')"
                    class="mt-2 block text-xs font-bold text-blue-600 hover:underline"
                >
                    Manage Users &rarr;
                </Link>
            </div>
        </div>

        <div
            class="group relative overflow-hidden rounded-[2rem] border border-slate-100 bg-white p-6 shadow-sm transition-all duration-300 hover:scale-[1.02] hover:shadow-md"
        >
            <div
                class="absolute top-0 right-0 p-6 opacity-5 transition-opacity group-hover:opacity-10"
            >
                <Megaphone class="h-24 w-24 text-purple-600" />
            </div>
            <div>
                <p
                    class="text-[10px] font-bold tracking-widest text-slate-400 uppercase"
                >
                    Active Promos
                </p>
                <h3
                    class="mt-2 text-3xl font-black tracking-tight text-slate-800"
                >
                    {{ summary.total_campaigns }}
                </h3>
                <Link
                    :href="route('admin.banners.index')"
                    class="mt-2 block text-xs font-bold text-purple-600 hover:underline"
                >
                    View Banners &rarr;
                </Link>
            </div>
        </div>

        <div
            class="relative overflow-hidden rounded-[2rem] p-6 text-white shadow-sm transition-all duration-300 hover:scale-[1.02] hover:shadow-md"
            :class="actions.low_stock > 0 ? 'bg-brand-600' : 'bg-slate-800'"
        >
            <div>
                <p
                    class="text-[10px] font-bold tracking-widest uppercase opacity-70"
                >
                    Inventory Status
                </p>
                <h3 class="mt-2 text-3xl font-black tracking-tight">
                    {{ actions.low_stock }}
                    <span class="text-lg font-medium opacity-80"
                        >Low Items</span
                    >
                </h3>
                <p class="mt-2 text-xs opacity-80">
                    {{
                        actions.low_stock > 0
                            ? 'Requires immediate restocking.'
                            : 'Stock levels are healthy.'
                    }}
                </p>
            </div>
            <Link
                :href="route('admin.reports.index', { tab: 'inventory' })"
                class="absolute right-6 bottom-6 rounded-full bg-white/20 p-2 backdrop-blur-sm transition hover:bg-white/30"
            >
                <ArrowRight class="h-4 w-4 text-white" />
            </Link>
        </div>
    </div>
</template>
