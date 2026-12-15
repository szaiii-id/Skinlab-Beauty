<script setup lang="ts">
import CancellationReviewModal from '@/components/CancellationReviewModal.vue';
import AdminBulkActionBar from '@/components/orders/admin/AdminBulkActionBar.vue';
import AdminCancelOrdersModal from '@/components/orders/admin/AdminCancelOrdersModal.vue';
import AdminOrderStatusTabs from '@/components/orders/admin/AdminOrderStatusTabs.vue';
import AdminOrderTable from '@/components/orders/admin/AdminOrderTable.vue';
import SchedulePickupModal from '@/components/orders/admin/SchedulePickupModal.vue';
import { useAdminOrderSelection } from '@/composables/useAdminOrderSelection';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type {
    AdminOrderPaginator,
    AdminOrderTableRow,
} from '@/lib/order-types';
import { Head, router } from '@inertiajs/vue3';
import {
    AlertCircle,
    Calendar,
    CheckCircle,
    Clock,
    FileText,
    Search,
    ShoppingBag,
    Truck,
    XCircle,
} from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { ref, watch } from 'vue';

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

// State
const search = ref(props.filters.search || '');
const statusFilter = ref(props.filters.status || 'all');
const searchDebounce = ref<number | undefined>(undefined);

// State & logic bulk action (see composables/useAdminOrderSelection)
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
} = useAdminOrderSelection(() => props.orders);

// State Loading untuk masing-masing bulk action
const isGettingResi = ref(false);
const isSchedulingPickup = ref(false);
const isPrintingLabels = ref(false);
const isCancelling = ref(false);
const isMarkingShipped = ref(false);
const isMarkingCompleted = ref(false); // TAMBAH INI

// State Modal
const showCancelModal = ref(false);
const showScheduleModal = ref(false);

const showReviewModal = ref(false);
const reviewOrder = ref<AdminOrderTableRow | null>(null);

const openReviewModal = (order: AdminOrderTableRow) => {
    reviewOrder.value = order;
    showReviewModal.value = true;
};

// Form Data
const cancelForm = ref<{ reason: string; order_ids: number[] }>({
    reason: '',
    order_ids: [],
});

const scheduleForm = ref<{
    order_ids: number[];
    pickup_date: string;
    pickup_time: string;
    pickup_vehicle: string;
}>({
    order_ids: [],
    pickup_date: new Date().toISOString().split('T')[0],
    pickup_time: '16:00',
    pickup_vehicle: 'Motor',
});

const resetFilters = () => {
    statusFilter.value = 'all';
    search.value = '';
};

// Tabs
const tabs = [
    { id: 'all', label: 'All Orders', icon: FileText },
    { id: 'pending', label: 'Pending', icon: Clock },
    { id: 'processing', label: 'Processing', icon: ShoppingBag },
    { id: 'schedule_pickup', label: 'Pickup Scheduled', icon: Calendar },
    { id: 'shipped', label: 'Shipped', icon: Truck },
    { id: 'completed', label: 'Completed', icon: CheckCircle },
    {
        id: 'cancellation_requested',
        label: 'Cancel Request',
        icon: AlertCircle,
    },
    { id: 'cancelled', label: 'Cancelled', icon: XCircle },
];

// Watchers
watch([search, statusFilter], () => {
    clearTimeout(searchDebounce.value);
    searchDebounce.value = setTimeout(() => {
        router.get(
            route('admin.orders.index'),
            {
                search: search.value,
                status: statusFilter.value,
            },
            {
                preserveState: true,
                replace: true,
                onBefore: () => {
                    clearSelection();
                },
            },
        );
    }, 300);
});

