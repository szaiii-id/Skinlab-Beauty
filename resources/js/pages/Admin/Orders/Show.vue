<script setup lang="ts">
import SchedulePickupModal from '@/components/orders/admin/SchedulePickupModal.vue';
import { useAdminOrderDetailActions } from '@/composables/useAdminOrderDetailActions';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { formatDateTime, formatIDR } from '@/lib/format';
import { orderStatusClass } from '@/lib/order-status';
import { Head, Link } from '@inertiajs/vue3';
import {
    AlertTriangle,
    Calendar,
    CalendarClock,
    CheckCircle,
    Clock,
    CreditCard,
    Home,
    Loader2,
    MapPin,
    Package,
    Printer,
    Truck,
    User,
    XCircle,
} from 'lucide-vue-next';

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
                <!-- Order Items -->
                <div
                    class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm"
                >
                    <div
                        class="flex items-center justify-between border-b border-gray-100 bg-gradient-to-r from-pink-50 to-transparent px-6 py-4"
                    >
                        <h3
                            class="flex items-center gap-3 text-lg font-bold text-gray-900"
                        >
                            <div
                                class="flex h-9 w-9 items-center justify-center rounded-lg border border-pink-200 bg-pink-100"
                            >
                                <Package class="h-5 w-5 text-pink-600" />
                            </div>
                            Order Items
                        </h3>
                        <span
                            class="rounded-full border border-pink-200 bg-pink-100 px-3 py-1 text-xs font-bold text-pink-700"
                            >{{ order.items.length }} Items</span
                        >
                    </div>
                    <div class="divide-y divide-gray-100">
                        <div
                            v-for="item in order.items"
                            :key="item.id"
                            class="flex gap-4 p-5 transition-colors hover:bg-pink-50/40"
                        >
                            <div
                                class="h-18 w-18 shrink-0 overflow-hidden rounded-lg border border-pink-200 bg-pink-100"
                            >
                                <img
                                    :src="
                                        item.product_variant?.product
                                            ?.image_url ||
                                        '/images/placeholder.png'
                                    "
                                    :alt="item.product_name"
                                    class="h-full w-full object-cover"
                                />
                            </div>
                            <div class="flex-1">
                                <h4 class="text-base font-bold text-gray-900">
                                    {{ item.product_name }}
                                </h4>
                                <p class="mt-0.5 text-sm text-gray-600">
                                    {{ item.variant_name }}
                                </p>
                                <div
                                    class="mt-2 flex items-center gap-2 text-sm"
                                >
                                    <span class="font-medium text-gray-700">{{
                                        formatIDR(item.price)
                                    }}</span>
                                    <span class="text-gray-400">×</span>
                                    <span
                                        class="rounded-md border border-pink-200 bg-pink-100 px-2.5 py-0.5 text-sm font-bold text-pink-700"
                                        >{{ item.quantity }}</span
                                    >
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-lg font-bold text-gray-900">
                                    {{ formatIDR(item.subtotal) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Details -->
                <div
                    class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm"
                >
                    <h3
                        class="mb-5 flex items-center gap-3 text-lg font-bold text-gray-900"
                    >
                        <div
                            class="flex h-9 w-9 items-center justify-center rounded-lg border border-emerald-200 bg-emerald-100"
                        >
                            <CreditCard class="h-5 w-5 text-emerald-600" />
                        </div>
                        Payment Details
                    </h3>
                    <div class="space-y-4 text-base">
                        <div class="flex justify-between text-gray-700">
                            <span class="font-medium">Subtotal</span>
                            <span class="font-semibold">{{
                                formatIDR(order.subtotal)
                            }}</span>
                        </div>
                        <div class="flex justify-between text-gray-700">
                            <span class="font-medium">Shipping Cost</span>
                            <span class="font-semibold text-blue-700"
                                >+ {{ formatIDR(order.shipping_cost) }}</span
                            >
                        </div>
                        <div
                            v-if="order.discount_amount > 0"
                            class="flex justify-between font-semibold text-rose-700"
                        >
                            <span>Discount ({{ order.voucher_code }})</span>
                            <span
                                >- {{ formatIDR(order.discount_amount) }}</span
                            >
                        </div>
                        <div
                            class="flex items-center justify-between border-t-2 border-dashed border-pink-300 pt-4"
                        >
                            <span class="text-lg font-extrabold text-gray-900"
                                >Grand Total</span
                            >
                            <span
                                class="text-xl font-extrabold text-pink-700"
                                >{{ formatIDR(order.total_amount) }}</span
                            >
                        </div>
                    </div>
                    <div
                        class="mt-7 flex items-center justify-between rounded-xl border border-pink-200 bg-gradient-to-r from-pink-50 to-rose-50 p-4"
                    >
                        <div>
                            <p
                                class="text-xs font-bold tracking-wider text-pink-700 uppercase"
                            >
                                Payment Method
                            </p>
                            <p
                                class="mt-1 text-base font-bold text-gray-900 capitalize"
                            >
                                {{ order.payment_method.replace('_', ' ') }}
                            </p>
                        </div>
                        <div class="text-right">
                            <span
                                v-if="order.payment_status === 'paid'"
                                class="flex items-center gap-1.5 rounded-full border border-emerald-300 bg-emerald-100 px-4 py-1.5 text-sm font-bold text-emerald-800 shadow-sm"
                            >
                                <CheckCircle class="h-4 w-4" /> PAID
                            </span>
                            <span
                                v-else-if="order.payment_status === 'unpaid'"
                                class="flex items-center gap-1.5 rounded-full border border-amber-300 bg-amber-100 px-4 py-1.5 text-sm font-bold text-amber-800 shadow-sm"
                            >
                                <Clock class="h-4 w-4" /> UNPAID
                            </span>
                            <span
                                v-else
                                class="flex items-center gap-1.5 rounded-full border border-rose-300 bg-rose-100 px-4 py-1.5 text-sm font-bold text-rose-800 shadow-sm"
                            >
                                <XCircle class="h-4 w-4" />
                                {{ order.payment_status.toUpperCase() }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SIDEBAR -->
            <div class="space-y-6">
                <!-- Shipping Actions -->
                <div
                    class="relative overflow-hidden rounded-2xl border border-pink-200 bg-white p-6 shadow-sm"
                >
                    <div
                        class="absolute -top-12 -right-12 h-40 w-40 rounded-full bg-gradient-to-br from-pink-100 to-rose-100 opacity-50 blur-2xl"
                    ></div>
                    <h3
                        class="relative z-10 mb-5 text-lg font-bold text-gray-900"
                    >
                        Shipping Actions
                    </h3>

                    <div class="relative z-10 space-y-5">
                        <!-- STATUS: processing - belum ada resi -->
                        <div
                            v-if="
                                !order.shipping_tracking_number &&
                                normalizedStatus === 'processing'
                            "
                        >
                            <button
                                @click="requestBooking"
                                :disabled="isBooking"
                                class="flex w-full items-center justify-center gap-2.5 rounded-xl bg-gradient-to-r from-pink-600 to-rose-600 py-3.5 text-base font-bold text-white shadow-md transition-all duration-300 hover:from-pink-700 hover:to-rose-700 hover:shadow-lg"
                            >
                                <Loader2
                                    v-if="isBooking"
                                    class="h-5 w-5 animate-spin"
                                />
                                <Truck v-else class="h-5 w-5" />
                                {{
                                    isBooking
                                        ? 'Booking to Courier...'
                                        : 'Get Resi (Booking)'
                                }}
                            </button>
                        </div>

                        <!-- STATUS: processing - sudah ada resi, bisa schedule pickup -->
                        <div
                            v-else-if="
                                normalizedStatus === 'processing' &&
                                order.shipping_tracking_number
                            "
                        >
                            <div
                                class="mb-4 rounded-xl border border-blue-200 bg-gradient-to-br from-blue-50 to-pink-50 p-4"
                            >
                                <p
                                    class="mb-2 text-xs font-bold tracking-wider text-blue-700 uppercase"
                                >
                                    Ready for Pickup
                                </p>
                                <div class="mb-2 flex items-center gap-2.5">
                                    <Truck class="h-5 w-5 text-blue-600" />
                                    <p class="text-lg font-bold text-blue-900">
                                        AWB:
                                        {{ order.shipping_tracking_number }}
                                    </p>
                                </div>
                                <p class="mb-3 text-sm text-blue-700">
                                    {{ order.shipping_courier }}
                                </p>

                                <div class="border-t border-blue-200 pt-4">
                                    <p class="mb-3 text-sm text-gray-700">
                                        Schedule courier pickup:
                                    </p>
                                    <button
                                        @click="showScheduleModal = true"
                                        class="flex w-full items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-pink-600 to-rose-600 py-2.5 font-bold text-white transition-all duration-300 hover:from-pink-700 hover:to-rose-700"
                                    >
                                        <CalendarClock class="h-4.5 w-4.5" />
                                        Schedule Pickup
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- STATUS: pickup_scheduled - sudah dijadwalkan -->
                        <div v-else-if="isPickupScheduled">
                            <div
                                class="mb-5 rounded-xl border border-pink-200 bg-gradient-to-br from-pink-50 to-violet-50 p-5"
                            >
                                <p
                                    class="mb-2 text-xs font-bold tracking-wider text-pink-700 uppercase"
                                >
                                    Scheduled for Pickup
                                </p>
                                <div class="mb-3 flex items-center gap-2.5">
                                    <Calendar class="h-5 w-5 text-pink-600" />
                                    <p class="text-lg font-bold text-pink-900">
                                        Pickup Scheduled
                                    </p>
                                </div>

                                <div class="mb-4">
                                    <p
                                        class="mb-1.5 text-xs font-bold tracking-wider text-pink-700 uppercase"
                                    >
                                        Tracking Number (AWB)
                                    </p>
                                    <div class="mb-1 flex items-center gap-2.5">
                                        <Truck class="h-5 w-5 text-blue-600" />
                                        <p
                                            class="font-mono text-xl font-bold text-blue-900"
                                        >
                                            {{ order.shipping_tracking_number }}
                                        </p>
                                    </div>
                                    <p class="text-sm text-blue-700">
                                        {{ order.shipping_courier }}
                                    </p>
                                </div>

                                <!-- ACTION: Mark as Shipped -->
                                <div class="border-t border-pink-200 pt-4">
                                    <p class="mb-3 text-sm text-gray-700">
                                        Has courier picked up the package?
                                    </p>
                                    <button
                                        @click="markAsShipped"
                                        class="w-full rounded-lg bg-gradient-to-r from-violet-600 to-purple-600 py-3 text-base font-bold text-white transition-all duration-300 hover:from-violet-700 hover:to-purple-700"
                                    >
                                        ✓ Mark as Shipped
                                    </button>
                                </div>
                            </div>

                            <!-- Reschedule Pickup Button -->
                            <button
                                @click="showScheduleModal = true"
                                class="flex w-full items-center justify-center gap-2.5 rounded-xl bg-gradient-to-r from-pink-600 to-rose-600 py-3.5 text-base font-bold text-white shadow-md transition-all duration-300 hover:from-pink-700 hover:to-rose-700 hover:shadow-lg"
                            >
                                <CalendarClock class="h-5 w-5" />
                                Reschedule Pickup
                            </button>
                        </div>

                        <!-- STATUS: shipped - sudah diambil kurir -->
                        <div v-else-if="normalizedStatus === 'shipped'">
                            <div
                                class="mb-5 rounded-xl border border-violet-200 bg-gradient-to-br from-violet-50 to-purple-50 p-5"
                            >
                                <p
                                    class="mb-2 text-xs font-bold tracking-wider text-violet-700 uppercase"
                                >
                                    Shipped
                                </p>
                                <div class="mb-2 flex items-center gap-2.5">
                                    <Truck class="h-5 w-5 text-violet-600" />
                                    <p
                                        class="font-mono text-xl font-bold text-violet-900"
                                    >
                                        {{ order.shipping_tracking_number }}
                                    </p>
                                </div>
                                <p class="mb-3 text-sm text-violet-700">
                                    {{ order.shipping_courier }}
                                </p>

                                <div class="border-t border-violet-200 pt-4">
                                    <button
                                        @click="markAsCompleted"
                                        class="w-full rounded-xl bg-gradient-to-r from-emerald-600 to-green-600 py-3.5 text-base font-bold text-white transition-all duration-300 hover:from-emerald-700 hover:to-green-700 hover:shadow-lg"
                                    >
                                        ✓ Mark as Completed
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- STATUS: completed -->
                        <div v-else-if="normalizedStatus === 'completed'">
                            <div
                                class="mb-4 rounded-xl border border-emerald-200 bg-gradient-to-br from-emerald-50 to-green-50 p-5"
                            >
                                <p
                                    class="mb-2 text-xs font-bold tracking-wider text-emerald-700 uppercase"
                                >
                                    Completed
                                </p>
                                <div class="mb-3 flex items-center gap-2.5">
                                    <CheckCircle
                                        class="h-6 w-6 text-emerald-600"
                                    />
                                    <p
                                        class="text-lg font-bold text-emerald-900"
                                    >
                                        Order Delivered
                                    </p>
                                </div>
                                <div class="mb-2">
                                    <p
                                        class="text-sm font-medium text-emerald-800"
                                    >
                                        Tracking:
                                        {{ order.shipping_tracking_number }}
                                    </p>
                                    <p class="text-sm text-emerald-700">
                                        {{ order.shipping_courier }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- STATUS: cancelled -->
                        <div
                            v-else-if="normalizedStatus === 'cancelled'"
                            class="rounded-xl border-2 border-dashed border-rose-300 bg-rose-50 py-5 text-center"
                        >
                            <XCircle
                                class="mx-auto mb-2.5 h-10 w-10 text-rose-400"
                            />
                            <p class="text-base font-bold text-rose-800">
                                Order Cancelled
                            </p>
                        </div>

                        <!-- STATUS: pending -->
                        <div
                            v-else-if="normalizedStatus === 'pending'"
                            class="rounded-xl border-2 border-dashed border-amber-300 bg-amber-50 py-5 text-center"
                        >
                            <Clock
                                class="mx-auto mb-2.5 h-10 w-10 text-amber-500"
                            />
                            <p class="text-base font-bold text-amber-800">
                                Pending Payment
                            </p>
                            <p class="text-sm text-amber-700">
                                Waiting for customer payment
                            </p>
                        </div>

                        <!-- STATUS: lainnya (fallback) -->
                        <div
                            v-else
                            class="rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 py-5 text-center"
                        >
                            <AlertTriangle
                                class="mx-auto mb-2.5 h-10 w-10 text-gray-400"
                            />
                            <p class="text-base font-bold text-gray-700">
                                Status: {{ order.order_status }}
                            </p>
                            <p class="text-sm text-gray-600">
                                Manual action may be required
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Customer Info -->
                <div
                    class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm"
                >
                    <h3
                        class="mb-5 flex items-center gap-3 text-lg font-bold text-gray-900"
                    >
                        <div
                            class="flex h-9 w-9 items-center justify-center rounded-lg border border-pink-200 bg-pink-100"
                        >
                            <User class="h-5 w-5 text-pink-600" />
                        </div>
                        Customer
                    </h3>
                    <div class="mb-4 flex items-center gap-3.5">
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-pink-500 to-rose-600 font-bold text-white shadow"
                        >
                            {{ order.user?.name.charAt(0) }}
                        </div>
                        <div>
                            <p class="text-base font-bold text-gray-900">
                                {{ order.user?.name }}
                            </p>
                            <p class="mt-0.5 text-sm text-gray-600">
                                {{ order.user?.email }}
                            </p>
                        </div>
                    </div>
                    <div
                        v-if="order.user?.phone_number"
                        class="flex items-center gap-1.5 text-sm font-semibold text-pink-700"
                    >
                        <span>📱</span> {{ order.user.phone_number }}
                    </div>
                </div>

                <!-- Shipping Address -->
                <div
                    class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm"
                >
                    <h3
                        class="mb-5 flex items-center gap-3 text-lg font-bold text-gray-900"
                    >
                        <div
                            class="flex h-9 w-9 items-center justify-center rounded-lg border border-pink-200 bg-pink-100"
                        >
                            <MapPin class="h-5 w-5 text-pink-600" />
                        </div>
                        Shipping Address
                    </h3>
                    <div class="space-y-3 text-sm text-gray-700">
                        <p class="text-base font-bold text-gray-900">
                            {{ order.shipping_address?.receiver_name }}
                        </p>
                        <p
                            class="flex items-center gap-1.5 font-medium text-pink-700"
                        >
                            <span>📞</span>
                            {{ order.shipping_address?.phone_number }}
                        </p>
                        <div
                            class="mt-3 rounded-lg border border-pink-200 bg-pink-50 p-4"
                        >
                            <p class="leading-relaxed text-gray-800">
                                {{ order.shipping_address?.full_address }}
                            </p>
                            <p class="mt-2 text-gray-700">
                                {{ order.shipping_address?.district?.name }},
                                {{ order.shipping_address?.city?.name }}
                            </p>
                            <p class="text-gray-700">
                                {{ order.shipping_address?.province?.name }} -
                                {{ order.shipping_address?.postal_code }}
                            </p>
                        </div>
                    </div>
                </div>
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
