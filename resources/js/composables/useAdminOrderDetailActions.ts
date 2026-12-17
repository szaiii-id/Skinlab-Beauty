import { normalizeOrderStatus, orderStatusLabel } from '@/lib/order-status';
import { router, useForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { computed, ref } from 'vue';

export interface AdminOrderDetail {
    id: number;
    order_number?: string;
    order_status: string;
    status?: string;
    payment_status?: string;
    shipping_tracking_number?: string | null;
    shipping_courier?: string | null;
    resi_number?: string | null;
    [key: string]: unknown;
}

const SWAL_BUTTONS = {
    cancelButtonText: 'Batal',
    customClass: {
        popup: 'rounded-2xl',
        confirmButton:
            'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
        cancelButton:
            'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
    },
} as const;

/**
 * State, permissions, and actions for the admin order detail page.
 *
 * Extracted from the page component so the permission matrix and the
 * confirmation flows can be unit-tested with router/Swal mocked.
 * `getOrder` must return the current order prop (reactive).
 */
export function useAdminOrderDetailActions(getOrder: () => AdminOrderDetail) {
    const isPrinting = ref(false);
    const isBooking = ref(false);

    const form = useForm({
        order_status: getOrder().order_status,
        resi_number: getOrder().resi_number || '',
    });

    const showScheduleModal = ref(false);
    const scheduleForm = useForm({
        order_ids: [getOrder().id],
        pickup_date: new Date().toISOString().split('T')[0],
        pickup_time: '16:00',
        pickup_vehicle: 'Motor',
    });

    const normalizedStatus = computed(() =>
        normalizeOrderStatus(getOrder().order_status),
    );

    const statusDisplay = computed(() =>
        orderStatusLabel(getOrder().order_status),
    );

    const canPrintLabel = computed(() => {
        return (
            !!getOrder().shipping_tracking_number &&
            (normalizedStatus.value === 'pickup_scheduled' ||
                normalizedStatus.value === 'shipped' ||
                normalizedStatus.value === 'completed')
        );
    });

    const canMarkAsShipped = computed(
        () => normalizedStatus.value === 'pickup_scheduled',
    );

    const canMarkAsCompleted = computed(
        () => getOrder().order_status === 'shipped',
    );

    const isPickupScheduled = computed(
        () => normalizedStatus.value === 'pickup_scheduled',
    );

    const printLabel = () => {
        if (!canPrintLabel.value) {
            Swal.fire({
                icon: 'warning',
                title: 'Label belum bisa dicetak',
                html: `Pesanan harus berstatus <strong>"Pickup terjadwal"</strong> dulu.<br>
                  Jadwalkan pickup sebelum mencetak label.`,
                confirmButtonText: 'Mengerti',
                ...SWAL_BUTTONS,
            });
            return;
        }

        isPrinting.value = true;
        const labelUrl = route('admin.orders.label', getOrder().id);
        window.open(labelUrl, '_blank');

        setTimeout(() => {
            isPrinting.value = false;
        }, 1000);
    };

    const requestBooking = () => {
        Swal.fire({
            title: 'Ambil nomor resi?',
            text: `Meminta nomor resi dari ${getOrder().shipping_courier || 'Kurir'}…`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, ambil resi',
            ...SWAL_BUTTONS,
        }).then((result) => {
            if (result.isConfirmed) {
                isBooking.value = true;
                router.post(
                    route('admin.orders.book', getOrder().id),
                    {},
                    {
                        onSuccess: () =>
                            Swal.fire({
                                title: 'Berhasil',
                                text: 'Nomor resi berhasil dibuat!',
                                icon: 'success',
                                ...SWAL_BUTTONS,
                            }),
                        onError: (err: { message?: string }) =>
                            Swal.fire({
                                title: 'Gagal',
                                text:
                                    err.message ||
                                    'Pembuatan resi gagal. Coba lagi sebentar.',
                                icon: 'error',
                                ...SWAL_BUTTONS,
                            }),
                        onFinish: () => {
                            isBooking.value = false;
                        },
                    },
                );
            }
        });
    };

    const submitSchedule = () => {
        if (!getOrder().shipping_tracking_number) {
            Swal.fire({
                icon: 'error',
                title: 'Nomor resi belum ada',
                text: 'Ambil nomor resi dulu sebelum menjadwalkan pickup.',
                ...SWAL_BUTTONS,
            });
            return;
        }

        scheduleForm.post(route('admin.orders.schedule-pickup'), {
            onSuccess: () => {
                showScheduleModal.value = false;
                Swal.fire({
                    title: 'Terjadwal!',
                    text: 'Pickup kurir sudah dijadwalkan.',
                    icon: 'success',
                    ...SWAL_BUTTONS,
                });
            },
            onError: (err: { message?: string }) =>
                Swal.fire({
                    title: 'Gagal',
                    text:
                        err.message ||
                        'Penjadwalan pickup gagal. Coba lagi sebentar.',
                    icon: 'error',
                    ...SWAL_BUTTONS,
                }),
        });
    };

    const markAsShipped = () => {
        if (!canMarkAsShipped.value) {
            Swal.fire({
                icon: 'warning',
                title: 'Belum bisa ditandai dikirim',
                html: `Pesanan harus berstatus <strong>"Pickup terjadwal"</strong> dulu.`,
                confirmButtonText: 'OK',
                ...SWAL_BUTTONS,
            });
            return;
        }

        Swal.fire({
            title: 'Tandai sudah dikirim?',
            text: 'Paket sudah diambil kurir. Tandai pesanan ini sebagai Dikirim.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, tandai dikirim',
            ...SWAL_BUTTONS,
        }).then((result) => {
            if (result.isConfirmed) {
                router.put(
                    route('admin.orders.update', getOrder().id),
                    {
                        order_status: 'shipped',
                        resi_number:
                            getOrder().shipping_tracking_number ||
                            getOrder().resi_number,
                    },
                    {
                        onSuccess: () => {
                            Swal.fire({
                                title: 'Berhasil',
                                text: 'Pesanan ditandai Dikirim.',
                                icon: 'success',
                                ...SWAL_BUTTONS,
                            });
                            router.reload({ only: ['order'] });
                        },
                        onError: (errors: { order_status?: string }) => {
                            Swal.fire({
                                title: 'Gagal',
                                text:
                                    errors.order_status ||
                                    'Perubahan status gagal disimpan.',
                                icon: 'error',
                                ...SWAL_BUTTONS,
                            });
                        },
                    },
                );
            }
        });
    };

    const markAsCompleted = () => {
        if (!canMarkAsCompleted.value) {
            Swal.fire({
                icon: 'warning',
                title: 'Pesanan belum bisa diselesaikan',
                html: `Pesanan harus berstatus <strong>"Dikirim"</strong> sebelum diselesaikan.`,
                confirmButtonText: 'OK',
                ...SWAL_BUTTONS,
            });
            return;
        }

        Swal.fire({
            title: 'Selesaikan pesanan?',
            text: 'Pelanggan sudah menerima barang. Tandai pesanan ini Selesai.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, selesaikan',
            ...SWAL_BUTTONS,
        }).then((res) => {
            if (res.isConfirmed) {
                form.order_status = 'completed';
                form.put(route('admin.orders.update', getOrder().id), {
                    onSuccess: () =>
                        Swal.fire({
                            title: 'Berhasil',
                            text: 'Pesanan selesai.',
                            icon: 'success',
                            ...SWAL_BUTTONS,
                        }),
                    onError: (errors: { order_status?: string }) => {
                        Swal.fire({
                            title: 'Gagal',
                            text:
                                errors.order_status ||
                                'Perubahan status gagal disimpan.',
                            icon: 'error',
                            ...SWAL_BUTTONS,
                        });
                    },
                });
            }
        });
    };

    return {
        isPrinting,
        isBooking,
        form,
        showScheduleModal,
        scheduleForm,
        normalizedStatus,
        statusDisplay,
        canPrintLabel,
        canMarkAsShipped,
        canMarkAsCompleted,
        isPickupScheduled,
        printLabel,
        requestBooking,
        submitSchedule,
        markAsShipped,
        markAsCompleted,
    };
}