// BULK ACTIONS
const bulkGetResi = () => {
    if (!canGetResi.value) {
        Swal.fire({
            icon: 'warning',
            title: 'Tidak bisa Get Order Number',
            html: `Order harus dalam status <strong>"Processing"</strong> dan belum memiliki order number Komerce.`,
            confirmButtonText: 'OK',
            confirmButtonColor: '#ec4899',
            background: '#f2f7f2',
        });
        return;
    }

    const orderIds = ordersForGetResi.value.map((o) => o.id);

    Swal.fire({
        title: `Get Order Number untuk ${orderIds.length} Order?`,
        html: `Sistem akan mendapatkan <strong>Order Number Komerce</strong>.<br>
               Status order tetap <strong>"Processing"</strong>.`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Get Order Number',
        confirmButtonColor: '#2563eb',
        cancelButtonColor: '#6b7280',
        background: '#f2f7f2',
    }).then((result) => {
        if (result.isConfirmed) {
            isGettingResi.value = true;

            router.post(
                route('admin.orders.bulk-book'),
                { ids: orderIds },
                {
                    onSuccess: () => {
                        selectedOrders.value.clear();
                        isSelectAllPage.value = false;
                        Swal.fire({
                            title: 'Berhasil!',
                            text: `${orderIds.length} order mendapatkan order number Komerce.`,
                            icon: 'success',
                            confirmButtonColor: '#ec4899',
                            background: '#f2f7f2',
                        });
                        router.reload({ only: ['orders'] });
                    },
                    onError: () => {
                        Swal.fire({
                            title: 'Error',
                            text: 'Gagal mendapatkan order number.',
                            icon: 'error',
                            confirmButtonColor: '#ec4899',
                            background: '#f2f7f2',
                        });
                    },
                    onFinish: () => (isGettingResi.value = false),
                },
            );
        }
    });
};

const bulkSchedulePickup = () => {
    if (!canSchedulePickup.value) {
        Swal.fire({
            icon: 'warning',
            title: 'Tidak bisa Schedule Pickup',
            html: `Order harus:<br>
                   • Status <strong>"Processing"</strong><br>
                   • Sudah memiliki order number Komerce`,
            confirmButtonText: 'OK',
            confirmButtonColor: '#ec4899',
            background: '#f2f7f2',
        });
        return;
    }

    const orderIds = ordersForSchedulePickup.value.map((o) => o.id);
    scheduleForm.value.order_ids = orderIds;
    showScheduleModal.value = true;
};

const submitSchedulePickup = () => {
    if (scheduleForm.value.order_ids.length === 0) return;

    isSchedulingPickup.value = true;

    router.post(route('admin.orders.schedule-pickup'), scheduleForm.value, {
        onSuccess: () => {
            showScheduleModal.value = false;
            selectedOrders.value.clear();
            isSelectAllPage.value = false;
            Swal.fire({
                title: 'Berhasil!',
                text: `Pickup berhasil dijadwalkan untuk ${scheduleForm.value.order_ids.length} order.`,
                icon: 'success',
                confirmButtonColor: '#ec4899',
                background: '#f2f7f2',
            });
            router.reload({ only: ['orders'] });
        },
        onError: (errors) => {
            Swal.fire({
                title: 'Error',
                text: errors.message || 'Gagal menjadwalkan pickup.',
                icon: 'error',
                confirmButtonColor: '#ec4899',
                background: '#f2f7f2',
            });
        },
        onFinish: () => {
            isSchedulingPickup.value = false;
        },
    });
};

const bulkPrintLabels = async () => {
    // 1. Validation
    if (!canPrintLabels.value) {
        Swal.fire({
            icon: 'warning',
            title: 'Cannot Print Labels',
            html: `Orders must:<br>• Be in <strong>"Pickup Scheduled"</strong> status<br>• Have a Komerce order number`,
            confirmButtonText: 'OK',
            confirmButtonColor: '#ec4899',
            background: '#f2f7f2',
        });
        return;
    }

    const orderIds = ordersForPrintLabels.value.map((o) => o.id);

    // 2. Confirmation
    const result = await Swal.fire({
        title: `Print Labels for ${orderIds.length} Orders?`,
        html: `Your browser might block multiple popups.<br>Please <strong>allow popups</strong> for this site if tabs do not open.`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Print Labels',
        confirmButtonColor: '#7c3aed',
        cancelButtonColor: '#6b7280',
        background: '#f2f7f2',
    });

    if (result.isConfirmed) {
        isPrintingLabels.value = true;

        // 3. Execution Loop (With Delay)
        for (let i = 0; i < orderIds.length; i++) {
            const orderId = orderIds[i];

            // Ensure 'admin.orders.label' matches the name in your web.php
            const url = route('admin.orders.label', orderId);

            // Open PDF in new tab
            window.open(url, '_blank');

            // Wait 800ms before opening the next tab to prevent browser blocking
            if (i < orderIds.length - 1) {
                await new Promise((resolve) => setTimeout(resolve, 800));
            }
        }

        // 4. Cleanup
        setTimeout(() => {
            isPrintingLabels.value = false;
            selectedOrders.value.clear();
            isSelectAllPage.value = false;

            Swal.fire({
                title: 'Done!',
                text: 'Label tabs have been opened successfully.',
                icon: 'success',
                confirmButtonColor: '#ec4899',
                background: '#f2f7f2',
                timer: 2000,
                showConfirmButton: false,
            });
        }, 1000);
    }
};

