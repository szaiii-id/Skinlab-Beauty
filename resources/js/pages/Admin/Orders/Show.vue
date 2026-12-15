<script setup lang="ts">
import CustomerInfoPanel from '@/components/orders/admin/CustomerInfoPanel.vue';
import OrderItemsPanel from '@/components/orders/admin/OrderItemsPanel.vue';
import PaymentDetailsPanel from '@/components/orders/admin/PaymentDetailsPanel.vue';
import SchedulePickupModal from '@/components/orders/admin/SchedulePickupModal.vue';
import ShippingActionsPanel from '@/components/orders/admin/ShippingActionsPanel.vue';
import ShippingAddressPanel from '@/components/orders/admin/ShippingAddressPanel.vue';
import { useAdminOrderDetailActions } from '@/composables/useAdminOrderDetailActions';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { formatDateTime } from '@/lib/format';
import { orderStatusClass } from '@/lib/order-status';
import { Head, Link } from '@inertiajs/vue3';
import { Calendar, Home, Loader2, Package, Printer } from 'lucide-vue-next';

defineOptions({ layout: AdminLayout });

const props = defineProps({
    order: Object,
});

// State, permissions, and actions live in the composable (unit-tested).
const {
    isPrinting,
    isBooking,
    showScheduleModal,
    scheduleForm,
    normalizedStatus,
    statusDisplay,
    canPrintLabel,
    isPickupScheduled,
    printLabel,
    requestBooking,
    submitSchedule,
    markAsShipped,
    markAsCompleted,
} = useAdminOrderDetailActions(() => props.order);
</script>

<template>
    <Head :title="`Order #${order.order_number}`" />

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <!-- HEADER SECTION - IMPROVED READABILITY -->
        <div class="mb-8">
            <!-- Navigation Breadcrumb -->
            <div class="mb-4 flex items-center gap-2 text-sm text-gray-600">
                <Link
                    :href="route('admin.dashboard')"
                    class="flex items-center gap-1 font-medium text-pink-700 transition-colors hover:text-pink-800"
                >
                    <Home class="h-4 w-4" />
                    Dashboard
                </Link>
                <span class="text-gray-400">/</span>
                <Link
                    :href="route('admin.orders.index')"
                    class="flex items-center gap-1 font-medium text-pink-700 transition-colors hover:text-pink-800"
                >
                    Orders
                </Link>
                <span class="text-gray-400">/</span>
                <span class="font-semibold text-gray-700"
                    >Order #{{ order.order_number }}</span
                >
            </div>

            <div
                class="rounded-2xl border border-pink-200 bg-gradient-to-r from-pink-50 to-rose-50 p-6 shadow-md"
            >
                <div
                    class="flex flex-col justify-between gap-4 md:flex-row md:items-center"
                >
                    <div class="flex-1">
                        <div class="flex items-center gap-4">
                            <div
                                class="flex h-14 w-14 items-center justify-center rounded-xl bg-gradient-to-br from-pink-600 to-rose-600 shadow-lg"
                            >
                                <Package class="h-7 w-7 text-white" />
                            </div>
                            <div>
                                <h1
                                    class="text-2xl font-bold text-gray-900 md:text-3xl"
                                >
                                    Order #{{ order.order_number }}
                                </h1>
                                <div
                                    class="mt-2 flex flex-col gap-2 sm:flex-row sm:items-center"
                                >
                                    <span
                                        class="rounded-full border-2 px-4 py-1.5 text-sm font-bold tracking-wide uppercase shadow-sm"
                                        :class="
                                            orderStatusClass(order.order_status)
                                        "
                                    >
                                        <span
                                            v-if="isPickupScheduled"
                                            class="flex items-center gap-1.5"
                                        >
                                            <Calendar class="h-3.5 w-3.5" />
                                            {{ statusDisplay }}
                                        </span>
                                        <span v-else>{{ statusDisplay }}</span>
                                    </span>
                                    <span
                                        class="text-sm font-medium text-gray-600"
                                        >• Placed on
                                        {{
                                            formatDateTime(order.created_at)
                                        }}</span
                                    >
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-wrap gap-3">
                        <!-- Print Label Button - HANYA SATU -->
                        <button
                            v-if="canPrintLabel"
                            @click="printLabel"
                            :disabled="isPrinting"
                            class="flex items-center gap-2 rounded-xl bg-gradient-to-r from-pink-600 to-rose-600 px-5 py-2.5 font-bold text-white shadow-md transition-all duration-300 hover:from-pink-700 hover:to-rose-700 hover:shadow-lg disabled:cursor-not-allowed disabled:opacity-60"
                            :title="'AWB: ' + order.shipping_tracking_number"
                        >
                            <Loader2
                                v-if="isPrinting"
                                class="h-4 w-4 animate-spin"
                            />
                            <Printer v-else class="h-4 w-4" />
                            {{ isPrinting ? 'Opening...' : 'Print Label' }}
                        </button>

                        <!-- Back to Orders Button -->
                        <Link
                            :href="route('admin.orders.index')"
                            class="flex items-center gap-2 rounded-xl border-2 border-pink-300 bg-white px-5 py-2.5 font-bold text-pink-700 shadow-sm transition-all duration-300 hover:border-pink-400 hover:bg-pink-50"
                        >
                            Back to Orders
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-2">
                <OrderItemsPanel :order="order" />
                <PaymentDetailsPanel :order="order" />
            </div>
            <!-- SIDEBAR -->
            <div class="space-y-6">
                <ShippingActionsPanel
                    :order="order"
                    :normalized-status="normalizedStatus"
                    :is-pickup-scheduled="isPickupScheduled"
                    :is-booking="isBooking"
                    @book="requestBooking"
                    @schedule="showScheduleModal = true"
                    @shipped="markAsShipped"
                    @completed="markAsCompleted"
                />
                <CustomerInfoPanel :order="order" />
                <ShippingAddressPanel :order="order" />
            </div>
        </div>
    </div>
    <SchedulePickupModal
        v-model:form="scheduleForm"
        :show="showScheduleModal"
        :submitting="scheduleForm.processing"
        heading="Schedule Pickup"
        submit-label="Confirm Schedule"
        :order-number="order.order_number"
        :awb="order.shipping_tracking_number"
        @close="showScheduleModal = false"
        @submit="submitSchedule"
    />
</template>

<style scoped>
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
