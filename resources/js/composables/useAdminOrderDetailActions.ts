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

const CONFIRM_COLOR = '#db2777';
const SWAL_CHROME = {
    background: '#fdf2f8',
    color: '#831843',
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
                title: 'Cannot Print Label',
                html: `Order must be in <strong>"Pickup Scheduled"</strong> status first.<br>
                  Please schedule pickup before printing label.`,
                confirmButtonText: 'OK',
                confirmButtonColor: CONFIRM_COLOR,
                ...SWAL_CHROME,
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
            title: 'Get Resi Number?',
            text: `Requesting AWB from ${getOrder().shipping_courier || 'Courier'}...`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Get Resi',
            confirmButtonColor: CONFIRM_COLOR,
            cancelButtonColor: '#6b7280',
            ...SWAL_CHROME,
        }).then((result) => {
            if (result.isConfirmed) {
                isBooking.value = true;
                router.post(
                    route('admin.orders.book', getOrder().id),
                    {},
                    {
                        onSuccess: () =>
                            Swal.fire({
                                title: 'Success!',
                                text: 'Resi Generated!',
                                icon: 'success',
                                confirmButtonColor: CONFIRM_COLOR,
                                ...SWAL_CHROME,
                            }),
                        onError: (err: { message?: string }) =>
                            Swal.fire({
                                title: 'Failed',
                                text: err.message || 'Booking failed.',
                                icon: 'error',
                                confirmButtonColor: CONFIRM_COLOR,
                                ...SWAL_CHROME,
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
                title: 'No Tracking Number',
                text: 'Please get resi number first before scheduling pickup.',
                confirmButtonColor: CONFIRM_COLOR,
                ...SWAL_CHROME,
            });
            return;
        }

        scheduleForm.post(route('admin.orders.schedule-pickup'), {
            onSuccess: () => {
                showScheduleModal.value = false;
                Swal.fire({
                    title: 'Scheduled!',
                    text: 'Courier pickup has been arranged.',
                    icon: 'success',
                    confirmButtonColor: CONFIRM_COLOR,
                    ...SWAL_CHROME,
                });
            },
            onError: (err: { message?: string }) =>
                Swal.fire({
                    title: 'Error',
                    text: err.message || 'Failed to schedule pickup.',
                    icon: 'error',
                    confirmButtonColor: CONFIRM_COLOR,
                    ...SWAL_CHROME,
                }),
        });
    };

    const markAsShipped = () => {
        if (!canMarkAsShipped.value) {
            Swal.fire({
                icon: 'warning',
                title: 'Cannot Mark as Shipped',
                html: `Order must be in <strong>"Pickup Scheduled"</strong> status first.`,
                confirmButtonText: 'OK',
                confirmButtonColor: CONFIRM_COLOR,
                ...SWAL_CHROME,
            });
            return;
        }

        Swal.fire({
            title: 'Mark as Shipped?',
            text: 'This will confirm the courier has picked up the package.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Mark as Shipped',
            confirmButtonColor: '#7c3aed',
            cancelButtonColor: '#6b7280',
            ...SWAL_CHROME,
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
                                title: 'Success!',
                                text: 'Order marked as Shipped!',
                                icon: 'success',
                                confirmButtonColor: CONFIRM_COLOR,
                                ...SWAL_CHROME,
                            });
                            router.reload({ only: ['order'] });
                        },
                        onError: (errors: { order_status?: string }) => {
                            Swal.fire({
                                title: 'Error',
                                text:
                                    errors.order_status || 'Failed to update.',
                                icon: 'error',
                                confirmButtonColor: CONFIRM_COLOR,
                                ...SWAL_CHROME,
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
                title: 'Cannot Complete Order',
                html: `Order must be <strong>"Shipped"</strong> before completing.`,
                confirmButtonText: 'OK',
                confirmButtonColor: CONFIRM_COLOR,
                ...SWAL_CHROME,
            });
            return;
        }

        Swal.fire({
            title: 'Complete Order?',
            text: 'This will confirm the customer has received the goods.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Complete',
            confirmButtonColor: '#059669',
            cancelButtonColor: '#6b7280',
            ...SWAL_CHROME,
        }).then((res) => {
            if (res.isConfirmed) {
                form.order_status = 'completed';
                form.put(route('admin.orders.update', getOrder().id), {
                    onSuccess: () =>
                        Swal.fire({
                            title: 'Success!',
                            text: 'Order completed!',
                            icon: 'success',
                            confirmButtonColor: CONFIRM_COLOR,
                            ...SWAL_CHROME,
                        }),
                    onError: (errors: { order_status?: string }) => {
                        Swal.fire({
                            title: 'Error',
                            text: errors.order_status || 'Failed to update.',
                            icon: 'error',
                            confirmButtonColor: CONFIRM_COLOR,
                            ...SWAL_CHROME,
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
