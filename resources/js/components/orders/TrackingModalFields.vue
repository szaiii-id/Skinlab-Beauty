<script setup lang="ts">
import type { TrackingData } from '@/components/orders/TrackingModal.vue';
import {
    AlertCircle,
    Building,
    CheckCircle,
    Clock,
    Copy,
    MapPin,
    Package,
    Plane,
    Truck,
} from 'lucide-vue-next';
import Swal from 'sweetalert2';

// --- Helper for Status Icons ---
const getStatusIcon = (description: string, index: number) => {
    const desc = description.toLowerCase();
    if (index === 0 && desc.includes('delivered')) return CheckCircle;
    if (desc.includes('delivered')) return CheckCircle;
    if (desc.includes('picked up')) return Package;
    if (desc.includes('departed')) return Plane;
    if (desc.includes('arrived')) return Building;
    if (desc.includes('delivery')) return Truck;
    return Clock; // Default
};

// --- Copy to Clipboard ---
const copyResi = async (text: string) => {
    try {
        await navigator.clipboard.writeText(text);
        Swal.fire({
            toast: true,
            position: 'top',
            icon: 'success',
            title: 'Nomor resi disalin',
            showConfirmButton: false,
            timer: 2000,
        });
    } catch (err) {
        console.error('Failed to copy', err);
    }
};

// --- Date & Time Parser ---
const parseDateTime = (dateString: string) => {
    const [datePart, timePart] = dateString.split(' ');
    const dateObj = new Date(datePart);
    const formattedDate = dateObj.toLocaleDateString('en-GB', {
        day: 'numeric',
        month: 'short',
    });

    return {
        date: formattedDate,
        time: timePart,
    };
};

defineProps<{
    loading?: boolean;
    data?: TrackingData | null;
}>();
</script>

<template>
    <div
        v-if="loading"
        class="flex flex-col items-center justify-center space-y-4 py-20"
    >
        <div class="relative">
            <div
                class="h-14 w-14 animate-spin rounded-full border-4 border-brand-100 border-t-brand-600"
            ></div>
            <div class="absolute inset-0 flex items-center justify-center">
                <Truck class="h-5 w-5 animate-pulse text-brand-600" />
            </div>
        </div>
        <p class="animate-pulse text-sm font-medium text-gray-500">
            Memuat data pengiriman…
        </p>
    </div>

    <div v-else-if="data?.error" class="p-12 text-center">
        <div
            class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-2xl border border-red-100 bg-red-50 shadow-sm"
        >
            <AlertCircle class="h-10 w-10 text-red-500" />
        </div>
        <h4 class="text-lg font-bold text-gray-900">
            Pelacakan Tidak Tersedia
        </h4>
        <p class="mx-auto mt-2 max-w-xs text-sm leading-relaxed text-gray-500">
            {{ data.error }}
        </p>
    </div>

    <div v-else-if="data?.history" class="p-6">
        <div
            class="group relative mb-8 overflow-hidden rounded-2xl border border-gray-200 bg-white p-5 shadow-sm"
        >
            <div
                class="absolute top-0 right-0 p-4 opacity-10 transition-opacity group-hover:opacity-20"
            >
                <Truck
                    class="h-24 w-24 translate-x-4 -translate-y-4 -rotate-12 text-brand-600"
                />
            </div>

            <div class="relative z-10 grid grid-cols-2 gap-6">
                <div>
                    <p
                        class="mb-1 text-xs font-bold tracking-wider text-gray-400 uppercase"
                    >
                        Kurir
                    </p>
                    <div class="flex items-center gap-2">
                        <div
                            class="flex h-8 w-8 items-center justify-center rounded-lg bg-gray-100"
                        >
                            <Package class="h-4 w-4 text-gray-600" />
                        </div>
                        <p class="text-base font-bold text-gray-900">
                            {{ data.courier || 'Standard' }}
                        </p>
                    </div>
                </div>
                <div>
                    <p
                        class="mb-1 text-xs font-bold tracking-wider text-gray-400 uppercase"
                    >
                        Nomor Resi
                    </p>
                    <div
                        class="group/copy flex cursor-pointer items-center gap-2"
                        @click="copyResi(data.waybill ?? '')"
                    >
                        <p
                            class="font-mono text-lg font-bold tracking-tight text-brand-600"
                        >
                            {{ data.waybill }}
                        </p>
                        <Copy
                            class="h-3.5 w-3.5 text-gray-400 transition-colors group-hover/copy:text-brand-600"
                        />
                    </div>
                </div>
            </div>
        </div>

        <div class="relative">
            <div
                class="absolute top-4 bottom-4 left-[27px] w-0.5 bg-gray-200"
            ></div>

            <div class="space-y-6">
                <div
                    v-for="(log, index) in data.history"
                    :key="index"
                    class="group relative flex gap-4"
                >
                    <div class="relative z-10 flex-shrink-0">
                        <div
                            class="flex h-14 w-14 items-center justify-center rounded-2xl border-[3px] shadow-sm transition-all duration-300"
                            :class="
                                index === 0
                                    ? 'scale-110 border-white bg-brand-600 text-white shadow-brand-200'
                                    : 'border-gray-100 bg-white text-gray-400 group-hover:border-brand-100 group-hover:text-brand-400'
                            "
                        >
                            <component
                                :is="getStatusIcon(log.description, index)"
                                :class="index === 0 ? 'h-6 w-6' : 'h-5 w-5'"
                            />
                        </div>
                    </div>

                    <div
                        class="flex-1 py-1"
                        :class="
                            index === 0
                                ? 'opacity-100'
                                : 'opacity-70 grayscale transition-all hover:opacity-100 hover:grayscale-0'
                        "
                    >
                        <div
                            :class="
                                index === 0
                                    ? 'rounded-xl border border-brand-100 bg-white p-4 shadow-sm'
                                    : ''
                            "
                        >
                            <div
                                class="mb-1.5 flex items-center justify-between"
                            >
                                <p
                                    class="text-sm leading-snug font-bold text-gray-900"
                                    :class="{
                                        'text-base text-brand-700': index === 0,
                                    }"
                                >
                                    {{ log.description }}
                                </p>
                            </div>

                            <div
                                class="mt-1 flex flex-col gap-x-4 gap-y-1 text-xs sm:flex-row sm:items-center"
                            >
                                <div
                                    class="flex w-fit items-center gap-1.5 rounded-md bg-gray-100 px-2 py-1 font-medium text-gray-500"
                                >
                                    <Clock class="h-3 w-3" />
                                    {{ parseDateTime(log.date).time }}
                                    <span class="text-gray-300">|</span>
                                    {{ parseDateTime(log.date).date }}
                                </div>

                                <div
                                    class="flex items-center gap-1.5 text-gray-500"
                                >
                                    <MapPin class="h-3.5 w-3.5 text-gray-400" />
                                    <span class="font-medium">{{
                                        log.location
                                    }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
