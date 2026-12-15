<script setup lang="ts">
import CancellationReviewModal from '@/components/CancellationReviewModal.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import {
    AlertCircle,
    Ban,
    Calendar,
    CalendarClock,
    Check,
    CheckCircle,
    CheckSquare,
    ChevronRight,
    Clock,
    Eye,
    FileText,
    Loader2,
    Mail,
    Package,
    Phone,
    Printer,
    Search,
    ShoppingBag,
    Truck,
    XCircle,
} from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { computed, ref, watch } from 'vue';

defineOptions({ layout: AdminLayout });

const props = defineProps({
    orders: Object,
    filters: Object,
    counts: Object,
});

// State
const search = ref(props.filters.search || '');
const statusFilter = ref(props.filters.status || 'all');
const searchDebounce = ref(null);

// State Bulk Action
const selectedOrders = ref(new Set());
const isSelectAllPage = ref(false);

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
const reviewOrder = ref(null);

const openReviewModal = (order) => {
    reviewOrder.value = order;
    showReviewModal.value = true;
};

// Form Data
const cancelForm = ref({
    reason: '',
    order_ids: [],
});

const scheduleForm = ref({
    order_ids: [],
    pickup_date: new Date().toISOString().split('T')[0],
    pickup_time: '16:00',
    pickup_vehicle: 'Motor',
});

// Formatters
const formatCurrency = (val) =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(val);
const formatDate = (date) =>
    new Date(date).toLocaleDateString('en-GB', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });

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

const getStatusClass = (status) => {
    const normalized = status.toLowerCase().replace(/_/g, ' ');

    if (normalized.includes('pickup') && normalized.includes('scheduled')) {
        return 'bg-pink-100 text-pink-800 border-pink-200 shadow-sm';
    }

    switch (status.toLowerCase()) {
        case 'pending':
            return 'bg-yellow-100 text-yellow-800 border-yellow-200 shadow-sm';
        case 'processing':
            return 'bg-blue-100 text-blue-800 border-blue-200 shadow-sm';
        case 'shipped':
            return 'bg-purple-100 text-purple-800 border-purple-200 shadow-sm';
        case 'completed':
            return 'bg-emerald-100 text-emerald-800 border-emerald-200 shadow-sm';
        case 'returned':
            return 'bg-red-50 text-red-800 border-red-200 shadow-sm';
        case 'cancellation_requested':
            return 'bg-orange-100 text-orange-800 border-orange-200 shadow-sm';
        case 'cancelled':
            return 'bg-red-100 text-red-800 border-red-200 shadow-sm';
        case 'canceled':
            return 'bg-red-100 text-red-800 border-red-200 shadow-sm';
        default:
            return 'bg-gray-100 text-gray-800 border-gray-200 shadow-sm';
    }
};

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
                    selectedOrders.value.clear();
                    isSelectAllPage.value = false;
                },
            },
        );
    }, 300);
});

// Helper Functions
const normalizeStatus = (status) => {
    const s = status.toLowerCase();
    if (s.includes('pickup') && s.includes('scheduled')) {
        return 'pickup_scheduled';
    }
    return s;
};

const canSelectOrder = (order) => {
    return !['completed', 'cancelled', 'returned'].includes(order.order_status);
};

// Computed: Filter orders untuk berbagai bulk actions
const selectedOrderObjects = computed(() => {
    return Array.from(selectedOrders.value)
        .map((id) => props.orders.data.find((o) => o.id === id))
        .filter((order) => order);
});

// 1. Get Resi (Book Shipment) - untuk orders yang processing TANPA order_no Komerce
const ordersForGetResi = computed(() => {
    return selectedOrderObjects.value.filter(
        (order) =>
            order.order_status === 'processing' &&
            !order.shipping_tracking_number,
    );
});

const canGetResi = computed(() => {
    return ordersForGetResi.value.length > 0;
});

// 2. Schedule Pickup - untuk orders yang processing DENGAN order_no Komerce
const ordersForSchedulePickup = computed(() => {
    return selectedOrderObjects.value.filter(
        (order) =>
            order.order_status === 'processing' &&
            order.shipping_tracking_number,
    );
});

