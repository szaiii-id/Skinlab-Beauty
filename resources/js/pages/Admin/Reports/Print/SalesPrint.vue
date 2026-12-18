<script setup lang="ts">
import type { ReportData, ReportFilters, ReportUser } from '@/lib/report-types';
import { router } from '@inertiajs/vue3';
import { ArrowLeft, Download, Printer } from 'lucide-vue-next';
import { computed } from 'vue';

import PrintAuditSection from '@/components/admin/reports/print/PrintAuditSection.vue';
import PrintCustomersSection from '@/components/admin/reports/print/PrintCustomersSection.vue';
import PrintInventoryAuditTable from '@/components/admin/reports/print/PrintInventoryAuditTable.vue';
import PrintInventorySection from '@/components/admin/reports/print/PrintInventorySection.vue';
import PrintLoyaltySection from '@/components/admin/reports/print/PrintLoyaltySection.vue';
import PrintOperationsSection from '@/components/admin/reports/print/PrintOperationsSection.vue';
import PrintReportHeader from '@/components/admin/reports/print/PrintReportHeader.vue';
import PrintSalesAuditTable from '@/components/admin/reports/print/PrintSalesAuditTable.vue';
import PrintSalesSection from '@/components/admin/reports/print/PrintSalesSection.vue';

const props = defineProps<{
    data: ReportData;
    filters: ReportFilters;
    user: ReportUser;
    current_time: string;
}>();

const activeTab = computed(() => props.filters.tab || 'sales');

// JUDUL DINAMIS SESUAI KONTEKS
const reportTitle = computed(() => {
    switch (activeTab.value) {
        case 'sales':
            return 'Sales Performance Report';
        case 'inventory':
            return 'Inventory Asset Valuation';
        case 'customers':
            return 'Customer Demographics';
        case 'loyalty':
            return 'Top Customer (Sultan) List';
        case 'operations':
            return 'Operational Loss Analysis';
        default:
            return 'General Report';
    }
});

// SUBJUDUL DINAMIS
const reportSubtitle = computed(() => {
    switch (activeTab.value) {
        case 'sales':
            return 'Revenue, Transaction Count, and Product Performance.';
        case 'inventory':
            return 'Real-time asset value, dead stock, and movements.';
        case 'customers':
            return 'Skin profile analysis and geographical distribution.';
        case 'loyalty':
            return 'High-value customer tracking for retention.';
        case 'operations':
            return 'Cancellation analysis and opportunity loss.';
        default:
            return 'Official record.';
    }
});

const formatDate = (dateString?: string | null) =>
    dateString
        ? new Date(dateString).toLocaleDateString('id-ID', {
              day: '2-digit',
              month: '2-digit',
              year: 'numeric',
          })
        : '-';
const goBack = () =>
    window.history.length > 1
        ? window.history.back()
        : router.visit(route('admin.reports.index', { tab: activeTab.value }));
const printPage = () => window.print();

