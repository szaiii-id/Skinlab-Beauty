<script setup lang="ts">
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import axios from 'axios';
import { CheckCircle, Clock, Package, Star, Truck } from 'lucide-vue-next'; // Saya tambah ChevronRight untuk mobile
import Swal from 'sweetalert2';
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';

// Components
import CancelOrderModal from '@/components/CancelOrderModal.vue';
import ReturnOrderModal from '@/components/ReturnOrderModal.vue';
import ReviewModal from '@/components/RiviewModal.vue';
import TrackingModal from '@/components/TrackingModal.vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    orders: [Array, Object],
    currentStatus: String,
    counts: Object,
});

// --- STATE MANAGEMENT ---
const allOrders = ref(props.orders.data || props.orders);
const nextUrl = ref(props.orders.links?.next || null);
const isLoading = ref(false);
const observerTarget = ref(null);
let observer = null;

// --- MODAL STATE ---
const showCancelModal = ref(false);
const showReturnModal = ref(false);
const showTrackingModal = ref(false);
const showReviewModal = ref(false);

const selectedOrder = ref(null);
const trackingData = ref(null);
const isLoadingTrack = ref(false);
const reviewData = ref({ product: null, orderId: null });

// --- WATCHERS ---
watch(
    () => props.orders,
    (newVal) => {
        allOrders.value = newVal.data || newVal;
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
                const newOrders = page.props.orders;
                if (newOrders.data?.length) {
                    allOrders.value.push(...newOrders.data);
                    nextUrl.value = newOrders.links?.next;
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

// Status Colors
const getStatusClass = (status) => {
    const s = status.toLowerCase();

    if (s.includes('pickup') && s.includes('scheduled')) {
        return 'bg-pink-100 text-pink-800 border-pink-200';
    }

    const map = {
        pending: 'bg-amber-100 text-amber-800 border-amber-200',
        paid: 'bg-blue-100 text-blue-800 border-blue-200',
        processing: 'bg-blue-100 text-blue-800 border-blue-200',
        shipped: 'bg-purple-100 text-purple-800 border-purple-200',
        completed: 'bg-emerald-100 text-emerald-800 border-emerald-200',
        cancelled: 'bg-red-100 text-red-800 border-red-200',
        canceled: 'bg-red-100 text-red-800 border-red-200',
        cancellation_requested:
            'bg-orange-100 text-orange-800 border-orange-200',
        return_requested: 'bg-rose-100 text-rose-800 border-rose-200',
        returned: 'bg-orange-100 text-orange-800 border-orange-200',
    };
    return map[s] || 'bg-gray-100 text-gray-800';
};

// Status Labels (English)
const getStatusLabel = (status) => {
    const s = status.toLowerCase();
    if (s.includes('pickup') && s.includes('scheduled'))
        return 'Pickup Scheduled';
    return s.replace(/_/g, ' ').replace(/\b\w/g, (l) => l.toUpperCase());
};

// --- ACTIONS ---
const filterStatus = (status) => {
    router.get(route('orders.index'), { status }, { preserveState: true });
};

const openCancel = (order) => {
    selectedOrder.value = order;
    showCancelModal.value = true;
};

const openReturn = (order) => {
    selectedOrder.value = order;
    showReturnModal.value = true;
};

// Track Package Logic (Calls API)
const openTracking = async (order) => {
    const trackingNo = order.shipping_tracking_number || order.resi_number;

    if (!trackingNo) return;

    showTrackingModal.value = true;
    isLoadingTrack.value = true;
    trackingData.value = null;

    try {
        const response = await axios.get(`/api/orders/${order.id}/track`);
        trackingData.value = response.data.data;
    } catch (e) {
        console.error(e);
        trackingData.value = { error: 'Failed to load tracking data.' };
    } finally {
        isLoadingTrack.value = false;
    }
};

const openReview = (item, orderId) => {
    reviewData.value = {
        product: {
            id: item.product_variant?.product_id || item.product_id,
            name: item.product_name,
            image: item.product_variant?.product?.image_url,
        },
        orderId: orderId,
    };
    showReviewModal.value = true;
};

const payNow = (snapToken) => {
    if (window.snap && snapToken) {
        window.snap.pay(snapToken, {
            onSuccess: () => router.reload(),
            onPending: () => router.reload(),
            onError: () =>
                Swal.fire('Error', 'Payment failed or cancelled.', 'error'),
        });
    }
};

const confirmReceived = (order) => {
    Swal.fire({
        title: 'Order Received?',
        text: 'Are you sure you have received the order? This will mark the order as Completed.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Received',
        confirmButtonColor: '#059669',
        cancelButtonText: 'Cancel',
        cancelButtonColor: '#6b7280',
    }).then((result) => {
        if (result.isConfirmed) {
            router.post(
                route('orders.complete', order.id),
                {},
                {
                    onSuccess: () => {
                        Swal.fire(
                            'Success!',
                            'Order marked as completed.',
                            'success',
                        );
                    },
                },
            );
        }
    });
};

const tabs = [
    { id: 'all', label: 'All' },
    { id: 'pending', label: 'Unpaid' },
    { id: 'processing', label: 'Processing' },
    { id: 'shipped', label: 'Shipped' },
    { id: 'completed', label: 'Completed' },
    { id: 'cancelled', label: 'Cancelled' },
    { id: 'return_requested', label: 'Return' },
];
</script>

<template>
    <Head title="My Orders" />

    <div class="min-h-screen bg-gray-50/50 py-6 md:py-8">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div
                class="mb-6 flex flex-col justify-between gap-4 md:mb-8 md:flex-row md:items-center"
            >
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">
                        My Orders
                    </h1>
                    <p class="mt-1 text-sm text-gray-500 md:text-base">
                        Manage and track your recent purchases
                    </p>
                </div>
            </div>

            <div class="mb-6">
                <div class="flex w-full flex-wrap gap-2">
                    <button
                        v-for="tab in tabs"
                        :key="tab.id"
                        @click="filterStatus(tab.id)"
                        class="flex items-center gap-2 rounded-lg border px-3 py-2 text-xs font-semibold transition-all duration-200 sm:px-4 sm:py-2.5 sm:text-sm"
                        :class="
                            currentStatus === tab.id
                                ? 'border-rose-600 bg-rose-600 text-white shadow-md'
                                : 'border-gray-200 bg-white text-gray-600 hover:border-gray-300 hover:bg-gray-50'
                        "
                    >
                        {{ tab.label }}

                        <span
                            v-if="counts[tab.id] > 0"
                            class="min-w-[20px] rounded-full px-1.5 py-0.5 text-center text-[10px] font-bold"
                            :class="
                                currentStatus === tab.id
                                    ? 'bg-white/20 text-white'
                                    : 'bg-gray-100 text-gray-600'
                            "
                        >
                            {{ counts[tab.id] }}
                        </span>
                    </button>
                </div>
            </div>

            <div
                v-if="allOrders.length === 0"
                class="rounded-2xl border border-gray-200 bg-white p-10 text-center shadow-sm md:p-16"
            >
                <div
                    class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-gray-100"
                >
                    <Package class="h-10 w-10 text-gray-400" />
                </div>
                <h3 class="mb-2 text-xl font-bold text-gray-900">
                    No orders found
                </h3>
                <p class="mb-6 text-gray-500">
                    Looks like you haven't placed any orders yet.
                </p>
                <Link
                    :href="route('products.index')"
                    class="inline-flex items-center rounded-xl bg-rose-600 px-6 py-3 font-bold text-white shadow-lg shadow-rose-200 transition-colors hover:bg-rose-700"
                >
                    Start Shopping
                </Link>
            </div>

            <div v-else class="space-y-6">
                <div
                    v-for="order in allOrders"
                    :key="order.id"
                    class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition-shadow duration-300 hover:shadow-md"
                >
                    <div
                        class="flex flex-col items-start justify-between gap-4 border-b border-gray-100 bg-gray-50/50 p-4 md:flex-row md:items-center md:p-5"
                    >
                        <div class="flex w-full gap-4 md:w-auto">
                            <div
                                class="hidden rounded-xl border border-gray-200 bg-white p-3 shadow-sm md:block"
                            >
                                <Package class="h-6 w-6 text-rose-600" />
                            </div>
                            <div class="flex-1">
                                <div
                                    class="flex items-center justify-between gap-2 md:justify-start"
                                >
                                    <span
                                        class="font-mono text-base font-bold text-gray-900 md:text-lg"
                                        >#{{ order.order_number }}</span
                                    >
                                    <span
                                        class="rounded-full border px-2.5 py-0.5 text-[10px] font-bold tracking-wide uppercase md:hidden"
                                        :class="
                                            getStatusClass(order.order_status)
                                        "
                                    >
                                        {{ getStatusLabel(order.order_status) }}
                                    </span>
                                </div>
                                <div
                                    class="mt-1 flex items-center gap-3 text-xs text-gray-500 md:text-sm"
                                >
                                    <span class="flex items-center gap-1"
                                        ><Clock class="h-3.5 w-3.5" />
                                        {{ formatDate(order.created_at) }}</span
                                    >
                                    <span class="hidden md:inline">•</span>
                                    <span class="hidden md:inline"
                                        >{{ order.items.length }} Items</span
                                    >
                                </div>
                            </div>
                        </div>

                        <div class="hidden flex-col items-end gap-2 md:flex">
                            <span
                                class="rounded-full border px-3 py-1 text-xs font-bold tracking-wide uppercase"
                                :class="getStatusClass(order.order_status)"
                            >
                                {{ getStatusLabel(order.order_status) }}
                            </span>
                            <div
                                v-if="order.shipping_tracking_number"
                                class="flex items-center gap-1.5 rounded-lg border border-blue-100 bg-blue-50 px-2 py-1 text-xs font-medium text-blue-600"
                            >
                                <Truck class="h-3 w-3" />
                                <span class="font-mono">{{
                                    order.shipping_tracking_number
                                }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 md:p-6">
                        <div class="space-y-4 md:space-y-6">
                            <div v-for="item in order.items" :key="item.id">
                                <div class="group hidden gap-4 md:flex">
                                    <div
                                        class="h-20 w-20 flex-shrink-0 overflow-hidden rounded-xl border border-gray-200 bg-gray-100"
                                    >
                                        <img
                                            :src="
                                                item.product_variant?.product
                                                    ?.image_url ||
                                                '/images/placeholder.png'
                                            "
                                            class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                                        />
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h4
                                            class="truncate text-base font-bold text-gray-900"
                                        >
                                            {{ item.product_name }}
                                        </h4>
                                        <p class="mt-1 text-sm text-gray-500">
                                            {{ item.variant_name }}
                                        </p>
                                        <div
                                            class="mt-2 flex items-center gap-2"
                                        >
                                            <span
                                                class="text-sm font-medium text-gray-900"
                                                >{{
                                                    formatCurrency(item.price)
                                                }}</span
                                            >
                                            <span class="text-xs text-gray-400"
                                                >x</span
                                            >
                                            <span
                                                class="text-sm font-bold text-gray-900"
                                                >{{ item.quantity }}</span
                                            >
                                        </div>
                                    </div>

                                    <div
                                        class="flex flex-col items-end justify-between text-right"
                                    >
                                        <p class="font-bold text-gray-900">
                                            {{ formatCurrency(item.subtotal) }}
                                        </p>

                                        <button
                                            v-if="
                                                order.order_status ===
                                                    'completed' &&
                                                !item.is_reviewed
                                            "
                                            @click="openReview(item, order.id)"
                                            class="group/btn mt-2 flex items-center gap-1.5 rounded-lg border border-rose-200 bg-white px-3 py-1.5 text-xs font-bold text-rose-600 shadow-sm transition-all hover:border-rose-600 hover:bg-rose-600 hover:text-white"
                                        >
                                            <Star
                                                class="h-3.5 w-3.5 group-hover/btn:fill-current"
                                            />
                                            Review Product
                                        </button>

                                        <div
                                            v-else-if="
                                                order.order_status ===
                                                    'completed' &&
                                                item.is_reviewed
                                            "
                                            class="mt-2 flex cursor-default items-center gap-1.5 rounded-lg border border-gray-100 bg-gray-50 px-3 py-1.5 text-xs font-bold text-emerald-600"
                                        >
                                            <CheckCircle class="h-3.5 w-3.5" />
                                            Reviewed
                                        </div>
                                    </div>
                                </div>

                                <div
                                    class="flex gap-3 border-b border-gray-50 pb-4 last:border-0 last:pb-0 md:hidden"
                                >
                                    <div
                                        class="h-16 w-16 flex-shrink-0 overflow-hidden rounded-lg border border-gray-200 bg-gray-100"
                                    >
                                        <img
                                            :src="
                                                item.product_variant?.product
                                                    ?.image_url ||
                                                '/images/placeholder.png'
                                            "
                                            class="h-full w-full object-cover"
                                        />
                                    </div>
                                    <div
                                        class="flex min-w-0 flex-1 flex-col justify-between"
                                    >
                                        <div>
                                            <h4
                                                class="line-clamp-1 text-sm font-bold text-gray-900"
                                            >
                                                {{ item.product_name }}
                                            </h4>
                                            <p
                                                class="line-clamp-1 text-xs text-gray-500"
                                            >
                                                {{ item.variant_name }}
                                            </p>
                                        </div>
                                        <div
                                            class="mt-1 flex items-end justify-between"
                                        >
                                            <div class="text-xs text-gray-500">
                                                {{ item.quantity }} x
                                                <span
                                                    class="font-medium text-gray-900"
                                                    >{{
                                                        formatCurrency(
                                                            item.price,
                                                        )
                                                    }}</span
                                                >
                                            </div>
                                            <p
                                                class="text-sm font-bold text-gray-900"
                                            >
                                                {{
                                                    formatCurrency(
                                                        item.subtotal,
                                                    )
                                                }}
                                            </p>
                                        </div>

                                        <button
                                            v-if="
                                                order.order_status ===
                                                    'completed' &&
                                                !item.is_reviewed
                                            "
                                            @click="openReview(item, order.id)"
                                            class="mt-2 flex w-full items-center justify-center gap-1 rounded-lg border border-rose-100 bg-rose-50 py-1.5 text-xs font-bold text-rose-600"
                                        >
                                            <Star class="h-3 w-3" /> Review
                                        </button>
                                        <div
                                            v-else-if="
                                                order.order_status ===
                                                    'completed' &&
                                                item.is_reviewed
                                            "
                                            class="mt-1 flex items-center gap-1 text-[10px] text-emerald-600"
                                        >
                                            <CheckCircle class="h-3 w-3" />
                                            Reviewed
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="flex flex-col items-center justify-between gap-4 border-t border-gray-100 bg-gray-50 px-4 py-4 md:flex-row md:px-6"
                    >
                        <div
                            class="flex w-full justify-between text-sm text-gray-600 md:block md:w-auto"
                        >
                            <span>Total Order:</span>
                            <span
                                class="ml-1 text-lg font-bold text-gray-900"
                                >{{ formatCurrency(order.total_amount) }}</span
                            >
                        </div>

                        <div
                            class="grid w-full grid-cols-1 gap-3 md:flex md:w-auto md:flex-wrap"
                        >
                            <button
                                v-if="
                                    order.order_status === 'pending' &&
                                    order.snap_token
                                "
                                @click="payNow(order.snap_token)"
                                class="flex w-full items-center justify-center gap-2 rounded-xl bg-rose-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-rose-200 transition-all hover:bg-rose-700 md:w-auto"
                            >
                                Pay Now
                            </button>

                            <button
                                v-if="
                                    (order.order_status === 'shipped' ||
                                        order.order_status === 'completed' ||
                                        order.order_status.includes(
                                            'pickup',
                                        )) &&
                                    order.shipping_tracking_number
                                "
                                @click="openTracking(order)"
                                class="flex w-full items-center justify-center gap-2 rounded-xl border border-gray-300 bg-white px-5 py-2.5 text-sm font-bold text-gray-700 transition-all hover:bg-gray-50 md:w-auto"
                            >
                                <Truck class="h-4 w-4" /> Track Package
                            </button>

                            <button
                                v-if="order.order_status === 'shipped'"
                                @click="confirmReceived(order)"
                                class="flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-emerald-200 transition-all hover:bg-emerald-700 md:w-auto"
                            >
                                <CheckCircle class="h-4 w-4" /> Order Received
                            </button>

                            <button
                                v-if="
                                    ['pending', 'paid', 'processing'].includes(
                                        order.order_status,
                                    )
                                "
                                @click="openCancel(order)"
                                class="w-full rounded-xl border border-gray-300 bg-white px-5 py-2.5 text-center text-sm font-bold text-red-600 transition-all hover:border-red-200 hover:bg-red-50 md:w-auto"
                            >
                                Cancel Order
                            </button>

                            <button
                                v-if="
                                    order.order_status === 'completed' &&
                                    !order.return_request
                                "
                                @click="openReturn(order)"
                                class="w-full rounded-xl border border-orange-300 bg-white px-5 py-2.5 text-center text-sm font-bold text-orange-600 transition-all hover:bg-orange-50 md:w-auto"
                            >
                                Request Return
                            </button>

                            <div
                                v-else-if="
                                    order.return_request?.status === 'rejected'
                                "
                                class="flex w-full items-center justify-center gap-1 rounded-xl border border-red-200 bg-red-50 px-5 py-2.5 text-sm font-bold text-red-600 md:w-auto"
                                :title="
                                    order.return_request.admin_note ||
                                    'Return request denied'
                                "
                            >
                                <span class="text-xs">✕</span> Return Rejected
                            </div>

                            <div
                                v-else-if="
                                    order.return_request?.status === 'pending'
                                "
                                class="flex w-full items-center justify-center gap-1 rounded-xl border border-amber-200 bg-amber-50 px-5 py-2.5 text-sm font-bold text-amber-600 md:w-auto"
                            >
                                <span class="text-xs">⏳</span> Return Pending
                            </div>

                            <div
                                v-else-if="
                                    order.return_request?.status === 'approved'
                                "
                                class="flex w-full items-center justify-center gap-1 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-2.5 text-sm font-bold text-emerald-600 md:w-auto"
                            >
                                <span class="text-xs">✓</span> Return Approved
                            </div>
                        </div>
                    </div>

                    <div
                        v-if="order.order_status === 'cancelled' && order.notes"
                        class="border-t border-red-100 bg-red-50 px-6 py-3 text-sm"
                    >
                        <span class="font-bold text-red-700"
                            >Cancellation Reason:</span
                        >
                        <span class="ml-1 text-red-600">{{ order.notes }}</span>
                    </div>
                </div>

                <div class="mt-8 pb-8 text-center">
                    <div
                        v-if="hasMorePages"
                        ref="observerTarget"
                        class="flex h-10 items-center justify-center"
                    >
                        <div
                            class="h-6 w-6 animate-spin rounded-full border-2 border-gray-200 border-t-rose-600"
                        ></div>
                    </div>
                    <div
                        v-if="
                            !hasMorePages && !isLoading && allOrders.length > 0
                        "
                        class="text-xs font-medium tracking-wider text-gray-400 uppercase"
                    >
                        All orders loaded
                    </div>
                </div>
            </div>
        </div>

        <CancelOrderModal
            :show="showCancelModal"
            :order="selectedOrder"
            @close="showCancelModal = false"
            @success="showCancelModal = false"
        />
        <ReturnOrderModal
            :show="showReturnModal"
            :order="selectedOrder"
            @close="showReturnModal = false"
            @success="showReturnModal = false"
        />
        <ReviewModal
            :show="showReviewModal"
            :product="reviewData.product"
            :orderId="reviewData.orderId"
            @close="showReviewModal = false"
        />

        <TrackingModal
            :show="showTrackingModal"
            :loading="isLoadingTrack"
            :data="trackingData"
            @close="showTrackingModal = false"
        />
    </div>
</template>

<style scoped>
.no-scrollbar::-webkit-scrollbar {
    display: none;
}
.no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
