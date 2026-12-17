<script setup lang="ts">
import { Banknote, ShieldCheck } from 'lucide-vue-next';

defineProps({ modelValue: { type: String, required: true } });
const emit = defineEmits<{ 'update:modelValue': [value: string] }>();
const selectMethod = (id: string) => emit('update:modelValue', id);

const paymentMethods = [
    {
        id: 'online_payment',
        name: 'Bayar Online',
        description:
            'QRIS, transfer bank (BCA, Mandiri, BNI), dompet digital, atau kartu',
        icon: ShieldCheck,
    },
    {
        id: 'cod',
        name: 'Bayar di Tempat (COD)',
        description: 'Bayar tunai kepada kurir saat paket tiba',
        icon: Banknote,
    },
];
</script>

<template>
    <div class="space-y-3">
        <button
            v-for="method in paymentMethods"
            :key="method.id"
            type="button"
            class="flex min-h-11 w-full cursor-pointer items-start space-x-4 rounded-lg border p-4 text-left"
            :class="
                modelValue === method.id
                    ? 'border-brand-600 bg-brand-50 ring-1 ring-brand-600'
                    : 'border-line'
            "
            @click="selectMethod(method.id)"
        >
            <div
                class="mt-1 flex h-5 w-5 shrink-0 items-center justify-center rounded-full border-2"
                :class="
                    modelValue === method.id
                        ? 'border-brand-600 bg-brand-600'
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
                    <component
                        :is="method.icon"
                        class="size-5 shrink-0"
                        :class="
                            modelValue === method.id
                                ? 'text-brand-700'
                                : 'text-ink-soft'
                        "
                        aria-hidden="true"
                    />
                    <span class="font-semibold text-ink">{{
                        method.name
                    }}</span>
                </div>
                <p class="mt-1 text-sm text-ink-soft">
                    {{ method.description }}
                </p>
            </div>
        </button>
    </div>
</template>
