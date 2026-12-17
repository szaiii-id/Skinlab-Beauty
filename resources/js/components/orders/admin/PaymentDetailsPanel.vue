<script setup lang="ts">
import { formatIDR } from '@/lib/format';
import type { AdminOrderDetailFull } from '@/lib/order-types';
import { CheckCircle, Clock, CreditCard, XCircle } from 'lucide-vue-next';

defineProps<{
    order: AdminOrderDetailFull;
}>();
</script>

<template>
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h3
            class="mb-5 flex items-center gap-3 text-lg font-bold text-gray-900"
        >
            <div
                class="flex h-9 w-9 items-center justify-center rounded-lg border border-emerald-200 bg-emerald-100"
            >
                <CreditCard class="h-5 w-5 text-emerald-600" />
            </div>
            Detail Pembayaran
        </h3>
        <div class="space-y-4 text-base">
            <div class="flex justify-between text-gray-700">
                <span class="font-medium">Subtotal</span>
                <span class="font-semibold">{{
                    formatIDR(order.subtotal)
                }}</span>
            </div>
            <div class="flex justify-between text-gray-700">
                <span class="font-medium">Ongkir</span>
                <span class="font-semibold text-brand-700"
                    >+ {{ formatIDR(order.shipping_cost) }}</span
                >
            </div>
            <div
                v-if="Number(order.discount_amount) > 0"
                class="flex justify-between font-semibold text-brand-700"
            >
                <span>Discount ({{ order.voucher_code }})</span>
                <span>- {{ formatIDR(order.discount_amount) }}</span>
            </div>
            <div
                class="flex items-center justify-between border-t-2 border-dashed border-brand-600 pt-4"
            >
                <span class="text-lg font-extrabold text-gray-900"
                    >Total Keseluruhan</span
                >
                <span class="text-xl font-extrabold text-brand-700">{{
                    formatIDR(order.total_amount)
                }}</span>
            </div>
        </div>
        <div
            class="mt-7 flex items-center justify-between rounded-xl border border-brand-100 bg-brand-50 p-4"
        >
            <div>
                <p
                    class="text-xs font-bold tracking-wider text-brand-700 uppercase"
                >
                    Metode Pembayaran
                </p>
                <p class="mt-1 text-base font-bold text-gray-900 capitalize">
                    {{ order.payment_method.replace('_', ' ') }}
                </p>
            </div>
            <div class="text-right">
                <span
                    v-if="order.payment_status === 'paid'"
                    class="flex items-center gap-1.5 rounded-full border border-emerald-300 bg-emerald-100 px-4 py-1.5 text-sm font-bold text-emerald-800 shadow-sm"
                >
                    <CheckCircle class="h-4 w-4" /> LUNAS
                </span>
                <span
                    v-else-if="order.payment_status === 'unpaid'"
                    class="flex items-center gap-1.5 rounded-full border border-amber-300 bg-amber-100 px-4 py-1.5 text-sm font-bold text-amber-800 shadow-sm"
                >
                    <Clock class="h-4 w-4" /> BELUM DIBAYAR
                </span>
                <span
                    v-else
                    class="flex items-center gap-1.5 rounded-full border border-brand-600 bg-brand-100 px-4 py-1.5 text-sm font-bold text-brand-700 shadow-sm"
                >
                    <XCircle class="h-4 w-4" />
                    {{ order.payment_status.toUpperCase() }}
                </span>
            </div>
        </div>
    </div>
</template>