const bulkMarkShipped = () => {
    if (!canMarkShipped.value) {
        Swal.fire({
            icon: 'warning',
            title: 'Tidak bisa Mark as Shipped',
            html: `Order harus dalam status <strong>"Pickup Scheduled"</strong>.`,
            confirmButtonText: 'OK',
            confirmButtonColor: '#ec4899',
            background: '#f2f7f2',
        });
        return;
    }

    const eligibleOrders = ordersForMarkShipped.value;

    Swal.fire({
        title: `Mark as Shipped untuk ${eligibleOrders.length} Order?`,
        html: `Status akan berubah menjadi <strong>"Shipped"</strong>.<br>
               Konfirmasi bahwa kurir sudah mengambil paket.`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Mark as Shipped',
        confirmButtonColor: '#7c3aed',
        cancelButtonColor: '#6b7280',
        background: '#f2f7f2',
    }).then((result) => {
        if (result.isConfirmed) {
            isMarkingShipped.value = true;

            // Update masing-masing order SAMA SEPERTI DI SHOW
            const promises = eligibleOrders.map((order) => {
                return router.put(route('admin.orders.update', order.id), {
                    order_status: 'shipped',
                    resi_number: order.shipping_tracking_number || '', // Kirim order_no untuk diupdate
                });
            });

            Promise.all(promises)
                .then(() => {
                    selectedOrders.value.clear();
                    isSelectAllPage.value = false;
                    Swal.fire({
                        title: 'Berhasil!',
                        text: `${eligibleOrders.length} order ditandai sebagai shipped.`,
                        icon: 'success',
                        confirmButtonColor: '#ec4899',
                        background: '#f2f7f2',
                    });
                    router.reload({ only: ['orders'] });
                })
                .catch((error) => {
                    Swal.fire({
                        title: 'Error',
                        text:
                            error.message || 'Gagal mengupdate beberapa order.',
                        icon: 'error',
                        confirmButtonColor: '#ec4899',
                        background: '#f2f7f2',
                    });
                })
                .finally(() => {
                    isMarkingShipped.value = false;
                });
        }
    });
};

// TAMBAH FUNCTION BARU: BULK MARK COMPLETED
const bulkMarkCompleted = () => {
    if (!canMarkCompleted.value) {
        Swal.fire({
            icon: 'warning',
            title: 'Tidak bisa Mark as Completed',
            html: `Order harus dalam status <strong>"Shipped"</strong>.`,
            confirmButtonText: 'OK',
            confirmButtonColor: '#ec4899',
            background: '#f2f7f2',
        });
        return;
    }

    const eligibleOrders = ordersForMarkCompleted.value;

    Swal.fire({
        title: `Mark as Completed untuk ${eligibleOrders.length} Order?`,
        html: `Status akan berubah menjadi <strong>"Completed"</strong>.<br>
               Konfirmasi bahwa customer sudah menerima paket.`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Mark as Completed',
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#6b7280',
        background: '#f2f7f2',
    }).then((result) => {
        if (result.isConfirmed) {
            isMarkingCompleted.value = true;

            // Update masing-masing order ke status completed
            const promises = eligibleOrders.map((order) => {
                return router.put(route('admin.orders.update', order.id), {
                    order_status: 'completed',
                });
            });

            Promise.all(promises)
                .then(() => {
                    selectedOrders.value.clear();
                    isSelectAllPage.value = false;
                    Swal.fire({
                        title: 'Berhasil!',
                        text: `${eligibleOrders.length} order ditandai sebagai completed.`,
                        icon: 'success',
                        confirmButtonColor: '#ec4899',
                        background: '#f2f7f2',
                    });
                    router.reload({ only: ['orders'] });
                })
                .catch((error) => {
                    Swal.fire({
                        title: 'Error',
                        text:
                            error.message || 'Gagal mengupdate beberapa order.',
                        icon: 'error',
                        confirmButtonColor: '#ec4899',
                        background: '#f2f7f2',
                    });
                })
                .finally(() => {
                    isMarkingCompleted.value = false;
                });
        }
    });
};

