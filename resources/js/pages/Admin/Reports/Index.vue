<script setup lang="ts">
import AuditReportSection from '@/components/admin/reports/AuditReportSection.vue';
import CustomersReportSection from '@/components/admin/reports/CustomersReportSection.vue';
import InventoryReportSection from '@/components/admin/reports/InventoryReportSection.vue';
import LoyaltyReportSection from '@/components/admin/reports/LoyaltyReportSection.vue';
import OperationsReportSection from '@/components/admin/reports/OperationsReportSection.vue';
import SalesReportSection from '@/components/admin/reports/SalesReportSection.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { ReportData } from '@/lib/report-types';
import { Link, router } from '@inertiajs/vue3';
import {
    AlertTriangle,
    Calendar,
    Heart,
    Package,
    Printer,
    ShieldAlert,
    TrendingUp,
    Users,
} from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps<{
    tab: string;
    data: ReportData;
    filters: { start_date: string; end_date: string };
}>();

// State
const startDate = ref(props.filters.start_date);
const endDate = ref(props.filters.end_date);

// Tabs Configuration
const tabs = [
    {
        id: 'sales',
        label: 'Sales & Revenue',
        icon: TrendingUp,
        color: 'text-emerald-600',
        bg: 'bg-emerald-50',
    },
    {
        id: 'inventory',
        label: 'Inventory Assets',
        icon: Package,
        color: 'text-blue-600',
        bg: 'bg-blue-50',
    },
    {
        id: 'customers',
        label: 'Skin Insights',
        icon: Users,
        color: 'text-brand-700',
        bg: 'bg-brand-50',
    },
    {
        id: 'loyalty',
        label: 'Loyalty Brand',
        icon: Heart,
        color: 'text-brand-700',
        bg: 'bg-brand-50',
    },
    {
        id: 'operations',
        label: 'Operations Quality',
        icon: AlertTriangle,
        color: 'text-amber-600',
        bg: 'bg-amber-50',
    },
    {
        id: 'audit',
        label: 'Audit Log',
        icon: ShieldAlert,
        color: 'text-slate-600',
        bg: 'bg-slate-50',
    },
];

// Actions
const switchTab = (tabId: string) => {
    router.get(
        route('admin.reports.index'),
        { tab: tabId, start_date: startDate.value, end_date: endDate.value },
        { preserveScroll: true },
    );
};

const applyFilter = () => {
    switchTab(props.tab);
};
</script>

<template>
    <AdminLayout title="Centralized Reports">
        <div class="space-y-8 font-sans">
            <div
                class="flex flex-col items-start justify-between gap-4 rounded-[2rem] border border-slate-50 bg-white p-6 shadow-sm md:flex-row md:items-center"
            >
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">
                        Analytics Center
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Real-time insights for SkinLab operations.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <div
                        class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2"
                    >
                        <Calendar class="h-4 w-4 text-slate-400" />
                        <input
                            v-model="startDate"
                            type="date"
                            class="border-none bg-transparent p-0 text-sm text-slate-600 focus:ring-0"
                        />
                        <span class="text-slate-300">-</span>
                        <input
                            v-model="endDate"
                            type="date"
                            class="border-none bg-transparent p-0 text-sm text-slate-600 focus:ring-0"
                        />
                        <button
                            @click="applyFilter"
                            class="ml-2 text-xs font-bold text-brand-600 hover:text-brand-700"
                        >
                            APPLY
                        </button>
                    </div>

                    <Link
                        :href="
                            route('admin.reports.print', {
                                tab: props.tab,
                                start_date: startDate,
                                end_date: endDate,
                            })
                        "
                        class="flex items-center gap-2 rounded-xl bg-slate-800 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-slate-200 transition-colors hover:bg-slate-700"
                    >
                        <Printer class="h-4 w-4" />
                        Print Preview
                    </Link>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-6">
                <button
                    v-for="t in tabs"
                    :key="t.id"
                    @click="switchTab(t.id)"
                    class="flex flex-col items-center justify-center gap-2 rounded-2xl border p-4 transition-all duration-300"
                    :class="
                        props.tab === t.id
                            ? 'scale-[1.02] border-brand-100 bg-white shadow-md'
                            : 'border-transparent bg-white text-slate-400 hover:bg-slate-50'
                    "
                >
                    <div
                        class="rounded-full p-2"
                        :class="props.tab === t.id ? t.bg : 'bg-slate-100'"
                    >
                        <component
                            :is="t.icon"
                            class="h-5 w-5"
                            :class="
                                props.tab === t.id ? t.color : 'text-slate-400'
                            "
                        />
                    </div>
                    <span
                        class="text-xs font-bold tracking-wide"
                        :class="
                            props.tab === t.id
                                ? 'text-slate-800'
                                : 'text-slate-400'
                        "
                    >
                        {{ t.label }}
                    </span>
                </button>
            </div>

            <div class="space-y-6">
                <SalesReportSection v-if="tab === 'sales'" :data="data" />
                <InventoryReportSection
                    v-if="tab === 'inventory'"
                    :data="data"
                />
                <CustomersReportSection
                    v-if="tab === 'customers'"
                    :data="data"
                />
                <LoyaltyReportSection v-if="tab === 'loyalty'" :data="data" />
                <OperationsReportSection
                    v-if="tab === 'operations'"
                    :data="data"
                />
                <AuditReportSection v-if="tab === 'audit'" :data="data" />
            </div>
        </div>
    </AdminLayout>
</template>
