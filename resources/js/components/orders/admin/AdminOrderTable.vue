<script setup lang="ts">
import PaginationLinks from '@/components/Admin/PaginationLinks.vue';
import { formatDateTime as formatDate, formatIDR } from '@/lib/format';
import {
    normalizeOrderStatus,
    orderStatusClass,
    orderStatusLabel,
    paymentStatusClass,
    paymentStatusLabel,
} from '@/lib/order-status';
import type { AdminOrderTableRow } from '@/lib/order-types';
import { Link } from '@inertiajs/vue3';
import {
    AlertTriangle,
    CalendarDays,
    CheckCircle2,
    ChevronRight,
    Clock,
    Mail,
    Package,
    Phone,
    ShoppingBag,
    Truck,
} from 'lucide-vue-next';

defineProps<{
    orders: {
        data: AdminOrderTableRow[];
        links: Array<{ url: string | null; label: string; active: boolean }>;
    };
    selectedOrders: Set<number>;
    isSelectAllPage: boolean;
    canSelectOrder: (order: AdminOrderTableRow) => boolean;
}>();

defineEmits<{
    toggle: [id: number];
    toggleAll: [];
    review: [order: AdminOrderTableRow];
    resetFilters: [];
}>();
</script>

<template>
    <div class="overflow-hidden rounded-2xl border border-line bg-surface">
        <table class="responsive-table min-w-full divide-y divide-line">
            <thead class="bg-surface-warm">
                <tr>
                    <th scope="col" class="w-10 px-4 py-3">
                        <input
                            type="checkbox"
                            :checked="isSelectAllPage"
                            aria-label="Pilih semua pesanan di halaman ini"
                            class="h-4 w-4 cursor-pointer rounded border-line text-brand-600 focus:ring-2 focus:ring-brand-600"
                            :disabled="
                                orders.data.length === 0 ||
                                orders.data.every((o) => !canSelectOrder(o))
                            "
                            @change="$emit('toggleAll')"
                        />
                    </th>
                    <th
                        scope="col"
                        class="px-4 py-3 text-left text-xs font-semibold tracking-wide text-ink-soft uppercase"
                    >
                        Pesanan
                    </th>
                    <th
                        scope="col"
                        class="px-4 py-3 text-left text-xs font-semibold tracking-wide text-ink-soft uppercase"
                    >
                        Pelanggan
                    </th>
                    <th
                        scope="col"
                        class="px-4 py-3 text-left text-xs font-semibold tracking-wide text-ink-soft uppercase"
                    >
                        Total & Pembayaran
                    </th>
                    <th
                        scope="col"
                        class="px-4 py-3 text-left text-xs font-semibold tracking-wide text-ink-soft uppercase"
                    >
                        Status
                    </th>
                    <th
                        scope="col"
                        class="px-4 py-3 text-right text-xs font-semibold tracking-wide text-ink-soft uppercase"
                    >
                        Aksi
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                <tr
                    v-for="order in orders.data"
                    :key="order.id"
                    class="transition-colors hover:bg-brand-50/40"
                >
                    <td data-label="Pilih" class="px-4 py-3">
                        <input
                            type="checkbox"
                            :checked="selectedOrders.has(order.id)"
                            :disabled="!canSelectOrder(order)"
                            :aria-label="`Pilih pesanan ${order.order_number}`"
                            :title="
                                !canSelectOrder(order)
                                    ? `Pesanan berstatus ${orderStatusLabel(order.order_status)} tidak dapat dipilih`
                                    : ''
                            "
                            class="h-4 w-4 cursor-pointer rounded border-line text-brand-600 focus:ring-2 focus:ring-brand-600 disabled:cursor-not-allowed disabled:opacity-50"
                            @change="$emit('toggle', order.id)"
                        />
                    </td>

                    <td
                        data-label="Pesanan"
                        class="responsive-table-stack px-4 py-3"
                    >
                        <div class="flex flex-col gap-1">
                            <span
                                class="font-mono text-sm font-semibold whitespace-nowrap text-ink"
                            >
                                #{{ order.order_number }}
                            </span>
                            <span
                                class="flex items-center gap-1 text-xs text-ink-soft"
                            >
                                <Clock class="h-3 w-3" />
                                {{ formatDate(order.created_at) }}
                            </span>

                            <div
                                v-if="order.shipping_tracking_number"
                                class="mt-1 flex flex-col gap-1"
                            >
                                <span
                                    class="inline-flex w-fit items-center gap-1 rounded-md border border-line bg-surface-warm px-2 py-0.5 font-mono text-xs text-ink"
                                >
                                    <Package class="h-3 w-3" />
                                    {{ order.shipping_tracking_number }}
                                </span>
                                <span
                                    v-if="order.shipping_courier"
                                    class="text-xs text-ink-soft"
                                >
                                    {{ order.shipping_courier }}
                                </span>
                            </div>

                            <span
                                v-if="order.resi_number"
                                class="mt-1 inline-flex w-fit items-center gap-1 rounded-md border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-800"
                            >
                                <Truck class="h-3 w-3" />
                                AWB: {{ order.resi_number }}
                            </span>

                            <span
                                v-if="
                                    order.order_status === 'processing' &&
                                    !order.shipping_tracking_number
                                "
                                class="mt-1 inline-flex w-fit items-center gap-1 rounded-md border border-amber-200 bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-800"
                            >
                                <AlertTriangle class="h-3 w-3" />
                                Butuh nomor pesanan
                            </span>
                            <span
                                v-else-if="order.order_status === 'processing'"
                                class="mt-1 inline-flex w-fit items-center gap-1 rounded-md border border-brand-200 bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-700"
                            >
                                <CheckCircle2 class="h-3 w-3" />
                                Siap dijadwalkan pickup
                            </span>

                            <span
                                v-if="
                                    normalizeOrderStatus(order.order_status) ===
                                    'pickup_scheduled'
                                "
                                class="mt-1 inline-flex w-fit items-center gap-1 rounded-md border border-brand-200 bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-700"
                            >
                                <CalendarDays class="h-3 w-3" />
                                Siap cetak label
                            </span>

                            <span
                                v-if="order.order_status === 'shipped'"
                                class="mt-1 inline-flex w-fit items-center gap-1 rounded-md border border-brand-200 bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-700"
                            >
                                <Truck class="h-3 w-3" />
                                Siap ditandai selesai
                            </span>
                        </div>
                    </td>

                    <td
                        data-label="Pelanggan"
                        class="responsive-table-stack px-4 py-3"
                    >
                        <div class="flex items-center gap-3">
                            <div
                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-100 text-xs font-semibold text-brand-700"
                                aria-hidden="true"
                            >
                                {{ order.user?.name?.charAt(0) || 'U' }}
                            </div>
                            <div class="min-w-0">
                                <p
                                    class="truncate text-sm font-semibold text-ink"
                                >
                                    {{ order.user?.name || 'Tamu' }}
                                </p>
                                <p
                                    class="flex items-center gap-1 text-xs text-ink-soft"
                                >
                                    <Mail class="h-3 w-3 shrink-0" />
                                    <span class="truncate">{{
                                        order.user?.email
                                    }}</span>
                                </p>
                                <p
                                    v-if="order.user?.phone_number"
                                    class="flex items-center gap-1 text-xs text-ink-soft"
                                >
                                    <Phone class="h-3 w-3 shrink-0" />
                                    {{ order.user.phone_number }}
                                </p>
                            </div>
                        </div>
                    </td>

                    <td
                        data-label="Total"
                        class="responsive-table-stack px-4 py-3"
                    >
                        <div
                            class="text-sm font-semibold text-ink tabular-nums"
                        >
                            {{ formatIDR(order.total_amount) }}
                        </div>
                        <span
                            class="mt-1 inline-flex w-fit rounded-full border px-2 py-0.5 text-xs font-medium"
                            :class="paymentStatusClass(order.payment_status)"
                        >
                            {{ paymentStatusLabel(order.payment_status) }}
                        </span>
                    </td>

                    <td data-label="Status" class="px-4 py-3">
                        <span
                            class="inline-flex w-fit items-center rounded-full border px-2.5 py-1 text-xs font-semibold whitespace-nowrap"
                            :class="orderStatusClass(order.order_status)"
                        >
                            {{ orderStatusLabel(order.order_status) }}
                        </span>
                    </td>

                    <td data-label="Aksi" class="px-4 py-3 lg:text-right">
                        <div class="flex items-center gap-2 lg:justify-end">
                            <button
                                v-if="
                                    order.order_status ===
                                    'cancellation_requested'
                                "
                                type="button"
                                class="inline-flex items-center gap-1 rounded-lg border border-brand-200 px-3 py-1.5 text-xs font-semibold text-brand-700 transition-colors hover:bg-brand-50"
                                @click="$emit('review', order)"
                            >
                                Tinjau
                            </button>
                            <Link
                                :href="route('admin.orders.show', order.id)"
                                class="group inline-flex items-center gap-1 rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-brand-700"
                            >
                                Detail
                                <ChevronRight class="h-3 w-3" />
                            </Link>
                        </div>
                    </td>
                </tr>

                <tr v-if="orders.data.length === 0">
                    <td colspan="6" class="px-4 py-16 text-center">
                        <div
                            class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-brand-50"
                        >
                            <ShoppingBag class="h-7 w-7 text-brand-600" />
                        </div>
                        <h3 class="text-base font-semibold text-ink">
                            Tidak ada pesanan
                        </h3>
                        <p class="mt-1 text-sm text-ink-soft">
                            Coba ubah kata kunci atau filter yang dipakai.
                        </p>
                        <button
                            type="button"
                            class="mt-4 rounded-lg border border-brand-200 px-4 py-2 text-sm font-semibold text-brand-700 transition-colors hover:bg-brand-50"
                            @click="$emit('resetFilters')"
                        >
                            Atur ulang filter
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>

        <div
            v-if="orders.links.length > 3"
            class="border-t border-line bg-surface-warm px-4 py-3"
        >
            <div class="flex justify-center overflow-x-auto sm:justify-end">
                <PaginationLinks :links="orders.links" />
            </div>
        </div>
    </div>
</template>
