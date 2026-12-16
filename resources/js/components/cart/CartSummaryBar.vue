<script setup lang="ts">
import { formatIDR } from '@/lib/format';
import { CheckCircle2 } from 'lucide-vue-next';

/** Sticky cart summary: total + select-all. Extracted from pages/Cart/Index.vue. */
defineProps<{
    cartTotal: number;
    selectedItemsCount: number;
    isAllSelected: boolean;
}>();

defineEmits<{
    'toggle-all': [];
}>();
</script>

<template>
    <div
        class="sticky top-4 z-20 flex items-center justify-between rounded-2xl border border-gray-100 bg-white p-3 shadow-sm ring-1 ring-black/5 sm:p-4"
    >
        <div
            class="rounded-xl border border-brand-100 bg-brand-50 px-3 py-1.5 text-xs font-bold text-brand-600 sm:px-4 sm:py-2 sm:text-sm"
        >
            Total:
            <span class="ml-1 text-sm sm:text-lg">{{
                formatIDR(cartTotal)
            }}</span>
        </div>

        <label
            class="group flex cursor-pointer items-center gap-2 border-l border-gray-200 pl-3 select-none sm:gap-3 sm:pl-4"
        >
            <span
                class="text-xs font-bold text-gray-600 transition-colors group-hover:text-brand-600 sm:text-base"
                >Pilih Semua
                <span class="hidden sm:inline"
                    >({{ selectedItemsCount }})</span
                ></span
            >
            <input
                type="checkbox"
                :checked="isAllSelected"
                @change="$emit('toggle-all')"
                class="hidden"
            />
            <div
                class="flex h-6 w-6 items-center justify-center rounded-lg border-2 transition-all duration-300 sm:h-8 sm:w-8 sm:rounded-xl"
                :class="
                    isAllSelected
                        ? 'scale-110 border-brand-500 bg-white shadow-md'
                        : 'border-gray-300 bg-white group-hover:border-brand-300'
                "
            >
                <CheckCircle2
                    v-if="isAllSelected"
                    class="h-4 w-4 text-brand-500 sm:h-5 sm:w-5"
                />
            </div>
        </label>
    </div>
</template>