const downloadExcel = () => {
    window.location.href = route('admin.reports.export', {
        tab: activeTab.value,
        start_date: props.filters.start_date,
        end_date: props.filters.end_date,
    });
};
</script>
<template>
    <div
        class="min-h-screen bg-gray-100 font-sans text-gray-800 print:min-h-0 print:bg-white"
    >
        <div
            class="fixed top-0 right-0 left-0 z-50 flex flex-wrap items-center justify-between gap-2 bg-brand-600 px-4 py-3 text-white shadow-lg sm:px-6 print:hidden"
        >
            <div class="flex items-center gap-4">
                <button
                    @click="goBack"
                    class="rounded-full p-2 text-white/80 transition hover:bg-brand-700 hover:text-white"
                    title="Back"
                >
                    <ArrowLeft class="h-5 w-5" />
                </button>
                <span class="text-sm font-medium tracking-wide"
                    >Preview:
                    <span class="font-bold text-brand-100 uppercase">{{
                        activeTab
                    }}</span></span
                >
            </div>
            <div class="flex gap-3">
                <button
                    @click="downloadExcel"
                    class="flex items-center gap-2 rounded-lg border border-transparent bg-white px-4 py-2 text-xs font-bold tracking-wider text-brand-600 uppercase shadow-sm transition hover:bg-brand-50"
                >
                    <Download class="h-4 w-4" /> Export Excel
                </button>
                <button
                    @click="printPage"
                    class="flex items-center gap-2 rounded-lg border border-brand-700 bg-brand-700 px-4 py-2 text-xs font-bold tracking-wider text-white uppercase shadow-sm transition hover:bg-brand-700"
                >
                    <Printer class="h-4 w-4" /> Print PDF
                </button>
            </div>
        </div>

        <div
            class="print-paper mx-auto mt-20 mb-10 w-full max-w-none bg-white shadow-2xl lg:max-w-[297mm] print:mt-0 print:mb-0 print:max-w-none print:shadow-none"
        >
            <div
                class="page-section relative print:flex print:min-h-screen print:flex-col"
            >
                <PrintReportHeader
                    :report-title="reportTitle"
                    :report-subtitle="reportSubtitle"
                    :active-tab="activeTab"
                    :filters="filters"
                    :user="user"
                />

                <div
                    class="flex flex-1 flex-col px-5 py-6 sm:px-8 sm:py-8 md:px-12 md:py-10"
                >
                    <PrintSalesSection
                        v-if="activeTab === 'sales'"
                        :data="data"
                    />
                    <PrintInventorySection
                        v-else-if="activeTab === 'inventory'"
                        :data="data"
                    />
                    <PrintCustomersSection
                        v-else-if="activeTab === 'customers'"
                        :data="data"
                    />
                    <PrintLoyaltySection
                        v-else-if="activeTab === 'loyalty'"
                        :data="data"
                    />
                    <PrintOperationsSection
                        v-if="activeTab === 'operations'"
                        :data="data"
                        :format-date="formatDate"
                    />
                    <PrintAuditSection
                        v-if="activeTab === 'audit'"
                        :data="data"
                        :format-date="formatDate"
                    />

                    <div
                        class="mt-auto flex justify-end gap-8 pt-8 text-gray-600 md:gap-16 md:pt-16 print:flex"
                    >
                        <div class="w-48 text-center">
                            <p
                                class="mb-16 text-xs tracking-widest text-gray-400 uppercase"
                            >
                                Approved By
                            </p>
                            <div class="border-t border-gray-300 pt-2">
                                <p class="text-sm font-bold uppercase">
                                    Manajer Operasional
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div
                v-if="activeTab === 'sales' || activeTab === 'inventory'"
                class="page-break"
            ></div>

            <div
                v-if="activeTab === 'sales' || activeTab === 'inventory'"
                class="page-section px-12 py-10 print:min-h-screen"
            >
                <div
                    class="mb-6 flex items-end justify-between border-b-2 border-gray-800 pb-4"
                >
                    <div>
                        <h2
                            class="text-2xl font-bold tracking-tight text-gray-800 uppercase"
                        >
                            {{
                                activeTab === 'sales'
                                    ? 'Transaction Audit Log'
                                    : 'Stock Mutation Log'
                            }}
                        </h2>
                        <p class="mt-1 text-xs text-gray-500">
                            Catatan kronologis terperinci untuk keperluan audit.
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="font-mono text-xs text-gray-500">Page 2</p>
                    </div>
                </div>

                <PrintSalesAuditTable
                    v-if="activeTab === 'sales'"
                    :data="data"
                    :format-date="formatDate"
                />
                <PrintInventoryAuditTable
                    v-else-if="activeTab === 'inventory'"
                    :data="data"
                />

                <div class="mt-4 text-xs text-gray-400 italic">
                    * Laporan dibuat sistem berdasarkan database waktu nyata.
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
@media print {
    @page {
        size: landscape;
        margin: 0;
    }
    body {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .page-break {
        page-break-before: always;
        break-before: page;
        display: block;
        height: 0;
    }
    .page-section {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }
    .bg-\[\#FFF0F5\] {
        background-color: #fff0f5 !important;
    }
}
</style>
