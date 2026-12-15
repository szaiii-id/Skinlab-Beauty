<script setup lang="ts">
import { defineEmits, defineProps } from 'vue';

defineProps({ modelValue: { type: String, required: true } });
const emit = defineEmits(['update:modelValue']);
const selectMethod = (id) => emit('update:modelValue', id);

const paymentMethods = [
    {
        id: 'online_payment',
        name: 'Online Payment',
        description: 'QRIS, Transfer Bank (BCA, Mandiri, BNI)',
        icon: '🛡️',
    },
    {
        id: 'cod',
        name: 'Cash on Delivery',
        description: 'Bayar Tunai saat Sampai',
        icon: '💰',
    },
];
</script>

<template>
    <div class="space-y-3">
        <div
            v-for="method in paymentMethods"
            :key="method.id"
            class="flex cursor-pointer items-start space-x-4 rounded-lg border p-4"
            :class="
                modelValue === method.id
                    ? 'border-rose-500 bg-rose-50 ring-1 ring-rose-500'
                    : 'border-gray-200'
            "
            @click="selectMethod(method.id)"
        >
            <div
                class="mt-1 flex h-5 w-5 shrink-0 items-center justify-center rounded-full border-2"
                :class="
                    modelValue === method.id
                        ? 'border-rose-500 bg-rose-500'
                        : 'border-gray-300'
                "
            >
                <div
                    v-if="modelValue === method.id"
                    class="h-2 w-2 rounded-full bg-white"
                ></div>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xl">{{ method.icon }}</span>
                    <span class="font-bold text-black">{{ method.name }}</span>
                </div>
                <p class="mt-1 text-sm text-gray-800">
                    {{ method.description }}
                </p>
            </div>
        </div>
    </div>
</template>
