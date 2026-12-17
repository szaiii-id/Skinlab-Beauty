<script setup lang="ts">
import CancellationReviewModal from '@/components/CancellationReviewModal.vue';
import AdminBulkActionBar from '@/components/orders/admin/AdminBulkActionBar.vue';
import AdminCancelOrdersModal from '@/components/orders/admin/AdminCancelOrdersModal.vue';
import AdminOrderStatusTabs from '@/components/orders/admin/AdminOrderStatusTabs.vue';
import AdminOrderTable from '@/components/orders/admin/AdminOrderTable.vue';
import SchedulePickupModal from '@/components/orders/admin/SchedulePickupModal.vue';
import { useAdminOrderListActions } from '@/composables/useAdminOrderListActions';
import { useAdminOrderSelection } from '@/composables/useAdminOrderSelection';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { AdminOrderPaginator } from '@/lib/order-types';
import { Head } from '@inertiajs/vue3';
import { Search } from 'lucide-vue-next';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    orders: AdminOrderPaginator;
    filters: {
        search?: string | null;
        status?: string | null;
        date?: string | null;
    };
    counts: Record<string, number>;
}>();

// State & logic bulk action (see composables/useAdminOrderSelection)
const selection = useAdminOrderSelection(() => props.orders);
const {
    selectedOrders,
    isSelectAllPage,
    canSelectOrder,
    ordersForGetResi,
    canGetResi,
    ordersForSchedulePickup,
    canSchedulePickup,
    ordersForPrintLabels,
    canPrintLabels,
    ordersForMarkShipped,
    canMarkShipped,
    ordersForMarkCompleted,
    canMarkCompleted,
    ordersForCancel,
    canCancel,
    toggleSelectOrder,
    toggleSelectAllPage,
    clearSelection,
} = selection;

const {
    search,
    statusFilter,
    isGettingResi,
    isSchedulingPickup,
    isPrintingLabels,
    isCancelling,
    isMarkingShipped,
    isMarkingCompleted,
    showCancelModal,
    showScheduleModal,
    showReviewModal,
    reviewOrder,
    openReviewModal,
    cancelForm,
    scheduleForm,
    resetFilters,
    tabs,
    bulkGetResi,
    bulkSchedulePickup,
    submitSchedulePickup,
    bulkPrintLabels,
    bulkMarkShipped,
    bulkMarkCompleted,
    bulkCancel,
    submitCancel,
} = useAdminOrderListActions(selection, props.filters);
</script>

<template>
    <Head title="Manajemen Pesanan" />

    <div>
        <!-- HEADER SECTION -->
        <div
            class="mb-6 flex flex-col justify-between gap-4 md:flex-row md:items-center"
        >
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-ink">
                    Manajemen Pesanan
                </h2>
                <div class="mt-2 flex flex-wrap items-center gap-2">
                    <span
                        class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-ink-soft"
                    >
                        {{ orders.total }} pesanan
                    </span>
                    <span
                        v-if="statusFilter !== 'all'"
                        class="rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-medium text-brand-700"
                    >
                        {{
                            tabs.find((t) => t.id === statusFilter)?.label ||
                            statusFilter
                        }}
                    </span>
                </div>
            </div>

            <!-- SEARCH & FILTER -->
            <div class="flex flex-wrap items-center gap-3">
                <AdminBulkActionBar
                    :count="selectedOrders.size"
                    :can-get-resi="canGetResi"
                    :get-resi-count="ordersForGetResi.length"
                    :is-getting-resi="isGettingResi"
                    :can-schedule-pickup="canSchedulePickup"
                    :schedule-count="ordersForSchedulePickup.length"
                    :is-scheduling-pickup="isSchedulingPickup"
                    :can-print-labels="canPrintLabels"
                    :print-count="ordersForPrintLabels.length"
                    :is-printing-labels="isPrintingLabels"
                    :can-mark-shipped="canMarkShipped"
                    :shipped-count="ordersForMarkShipped.length"
                    :is-marking-shipped="isMarkingShipped"
                    :can-mark-completed="canMarkCompleted"
                    :completed-count="ordersForMarkCompleted.length"
                    :is-marking-completed="isMarkingCompleted"
                    :can-cancel="canCancel"
                    :cancel-count="ordersForCancel.length"
                    :is-cancelling="isCancelling"
                    @get-resi="bulkGetResi"
                    @schedule-pickup="bulkSchedulePickup"
                    @print-labels="bulkPrintLabels"
                    @mark-shipped="bulkMarkShipped"
                    @mark-completed="bulkMarkCompleted"
                    @cancel="bulkCancel"
                    @clear="clearSelection"
                />

                <!-- Search Box -->
                <div class="relative w-full md:w-64">
                    <label for="admin-order-search" class="sr-only">
                        Cari nomor pesanan
                    </label>
                    <Search
                        class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-ink-soft"
                    />
                    <input
                        id="admin-order-search"
                        v-model="search"
                        type="search"
                        placeholder="Cari nomor pesanan..."
                        class="h-11 w-full rounded-xl border border-line bg-surface pr-4 pl-10 text-sm text-ink transition-colors placeholder:text-ink-soft/70 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-none"
                    />
                </div>
            </div>
        </div>

        <AdminOrderStatusTabs
            v-model="statusFilter"
            :tabs="tabs"
            :counts="counts"
        />

        <AdminOrderTable
            :orders="orders"
            :selected-orders="selectedOrders"
            :is-select-all-page="isSelectAllPage"
            :can-select-order="canSelectOrder"
            @toggle="toggleSelectOrder"
            @toggle-all="toggleSelectAllPage"
            @review="openReviewModal"
            @reset-filters="resetFilters"
        />
    </div>

    <AdminCancelOrdersModal
        v-model:reason="cancelForm.reason"
        :show="showCancelModal"
        :count="cancelForm.order_ids.length"
        :submitting="isCancelling"
        @close="
            showCancelModal = false;
            cancelForm.reason = '';
        "
        @submit="submitCancel"
    />

    <SchedulePickupModal
        v-model:form="scheduleForm"
        :show="showScheduleModal"
        :submitting="isSchedulingPickup"
        @close="showScheduleModal = false"
        @submit="submitSchedulePickup"
    />
    <CancellationReviewModal
        :show="showReviewModal"
        :order="reviewOrder"
        @close="showReviewModal = false"
    />
</template>