const canSchedulePickup = computed(() => {
    return ordersForSchedulePickup.value.length > 0;
});

// 3. Print Labels - untuk orders yang sudah di-schedule (pickup_scheduled)
const ordersForPrintLabels = computed(() => {
    return selectedOrderObjects.value.filter(
        (order) =>
            normalizeStatus(order.order_status) === 'pickup_scheduled' &&
            order.shipping_tracking_number,
    );
});

const canPrintLabels = computed(() => {
    return ordersForPrintLabels.value.length > 0;
});

// 4. Mark as Shipped - untuk orders yang pickup_scheduled
const ordersForMarkShipped = computed(() => {
    return selectedOrderObjects.value.filter(
        (order) => normalizeStatus(order.order_status) === 'pickup_scheduled',
    );
});

const canMarkShipped = computed(() => {
    return ordersForMarkShipped.value.length > 0;
});

// 5. Mark as Completed - untuk orders yang shipped
const ordersForMarkCompleted = computed(() => {
    return selectedOrderObjects.value.filter(
        (order) => order.order_status === 'shipped',
    );
});

const canMarkCompleted = computed(() => {
    return ordersForMarkCompleted.value.length > 0;
});

// 6. Cancel Orders - untuk orders yang belum completed/cancelled
const ordersForCancel = computed(() => {
    return selectedOrderObjects.value.filter(
        (order) =>
            !['completed', 'cancelled', 'returned'].includes(
                order.order_status,
            ),
    );
});

const canCancel = computed(() => {
    return ordersForCancel.value.length > 0;
});

// Selection Logic
const toggleSelectOrder = (id) => {
    if (selectedOrders.value.has(id)) {
        selectedOrders.value.delete(id);
    } else {
        selectedOrders.value.add(id);
    }
    updateSelectAllState();
};

const toggleSelectAllPage = () => {
    if (isSelectAllPage.value) {
        selectedOrders.value.clear();
    } else {
        props.orders.data.forEach((order) => {
            if (canSelectOrder(order)) {
                selectedOrders.value.add(order.id);
            }
        });
    }
    isSelectAllPage.value = !isSelectAllPage.value;
};

const updateSelectAllState = () => {
    if (props.orders.data.length === 0) {
        isSelectAllPage.value = false;
        return;
    }

    const selectableOrders = props.orders.data.filter(canSelectOrder);

    if (selectableOrders.length === 0) {
        isSelectAllPage.value = false;
        return;
    }

    isSelectAllPage.value = selectableOrders.every((order) =>
        selectedOrders.value.has(order.id),
    );
};

