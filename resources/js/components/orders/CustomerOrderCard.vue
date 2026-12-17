<script setup lang="ts">
import { formatDateTime, formatIDR } from '@/lib/format';
import { orderStatusClass, orderStatusLabel } from '@/lib/order-status';
import type { CustomerOrderRow, OrderItemRow } from '@/lib/order-types';
import {
    Check,
    CheckCircle,
    Clock,
    Package,
    Star,
    Truck,
    X,
} from 'lucide-vue-next';

/**
 * One customer order card: status header, line items, and
 * status-dependent actions (pay, track, cancel, return,
 * review, confirm receipt).
 * Extracted verbatim from pages/Orders/Index.vue.
 */
defineProps<{
    order: CustomerOrderRow;
}>();

defineEmits<{
    cancel: [order: CustomerOrderRow];
    return: [order: CustomerOrderRow];
    track: [order: CustomerOrderRow];
    review: [item: OrderItemRow, orderId: number];
    pay: [snapToken?: string | null];
    complete: [order: CustomerOrderRow];
}>();
</script>

<template>
    <div
        class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition-shadow duration-300 hover:shadow-md"
    >
        <div
            class="flex flex-col items-start justify-between gap-4 border-b border-gray-100 bg-gray-50/50 p-4 md:flex-row md:items-center md:p-5"
        >
            <div class="flex w-full gap-4 md:w-auto">
                <div
                    class="hidden rounded-xl border border-gray-200 bg-white p-3 shadow-sm md:block"
                >
                    <Package class="h-6 w-6 text-brand-600" />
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
                            class="rounded-full border px-2.5 py-0.5 text-xs font-bold tracking-wide uppercase md:hidden"
                            :class="orderStatusClass(order.order_status)"
                        >
                            {{ orderStatusLabel(order.order_status) }}
                        </span>
                    </div>
                    <div
                        class="mt-1 flex items-center gap-3 text-xs text-gray-500 md:text-sm"
                    >
                        <span class="flex items-center gap-1"
                            ><Clock class="h-3.5 w-3.5" />
                            {{ formatDateTime(order.created_at) }}</span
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
                    :class="orderStatusClass(order.order_status)"
                >
                    {{ orderStatusLabel(order.order_status) }}
                </span>
                <div
                    v-if="order.shipping_tracking_number"
                    class="flex items-center gap-1.5 rounded-lg border border-brand-100 bg-brand-50 px-2 py-1 text-xs font-medium text-brand-600"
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
                                    item.product_variant?.product?.image_url ||
                                    '/images/placeholder.svg'
                                "
                                :alt="
                                    item.product_name ||
                                    'Foto produk dalam pesanan'
                                "
                                class="h-full w-full object-cover"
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
                            <div class="mt-2 flex items-center gap-2">
                                <span
                                    class="text-sm font-medium text-gray-900"
                                    >{{ formatIDR(item.price) }}</span
                                >
                                <span class="text-xs text-gray-400">x</span>
                                <span class="text-sm font-bold text-gray-900">{{
                                    item.quantity
                                }}</span>
                            </div>
                        </div>

                        <div
                            class="flex flex-col items-end justify-between text-right"
                        >
                            <p class="font-bold text-gray-900">
                                {{ formatIDR(item.subtotal) }}
                            </p>

                            <button
                                v-if="
                                    order.order_status === 'completed' &&
                                    !item.is_reviewed
                                "
                                @click="$emit('review', item, order.id)"
                                class="group/btn mt-2 flex items-center gap-1.5 rounded-lg border border-brand-200 bg-white px-3 py-1.5 text-xs font-bold text-brand-600 shadow-sm transition-all hover:border-brand-600 hover:bg-brand-600 hover:text-white"
                            >
                                <Star
                                    class="h-3.5 w-3.5 group-hover/btn:fill-current"
                                />
                                Ulasan Produk
                            </button>

                            <div
                                v-else-if="
                                    order.order_status === 'completed' &&
                                    item.is_reviewed
                                "
                                class="mt-2 flex cursor-default items-center gap-1.5 rounded-lg border border-gray-100 bg-gray-50 px-3 py-1.5 text-xs font-bold text-emerald-600"
                            >
                                <CheckCircle class="h-3.5 w-3.5" />
                                Sudah diulas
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
                                    item.product_variant?.product?.image_url ||
                                    '/images/placeholder.svg'
                                "
                                :alt="
                                    item.product_name ||
                                    'Foto produk dalam pesanan'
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
                                <p class="line-clamp-1 text-xs text-gray-500">
                                    {{ item.variant_name }}
                                </p>
                            </div>
                            <div class="mt-1 flex items-end justify-between">
                                <div class="text-xs text-gray-500">
                                    {{ item.quantity }} x
                                    <span class="font-medium text-gray-900">{{
                                        formatIDR(item.price)
                                    }}</span>
                                </div>
                                <p class="text-sm font-bold text-gray-900">
                                    {{ formatIDR(item.subtotal) }}
                                </p>
                            </div>

                            <button
                                v-if="
                                    order.order_status === 'completed' &&
                                    !item.is_reviewed
                                "
                                @click="$emit('review', item, order.id)"
                                class="mt-2 flex w-full items-center justify-center gap-1 rounded-lg border border-brand-100 bg-brand-50 py-1.5 text-xs font-bold text-brand-600"
                            >
                                <Star class="h-3 w-3" /> Ulasan
                            </button>
                            <div
                                v-else-if="
                                    order.order_status === 'completed' &&
                                    item.is_reviewed
                                "
                                class="mt-1 flex items-center gap-1 text-xs text-emerald-600"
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
                <span>Total Pesanan:</span>
                <span class="ml-1 text-lg font-bold text-gray-900">{{
                    formatIDR(order.total_amount)
                }}</span>
            </div>

            <div
                class="grid w-full grid-cols-1 gap-3 md:flex md:w-auto md:flex-wrap"
            >
                <button
                    v-if="order.order_status === 'pending' && order.snap_token"
                    @click="$emit('pay', order.snap_token)"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-brand-200 transition-all hover:bg-brand-700 md:w-auto"
                >
                    Bayar Sekarang
                </button>

                <button
                    v-if="
                        (order.order_status === 'shipped' ||
                            order.order_status === 'completed' ||
                            order.order_status.includes('pickup')) &&
                        order.shipping_tracking_number
                    "
                    @click="$emit('track', order)"
                    class="flex w-full items-center justify-center gap-2 rounded-xl border border-gray-300 bg-white px-5 py-2.5 text-sm font-bold text-gray-700 transition-all hover:bg-gray-50 md:w-auto"
                >
                    <Truck class="h-4 w-4" /> Lacak Paket
                </button>

                <button
                    v-if="order.order_status === 'shipped'"
                    @click="$emit('complete', order)"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-emerald-200 transition-all hover:bg-emerald-700 md:w-auto"
                >
                    <CheckCircle class="h-4 w-4" /> Pesanan Diterima
                </button>

                <button
                    v-if="
                        ['pending', 'paid', 'processing'].includes(
                            order.order_status,
                        )
                    "
                    @click="$emit('cancel', order)"
                    class="w-full rounded-xl border border-gray-300 bg-white px-5 py-2.5 text-center text-sm font-bold text-red-600 transition-all hover:border-red-200 hover:bg-red-50 md:w-auto"
                >
                    Batalkan Pesanan
                </button>

                <button
                    v-if="
                        order.order_status === 'completed' &&
                        !order.return_request
                    "
                    @click="$emit('return', order)"
                    class="w-full rounded-xl border border-amber-300 bg-white px-5 py-2.5 text-center text-sm font-bold text-amber-600 transition-all hover:bg-amber-50 md:w-auto"
                >
                    Ajukan Pengembalian
                </button>

                <div
                    v-else-if="order.return_request?.status === 'rejected'"
                    class="flex w-full items-center justify-center gap-1 rounded-xl border border-red-200 bg-red-50 px-5 py-2.5 text-sm font-bold text-red-600 md:w-auto"
                    :title="
                        order.return_request.admin_note ||
                        'Pengembalian ditolak'
                    "
                >
                    <X class="h-3.5 w-3.5" /> Pengembalian Ditolak
                </div>

                <div
                    v-else-if="order.return_request?.status === 'pending'"
                    class="flex w-full items-center justify-center gap-1 rounded-xl border border-amber-200 bg-amber-50 px-5 py-2.5 text-sm font-bold text-amber-600 md:w-auto"
                >
                    <Clock class="h-3.5 w-3.5" /> Pengembalian Diproses
                </div>

                <div
                    v-else-if="order.return_request?.status === 'approved'"
                    class="flex w-full items-center justify-center gap-1 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-2.5 text-sm font-bold text-emerald-600 md:w-auto"
                >
                    <Check class="h-3.5 w-3.5" /> Pengembalian Disetujui
                </div>
            </div>
        </div>

        <div
            v-if="order.order_status === 'cancelled' && order.notes"
            class="border-t border-red-100 bg-red-50 px-6 py-3 text-sm"
        >
            <span class="font-bold text-red-700">Alasan Pembatalan:</span>
            <span class="ml-1 text-red-600">{{ order.notes }}</span>
        </div>
    </div>
</template>
