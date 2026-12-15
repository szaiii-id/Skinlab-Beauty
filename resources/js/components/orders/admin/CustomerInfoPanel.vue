<script setup lang="ts">
import { Phone, User } from 'lucide-vue-next';

defineProps({
    order: { type: Object, required: true },
});
</script>

<template>
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h3
            class="mb-5 flex items-center gap-3 text-lg font-bold text-gray-900"
        >
            <div
                class="flex h-9 w-9 items-center justify-center rounded-lg border border-pink-200 bg-pink-100"
            >
                <User class="h-5 w-5 text-pink-600" />
            </div>
            Customer
        </h3>
        <div class="mb-4 flex items-center gap-3.5">
            <div
                class="flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-pink-500 to-rose-600 font-bold text-white shadow"
            >
                {{ order.user?.name.charAt(0) }}
            </div>
            <div>
                <p class="text-base font-bold text-gray-900">
                    {{ order.user?.name }}
                </p>
                <p class="mt-0.5 text-sm text-gray-600">
                    {{ order.user?.email }}
                </p>
            </div>
        </div>
        <div
            v-if="order.user?.phone_number"
            class="flex items-center gap-1.5 text-sm font-semibold text-pink-700"
        >
            <Phone class="h-4 w-4" aria-hidden="true" />
            {{ order.user.phone_number }}
        </div>
    </div>
</template>
