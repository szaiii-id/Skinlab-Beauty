<script setup lang="ts">
import PaginationLinks from '@/components/Admin/PaginationLinks.vue';
import { formatDateTime as formatDate, formatIDR } from '@/lib/format';
import {
    normalizeOrderStatus,
    orderStatusClass,
    orderStatusLabel,
} from '@/lib/order-status';
import { Link } from '@inertiajs/vue3';
import {
    ChevronRight,
    Clock,
    Eye,
    Mail,
    Package,
    Phone,
    ShoppingBag,
} from 'lucide-vue-next';

defineProps<{
    orders: {
        data: Array<Record<string, any>>;
        links: Array<{ url: string | null; label: string; active: boolean }>;
    };
    selectedOrders: Set<number>;
    isSelectAllPage: boolean;
    canSelectOrder: (order: Record<string, any>) => boolean;
}>();

defineEmits<{
    toggle: [id: number];
    toggleAll: [];
    review: [order: Record<string, any>];
    resetFilters: [];
}>();
</script>

<template>
    <div
        class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-xl shadow-gray-100/50"
    >
        <table class="min-w-full divide-y divide-gray-100">
            <thead class="bg-gray-50/80">
                <tr>
                    <th class="w-10 px-6 py-4">
                        <input
                            type="checkbox"
                            :checked="isSelectAllPage"
                            @change="$emit('toggleAll')"
                            class="h-4 w-4 cursor-pointer rounded border-2 border-gray-300 text-pink-600 focus:ring-pink-500"
                            :disabled="
                                orders.data.length === 0 ||
                                orders.data.every((o) => !canSelectOrder(o))
                            "
                            :title="
                                orders.data.every((o) => !canSelectOrder(o))
                                    ? 'No selectable orders in this view'
                                    : ''
                            "
                        />
                    </th>
                    <th
                        class="px-6 py-4 text-left text-xs font-extrabold tracking-wider text-gray-400 uppercase"
                    >
                        Order Details
                    </th>
                    <th
                        class="px-6 py-4 text-left text-xs font-extrabold tracking-wider text-gray-400 uppercase"
                    >
                        Customer
                    </th>
                    <th
                        class="px-6 py-4 text-left text-xs font-extrabold tracking-wider text-gray-400 uppercase"
                    >
                        Total & Payment
                    </th>
                    <th
                        class="px-6 py-4 text-left text-xs font-extrabold tracking-wider text-gray-400 uppercase"
                    >
                        Status
                    </th>
                    <th
                        class="px-6 py-4 text-right text-xs font-extrabold tracking-wider text-gray-400 uppercase"
                    >
                        Action
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <tr
                    v-for="order in orders.data"
                    :key="order.id"
                    class="group transition-colors hover:bg-pink-50/30"
                >
                    <td class="px-6 py-4">
                        <input
                            type="checkbox"
                            :checked="selectedOrders.has(order.id)"
                            @change="$emit('toggle', order.id)"
                            :disabled="!canSelectOrder(order)"
                            class="h-4 w-4 cursor-pointer rounded border-2 border-gray-300 text-pink-600 focus:ring-pink-500 disabled:cursor-not-allowed disabled:opacity-50"
                            :title="
                                !canSelectOrder(order)
                                    ? `Cannot select ${order.order_status} orders`
                                    : ''
                            "
                        />
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span class="text-sm font-bold text-gray-900"
                                >#{{ order.order_number }}</span
                            >
                            <span
                                class="mt-0.5 flex items-center gap-1 text-xs text-gray-500"
                            >
                                <Clock class="h-3 w-3" />
                                {{ formatDate(order.created_at) }}
                            </span>

                            <!-- Order Number Komerce -->
                            <div
                                v-if="order.shipping_tracking_number"
                                class="mt-2 flex flex-col gap-1"
                            >
                                <div class="flex items-center gap-1">
                                    <Package class="h-3 w-3 text-blue-500" />
                                    <span
                                        class="rounded bg-blue-50 px-2 py-0.5 font-mono text-[10px] text-blue-600"
                                    >
                                        {{ order.shipping_tracking_number }}
                                    </span>
                                </div>
                                <span
                                    v-if="order.shipping_courier"
                                    class="text-[10px] text-gray-600"
                                >
                                    {{ order.shipping_courier }}
                                </span>
                            </div>

                            <!-- AWB dari Schedule Pickup -->
                            <div v-if="order.resi_number" class="mt-1">
                                <div
                                    class="rounded border border-green-200 bg-green-50 px-2 py-0.5 text-[10px] text-green-600"
                                >
                                    🚚 AWB: {{ order.resi_number }}
                                </div>
                            </div>

                            <!-- Status Indicators -->
                            <div
                                v-if="order.order_status === 'processing'"
                                class="mt-2"
                            >
                                <div
                                    v-if="!order.shipping_tracking_number"
                                    class="rounded border border-amber-200 bg-amber-50 px-2 py-0.5 text-[10px] text-amber-600"
                                >
                                    ⚠️ Need Order Number
                                </div>
                                <div
                                    v-else
                                    class="rounded border border-blue-200 bg-blue-50 px-2 py-0.5 text-[10px] text-blue-600"
                                >
                                    ✓ Ready for Schedule Pickup
                                </div>
                            </div>

                            <div
                                v-if="
                                    normalizeOrderStatus(order.order_status) ===
                                    'pickup_scheduled'
                                "
                                class="mt-2 rounded border border-pink-200 bg-pink-50 px-2 py-0.5 text-[10px] text-pink-600"
                            >
                                📅 Ready for Print Label
                            </div>

                            <div
                                v-if="order.order_status === 'shipped'"
                                class="mt-2 rounded border border-purple-200 bg-purple-50 px-2 py-0.5 text-[10px] text-purple-600"
                            >
                                🚚 Ready for Mark as Completed
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div
                                class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-pink-400 to-rose-500 text-xs font-bold text-white"
                            >
                                {{ order.user?.name?.charAt(0) || 'U' }}
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-900">
                                    {{ order.user?.name || 'Guest' }}
                                </p>
                                <p
                                    class="flex items-center gap-1 text-xs text-gray-500"
                                >
                                    <Mail class="h-3 w-3" />
                                    {{ order.user?.email }}
                                </p>
                                <p
                                    v-if="order.user?.phone_number"
                                    class="flex items-center gap-1 text-xs text-gray-500"
                                >
                                    <Phone class="h-3 w-3" />
                                    {{ order.user.phone_number }}
                                </p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-gray-900">
                            {{ formatIDR(order.total_amount) }}
                        </div>
                        <div
                            class="mt-1 w-fit rounded-full border-2 px-2 py-0.5 text-xs font-medium tracking-wide uppercase"
                            :class="
                                order.payment_status === 'paid'
                                    ? 'border-emerald-300 bg-emerald-100 text-emerald-800'
                                    : 'border-gray-300 bg-gray-100 text-gray-700'
                            "
                        >
                            {{ order.payment_status }}
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span
                            class="inline-flex w-fit items-center gap-1.5 rounded-full border-2 px-3 py-1 text-[10px] font-bold tracking-wider whitespace-nowrap uppercase sm:text-xs"
                            :class="orderStatusClass(order.order_status)"
                        >
                            <span
                                class="h-1.5 w-1.5 shrink-0 rounded-full"
                                :class="{
                                    'bg-yellow-500':
                                        order.order_status === 'pending',
                                    'bg-blue-500':
                                        order.order_status === 'processing',
                                    'bg-pink-500':
                                        normalizeOrderStatus(
                                            order.order_status,
                                        ) === 'pickup_scheduled',
                                    'bg-purple-500':
                                        order.order_status === 'shipped',
                                    'bg-emerald-500':
                                        order.order_status === 'completed',
                                    'bg-red-500': [
                                        'cancelled',
                                        'returned',
                                    ].includes(order.order_status),
                                }"
                            ></span>
                            {{ orderStatusLabel(order.order_status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <button
                                v-if="
                                    order.order_status ===
                                    'cancellation_requested'
                                "
                                @click="$emit('review', order)"
                                class="mr-2 flex items-center gap-1 rounded-lg bg-orange-500 px-3 py-1.5 text-xs font-bold text-white shadow-sm transition-all hover:bg-orange-600"
                            >
                                <Eye class="h-3 w-3" /> Review
                            </button>
                            <Link
                                :href="route('admin.orders.show', order.id)"
                                class="group flex items-center gap-1 rounded-lg bg-gradient-to-r from-pink-600 to-rose-600 px-3 py-1.5 text-xs font-bold text-white shadow-sm transition-all hover:from-pink-700 hover:to-rose-700"
                            >
                                Detail
                                <ChevronRight
                                    class="h-3 w-3 transition-transform group-hover:translate-x-0.5"
                                />
                            </Link>
                        </div>
                    </td>
                </tr>

                <!-- EMPTY STATE -->
                <tr v-if="orders.data.length === 0">
                    <td colspan="6" class="px-6 py-16 text-center">
                        <div
                            class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full border-2 border-pink-100 bg-gradient-to-br from-pink-50 to-rose-50"
                        >
                            <ShoppingBag class="h-8 w-8 text-pink-300" />
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">
                            No orders found
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Try adjusting your search or filters.
                        </p>
                        <button
                            @click="$emit('resetFilters')"
                            class="mt-3 rounded-lg border-2 border-pink-200 bg-gradient-to-r from-pink-50 to-rose-50 px-4 py-2 text-sm font-bold text-pink-700 transition-all hover:border-pink-300"
                        >
                            Reset Filters
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- PAGINATION -->
        <div
            v-if="orders.links.length > 3"
            class="border-t border-gray-100 bg-gray-50/50 px-6 py-4"
        >
            <div class="flex justify-end gap-1">
                <PaginationLinks
                    :links="orders.links"
                    item-class="inline-flex min-h-11 items-center rounded-lg border-2 px-3 py-1.5 text-xs font-medium transition-all"
                    active-class="border-pink-600 bg-pink-600 text-white shadow-sm"
                    inactive-class="border-transparent text-gray-600 hover:border-pink-200 hover:bg-white"
                />
            </div>
        </div>
    </div>
</template>