// BULK ACTIONS
const bulkGetResi = () => {
    if (!canGetResi.value) {
        Swal.fire({
            icon: 'warning',
            title: 'Tidak bisa Get Order Number',
            html: `Order harus dalam status <strong>"Processing"</strong> dan belum memiliki order number Komerce.`,
            confirmButtonText: 'OK',
            confirmButtonColor: '#ec4899',
            background: '#fdf2f8',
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
        background: '#fdf2f8',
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
                            background: '#fdf2f8',
                        });
                        router.reload({ only: ['orders'] });
                    },
                    onError: () => {
                        Swal.fire({
                            title: 'Error',
                            text: 'Gagal mendapatkan order number.',
                            icon: 'error',
                            confirmButtonColor: '#ec4899',
                            background: '#fdf2f8',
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
            background: '#fdf2f8',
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
                background: '#fdf2f8',
            });
            router.reload({ only: ['orders'] });
        },
        onError: (errors) => {
            Swal.fire({
                title: 'Error',
                text: errors.message || 'Gagal menjadwalkan pickup.',
                icon: 'error',
                confirmButtonColor: '#ec4899',
                background: '#fdf2f8',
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
            background: '#fdf2f8',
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
        background: '#fdf2f8',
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
                background: '#fdf2f8',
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
            background: '#fdf2f8',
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
        background: '#fdf2f8',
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
                        background: '#fdf2f8',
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
                        background: '#fdf2f8',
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
            background: '#fdf2f8',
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
        background: '#fdf2f8',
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
                        background: '#fdf2f8',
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
                        background: '#fdf2f8',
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
            background: '#fdf2f8',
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
            background: '#fdf2f8',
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
                background: '#fdf2f8',
            });
            router.reload({ only: ['orders'] });
        },
        onError: (errors) => {
            Swal.fire({
                title: 'Error',
                text: errors.message || 'Gagal membatalkan order.',
                icon: 'error',
                confirmButtonColor: '#ec4899',
                background: '#fdf2f8',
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
                    class="bg-gradient-to-r from-pink-600 to-rose-600 bg-clip-text text-3xl font-extrabold text-transparent"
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
                        class="rounded-full bg-pink-100 px-2 py-0.5 text-xs font-bold text-pink-700"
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
                <!-- BULK ACTIONS SECTION -->
                <div
                    v-if="selectedOrders.size > 0"
                    class="flex animate-in flex-wrap items-center gap-2 fade-in slide-in-from-bottom-2"
                >
                    <div
                        class="rounded-lg border border-pink-200 bg-pink-50 px-3 py-1.5 text-sm font-medium text-pink-700"
                    >
                        {{ selectedOrders.size }} selected
                    </div>

                    <!-- 1. GET ORDER NUMBER Button -->
                    <button
                        v-if="canGetResi"
                        @click="bulkGetResi"
                        :disabled="isGettingResi"
                        class="flex h-11 items-center gap-2 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-4 font-bold text-white shadow-sm transition-all hover:from-blue-700 hover:to-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
                        :title="`Get Komerce order number untuk ${ordersForGetResi.length} order`"
                    >
                        <Loader2
                            v-if="isGettingResi"
                            class="h-4 w-4 animate-spin"
                        />
                        <Package v-else class="h-4 w-4" />
                        Get Order No ({{ ordersForGetResi.length }})
                    </button>

                    <!-- 2. SCHEDULE PICKUP Button -->
                    <button
                        v-if="canSchedulePickup"
                        @click="bulkSchedulePickup"
                        :disabled="isSchedulingPickup"
                        class="flex h-11 items-center gap-2 rounded-xl bg-gradient-to-r from-pink-600 to-rose-600 px-4 font-bold text-white shadow-sm transition-all hover:from-pink-700 hover:to-rose-700 disabled:cursor-not-allowed disabled:opacity-50"
                        :title="`Schedule pickup untuk ${ordersForSchedulePickup.length} order`"
                    >
                        <Loader2
                            v-if="isSchedulingPickup"
                            class="h-4 w-4 animate-spin"
                        />
                        <CalendarClock v-else class="h-4 w-4" />
                        Schedule Pickup ({{ ordersForSchedulePickup.length }})
                    </button>

                    <!-- 3. PRINT LABELS Button -->
                    <button
                        v-if="canPrintLabels"
                        @click="bulkPrintLabels"
                        :disabled="isPrintingLabels"
                        class="flex h-11 items-center gap-2 rounded-xl bg-gradient-to-r from-purple-600 to-violet-600 px-4 font-bold text-white shadow-sm transition-all hover:from-purple-700 hover:to-violet-700 disabled:cursor-not-allowed disabled:opacity-50"
                        :title="`Print label untuk ${ordersForPrintLabels.length} order`"
                    >
                        <Loader2
                            v-if="isPrintingLabels"
                            class="h-4 w-4 animate-spin"
                        />
                        <Printer v-else class="h-4 w-4" />
                        Print Label ({{ ordersForPrintLabels.length }})
                    </button>

                    <!-- 4. MARK AS SHIPPED Button -->
                    <button
                        v-if="canMarkShipped"
                        @click="bulkMarkShipped"
                        :disabled="isMarkingShipped"
                        class="flex h-11 items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-green-600 px-4 font-bold text-white shadow-sm transition-all hover:from-emerald-700 hover:to-green-700 disabled:cursor-not-allowed disabled:opacity-50"
                        :title="`Mark as shipped untuk ${ordersForMarkShipped.length} order`"
                    >
                        <Loader2
                            v-if="isMarkingShipped"
                            class="h-4 w-4 animate-spin"
                        />
                        <CheckSquare v-else class="h-4 w-4" />
                        Mark Shipped ({{ ordersForMarkShipped.length }})
                    </button>

                    <!-- 5. MARK AS COMPLETED Button (BARU) -->
                    <button
                        v-if="canMarkCompleted"
                        @click="bulkMarkCompleted"
                        :disabled="isMarkingCompleted"
                        class="flex h-11 items-center gap-2 rounded-xl bg-gradient-to-r from-teal-600 to-cyan-600 px-4 font-bold text-white shadow-sm transition-all hover:from-teal-700 hover:to-cyan-700 disabled:cursor-not-allowed disabled:opacity-50"
                        :title="`Mark as completed untuk ${ordersForMarkCompleted.length} order`"
                    >
                        <Loader2
                            v-if="isMarkingCompleted"
                            class="h-4 w-4 animate-spin"
                        />
                        <Check v-else class="h-4 w-4" />
                        Mark Completed ({{ ordersForMarkCompleted.length }})
                    </button>

                    <!-- 6. CANCEL Button -->
                    <button
                        v-if="canCancel"
                        @click="bulkCancel"
                        :disabled="isCancelling"
                        class="flex h-11 items-center gap-2 rounded-xl bg-gradient-to-r from-red-600 to-rose-600 px-4 font-bold text-white shadow-sm transition-all hover:from-red-700 hover:to-rose-700 disabled:cursor-not-allowed disabled:opacity-50"
                        :title="`Cancel ${ordersForCancel.length} order`"
                    >
                        <Loader2
                            v-if="isCancelling"
                            class="h-4 w-4 animate-spin"
                        />
                        <Ban v-else class="h-4 w-4" />
                        Cancel ({{ ordersForCancel.length }})
                    </button>

                    <!-- CLEAR SELECTION Button -->
                    <button
                        @click="
                            selectedOrders.clear();
                            isSelectAllPage = false;
                        "
                        class="flex h-11 items-center gap-2 rounded-xl border border-gray-300 bg-white px-4 font-bold text-gray-700 shadow-sm transition-all hover:bg-gray-50"
                    >
                        Clear
                    </button>
                </div>

                <!-- Search Box -->
                <div class="group relative w-full md:w-64">
                    <Search
                        class="absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-gray-400"
                    />
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search Order ID..."
                        class="h-11 w-full rounded-xl border-2 border-pink-300 bg-white pr-4 pl-10 text-sm font-medium text-gray-900 shadow-sm transition-all focus:border-pink-500 focus:ring-2 focus:ring-pink-500"
                    />
                </div>
            </div>
        </div>

        <!-- TABS -->
        <div class="mb-6 flex flex-wrap gap-3">
            <button
                v-for="tab in tabs"
                :key="tab.id"
                @click="statusFilter = tab.id"
                class="relative flex items-center gap-2 rounded-lg border-2 px-4 py-2.5 text-sm font-medium transition-all"
                :class="
                    statusFilter === tab.id
                        ? tab.id === 'schedule_pickup'
                            ? 'border-pink-300 bg-gradient-to-r from-pink-100 to-rose-100 text-pink-700 shadow-sm'
                            : 'border-rose-300 bg-gradient-to-r from-rose-50 to-pink-50 text-rose-700 shadow-sm'
                        : 'border-gray-100 border-transparent bg-white text-gray-600 hover:border-pink-100 hover:bg-gray-50'
                "
            >
                <component :is="tab.icon" class="h-4 w-4" />
                {{ tab.label }}

                <span
                    v-if="
                        !['all', 'completed', 'cancelled'].includes(tab.id) &&
                        counts &&
                        counts[tab.id] > 0
                    "
                    class="ml-1.5 flex h-5 min-w-[20px] items-center justify-center rounded-full border border-white bg-rose-600 px-1.5 text-[10px] font-bold text-white shadow-sm"
                >
                    {{ counts[tab.id] }}
                </span>
            </button>
        </div>

        <!-- ORDERS TABLE -->
        <div
            class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-xl shadow-gray-100/50"
        >
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50/80">
                    <tr>
                        <th class="w-10 px-6 py-4">
                            <input
                                type="checkbox"
                                :checked="isSelectAllPage"
                                @change="toggleSelectAllPage"
                                class="h-4 w-4 cursor-pointer rounded border-2 border-gray-300 text-pink-600 focus:ring-pink-500"
                                :disabled="
                                    orders.data.length === 0 ||
                                    orders.data.every((o) => !canSelectOrder(o))
                                "
                                :title="
                                    orders.data.every((o) => !canSelectOrder(o))
                                        ? 'No selectable orders in this view'
                                        : ''
                                "
                            />
                        </th>
                        <th
                            class="px-6 py-4 text-left text-xs font-extrabold tracking-wider text-gray-400 uppercase"
                        >
                            Order Details
                        </th>
                        <th
                            class="px-6 py-4 text-left text-xs font-extrabold tracking-wider text-gray-400 uppercase"
                        >
                            Customer
                        </th>
                        <th
                            class="px-6 py-4 text-left text-xs font-extrabold tracking-wider text-gray-400 uppercase"
                        >
                            Total & Payment
                        </th>
                        <th
                            class="px-6 py-4 text-left text-xs font-extrabold tracking-wider text-gray-400 uppercase"
                        >
                            Status
                        </th>
                        <th
                            class="px-6 py-4 text-right text-xs font-extrabold tracking-wider text-gray-400 uppercase"
                        >
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr
                        v-for="order in orders.data"
                        :key="order.id"
                        class="group transition-colors hover:bg-pink-50/30"
                    >
                        <td class="px-6 py-4">
                            <input
                                type="checkbox"
                                :checked="selectedOrders.has(order.id)"
                                @change="toggleSelectOrder(order.id)"
                                :disabled="!canSelectOrder(order)"
                                class="h-4 w-4 cursor-pointer rounded border-2 border-gray-300 text-pink-600 focus:ring-pink-500 disabled:cursor-not-allowed disabled:opacity-50"
                                :title="
                                    !canSelectOrder(order)
                                        ? `Cannot select ${order.order_status} orders`
                                        : ''
                                "
                            />
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-gray-900"
                                    >#{{ order.order_number }}</span
                                >
                                <span
                                    class="mt-0.5 flex items-center gap-1 text-xs text-gray-500"
                                >
                                    <Clock class="h-3 w-3" />
                                    {{ formatDate(order.created_at) }}
                                </span>

                                <!-- Order Number Komerce -->
                                <div
                                    v-if="order.shipping_tracking_number"
                                    class="mt-2 flex flex-col gap-1"
                                >
                                    <div class="flex items-center gap-1">
                                        <Package
                                            class="h-3 w-3 text-blue-500"
                                        />
                                        <span
                                            class="rounded bg-blue-50 px-2 py-0.5 font-mono text-[10px] text-blue-600"
                                        >
                                            {{ order.shipping_tracking_number }}
                                        </span>
                                    </div>
                                    <span
                                        v-if="order.shipping_courier"
                                        class="text-[10px] text-gray-600"
                                    >
                                        {{ order.shipping_courier }}
                                    </span>
                                </div>

                                <!-- AWB dari Schedule Pickup -->
                                <div v-if="order.resi_number" class="mt-1">
                                    <div
                                        class="rounded border border-green-200 bg-green-50 px-2 py-0.5 text-[10px] text-green-600"
                                    >
                                        🚚 AWB: {{ order.resi_number }}
                                    </div>
                                </div>

                                <!-- Status Indicators -->
                                <div
                                    v-if="order.order_status === 'processing'"
                                    class="mt-2"
                                >
                                    <div
                                        v-if="!order.shipping_tracking_number"
                                        class="rounded border border-amber-200 bg-amber-50 px-2 py-0.5 text-[10px] text-amber-600"
                                    >
                                        ⚠️ Need Order Number
                                    </div>
                                    <div
                                        v-else
                                        class="rounded border border-blue-200 bg-blue-50 px-2 py-0.5 text-[10px] text-blue-600"
                                    >
                                        ✓ Ready for Schedule Pickup
                                    </div>
                                </div>

                                <div
                                    v-if="
                                        normalizeStatus(order.order_status) ===
                                        'pickup_scheduled'
                                    "
                                    class="mt-2 rounded border border-pink-200 bg-pink-50 px-2 py-0.5 text-[10px] text-pink-600"
                                >
                                    📅 Ready for Print Label
                                </div>

                                <div
                                    v-if="order.order_status === 'shipped'"
                                    class="mt-2 rounded border border-purple-200 bg-purple-50 px-2 py-0.5 text-[10px] text-purple-600"
                                >
                                    🚚 Ready for Mark as Completed
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-pink-400 to-rose-500 text-xs font-bold text-white"
                                >
                                    {{ order.user?.name?.charAt(0) || 'U' }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900">
                                        {{ order.user?.name || 'Guest' }}
                                    </p>
                                    <p
                                        class="flex items-center gap-1 text-xs text-gray-500"
                                    >
                                        <Mail class="h-3 w-3" />
                                        {{ order.user?.email }}
                                    </p>
                                    <p
                                        v-if="order.user?.phone_number"
                                        class="flex items-center gap-1 text-xs text-gray-500"
                                    >
                                        <Phone class="h-3 w-3" />
                                        {{ order.user.phone_number }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-gray-900">
                                {{ formatCurrency(order.total_amount) }}
                            </div>
                            <div
                                class="mt-1 w-fit rounded-full border-2 px-2 py-0.5 text-xs font-medium tracking-wide uppercase"
                                :class="
                                    order.payment_status === 'paid'
                                        ? 'border-emerald-300 bg-emerald-100 text-emerald-800'
                                        : 'border-gray-300 bg-gray-100 text-gray-700'
                                "
                            >
                                {{ order.payment_status }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span
                                class="inline-flex w-fit items-center gap-1.5 rounded-full border-2 px-3 py-1 text-[10px] font-bold tracking-wider whitespace-nowrap uppercase sm:text-xs"
                                :class="getStatusClass(order.order_status)"
                            >
                                <span
                                    class="h-1.5 w-1.5 shrink-0 rounded-full"
                                    :class="{
                                        'bg-yellow-500':
                                            order.order_status === 'pending',
                                        'bg-blue-500':
                                            order.order_status === 'processing',
                                        'bg-pink-500':
                                            normalizeStatus(
                                                order.order_status,
                                            ) === 'pickup_scheduled',
                                        'bg-purple-500':
                                            order.order_status === 'shipped',
                                        'bg-emerald-500':
                                            order.order_status === 'completed',
                                        'bg-red-500': [
                                            'cancelled',
                                            'returned',
                                        ].includes(order.order_status),
                                    }"
                                ></span>
                                {{ order.order_status.replace(/_/g, ' ') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button
                                    v-if="
                                        order.order_status ===
                                        'cancellation_requested'
                                    "
                                    @click="openReviewModal(order)"
                                    class="mr-2 flex items-center gap-1 rounded-lg bg-orange-500 px-3 py-1.5 text-xs font-bold text-white shadow-sm transition-all hover:bg-orange-600"
                                >
                                    <Eye class="h-3 w-3" /> Review
                                </button>
                                <Link
                                    :href="route('admin.orders.show', order.id)"
                                    class="group flex items-center gap-1 rounded-lg bg-gradient-to-r from-pink-600 to-rose-600 px-3 py-1.5 text-xs font-bold text-white shadow-sm transition-all hover:from-pink-700 hover:to-rose-700"
                                >
                                    Detail
                                    <ChevronRight
                                        class="h-3 w-3 transition-transform group-hover:translate-x-0.5"
                                    />
                                </Link>
                            </div>
                        </td>
                    </tr>

                    <!-- EMPTY STATE -->
                    <tr v-if="orders.data.length === 0">
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div
                                class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full border-2 border-pink-100 bg-gradient-to-br from-pink-50 to-rose-50"
                            >
                                <ShoppingBag class="h-8 w-8 text-pink-300" />
                            </div>
                            <h3 class="text-lg font-bold text-gray-900">
                                No orders found
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">
                                Try adjusting your search or filters.
                            </p>
                            <button
                                @click="
                                    statusFilter = 'all';
                                    search = '';
                                "
                                class="mt-3 rounded-lg border-2 border-pink-200 bg-gradient-to-r from-pink-50 to-rose-50 px-4 py-2 text-sm font-bold text-pink-700 transition-all hover:border-pink-300"
                            >
                                Reset Filters
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- PAGINATION -->
            <div
                v-if="orders.links.length > 3"
                class="border-t border-gray-100 bg-gray-50/50 px-6 py-4"
            >
                <div class="flex justify-end gap-1">
                    <Link
                        v-for="(link, k) in orders.links"
                        :key="k"
                        :href="link.url || '#'"
                        class="rounded-lg border-2 px-3 py-1.5 text-xs font-medium transition-all"
                        :class="
                            link.active
                                ? 'border-pink-600 bg-gradient-to-r from-pink-600 to-rose-600 text-white shadow-sm'
                                : 'border-transparent text-gray-600 hover:border-pink-200 hover:bg-white'
                        "
                    >
                        <span v-html="link.label" />
                    </Link>
                </div>
            </div>
        </div>
    </div>

    <!-- CANCEL MODAL -->
    <div
        v-if="showCancelModal"
        class="fixed inset-0 z-[100] flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
    >
        <div
            class="w-full max-w-md animate-in rounded-2xl border-2 border-red-200 bg-white p-6 shadow-2xl zoom-in-95"
        >
            <div class="mb-6 flex items-center gap-3">
                <div
                    class="flex h-12 w-12 items-center justify-center rounded-full border-2 border-red-200 bg-gradient-to-br from-red-100 to-rose-100"
                >
                    <Ban class="h-6 w-6 text-red-600" />
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900">
                        Cancel {{ cancelForm.order_ids.length }} Orders
                    </h3>
                    <p class="mt-1 text-sm text-gray-600">
                        This action will cancel selected orders and restore
                        stock quantity.
                    </p>
                </div>
            </div>

            <div class="mb-6">
                <label class="mb-2 block text-sm font-semibold text-gray-800">
                    Cancellation Reason <span class="text-red-500">*</span>
                </label>
                <textarea
                    v-model="cancelForm.reason"
                    rows="4"
                    class="w-full resize-none rounded-xl border-2 border-gray-300 bg-white p-3 text-sm text-gray-900 placeholder-gray-400 focus:border-red-500 focus:ring-red-500"
                    placeholder="Please provide detailed reason for cancellation (minimum 5 characters)..."
                ></textarea>
                <div class="mt-2 flex items-center justify-between">
                    <p class="text-xs text-gray-500">
                        This note will be visible in order history.
                    </p>
                    <p
                        class="text-xs"
                        :class="
                            cancelForm.reason.length >= 5
                                ? 'text-green-600'
                                : 'text-red-600'
                        "
                    >
                        {{ cancelForm.reason.length }}/5 characters
                    </p>
                </div>
            </div>

            <div class="flex gap-3">
                <button
                    @click="
                        showCancelModal = false;
                        cancelForm.reason = '';
                    "
                    class="flex-1 rounded-xl border-2 border-gray-300 py-3 text-sm font-bold text-gray-700 transition-colors hover:bg-gray-50"
                >
                    Cancel
                </button>
                <button
                    @click="submitCancel"
                    :disabled="isCancelling || cancelForm.reason.length < 5"
                    class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-red-600 to-rose-600 py-3 text-sm font-bold text-white shadow-lg shadow-red-200 transition-all hover:from-red-700 hover:to-rose-700 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    <Loader2 v-if="isCancelling" class="h-4 w-4 animate-spin" />
                    {{
                        isCancelling
                            ? 'Processing...'
                            : `Cancel ${cancelForm.order_ids.length} Orders`
                    }}
                </button>
            </div>
        </div>
    </div>

    <!-- SCHEDULE PICKUP MODAL -->
    <div
        v-if="showScheduleModal"
        class="fixed inset-0 z-[100] flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
    >
        <div
            class="w-full max-w-md animate-in rounded-2xl border-2 border-emerald-200 bg-white p-6 shadow-2xl zoom-in-95"
        >
            <div class="mb-7 flex items-center justify-between">
                <div class="flex items-center gap-3.5">
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-full border-2 border-emerald-200 bg-gradient-to-br from-emerald-100 to-green-100"
                    >
                        <CalendarClock class="h-6 w-6 text-emerald-600" />
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">
                            Schedule Physical Pickup
                        </h3>
                        <p class="text-sm text-gray-600">
                            Call courier to pick up packages.
                        </p>
                    </div>
                </div>
                <button
                    @click="showScheduleModal = false"
                    class="text-xl text-gray-500 transition-colors hover:text-emerald-700"
                >
                    ✕
                </button>
            </div>

            <div class="space-y-5">
                <div>
                    <label
                        class="mb-2 block text-sm font-semibold text-gray-800"
                        >Pickup Date</label
                    >
                    <input
                        v-model="scheduleForm.pickup_date"
                        type="date"
                        class="w-full rounded-lg border-2 border-gray-300 bg-white px-3 py-2.5 text-base text-gray-900 shadow-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500"
                        :min="new Date().toISOString().split('T')[0]"
                    />
                </div>
                <div>
                    <label
                        class="mb-2 block text-sm font-semibold text-gray-800"
                        >Pickup Time</label
                    >
                    <input
                        v-model="scheduleForm.pickup_time"
                        type="time"
                        class="w-full rounded-lg border-2 border-gray-300 bg-white px-3 py-2.5 text-base text-gray-900 shadow-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500"
                    />
                    <p class="mt-2 text-xs text-gray-600">
                        Must be at least 90 mins from now.
                    </p>
                </div>
                <div>
                    <label
                        class="mb-2 block text-sm font-semibold text-gray-800"
                        >Vehicle Type</label
                    >
                    <select
                        v-model="scheduleForm.pickup_vehicle"
                        class="w-full rounded-lg border-2 border-gray-300 bg-white px-3 py-2.5 text-base text-gray-900 shadow-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500"
                    >
                        <option value="Motor">Motorcycle (&lt; 5kg)</option>
                        <option value="Mobil">Car (Bulk / Medium)</option>
                        <option value="Truk">Truck (Large / Heavy)</option>
                    </select>
                </div>

                <!-- Order Info -->
                <div
                    class="mt-5 rounded-lg border-2 border-emerald-200 bg-gradient-to-r from-emerald-50 to-green-50 p-4"
                >
                    <p class="mb-2 text-sm font-semibold text-gray-900">
                        {{ scheduleForm.order_ids.length }} Orders Ready for
                        Schedule Pickup
                    </p>
                    <div
                        class="max-h-24 space-y-1 overflow-y-auto text-xs text-emerald-700"
                    >
                        <div
                            v-for="orderId in scheduleForm.order_ids"
                            :key="orderId"
                            class="flex items-center gap-2"
                        >
                            <span class="font-mono">#{{ orderId }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex gap-3">
                <button
                    @click="showScheduleModal = false"
                    class="flex-1 rounded-lg border-2 border-gray-300 py-3 text-base font-bold text-gray-800 transition-colors hover:border-emerald-400 hover:bg-emerald-50"
                >
                    Cancel
                </button>
                <button
                    @click="submitSchedulePickup"
                    :disabled="isSchedulingPickup"
                    class="flex flex-1 items-center justify-center gap-2.5 rounded-lg bg-gradient-to-r from-emerald-600 to-green-600 py-3 text-base font-bold text-white shadow-md transition-all duration-300 hover:from-emerald-700 hover:to-green-700 hover:shadow-lg"
                >
                    <Loader2
                        v-if="isSchedulingPickup"
                        class="h-5 w-5 animate-spin"
                    />
                    {{
                        isSchedulingPickup ? 'Scheduling...' : 'Schedule Pickup'
                    }}
                </button>
            </div>
        </div>
    </div>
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
