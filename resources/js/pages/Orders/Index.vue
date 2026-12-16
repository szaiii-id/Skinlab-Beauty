<script setup lang="ts">
import CancelOrderModal from '@/components/orders/CancelOrderModal.vue';
import CustomerOrderCard from '@/components/orders/CustomerOrderCard.vue';
import CustomerOrderTabs from '@/components/orders/CustomerOrderTabs.vue';
import ReturnOrderModal from '@/components/orders/ReturnOrderModal.vue';
import TrackingModal from '@/components/orders/TrackingModal.vue';
import ReviewModal from '@/components/RiviewModal.vue';
import { useCustomerOrders } from '@/composables/useCustomerOrders';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import type { Paginator } from '@/lib/catalog-types';
import type { CustomerOrderRow } from '@/lib/order-types';
import { Head, Link } from '@inertiajs/vue3';
import { Package } from 'lucide-vue-next';

defineOptions({ layout: DashboardLayout });

const props = defineProps<{
    orders: Paginator<CustomerOrderRow> & {
        links: Paginator<CustomerOrderRow>['links'] & {
            next?: string | null;
        };
    };
    currentStatus: string;
    counts: Record<string, number>;
}>();

const {
    allOrders,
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
    isLoading,
    filterStatus,
    openCancel,
    openReturn,
    openTracking,
    openReview,
    payNow,
    confirmReceived,
    tabs,
} = useCustomerOrders(() => props.orders);
</script>

<template>
    <Head title="Pesanan Saya" />

    <div class="min-h-screen bg-gray-50/50 py-6 md:py-8">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div
                class="mb-6 flex flex-col justify-between gap-4 md:mb-8 md:flex-row md:items-center"
            >
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">
                        Pesanan Saya
                    </h1>
                    <p class="mt-1 text-sm text-gray-500 md:text-base">
                        Kelola dan lacak pembelian terakhirmu
                    </p>
                </div>
            </div>

            <div class="mb-6">
                <CustomerOrderTabs
                    :tabs="tabs"
                    :current-status="currentStatus"
                    :counts="counts"
                    @select="filterStatus"
                />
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
                    Pesanan tidak ditemukan
                </h3>
                <p class="mb-6 text-gray-500">
                    Sepertinya kamu belum pernah memesan.
                </p>
                <Link
                    :href="route('products.index')"
                    class="inline-flex items-center rounded-xl bg-brand-600 px-6 py-3 font-bold text-white shadow-lg shadow-brand-200 transition-colors hover:bg-brand-700"
                >
                    Start Shopping
                </Link>
            </div>

            <div v-else class="space-y-6">
                <CustomerOrderCard
                    v-for="order in allOrders"
                    :key="order.id"
                    :order="order"
                    @cancel="openCancel"
                    @return="openReturn"
                    @track="openTracking"
                    @review="openReview"
                    @pay="payNow"
                    @complete="confirmReceived"
                />

                <div class="mt-8 pb-8 text-center">
                    <div
                        v-if="hasMorePages"
                        ref="observerTarget"
                        class="flex h-10 items-center justify-center"
                    >
                        <div
                            class="h-6 w-6 animate-spin rounded-full border-2 border-gray-200 border-t-brand-600"
                        ></div>
                    </div>
                    <div
                        v-if="
                            !hasMorePages && !isLoading && allOrders.length > 0
                        "
                        class="text-xs font-medium tracking-wider text-ink-soft uppercase"
                    >
                        Semua pesanan sudah dimuat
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
