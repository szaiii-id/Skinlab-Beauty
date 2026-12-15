<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    Calendar,
    ChevronRight,
    CreditCard,
    ShoppingBag,
    Truck,
} from 'lucide-vue-next';

defineProps({
    orders: Array,
});

defineEmits(['track', 'pay']);

// Helpers
const formatCurrency = (val) =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(val);

const formatDate = (date) =>
    new Date(date).toLocaleDateString('en-US', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });

const getStatusColor = (status) => {
    const colors = {
        pending: 'bg-amber-100 text-amber-700 border-amber-200',
        paid: 'bg-blue-100 text-blue-700 border-blue-200',
        processing: 'bg-indigo-100 text-indigo-700 border-indigo-200',
        shipped: 'bg-purple-100 text-purple-700 border-purple-200',
        completed: 'bg-green-100 text-green-700 border-green-200',
        canceled: 'bg-red-100 text-red-700 border-red-200',
    };
    return colors[status] || 'bg-gray-100 text-gray-600 border-gray-200';
};
</script>

<template>
    <div
        class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm"
    >
        <div
            class="flex items-center justify-between border-b border-gray-100 bg-gray-50/30 p-5 md:p-6"
        >
            <div>
                <h2 class="text-base font-bold text-gray-900 md:text-lg">
                    Recent Orders
                </h2>
                <p class="mt-0.5 text-xs text-gray-500 md:text-sm">
                    Track your shopping status.
                </p>
            </div>
            <Link
                href="/orders"
                class="flex items-center rounded-lg px-3 py-2 text-xs font-bold text-rose-600 transition-colors hover:bg-rose-50 md:text-sm"
            >
                View All <ChevronRight class="ml-1 h-3 w-3 md:hidden" />
            </Link>
        </div>

        <div v-if="orders.length > 0">
            <div class="divide-y divide-gray-100 md:hidden">
                <div
                    v-for="order in orders"
                    :key="order.id"
                    class="flex flex-col gap-4 p-5"
                >
                    <div class="flex items-start justify-between">
                        <div>
                            <p
                                class="text-[10px] font-bold tracking-wider text-gray-400 uppercase"
                            >
                                Order ID
                            </p>
                            <span
                                class="font-mono text-sm font-bold text-gray-900"
                                >#{{ order.order_number }}</span
                            >
                        </div>
                        <span
                            :class="getStatusColor(order.order_status)"
                            class="rounded-lg border px-2.5 py-1 text-[10px] font-bold tracking-wide uppercase"
                        >
                            {{ order.order_status }}
                        </span>
                    </div>

                    <div
                        class="grid grid-cols-2 gap-4 rounded-xl border border-gray-100 bg-gray-50 p-3"
                    >
                        <div>
                            <div
                                class="mb-1 flex items-center gap-1.5 text-gray-400"
                            >
                                <Calendar class="h-3 w-3" />
                                <span class="text-[10px] font-bold uppercase"
                                    >Date</span
                                >
                            </div>
                            <p class="text-xs font-semibold text-gray-700">
                                {{ formatDate(order.created_at) }}
                            </p>
                        </div>
                        <div>
                            <div
                                class="mb-1 flex items-center gap-1.5 text-gray-400"
                            >
                                <ShoppingBag class="h-3 w-3" />
                                <span class="text-[10px] font-bold uppercase"
                                    >Total</span
                                >
                            </div>
                            <p class="text-sm font-bold text-gray-900">
                                {{ formatCurrency(order.total_amount) }}
                            </p>
                        </div>
                    </div>

                    <div
                        v-if="
                            ['shipped', 'completed', 'pending'].includes(
                                order.order_status,
                            )
                        "
                    >
                        <button
                            v-if="
                                ['shipped', 'completed'].includes(
                                    order.order_status,
                                )
                            "
                            @click="$emit('track', order)"
                            class="flex w-full items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-bold text-gray-700 shadow-sm transition-all hover:bg-gray-50 active:scale-[0.98]"
                        >
                            <Truck class="h-4 w-4" /> Track Package
                        </button>

                        <button
                            v-else-if="
                                order.order_status === 'pending' &&
                                order.payment_method === 'online_payment' &&
                                order.snap_token
                            "
                            @click="$emit('pay', order.snap_token)"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-bold text-white shadow-md shadow-rose-200 transition-all hover:bg-rose-700 active:scale-[0.98]"
                        >
                            <CreditCard class="h-4 w-4" /> Pay Now
                        </button>
                    </div>
                </div>
            </div>

            <div class="hidden overflow-x-auto md:block">
                <table class="w-full text-left">
                    <thead
                        class="bg-gray-50 text-xs tracking-wider text-gray-500 uppercase"
                    >
                        <tr>
                            <th class="px-6 py-4 font-bold">Order ID</th>
                            <th class="px-6 py-4 font-bold">Date</th>
                            <th class="px-6 py-4 font-bold">Total</th>
                            <th class="px-6 py-4 font-bold">Status</th>
                            <th class="px-6 py-4 text-right font-bold">
                                Action
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <tr
                            v-for="order in orders"
                            :key="order.id"
                            class="group transition-colors hover:bg-rose-50/20"
                        >
                            <td class="px-6 py-4">
                                <span
                                    class="font-mono font-bold text-gray-700 transition-colors group-hover:text-rose-600"
                                    >#{{ order.order_number }}</span
                                >
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ formatDate(order.created_at) }}
                            </td>
                            <td
                                class="px-6 py-4 text-sm font-bold text-gray-900"
                            >
                                {{ formatCurrency(order.total_amount) }}
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    :class="getStatusColor(order.order_status)"
                                    class="rounded-full border px-3 py-1 text-[10px] font-bold tracking-wide uppercase"
                                >
                                    {{ order.order_status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button
                                    v-if="
                                        ['shipped', 'completed'].includes(
                                            order.order_status,
                                        )
                                    "
                                    @click="$emit('track', order)"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-bold text-gray-700 shadow-sm transition-all hover:border-rose-200 hover:bg-gray-50 hover:text-rose-600"
                                >
                                    <Truck class="h-3.5 w-3.5" /> Track
                                </button>

                                <button
                                    v-else-if="
                                        order.order_status === 'pending' &&
                                        order.payment_method ===
                                            'online_payment' &&
                                        order.snap_token
                                    "
                                    @click="$emit('pay', order.snap_token)"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-bold text-white shadow-sm shadow-rose-200 transition-all hover:bg-rose-700"
                                >
                                    <CreditCard class="h-3.5 w-3.5" /> Pay Now
                                </button>

                                <span
                                    v-else
                                    class="text-xs font-medium text-gray-300 italic"
                                    >No Action</span
                                >
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div v-else class="px-6 py-16 text-center">
            <div
                class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-gray-50"
            >
                <ShoppingBag class="h-8 w-8 text-gray-300" />
            </div>
            <p class="mb-1 font-bold text-gray-900">No orders yet</p>
            <p class="mb-4 text-sm text-gray-500">
                Start shopping for your favorite products!
            </p>
            <Link
                href="/catalog"
                class="font-bold text-rose-600 hover:underline"
                >Start Shopping</Link
            >
        </div>
    </div>
</template>
