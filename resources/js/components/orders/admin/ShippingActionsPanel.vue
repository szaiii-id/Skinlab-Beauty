<script setup lang="ts">
import type { AdminOrderDetailFull } from '@/lib/order-types';
import {
    AlertTriangle,
    Calendar,
    CalendarClock,
    Check,
    CheckCircle,
    Clock,
    Loader2,
    Truck,
    XCircle,
} from 'lucide-vue-next';

defineProps<{
    order: AdminOrderDetailFull;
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
        class="relative overflow-hidden rounded-2xl border border-brand-100 bg-white p-6 shadow-sm"
    >
        <div
            class="absolute -top-12 -right-12 h-40 w-40 rounded-full bg-brand-50 opacity-50 blur-2xl"
        ></div>
        <h3 class="relative z-10 mb-5 text-lg font-bold text-gray-900">
            Aksi Pengiriman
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
                    class="flex w-full items-center justify-center gap-2.5 rounded-xl bg-brand-600 py-3.5 text-base font-bold text-white shadow-md transition-all duration-300 hover:bg-brand-700 hover:shadow-lg"
                >
                    <Loader2 v-if="isBooking" class="h-5 w-5 animate-spin" />
                    <Truck v-else class="h-5 w-5" />
                    {{
                        isBooking
                            ? 'Memesan ke Kurir…'
                            : 'Ambil Resi (Pesan ke Kurir)'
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
                    class="mb-4 rounded-xl border border-brand-200 bg-brand-50 p-4"
                >
                    <p
                        class="mb-2 text-xs font-bold tracking-wider text-brand-700 uppercase"
                    >
                        Siap untuk Pickup
                    </p>
                    <div class="mb-2 flex items-center gap-2.5">
                        <Truck class="h-5 w-5 text-brand-600" />
                        <p class="text-brand-900 text-lg font-bold">
                            AWB:
                            {{ order.shipping_tracking_number }}
                        </p>
                    </div>
                    <p class="mb-3 text-sm text-brand-700">
                        {{ order.shipping_courier }}
                    </p>

                    <div class="border-t border-brand-200 pt-4">
                        <p class="mb-3 text-sm text-gray-700">
                            Jadwalkan pickup kurir:
                        </p>
                        <button
                            @click="$emit('schedule')"
                            class="flex w-full items-center justify-center gap-2 rounded-lg bg-brand-600 py-2.5 font-bold text-white transition-all duration-300 hover:bg-brand-700"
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
                    class="mb-5 rounded-xl border border-brand-100 bg-brand-50 p-5"
                >
                    <p
                        class="mb-2 text-xs font-bold tracking-wider text-brand-700 uppercase"
                    >
                        Terjadwal untuk Pickup
                    </p>
                    <div class="mb-3 flex items-center gap-2.5">
                        <Calendar class="h-5 w-5 text-brand-700" />
                        <p class="text-lg font-bold text-brand-700">
                            Pickup Terjadwal
                        </p>
                    </div>

                    <div class="mb-4">
                        <p
                            class="mb-1.5 text-xs font-bold tracking-wider text-brand-700 uppercase"
                        >
                            Nomor Resi (AWB)
                        </p>
                        <div class="mb-1 flex items-center gap-2.5">
                            <Truck class="h-5 w-5 text-brand-600" />
                            <p
                                class="text-brand-900 font-mono text-xl font-bold"
                            >
                                {{ order.shipping_tracking_number }}
                            </p>
                        </div>
                        <p class="text-sm text-brand-700">
                            {{ order.shipping_courier }}
                        </p>
                    </div>

                    <!-- ACTION: Mark as Shipped -->
                    <div class="border-t border-brand-100 pt-4">
                        <p class="mb-3 text-sm text-gray-700">
                            Kurir sudah mengambil paket?
                        </p>
                        <button
                            @click="$emit('shipped')"
                            class="w-full rounded-lg bg-brand-600 py-3 text-base font-bold text-white transition-all duration-300"
                        >
                            <Check class="h-4 w-4" /> Tandai dikirim
                        </button>
                    </div>
                </div>

                <!-- Jadwalkan Ulang Pickup Button -->
                <button
                    @click="$emit('schedule')"
                    class="flex w-full items-center justify-center gap-2.5 rounded-xl bg-brand-600 py-3.5 text-base font-bold text-white shadow-md transition-all duration-300 hover:bg-brand-700 hover:shadow-lg"
                >
                    <CalendarClock class="h-5 w-5" />
                    Reschedule Pickup
                </button>
            </div>

            <!-- STATUS: shipped - sudah diambil kurir -->
            <div v-else-if="normalizedStatus === 'shipped'">
                <div
                    class="mb-5 rounded-xl border border-brand-200 bg-brand-50 p-5"
                >
                    <p
                        class="mb-2 text-xs font-bold tracking-wider text-brand-700 uppercase"
                    >
                        Shipped
                    </p>
                    <div class="mb-2 flex items-center gap-2.5">
                        <Truck class="h-5 w-5 text-brand-600" />
                        <p class="text-brand-900 font-mono text-xl font-bold">
                            {{ order.shipping_tracking_number }}
                        </p>
                    </div>
                    <p class="mb-3 text-sm text-brand-700">
                        {{ order.shipping_courier }}
                    </p>

                    <div class="border-t border-brand-200 pt-4">
                        <button
                            @click="$emit('completed')"
                            class="w-full rounded-xl bg-emerald-600 py-3.5 text-base font-bold text-white transition-all duration-300 hover:shadow-lg"
                        >
                            <Check class="h-4 w-4" /> Tandai selesai
                        </button>
                    </div>
                </div>
            </div>

            <!-- STATUS: completed -->
            <div v-else-if="normalizedStatus === 'completed'">
                <div
                    class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 p-5"
                >
                    <p
                        class="mb-2 text-xs font-bold tracking-wider text-emerald-700 uppercase"
                    >
                        Completed
                    </p>
                    <div class="mb-3 flex items-center gap-2.5">
                        <CheckCircle class="h-6 w-6 text-emerald-600" />
                        <p class="text-lg font-bold text-emerald-900">
                            Pesanan Terkirim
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
                class="rounded-xl border-2 border-dashed border-brand-600 bg-brand-50 py-5 text-center"
            >
                <XCircle class="mx-auto mb-2.5 h-10 w-10 text-brand-600" />
                <p class="text-base font-bold text-brand-700">
                    Pesanan Dibatalkan
                </p>
            </div>

            <!-- STATUS: pending -->
            <div
                v-else-if="normalizedStatus === 'pending'"
                class="rounded-xl border-2 border-dashed border-amber-300 bg-amber-50 py-5 text-center"
            >
                <Clock class="mx-auto mb-2.5 h-10 w-10 text-amber-500" />
                <p class="text-base font-bold text-amber-800">
                    Menunggu Pembayaran
                </p>
                <p class="text-sm text-amber-700">
                    Menunggu pembayaran pelanggan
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
                    Mungkin perlu tindakan manual
                </p>
            </div>
        </div>
    </div>
</template>
