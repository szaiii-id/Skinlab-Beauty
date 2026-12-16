import type { TrackingData } from '@/components/orders/TrackingModal.vue';
import type { Paginator } from '@/lib/catalog-types';
import type { CustomerOrderRow, OrderItemRow } from '@/lib/order-types';
import { router } from '@inertiajs/vue3';
import axios from 'axios';
import Swal from 'sweetalert2';
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';

export type CustomerOrdersPaginator = Paginator<CustomerOrderRow> & {
    links: Paginator<CustomerOrderRow>['links'] & { next?: string | null };
};

/**
 * All state and actions for the customer orders page
 * (pages/Orders/Index.vue): paginated order list with
 * IntersectionObserver loading, status filter, and the
 * cancel/return/tracking/review modals plus pay-now and
 * confirm-received actions. Extracted verbatim from the
 * page component; `getOrders` reads the current Inertia prop.
 */
export function useCustomerOrders(getOrders: () => CustomerOrdersPaginator) {
    const allOrders = ref<CustomerOrderRow[]>([...getOrders().data]);
    const nextUrl = ref<string | null>(getOrders().links.next ?? null);
    const isLoading = ref(false);
    const observerTarget = ref<HTMLElement | null>(null);
    let observer: IntersectionObserver | null = null;

    // --- MODAL STATE ---
    const showCancelModal = ref(false);
    const showReturnModal = ref(false);
    const showTrackingModal = ref(false);
    const showReviewModal = ref(false);

    const selectedOrder = ref<CustomerOrderRow | null>(null);
    const trackingData = ref<TrackingData | null>(null);
    const isLoadingTrack = ref(false);
    const reviewData = ref<{
        product: { id: number; name: string; image?: string | null } | null;
        orderId: number | null;
    }>({ product: null, orderId: null });

    // --- WATCHERS ---
    watch(
        () => getOrders(),
        (newVal) => {
            allOrders.value = [...newVal.data];
            nextUrl.value = newVal.links?.next || null;
        },
        { deep: true },
    );

    // --- INFINITE SCROLL ---
    const loadMoreOrders = () => {
        if (!nextUrl.value || isLoading.value) return;
        isLoading.value = true;

        router.get(
            nextUrl.value,
            {},
            {
                preserveState: true,
                preserveScroll: true,
                only: ['orders'],
                onSuccess: (page) => {
                    const newOrders = page.props
                        .orders as CustomerOrdersPaginator;
                    if (newOrders.data?.length) {
                        allOrders.value.push(...newOrders.data);
                        nextUrl.value = newOrders.links.next ?? null;
                    }
                },
                onFinish: () => {
                    isLoading.value = false;
                },
            },
        );
    };

    onMounted(() => {
        if (observerTarget.value) {
            observer = new IntersectionObserver(
                (entries) => {
                    if (
                        entries[0].isIntersecting &&
                        nextUrl.value &&
                        !isLoading.value
                    ) {
                        loadMoreOrders();
                    }
                },
                { rootMargin: '100px' },
            );
            observer.observe(observerTarget.value);
        }
    });

    onUnmounted(() => {
        if (observer) observer.disconnect();
    });

    const hasMorePages = computed(() => !!nextUrl.value);

    // --- HELPERS ---

    // --- ACTIONS ---
    const filterStatus = (status: string) => {
        router.get(route('orders.index'), { status }, { preserveState: true });
    };

    const openCancel = (order: CustomerOrderRow) => {
        selectedOrder.value = order;
        showCancelModal.value = true;
    };

    const openReturn = (order: CustomerOrderRow) => {
        selectedOrder.value = order;
        showReturnModal.value = true;
    };

    // Track Package Logic (Calls API)
    const openTracking = async (order: CustomerOrderRow) => {
        const trackingNo = order.shipping_tracking_number || order.resi_number;

        if (!trackingNo) return;

        showTrackingModal.value = true;
        isLoadingTrack.value = true;
        trackingData.value = null;

        try {
            const response = await axios.get<{ data: TrackingData }>(
                `/api/orders/${order.id}/track`,
            );
            trackingData.value = response.data.data;
        } catch (e) {
            console.error(e);
            trackingData.value = { error: 'Failed to load tracking data.' };
        } finally {
            isLoadingTrack.value = false;
        }
    };

    const openReview = (item: OrderItemRow, orderId: number) => {
        reviewData.value = {
            product: {
                id: item.product_variant?.product_id || item.product_id || 0,
                name: item.product_name,
                image: item.product_variant?.product?.image_url,
            },
            orderId: orderId,
        };
        showReviewModal.value = true;
    };

    const payNow = (snapToken?: string | null) => {
        if (window.snap && snapToken) {
            window.snap.pay(snapToken, {
                onSuccess: () => router.reload(),
                onPending: () => router.reload(),
                onError: () =>
                    Swal.fire({
                        icon: 'error',
                        title: 'Pembayaran belum selesai',
                        text: 'Coba lagi atau pilih metode pembayaran lain. Tidak ada dana yang terpotong dari percobaan ini.',
                        confirmButtonText: 'Mengerti',
                    }),
            });
        }
    };

    const confirmReceived = (order: CustomerOrderRow) => {
        Swal.fire({
            title: 'Pesanan sudah diterima?',
            text: 'Sudah menerima pesanan ini? Statusnya akan berubah menjadi Selesai.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, sudah diterima',
            cancelButtonText: 'Batal',
            customClass: {
                confirmButton:
                    'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                cancelButton:
                    'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
            },
        }).then((result) => {
            if (result.isConfirmed) {
                router.post(
                    route('orders.complete', order.id),
                    {},
                    {
                        onSuccess: () => {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: 'Pesanan ditandai selesai.',
                                confirmButtonText: 'Mengerti',
                            });
                        },
                    },
                );
            }
        });
    };

    const tabs = [
        { id: 'all', label: 'Semua' },
        { id: 'pending', label: 'Belum dibayar' },
        { id: 'processing', label: 'Diproses' },
        { id: 'shipped', label: 'Dikirim' },
        { id: 'completed', label: 'Selesai' },
        { id: 'cancelled', label: 'Dibatalkan' },
        { id: 'return_requested', label: 'Pengembalian diminta' },
    ];

    return {
        allOrders,
        nextUrl,
        isLoading,
        observerTarget,
        showCancelModal,
        showReturnModal,
        showTrackingModal,
        showReviewModal,
        selectedOrder,
        trackingData,
        isLoadingTrack,
        reviewData,
        hasMorePages,
        filterStatus,
        openCancel,
        openReturn,
        openTracking,
        openReview,
        payNow,
        confirmReceived,
        tabs,
    };
}
