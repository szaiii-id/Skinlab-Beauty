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
        { id: 'all', label: 'Semua', icon: FileText },
        { id: 'pending', label: 'Menunggu', icon: Clock },
        { id: 'processing', label: 'Diproses', icon: ShoppingBag },
        { id: 'schedule_pickup', label: 'Pickup terjadwal', icon: Calendar },
        { id: 'shipped', label: 'Dikirim', icon: Truck },
        { id: 'completed', label: 'Selesai', icon: CheckCircle },
        {
            id: 'cancellation_requested',
            label: 'Minta batal',
            icon: AlertCircle,
        },
        { id: 'cancelled', label: 'Dibatalkan', icon: XCircle },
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
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton:
                        'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                    cancelButton:
                        'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                },
                icon: 'warning',
                title: 'Nomor resi belum bisa diambil',
                html: `Pesanan harus berstatus <strong>"Diproses"</strong> dan belum memiliki nomor resi.`,
                confirmButtonText: 'Mengerti',
            });
            return;
        }

        const orderIds = ordersForGetResi.value.map((o) => o.id);

        Swal.fire({
            customClass: {
                popup: 'rounded-2xl',
                confirmButton:
                    'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                cancelButton:
                    'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
            },
            title: `Ambil nomor resi untuk ${orderIds.length} pesanan?`,
            html: `Sistem akan mengambil <strong>nomor resi</strong>.<br>
                   Status pesanan tetap <strong>"Diproses"</strong>.`,
            icon: 'question',
            showCancelButton: true,
            cancelButtonText: 'Batal',
            confirmButtonText: 'Ya, ambil nomor resi',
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
                                customClass: {
                                    popup: 'rounded-2xl',
                                    confirmButton:
                                        'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                                    cancelButton:
                                        'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                                },
                                title: 'Berhasil!',
                                text: `${orderIds.length} pesanan mendapatkan nomor resi.`,
                                icon: 'success',
                            });
                            router.reload({ only: ['orders'] });
                        },
                        onError: () => {
                            Swal.fire({
                                customClass: {
                                    popup: 'rounded-2xl',
                                    confirmButton:
                                        'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                                    cancelButton:
                                        'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                                },
                                title: 'Gagal',
                                text: 'Nomor resi gagal diambil.',
                                icon: 'error',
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
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton:
                        'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                    cancelButton:
                        'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                },
                icon: 'warning',
                title: 'Pickup belum bisa dijadwalkan',
                html: `Pesanan harus:<br>
                       • berstatus <strong>"Diproses"</strong><br>
                       • sudah memiliki nomor resi`,
                confirmButtonText: 'Mengerti',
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
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton:
                            'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                        cancelButton:
                            'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                    },
                    title: 'Berhasil!',
                    text: `Pickup berhasil dijadwalkan untuk ${scheduleForm.value.order_ids.length} order.`,
                    icon: 'success',
                });
                router.reload({ only: ['orders'] });
            },
            onError: (errors) => {
                Swal.fire({
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton:
                            'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                        cancelButton:
                            'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                    },
                    title: 'Gagal',
                    text: errors.message || 'Gagal menjadwalkan pickup.',
                    icon: 'error',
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
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton:
                        'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                    cancelButton:
                        'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                },
                icon: 'warning',
                title: 'Label belum bisa dicetak',
                html: `Pesanan harus:<br>• berstatus <strong>"Pickup terjadwal"</strong><br>• sudah memiliki nomor resi`,
                confirmButtonText: 'Mengerti',
            });
            return;
        }

        const orderIds = ordersForPrintLabels.value.map((o) => o.id);

        // 2. Confirmation
        const result = await Swal.fire({
            customClass: {
                popup: 'rounded-2xl',
                confirmButton:
                    'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                cancelButton:
                    'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
            },
            title: `Cetak label ${orderIds.length} pesanan?`,
            html: `Perambanmu mungkin memblokir banyak tab sekaligus.<br>Izinkan <strong>popup</strong> untuk situs ini jika tab tidak terbuka.`,
            icon: 'question',
            showCancelButton: true,
            cancelButtonText: 'Batal',
            confirmButtonText: 'Ya, cetak label',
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
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton:
                            'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                        cancelButton:
                            'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                    },
                    title: 'Selesai',
                    text: 'Tab label berhasil dibuka.',
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false,
                });
            }, 1000);
        }
    };

    const bulkMarkShipped = () => {
        if (!canMarkShipped.value) {
            Swal.fire({
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton:
                        'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                    cancelButton:
                        'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                },
                icon: 'warning',
                title: 'Belum bisa ditandai dikirim',
                html: `Pesanan harus berstatus <strong>"Pickup terjadwal"</strong>.`,
                confirmButtonText: 'Mengerti',
            });
            return;
        }

        const eligibleOrders = ordersForMarkShipped.value;

        Swal.fire({
            customClass: {
                popup: 'rounded-2xl',
                confirmButton:
                    'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                cancelButton:
                    'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
            },
            title: `Tandai ${eligibleOrders.length} pesanan sebagai Dikirim?`,
            html: `Status akan berubah menjadi <strong>"Dikirim"</strong>.<br>
                   Konfirmasi bahwa kurir sudah mengambil paket.`,
            icon: 'question',
            showCancelButton: true,
            cancelButtonText: 'Batal',
            confirmButtonText: 'Ya, tandai dikirim',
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
                            customClass: {
                                popup: 'rounded-2xl',
                                confirmButton:
                                    'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                                cancelButton:
                                    'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                            },
                            title: 'Berhasil!',
                            text: `${eligibleOrders.length} pesanan ditandai Dikirim.`,
                            icon: 'success',
                        });
                        router.reload({ only: ['orders'] });
                    })
                    .catch((error) => {
                        Swal.fire({
                            customClass: {
                                popup: 'rounded-2xl',
                                confirmButton:
                                    'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                                cancelButton:
                                    'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                            },
                            title: 'Gagal',
                            text:
                                error.message ||
                                'Gagal memperbarui beberapa pesanan.',
                            icon: 'error',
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
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton:
                        'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                    cancelButton:
                        'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                },
                icon: 'warning',
                title: 'Belum bisa diselesaikan',
                html: `Pesanan harus berstatus <strong>"Dikirim"</strong>.`,
                confirmButtonText: 'Mengerti',
            });
            return;
        }

        const eligibleOrders = ordersForMarkCompleted.value;

        Swal.fire({
            customClass: {
                popup: 'rounded-2xl',
                confirmButton:
                    'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                cancelButton:
                    'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
            },
            title: `Selesaikan ${eligibleOrders.length} pesanan?`,
            html: `Status akan berubah menjadi <strong>"Selesai"</strong>.<br>
                   Konfirmasi bahwa pelanggan sudah menerima paket.`,
            icon: 'question',
            showCancelButton: true,
            cancelButtonText: 'Batal',
            confirmButtonText: 'Ya, selesaikan',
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
                            customClass: {
                                popup: 'rounded-2xl',
                                confirmButton:
                                    'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                                cancelButton:
                                    'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                            },
                            title: 'Berhasil!',
                            text: `${eligibleOrders.length} pesanan ditandai Selesai.`,
                            icon: 'success',
                        });
                        router.reload({ only: ['orders'] });
                    })
                    .catch((error) => {
                        Swal.fire({
                            customClass: {
                                popup: 'rounded-2xl',
                                confirmButton:
                                    'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                                cancelButton:
                                    'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                            },
                            title: 'Gagal',
                            text:
                                error.message ||
                                'Gagal mengupdate beberapa order.',
                            icon: 'error',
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
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton:
                        'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                    cancelButton:
                        'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                },
                icon: 'warning',
                title: 'Pesanan tidak bisa dibatalkan',
                html: `Pesanan tidak boleh berstatus <strong>"Selesai"</strong> atau <strong>"Dibatalkan"</strong>.`,
                confirmButtonText: 'Mengerti',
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
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton:
                        'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                    cancelButton:
                        'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                },
                icon: 'warning',
                title: 'Alasan Diperlukan',
                text: 'Mohon berikan alasan pembatalan (minimal 5 karakter).',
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
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton:
                            'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                        cancelButton:
                            'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                    },
                    title: 'Berhasil!',
                    text: `${cancelForm.value.order_ids.length} pesanan dibatalkan.`,
                    icon: 'success',
                });
                router.reload({ only: ['orders'] });
            },
            onError: (errors) => {
                Swal.fire({
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton:
                            'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                        cancelButton:
                            'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                    },
                    title: 'Gagal',
                    text: errors.message || 'Pembatalan pesanan gagal.',
                    icon: 'error',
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