const bulkCancel = () => {
    if (!canCancel.value) {
        Swal.fire({
            icon: 'warning',
            title: 'Tidak bisa Cancel',
            html: `Order tidak boleh dalam status <strong>"Completed"</strong> atau <strong>"Cancelled"</strong>.`,
            confirmButtonText: 'OK',
            confirmButtonColor: '#ec4899',
            background: '#f2f7f2',
        });
        return;
    }

    const orderIds = ordersForCancel.value.map((o) => o.id);
    cancelForm.value.order_ids = orderIds;
    showCancelModal.value = true;
};

const submitCancel = () => {
    if (!cancelForm.value.reason || cancelForm.value.reason.length < 5) {
        Swal.fire({
            icon: 'warning',
            title: 'Alasan Diperlukan',
            text: 'Mohon berikan alasan pembatalan (minimal 5 karakter).',
            confirmButtonColor: '#ec4899',
            background: '#f2f7f2',
        });
        return;
    }

    isCancelling.value = true;

    router.post(route('admin.orders.bulk-cancel'), cancelForm.value, {
        onSuccess: () => {
            showCancelModal.value = false;
            cancelForm.value.reason = '';
            selectedOrders.value.clear();
            isSelectAllPage.value = false;
            Swal.fire({
                title: 'Berhasil!',
                text: `${cancelForm.value.order_ids.length} order dibatalkan.`,
                icon: 'success',
                confirmButtonColor: '#ec4899',
                background: '#f2f7f2',
            });
            router.reload({ only: ['orders'] });
        },
        onError: (errors) => {
            Swal.fire({
                title: 'Error',
                text: errors.message || 'Gagal membatalkan order.',
                icon: 'error',
                confirmButtonColor: '#ec4899',
                background: '#f2f7f2',
            });
        },
        onFinish: () => (isCancelling.value = false),
    });
};
</script>

<template>
    <Head title="Order Management" />

    <div class="mx-auto max-w-7xl">
        <!-- HEADER SECTION -->
        <div
            class="mb-8 flex flex-col justify-between gap-6 md:flex-row md:items-center"
        >
            <div>
                <h1
                    class="bg-brand-600 bg-clip-text text-3xl font-extrabold text-transparent"
                >
                    Order Management
                </h1>
                <div class="mt-1 flex items-center gap-2">
                    <span
                        class="rounded-full bg-gray-100 px-2 py-0.5 text-xs font-bold text-gray-600"
                    >
                        {{ orders.total }} orders
                    </span>
                    <span
                        v-if="statusFilter !== 'all'"
                        class="rounded-full bg-brand-100 px-2 py-0.5 text-xs font-bold text-brand-700"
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
                <div class="group relative w-full md:w-64">
                    <Search
                        class="absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-gray-400"
                    />
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search Order ID..."
                        class="h-11 w-full rounded-xl border-2 border-brand-600 bg-white pr-4 pl-10 text-sm font-medium text-gray-900 shadow-sm transition-all focus:border-brand-600 focus:ring-2 focus:ring-brand-600"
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

<style scoped>
.no-scrollbar::-webkit-scrollbar {
    display: none;
}
.no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
.animate-in {
    animation: animateIn 0.2s ease-out;
}
@keyframes animateIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.zoom-in {
    animation: zoomIn 0.3s ease-out;
}
@keyframes zoomIn {
    from {
        opacity: 0;
        transform: scale(0.95);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}
</style>
