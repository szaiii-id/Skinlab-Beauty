import type { useAdminOrderSelection } from '@/composables/useAdminOrderSelection';
import type { AdminOrderTableRow } from '@/lib/order-types';
import { router } from '@inertiajs/vue3';
import {
    AlertCircle,
    Calendar,
    CheckCircle,
    Clock,
    FileText,
    ShoppingBag,
    Truck,
    XCircle,
} from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { ref, watch } from 'vue';

type AdminOrderSelection = ReturnType<typeof useAdminOrderSelection>;

/**
 * Search/filter state and bulk actions for the admin orders
 * list page (pages/Admin/Orders/Index.vue): get-resi,
 * schedule pickup, print labels, mark shipped/completed,
 * and bulk cancel — alongside the selection composable that
 * decides which orders are eligible for each action.
 * Extracted verbatim from the page component.
 */
export function useAdminOrderListActions(
    selection: AdminOrderSelection,
    filters: { search?: string | null; status?: string | null },
) {
    const {
        selectedOrders,
        isSelectAllPage,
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
        clearSelection,
    } = selection;
    // State
    const search = ref(filters.search || '');
    const statusFilter = ref(filters.status || 'all');
    const searchDebounce = ref<number | undefined>(undefined);

    // State & logic bulk action (see composables/useAdminOrderSelection)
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
                                error.message ||
                                'Gagal mengupdate beberapa order.',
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
                                error.message ||
                                'Gagal mengupdate beberapa order.',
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

    return {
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
    };
}
