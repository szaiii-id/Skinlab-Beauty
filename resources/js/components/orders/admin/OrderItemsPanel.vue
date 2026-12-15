<script setup lang="ts">
import { formatIDR } from '@/lib/format';
import type { AdminOrderDetailFull } from '@/lib/order-types';
import { Package } from 'lucide-vue-next';

defineProps<{
    order: AdminOrderDetailFull;
}>();
</script>

<template>
    <div
        class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm"
    >
        <div
            class="flex items-center justify-between border-b border-gray-100 bg-gradient-to-r from-brand-50 to-transparent px-6 py-4"
        >
            <h3 class="flex items-center gap-3 text-lg font-bold text-gray-900">
                <div
                    class="flex h-9 w-9 items-center justify-center rounded-lg border border-brand-100 bg-brand-100"
                >
                    <Package class="h-5 w-5 text-brand-700" />
                </div>
                Order Items
            </h3>
            <span
                class="rounded-full border border-brand-100 bg-brand-100 px-3 py-1 text-xs font-bold text-brand-700"
                >{{ order.items.length }} Items</span
            >
        </div>
        <div class="divide-y divide-gray-100">
            <div
                v-for="item in order.items"
                :key="item.id"
                class="flex gap-4 p-5 transition-colors hover:bg-brand-50/40"
            >
                <div
                    class="h-18 w-18 shrink-0 overflow-hidden rounded-lg border border-brand-100 bg-brand-100"
                >
                    <img
                        :src="
                            item.product_variant?.product?.image_url ||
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
                    <div class="mt-2 flex items-center gap-2 text-sm">
                        <span class="font-medium text-gray-700">{{
                            formatIDR(item.price)
                        }}</span>
                        <span class="text-gray-400">×</span>
                        <span
                            class="rounded-md border border-brand-100 bg-brand-100 px-2.5 py-0.5 text-sm font-bold text-brand-700"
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
</template>
