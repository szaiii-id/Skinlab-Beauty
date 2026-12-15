<script setup lang="ts">
import TrackingModalFields from '@/components/orders/TrackingModalFields.vue';
import { ChevronDown, X } from 'lucide-vue-next';

export interface TrackingHistoryItem {
    date: string;
    description: string;
    location: string;
}

export interface TrackingData {
    waybill?: string;
    courier?: string;
    history?: TrackingHistoryItem[];
    error?: string;
}

defineProps<{
    show?: boolean;
    loading?: boolean;
    data?: TrackingData | null;
}>();

const emit = defineEmits<{
    close: [];
}>();
</script>

<template>
    <div v-if="show">
        <div
            class="fixed inset-0 z-[90] bg-black/60 backdrop-blur-sm transition-opacity"
            @click="emit('close')"
        ></div>

        <div
            class="pointer-events-none fixed inset-0 z-[100] hidden animate-in items-center justify-center p-4 duration-200 fade-in md:flex"
        >
            <div
                class="pointer-events-auto flex max-h-[85vh] w-full max-w-lg flex-col overflow-hidden rounded-3xl border border-gray-100 bg-white shadow-2xl ring-1 ring-gray-200"
            >
                <div
                    class="sticky top-0 z-10 flex items-center justify-between border-b border-gray-100 bg-white px-6 py-5"
                >
                    <div>
                        <h3
                            class="flex items-center gap-2 text-xl font-bold text-gray-900"
                        >
                            Track Package
                            <span
                                class="rounded-full border border-rose-100 bg-rose-50 px-2 py-0.5 text-[10px] font-bold tracking-wider text-rose-600 uppercase"
                                >Live</span
                            >
                        </h3>
                        <p class="mt-1 text-xs text-gray-500">
                            Monitor your delivery status
                        </p>
                    </div>
                    <button
                        @click="emit('close')"
                        class="rounded-full p-2 text-gray-400 transition-all duration-200 hover:bg-gray-100 hover:text-gray-900"
                    >
                        <X class="h-6 w-6" />
                    </button>
                </div>
                <div
                    class="flex-1 overflow-y-auto scroll-smooth bg-gray-50/50 p-0"
                >
                    <TrackingModalFields :loading="loading" :data="data" />
                </div>

                <div
                    class="flex items-center justify-between border-t border-gray-100 bg-white px-6 py-4 text-[10px] text-gray-400"
                >
                    <p>Data updated in real-time (Simulation).</p>
                    <div class="flex items-center gap-1">
                        <CheckCircle class="h-3 w-3 text-emerald-500" />
                        <span>Verified</span>
                    </div>
                </div>
            </div>
        </div>

        <div
            class="fixed inset-x-0 bottom-0 z-[100] flex max-h-[90vh] animate-in flex-col duration-300 slide-in-from-bottom md:hidden"
        >
            <div
                class="flex flex-1 flex-col overflow-hidden rounded-t-[2rem] bg-white shadow-[0_-10px_40px_rgba(0,0,0,0.2)] ring-1 ring-black/5"
            >
                <div
                    class="flex w-full justify-center bg-white pt-3 pb-2"
                    @click="emit('close')"
                >
                    <div class="h-1.5 w-12 rounded-full bg-gray-300"></div>
                </div>

                <div
                    class="sticky top-0 z-10 flex items-center justify-between border-b border-gray-100 bg-white px-5 pb-4"
                >
                    <div>
                        <h3
                            class="flex items-center gap-2 text-lg font-bold text-gray-900"
                        >
                            Lacak Paket
                        </h3>
                        <p class="text-xs text-gray-500">
                            Update status pengiriman
                        </p>
                    </div>
                    <button
                        @click="emit('close')"
                        class="rounded-full bg-gray-100 p-2 text-gray-500"
                    >
                        <ChevronDown class="h-5 w-5" />
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto bg-gray-50/50 p-5">
                    <TrackingModalFields :loading="loading" :data="data" />
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
::-webkit-scrollbar {
    width: 5px;
}
::-webkit-scrollbar-track {
    background: transparent;
}
::-webkit-scrollbar-thumb {
    background-color: #e2e8f0;
    border-radius: 10px;
}
::-webkit-scrollbar-thumb:hover {
    background-color: #cbd5e1;
}
</style>
