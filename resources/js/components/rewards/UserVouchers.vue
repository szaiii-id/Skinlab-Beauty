<script setup lang="ts">
import type { UserVoucherRow } from '@/lib/reward-types';
import { CheckCircle2, Clock, Copy, Ticket } from 'lucide-vue-next';
import { ref } from 'vue';

defineProps<{ vouchers: UserVoucherRow[] }>();
defineEmits(['switch-tab']);
const copiedId = ref<number | null>(null);

const formatDate = (date?: string | null) => {
    if (!date) return 'Tanpa batas waktu';
    return new Date(date).toLocaleDateString('en-GB', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
};

const copyCode = (code: string, id: number) => {
    navigator.clipboard.writeText(code);
    copiedId.value = id;
    setTimeout(() => (copiedId.value = null), 2000);
};
</script>

<template>
    <div
        v-if="vouchers.length > 0"
        class="animate-fade-in grid grid-cols-1 gap-4 md:grid-cols-2"
    >
        <div
            v-for="voucher in vouchers"
            :key="voucher.id"
            class="group relative flex flex-col items-center justify-between overflow-hidden rounded-2xl border border-gray-200 bg-white p-5 transition-all hover:border-emerald-400 hover:shadow-md sm:flex-row"
        >
            <div
                class="absolute top-0 bottom-0 left-0 w-1.5 bg-emerald-500"
            ></div>

            <div class="w-full flex-1 pl-4 text-center sm:text-left">
                <h3 class="text-lg font-bold text-gray-900">
                    {{ voucher.reward?.name || 'Discount Voucher' }}
                </h3>
                <p class="mt-1 mb-3 text-xs text-gray-400">
                    Copy code below & use at checkout:
                </p>

                <button
                    @click="copyCode(voucher.code, voucher.id)"
                    class="group/code flex w-full items-center justify-center gap-3 rounded-lg border border-dashed border-gray-300 bg-gray-50 px-4 py-2 font-mono text-base font-bold text-gray-700 transition-all hover:border-emerald-400 hover:bg-emerald-50 hover:text-emerald-700 sm:w-auto sm:justify-start"
                >
                    <span
                        v-if="copiedId === voucher.id"
                        class="flex items-center gap-2 text-emerald-600"
                    >
                        <CheckCircle2 class="h-4 w-4" /> Copied!
                    </span>
                    <span v-else class="flex items-center gap-2">
                        {{ voucher.code }}
                        <Copy
                            class="h-3 w-3 text-gray-400 group-hover/code:text-emerald-600"
                        />
                    </span>
                </button>
            </div>

            <div
                class="mt-4 flex w-full flex-row items-center justify-between border-gray-100 pl-0 sm:mt-0 sm:ml-4 sm:w-auto sm:flex-col sm:justify-center sm:border-l sm:pl-4 sm:text-right"
            >
                <span
                    class="mb-0 inline-block rounded-full border border-emerald-200 bg-emerald-100 px-2.5 py-1 text-xs font-bold tracking-wide text-emerald-700 uppercase sm:mb-2"
                    >Aktif</span
                >
                <p
                    class="flex items-center gap-1 rounded bg-gray-50 px-2 py-1 text-xs font-medium text-gray-400"
                >
                    <Clock class="h-3 w-3" />
                    {{ formatDate(voucher.expires_at) }}
                </p>
            </div>

            <div
                class="absolute -top-2 left-[70%] z-10 hidden h-4 w-4 rounded-full border border-gray-200 bg-[#F9FAFB] sm:block"
            ></div>
            <div
                class="absolute -bottom-2 left-[70%] z-10 hidden h-4 w-4 rounded-full border border-gray-200 bg-[#F9FAFB] sm:block"
            ></div>
        </div>
    </div>

    <div
        v-else
        class="rounded-2xl border-2 border-dashed border-gray-200 bg-gray-50/50 py-24 text-center"
    >
        <div
            class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-white shadow-sm"
        >
            <Ticket class="h-8 w-8 text-gray-300" />
        </div>
        <h3 class="font-bold text-gray-900">Belum Ada Voucher</h3>
        <p class="mt-1 mb-5 text-sm text-gray-500">
            Tukar poinmu untuk mendapatkan diskon eksklusif.
        </p>
        <button
            @click="$emit('switch-tab', 'catalog')"
            class="rounded-full bg-gray-900 px-6 py-2.5 text-xs font-bold tracking-wide text-white uppercase shadow-lg transition-all hover:bg-amber-500 hover:shadow-amber-200"
        >
            Ke Katalog
        </button>
    </div>
</template>

<style scoped>
.animate-fade-in {
    animation: fadeIn 0.5s ease-out;
}
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
