<script setup lang="ts">
import {
    AlertCircle,
    Building,
    CheckCircle,
    ChevronDown,
    Clock,
    Copy,
    MapPin,
    Package,
    Plane,
    Truck,
    X,
} from 'lucide-vue-next';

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

const emit = defineEmits(['close']);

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
        alert('Waybill copied to clipboard!');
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
                    <div
                        v-if="loading"
                        class="flex flex-col items-center justify-center space-y-4 py-20"
                    >
                        <div class="relative">
                            <div
                                class="h-14 w-14 animate-spin rounded-full border-4 border-rose-100 border-t-rose-600"
                            ></div>
                            <div
                                class="absolute inset-0 flex items-center justify-center"
                            >
                                <Truck
                                    class="h-5 w-5 animate-pulse text-rose-600"
                                />
                            </div>
                        </div>
                        <p
                            class="animate-pulse text-sm font-medium text-gray-500"
                        >
                            Fetching shipment data...
                        </p>
                    </div>

                    <div v-else-if="data?.error" class="p-12 text-center">
                        <div
                            class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-3xl border border-red-100 bg-red-50 shadow-sm"
                        >
                            <AlertCircle class="h-10 w-10 text-red-500" />
                        </div>
                        <h4 class="text-lg font-bold text-gray-900">
                            Tracking Unavailable
                        </h4>
                        <p
                            class="mx-auto mt-2 max-w-xs text-sm leading-relaxed text-gray-500"
                        >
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
                                    class="h-24 w-24 translate-x-4 -translate-y-4 -rotate-12 transform text-rose-600"
                                />
                            </div>

                            <div class="relative z-10 grid grid-cols-2 gap-6">
                                <div>
                                    <p
                                        class="mb-1 text-[11px] font-bold tracking-wider text-gray-400 uppercase"
                                    >
                                        Courier
                                    </p>
                                    <div class="flex items-center gap-2">
                                        <div
                                            class="flex h-8 w-8 items-center justify-center rounded-lg bg-gray-100"
                                        >
                                            <Package
                                                class="h-4 w-4 text-gray-600"
                                            />
                                        </div>
                                        <p
                                            class="text-base font-bold text-gray-900"
                                        >
                                            {{ data.courier || 'Standard' }}
                                        </p>
                                    </div>
                                </div>
                                <div>
                                    <p
                                        class="mb-1 text-[11px] font-bold tracking-wider text-gray-400 uppercase"
                                    >
                                        Waybill Number
                                    </p>
                                    <div
                                        class="group/copy flex cursor-pointer items-center gap-2"
                                        @click="copyResi(data.waybill ?? '')"
                                    >
                                        <p
                                            class="font-mono text-lg font-bold tracking-tight text-rose-600"
                                        >
                                            {{ data.waybill }}
                                        </p>
                                        <Copy
                                            class="h-3.5 w-3.5 text-gray-400 transition-colors group-hover/copy:text-rose-600"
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
                                                    ? 'scale-110 border-white bg-rose-600 text-white shadow-rose-200'
                                                    : 'border-gray-100 bg-white text-gray-400 group-hover:border-rose-100 group-hover:text-rose-400'
                                            "
                                        >
                                            <component
                                                :is="
                                                    getStatusIcon(
                                                        log.description,
                                                        index,
                                                    )
                                                "
                                                :class="
                                                    index === 0
                                                        ? 'h-6 w-6'
                                                        : 'h-5 w-5'
                                                "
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
                                                    ? 'rounded-xl border border-rose-100 bg-white p-4 shadow-sm'
                                                    : ''
                                            "
                                        >
                                            <div
                                                class="mb-1.5 flex items-center justify-between"
                                            >
                                                <p
                                                    class="text-sm leading-snug font-bold text-gray-900"
                                                    :class="{
                                                        'text-base text-rose-700':
                                                            index === 0,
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
                                                    {{
                                                        parseDateTime(log.date)
                                                            .time
                                                    }}
                                                    <span class="text-gray-300"
                                                        >|</span
                                                    >
                                                    {{
                                                        parseDateTime(log.date)
                                                            .date
                                                    }}
                                                </div>

                                                <div
                                                    class="flex items-center gap-1.5 text-gray-500"
                                                >
                                                    <MapPin
                                                        class="h-3.5 w-3.5 text-gray-400"
                                                    />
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
                    <div
                        v-if="loading"
                        class="flex flex-col items-center justify-center space-y-3 py-10"
                    >
                        <div class="relative">
                            <div
                                class="h-12 w-12 animate-spin rounded-full border-4 border-rose-100 border-t-rose-600"
                            ></div>
                            <div
                                class="absolute inset-0 flex items-center justify-center"
                            >
                                <Truck class="h-4 w-4 text-rose-600" />
                            </div>
                        </div>
                        <p class="text-xs font-medium text-gray-500">
                            Memuat data...
                        </p>
                    </div>

                    <div v-else-if="data?.error" class="py-10 text-center">
                        <AlertCircle
                            class="mx-auto mb-3 h-12 w-12 text-red-500"
                        />
                        <h4 class="font-bold text-gray-900">Gagal Memuat</h4>
                        <p class="mt-1 text-xs text-gray-500">
                            {{ data.error }}
                        </p>
                    </div>

                    <div v-else-if="data?.history">
                        <div
                            class="mb-6 flex items-center justify-between rounded-2xl border border-gray-100 bg-white p-4 shadow-sm"
                        >
                            <div>
                                <p
                                    class="text-[10px] font-bold text-gray-400 uppercase"
                                >
                                    Kurir
                                </p>
                                <p class="text-sm font-bold text-gray-900">
                                    {{ data.courier || 'JNE' }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p
                                    class="text-[10px] font-bold text-gray-400 uppercase"
                                >
                                    No. Resi
                                </p>
                                <div
                                    class="flex items-center justify-end gap-1.5"
                                    @click="copyResi(data.waybill ?? '')"
                                >
                                    <p
                                        class="font-mono text-sm font-bold text-rose-600"
                                    >
                                        {{ data.waybill }}
                                    </p>
                                    <Copy class="h-3 w-3 text-gray-400" />
                                </div>
                            </div>
                        </div>

                        <div class="relative pl-2">
                            <div
                                class="absolute top-2 bottom-4 left-[19px] w-0.5 bg-gray-200"
                            ></div>

                            <div class="space-y-6">
                                <div
                                    v-for="(log, index) in data.history"
                                    :key="index"
                                    class="relative flex gap-4"
                                >
                                    <div class="relative z-10 flex-shrink-0">
                                        <div
                                            class="flex h-10 w-10 items-center justify-center rounded-xl border-2 bg-white shadow-sm transition-all"
                                            :class="
                                                index === 0
                                                    ? 'border-rose-500 text-rose-600 ring-4 ring-rose-50'
                                                    : 'border-gray-200 text-gray-400'
                                            "
                                        >
                                            <component
                                                :is="
                                                    getStatusIcon(
                                                        log.description,
                                                        index,
                                                    )
                                                "
                                                class="h-5 w-5"
                                            />
                                        </div>
                                    </div>

                                    <div
                                        class="flex-1 pt-0.5"
                                        :class="
                                            index === 0
                                                ? 'opacity-100'
                                                : 'opacity-80'
                                        "
                                    >
                                        <p
                                            class="mb-1 text-sm leading-snug font-bold text-gray-900"
                                            :class="{
                                                'text-rose-600': index === 0,
                                            }"
                                        >
                                            {{ log.description }}
                                        </p>
                                        <div class="flex flex-col gap-0.5">
                                            <div
                                                class="flex items-center gap-1.5 text-xs text-gray-500"
                                            >
                                                <Clock class="h-3 w-3" />
                                                {{
                                                    parseDateTime(log.date).time
                                                }}
                                                -
                                                {{
                                                    parseDateTime(log.date).date
                                                }}
                                            </div>
                                            <div
                                                class="flex items-center gap-1.5 text-xs text-gray-500"
                                            >
                                                <MapPin class="h-3 w-3" />
                                                {{ log.location }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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
