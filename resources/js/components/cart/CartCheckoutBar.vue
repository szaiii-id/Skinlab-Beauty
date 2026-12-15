<script setup lang="ts">
import { formatIDR } from '@/lib/format';

/** Cart checkout bars (mobile fixed + desktop sticky). Extracted from pages/Cart/Index.vue. */
defineProps<{
    cartTotal: number;
    selectedItemsCount: number;
}>();

defineEmits<{
    checkout: [];
}>();
</script>

<template>
    <div class="fixed bottom-[70px] left-0 z-40 block w-full px-4 sm:hidden">
        <div
            class="flex flex-col gap-3 rounded-2xl border border-rose-200 bg-white/95 p-4 shadow-[0_-5px_20px_rgba(0,0,0,0.1)] backdrop-blur-md"
        >
            <div class="flex items-end justify-between">
                <span class="text-xs font-bold text-gray-400 uppercase"
                    >Total</span
                >
                <span class="text-xl font-black text-rose-600">{{
                    formatIDR(cartTotal)
                }}</span>
            </div>
            <button
                @click="$emit('checkout')"
                :disabled="selectedItemsCount === 0"
                class="w-full rounded-xl bg-gradient-to-r from-rose-600 to-pink-600 py-3 font-bold text-white shadow-lg transition-all active:scale-95 disabled:opacity-50"
            >
                Checkout ({{ selectedItemsCount }})
            </button>
        </div>
    </div>

    <div
        class="sticky bottom-4 z-30 hidden animate-in items-center justify-between gap-4 rounded-2xl border border-rose-200 bg-white/90 p-5 shadow-2xl backdrop-blur-md duration-500 slide-in-from-bottom-6 sm:flex"
    >
        <div class="text-left">
            <p
                class="mb-1 text-xs font-bold tracking-wider text-gray-400 uppercase"
            >
                Total Payment
            </p>
            <p
                class="bg-gradient-to-r from-rose-600 to-pink-600 bg-clip-text text-3xl leading-none font-black tracking-tighter text-transparent"
            >
                {{ formatIDR(cartTotal) }}
            </p>
        </div>

        <button
            @click="$emit('checkout')"
            :disabled="selectedItemsCount === 0"
            class="group flex items-center justify-center gap-3 rounded-xl bg-gradient-to-r from-rose-500 to-pink-600 px-12 py-4 font-bold text-white shadow-lg shadow-rose-200 transition-all hover:scale-[1.02] hover:shadow-xl active:scale-95 disabled:cursor-not-allowed disabled:from-gray-300 disabled:to-gray-400 disabled:shadow-none"
        >
            <span>Checkout</span>
            <span
                v-if="selectedItemsCount > 0"
                class="rounded-lg bg-white/20 px-2.5 py-0.5 text-xs font-black"
                >{{ selectedItemsCount }}</span
            >
        </button>
    </div>
</template>
