<script setup lang="ts">
import type { AdminOrderDetailFull } from '@/lib/order-types';
import { MapPin, Phone } from 'lucide-vue-next';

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
                class="flex h-9 w-9 items-center justify-center rounded-lg border border-brand-100 bg-brand-100"
            >
                <MapPin class="h-5 w-5 text-brand-700" />
            </div>
            Alamat Pengiriman
        </h3>
        <div class="space-y-3 text-sm text-gray-700">
            <p class="text-base font-bold text-gray-900">
                {{ order.shipping_address?.receiver_name }}
            </p>
            <p class="flex items-center gap-1.5 font-medium text-brand-700">
                <Phone class="h-4 w-4" aria-hidden="true" />
                {{ order.shipping_address?.phone_number }}
            </p>
            <div
                class="mt-3 rounded-lg border border-brand-100 bg-brand-50 p-4"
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
</template>
