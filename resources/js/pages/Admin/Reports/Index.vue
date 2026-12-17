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
    { id: 'sales', label: 'Penjualan', icon: TrendingUp },
    { id: 'inventory', label: 'Inventaris', icon: Package },
    { id: 'customers', label: 'Profil Kulit', icon: Users },
    { id: 'loyalty', label: 'Loyalitas', icon: Heart },
    { id: 'operations', label: 'Operasional', icon: AlertTriangle },
    { id: 'audit', label: 'Jejak Audit', icon: ShieldAlert },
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
    <AdminLayout title="Laporan">
        <div class="space-y-6">
            <div
                class="flex flex-col items-start justify-between gap-4 rounded-2xl border border-line bg-surface p-5 md:flex-row md:items-center"
            >
                <div>
                    <h2 class="text-2xl font-semibold tracking-tight text-ink">
                        Laporan Terpusat
                    </h2>
                    <p class="mt-1 text-sm text-ink-soft">
                        Ringkasan performa penjualan, stok, dan pelanggan.
                    </p>
                </div>

                <div class="flex flex-wrap items-end gap-3">
                    <div
                        class="flex items-center gap-2 rounded-xl border border-line bg-surface px-3 py-2"
                    >
                        <Calendar
                            class="h-4 w-4 shrink-0 text-ink-soft"
                            aria-hidden="true"
                        />
                        <label for="report-start-date" class="sr-only">
                            Tanggal mulai
                        </label>
                        <input
                            id="report-start-date"
                            v-model="startDate"
                            type="date"
                            class="rounded border-0 bg-transparent p-0 text-sm text-ink focus:ring-2 focus:ring-brand-600/30"
                        />
                        <span class="text-ink-soft">–</span>
                        <label for="report-end-date" class="sr-only">
                            Tanggal akhir
                        </label>
                        <input
                            id="report-end-date"
                            v-model="endDate"
                            type="date"
                            class="rounded border-0 bg-transparent p-0 text-sm text-ink focus:ring-2 focus:ring-brand-600/30"
                        />
                    </div>

                    <button
                        type="button"
                        class="h-10 rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white transition-colors hover:bg-brand-700"
                        @click="applyFilter"
                    >
                        Terapkan
                    </button>

                    <Link
                        :href="
                            route('admin.reports.print', {
                                tab: props.tab,
                                start_date: startDate,
                                end_date: endDate,
                            })
                        "
                        class="inline-flex h-10 items-center gap-2 rounded-xl border border-line bg-surface px-4 text-sm font-semibold text-ink transition-colors hover:bg-surface-warm"
                    >
                        <Printer class="h-4 w-4" aria-hidden="true" />
                        Cetak
                    </Link>
                </div>
            </div>

            <div
                class="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-6"
                role="tablist"
                aria-label="Jenis laporan"
            >
                <button
                    v-for="t in tabs"
                    :key="t.id"
                    type="button"
                    role="tab"
                    :aria-selected="props.tab === t.id"
                    class="flex items-center justify-center gap-2 rounded-xl border px-3 py-3 text-sm font-medium transition-colors lg:flex-col lg:gap-1.5 lg:py-4"
                    :class="
                        props.tab === t.id
                            ? 'text-brand-800 border-brand-200 bg-brand-50'
                            : 'border-line bg-surface text-ink-soft hover:bg-surface-warm'
                    "
                    @click="switchTab(t.id)"
                >
                    <component
                        :is="t.icon"
                        class="h-4 w-4 shrink-0"
                        :class="
                            props.tab === t.id
                                ? 'text-brand-700'
                                : 'text-ink-soft'
                        "
                        aria-hidden="true"
                    />
                    <span class="truncate">{{ t.label }}</span>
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
