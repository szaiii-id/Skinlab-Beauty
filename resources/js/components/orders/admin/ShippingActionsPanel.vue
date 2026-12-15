<script setup lang="ts">
import {
    AlertTriangle,
    Calendar,
    CalendarClock,
    CheckCircle,
    Clock,
    Loader2,
    Truck,
    XCircle,
} from 'lucide-vue-next';

defineProps<{
    order: Record<string, any>;
    normalizedStatus: string;
    isPickupScheduled: boolean;
    isBooking: boolean;
}>();

defineEmits<{
    book: [];
    schedule: [];
    shipped: [];
    completed: [];
}>();
</script>

<template>
    <div
        class="relative overflow-hidden rounded-2xl border border-pink-200 bg-white p-6 shadow-sm"
    >
        <div
            class="absolute -top-12 -right-12 h-40 w-40 rounded-full bg-gradient-to-br from-pink-100 to-rose-100 opacity-50 blur-2xl"
        ></div>
        <h3 class="relative z-10 mb-5 text-lg font-bold text-gray-900">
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
                    @click="$emit('book')"
                    :disabled="isBooking"
                    class="flex w-full items-center justify-center gap-2.5 rounded-xl bg-gradient-to-r from-pink-600 to-rose-600 py-3.5 text-base font-bold text-white shadow-md transition-all duration-300 hover:from-pink-700 hover:to-rose-700 hover:shadow-lg"
                >
                    <Loader2 v-if="isBooking" class="h-5 w-5 animate-spin" />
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
                            @click="$emit('schedule')"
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
                            @click="$emit('shipped')"
                            class="w-full rounded-lg bg-gradient-to-r from-violet-600 to-purple-600 py-3 text-base font-bold text-white transition-all duration-300 hover:from-violet-700 hover:to-purple-700"
                        >
                            ✓ Mark as Shipped
                        </button>
                    </div>
                </div>

                <!-- Reschedule Pickup Button -->
                <button
                    @click="$emit('schedule')"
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
                        <p class="font-mono text-xl font-bold text-violet-900">
                            {{ order.shipping_tracking_number }}
                        </p>
                    </div>
                    <p class="mb-3 text-sm text-violet-700">
                        {{ order.shipping_courier }}
                    </p>

                    <div class="border-t border-violet-200 pt-4">
                        <button
                            @click="$emit('completed')"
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
                        <CheckCircle class="h-6 w-6 text-emerald-600" />
                        <p class="text-lg font-bold text-emerald-900">
                            Order Delivered
                        </p>
                    </div>
                    <div class="mb-2">
                        <p class="text-sm font-medium text-emerald-800">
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
                <XCircle class="mx-auto mb-2.5 h-10 w-10 text-rose-400" />
                <p class="text-base font-bold text-rose-800">Order Cancelled</p>
            </div>

            <!-- STATUS: pending -->
            <div
                v-else-if="normalizedStatus === 'pending'"
                class="rounded-xl border-2 border-dashed border-amber-300 bg-amber-50 py-5 text-center"
            >
                <Clock class="mx-auto mb-2.5 h-10 w-10 text-amber-500" />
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
                <AlertTriangle class="mx-auto mb-2.5 h-10 w-10 text-gray-400" />
                <p class="text-base font-bold text-gray-700">
                    Status: {{ order.order_status }}
                </p>
                <p class="text-sm text-gray-600">
                    Manual action may be required
                </p>
            </div>
        </div>
    </div>
</template>
