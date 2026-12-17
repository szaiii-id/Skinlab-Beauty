<script setup lang="ts">
import { formatDate, formatIDR } from '@/lib/format';
import { orderStatusClass, orderStatusLabel } from '@/lib/order-status';
import type { RecentOrderRow } from '@/lib/order-types';
import { Link } from '@inertiajs/vue3';
import {
    Calendar,
    ChevronRight,
    CreditCard,
    ShoppingBag,
    Truck,
} from 'lucide-vue-next';

defineProps<{
    orders: RecentOrderRow[];
}>();

defineEmits<{
    track: [order: RecentOrderRow];
    pay: [snapToken?: string | null];
}>();

const TRACKABLE_STATUSES = ['shipped', 'completed'];
const PAYABLE_STATUS = 'pending';

function canTrack(order: RecentOrderRow): boolean {
    return TRACKABLE_STATUSES.includes(order.order_status);
}

function canPay(order: RecentOrderRow): boolean {
    return (
        order.order_status === PAYABLE_STATUS &&
        order.payment_method === 'online_payment' &&
        Boolean(order.snap_token)
    );
}
</script>

<template>
    <div class="overflow-hidden rounded-2xl border border-line bg-surface">
        <div
            class="flex items-center justify-between gap-3 border-b border-line bg-surface-warm p-5 md:p-6"
        >
            <div>
                <h2 class="text-base font-semibold text-ink md:text-lg">
                    Pesanan Terakhir
                </h2>
                <p class="mt-0.5 text-xs text-ink-soft md:text-sm">
                    Pantau status belanjamu.
                </p>
            </div>
            <Link
                href="/orders"
                class="inline-flex shrink-0 items-center gap-1 rounded-lg px-3 py-2 text-xs font-semibold text-brand-700 transition-colors hover:bg-brand-50 md:text-sm"
            >
                Lihat semua
                <ChevronRight class="h-3 w-3 md:hidden" aria-hidden="true" />
            </Link>
        </div>

        <div v-if="orders.length > 0">
            <div class="divide-y divide-line md:hidden">
                <div
                    v-for="order in orders"
                    :key="order.id"
                    class="flex flex-col gap-4 p-5"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p
                                class="text-xs font-semibold tracking-wide text-ink-soft uppercase"
                            >
                                Nomor pesanan
                            </p>
                            <span
                                class="font-mono text-sm font-semibold whitespace-nowrap text-ink"
                                >#{{ order.order_number }}</span
                            >
                        </div>
                        <span
                            :class="orderStatusClass(order.order_status)"
                            class="shrink-0 rounded-full border px-2.5 py-1 text-xs font-semibold whitespace-nowrap"
                        >
                            {{ orderStatusLabel(order.order_status) }}
                        </span>
                    </div>

                    <div
                        class="grid grid-cols-2 gap-4 rounded-xl border border-line bg-surface-warm p-3"
                    >
                        <div class="min-w-0">
                            <div
                                class="mb-1 flex items-center gap-1.5 text-ink-soft"
                            >
                                <Calendar class="h-3 w-3" aria-hidden="true" />
                                <span class="text-xs font-semibold uppercase"
                                    >Tanggal</span
                                >
                            </div>
                            <p class="text-xs font-medium text-ink">
                                {{ formatDate(order.created_at) }}
                            </p>
                        </div>
                        <div class="min-w-0">
                            <div
                                class="mb-1 flex items-center gap-1.5 text-ink-soft"
                            >
                                <ShoppingBag
                                    class="h-3 w-3"
                                    aria-hidden="true"
                                />
                                <span class="text-xs font-semibold uppercase"
                                    >Total</span
                                >
                            </div>
                            <p
                                class="truncate text-sm font-semibold text-ink tabular-nums"
                            >
                                {{ formatIDR(order.total_amount) }}
                            </p>
                        </div>
                    </div>

                    <button
                        v-if="canTrack(order)"
                        type="button"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-line bg-surface px-4 py-2.5 text-sm font-semibold text-ink transition-colors hover:bg-surface-warm"
                        @click="$emit('track', order)"
                    >
                        <Truck class="h-4 w-4" aria-hidden="true" />
                        Lacak paket
                    </button>

                    <button
                        v-else-if="canPay(order)"
                        type="button"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-brand-700"
                        @click="$emit('pay', order.snap_token)"
                    >
                        <CreditCard class="h-4 w-4" aria-hidden="true" />
                        Bayar sekarang
                    </button>
                </div>
            </div>

            <div class="hidden overflow-x-auto md:block">
                <table class="w-full text-left">
                    <thead class="bg-surface-warm">
                        <tr>
                            <th
                                scope="col"
                                class="px-6 py-4 text-xs font-semibold tracking-wide text-ink-soft uppercase"
                            >
                                Nomor pesanan
                            </th>
                            <th
                                scope="col"
                                class="px-6 py-4 text-xs font-semibold tracking-wide text-ink-soft uppercase"
                            >
                                Tanggal
                            </th>
                            <th
                                scope="col"
                                class="px-6 py-4 text-xs font-semibold tracking-wide text-ink-soft uppercase"
                            >
                                Total
                            </th>
                            <th
                                scope="col"
                                class="px-6 py-4 text-xs font-semibold tracking-wide text-ink-soft uppercase"
                            >
                                Status
                            </th>
                            <th
                                scope="col"
                                class="px-6 py-4 text-right text-xs font-semibold tracking-wide text-ink-soft uppercase"
                            >
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        <tr
                            v-for="order in orders"
                            :key="order.id"
                            class="transition-colors hover:bg-brand-50/40"
                        >
                            <td class="px-6 py-4">
                                <span
                                    class="font-mono font-semibold whitespace-nowrap text-ink"
                                    >#{{ order.order_number }}</span
                                >
                            </td>
                            <td
                                class="px-6 py-4 text-sm whitespace-nowrap text-ink-soft"
                            >
                                {{ formatDate(order.created_at) }}
                            </td>
                            <td
                                class="px-6 py-4 text-sm font-semibold whitespace-nowrap text-ink tabular-nums"
                            >
                                {{ formatIDR(order.total_amount) }}
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    :class="
                                        orderStatusClass(order.order_status)
                                    "
                                    class="inline-flex rounded-full border px-3 py-1 text-xs font-semibold whitespace-nowrap"
                                >
                                    {{ orderStatusLabel(order.order_status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button
                                    v-if="canTrack(order)"
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-line bg-surface px-3 py-1.5 text-xs font-semibold text-ink transition-colors hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700"
                                    @click="$emit('track', order)"
                                >
                                    <Truck
                                        class="h-3.5 w-3.5"
                                        aria-hidden="true"
                                    />
                                    Lacak
                                </button>

                                <button
                                    v-else-if="canPay(order)"
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-brand-700"
                                    @click="$emit('pay', order.snap_token)"
                                >
                                    <CreditCard
                                        class="h-3.5 w-3.5"
                                        aria-hidden="true"
                                    />
                                    Bayar sekarang
                                </button>

                                <span
                                    v-else
                                    class="text-xs font-medium text-ink-soft italic"
                                    >—</span
                                >
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div v-else class="px-6 py-16 text-center">
            <div
                class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-brand-50"
            >
                <ShoppingBag
                    class="h-7 w-7 text-brand-600"
                    aria-hidden="true"
                />
            </div>
            <p class="mb-1 font-semibold text-ink">Belum ada pesanan</p>
            <p class="mb-4 text-sm text-ink-soft">
                Mulai dari katalog untuk pembelian pertamamu.
            </p>
            <Link
                href="/catalog"
                class="font-semibold text-brand-700 hover:underline"
                >Mulai belanja</Link
            >
        </div>
    </div>
</template>
