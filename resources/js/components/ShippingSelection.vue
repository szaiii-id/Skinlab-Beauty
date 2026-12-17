<script setup lang="ts">
import { formatIDR } from '@/lib/format';
import type { ShippingRate } from '@/lib/shipping-types';
import { Check, ChevronDown, TriangleAlert, Truck } from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';

const props = withDefaults(
    defineProps<{
        rates?: ShippingRate[];
        isLoading?: boolean;
        error?: string;
        selectedService?: ShippingRate | null;
        hasAddress?: boolean;
    }>(),
    {
        rates: () => [],
        isLoading: false,
        error: '',
        selectedService: null,
        hasAddress: false,
    },
);

const emit = defineEmits<{
    'select-service': [service: ShippingRate];
}>();

// State
const isOpen = ref(false);
const activeTab = ref('ALL'); // Default tab

// Helper Format

// 1. Get Unique Courier Names for Tabs
const availableCouriers = computed(() => {
    const couriers = new Set(props.rates.map((r) => r.courier_name));
    return ['ALL', ...Array.from(couriers)];
});

// 2. Filter Services based on Active Tab
const filteredRates = computed(() => {
    let list = props.rates;

    // Filter by Tab
    if (activeTab.value !== 'ALL') {
        list = list.filter((r) => r.courier_name === activeTab.value);
    }

    // Sort by price (Cheapest first)
    return [...list].sort((a, b) => Number(a.price) - Number(b.price));
});

// Watcher: Reset tab when rates change
watch(
    () => props.rates,
    () => {
        activeTab.value = 'ALL';
    },
);

// Actions
const toggleDropdown = () => {
    if (!props.hasAddress || props.isLoading) return;
    isOpen.value = !isOpen.value;
};

const selectOption = (service: ShippingRate) => {
    emit('select-service', service);
    isOpen.value = false;
};

const setActiveTab = (courierName: string) => {
    activeTab.value = courierName;
};
</script>

<template>
    <div
        class="relative rounded-lg border border-gray-200 bg-white p-6 shadow-sm"
    >
        <h2 class="mb-4 text-lg font-semibold text-gray-900">
            Metode Pengiriman
        </h2>

        <div
            v-if="isLoading"
            class="rounded-lg border border-dashed border-gray-200 bg-gray-50 py-6 text-center"
        >
            <div
                class="mx-auto mb-2 h-6 w-6 animate-spin rounded-full border-b-2 border-brand-600"
            ></div>
            <p class="text-xs font-medium text-gray-500">
                Memeriksa ketersediaan kurir…
            </p>
        </div>

        <div
            v-else-if="error"
            class="flex items-center gap-2 rounded-lg border border-red-100 bg-red-50 p-3 text-sm text-red-700"
        >
            <TriangleAlert class="size-5 shrink-0" aria-hidden="true" />
            <span>{{ error }}</span>
        </div>

        <div
            v-else-if="!hasAddress"
            class="rounded-lg border border-dashed bg-gray-50 py-6 text-center text-sm text-gray-400"
        >
            Pilih alamat pengiriman terlebih dahulu.
        </div>

        <div v-else class="relative">
            <button
                @click="toggleDropdown"
                class="group flex w-full items-center justify-between rounded-xl border bg-white p-4 transition-all duration-200 focus:outline-none"
                :class="
                    isOpen
                        ? 'border-brand-600 ring-2 ring-brand-100'
                        : 'border-gray-300 hover:border-brand-600/60 hover:shadow-sm'
                "
            >
                <div class="flex items-center gap-3">
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-full transition-colors"
                        :class="
                            selectedService
                                ? 'bg-brand-100 text-brand-600'
                                : 'bg-gray-100 text-gray-500'
                        "
                    >
                        <Truck class="h-5 w-5" />
                    </div>

                    <div v-if="selectedService" class="text-left">
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold text-gray-900">{{
                                selectedService.courier_name
                            }}</span>
                            <span
                                class="rounded border border-gray-200 bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-600"
                            >
                                {{ selectedService.service_type }}
                            </span>
                        </div>
                        <p class="mt-0.5 text-xs text-gray-500">
                            Estimasi: {{ selectedService.duration }}
                        </p>
                    </div>
                    <div v-else class="text-left">
                        <p class="text-sm font-medium text-gray-700">
                            Pilih Kurir Pengiriman
                        </p>
                        <p class="text-xs text-gray-400">
                            Pilih tarif terbaik untukmu
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <span
                        v-if="selectedService"
                        class="text-sm font-bold text-brand-600"
                    >
                        {{ formatIDR(selectedService.price) }}
                    </span>
                    <ChevronDown
                        class="h-5 w-5 text-gray-400 duration-200"
                        :class="{ 'rotate-180': isOpen }"
                    />
                </div>
            </button>

            <div
                v-if="isOpen"
                class="absolute z-50 mt-2 w-full animate-in overflow-hidden rounded-xl border border-gray-200 bg-white shadow-xl fade-in slide-in-from-top-2"
            >
                <div
                    class="no-scrollbar flex items-center gap-2 overflow-x-auto border-b border-gray-100 bg-gray-50 p-2"
                >
                    <button
                        v-for="courier in availableCouriers"
                        :key="courier"
                        @click.stop="setActiveTab(courier)"
                        class="rounded-lg border px-3 py-1.5 text-xs font-bold whitespace-nowrap transition-all"
                        :class="
                            activeTab === courier
                                ? 'border-brand-600 bg-brand-600 text-white shadow-sm'
                                : 'border-gray-200 bg-white text-gray-600 hover:border-brand-300 hover:text-brand-600'
                        "
                    >
                        {{ courier === 'ALL' ? 'Semua' : courier }}
                    </button>
                </div>

                <div class="custom-scrollbar max-h-64 overflow-y-auto">
                    <div
                        v-if="filteredRates.length === 0"
                        class="p-6 text-center text-xs text-gray-400"
                    >
                        Tidak ada layanan untuk kurir ini.
                    </div>

                    <div
                        v-for="service in filteredRates"
                        :key="service.id"
                        @click="selectOption(service)"
                        class="group flex cursor-pointer items-center justify-between border-b border-gray-50 px-4 py-3 transition-colors last:border-0 hover:bg-brand-50/50"
                    >
                        <div class="flex items-center gap-3">
                            <div
                                class="flex h-8 w-8 items-center justify-center rounded-lg text-xs font-bold tracking-tighter uppercase"
                                :class="
                                    selectedService?.id === service.id
                                        ? 'bg-brand-100 text-brand-700'
                                        : 'bg-gray-100 text-gray-500'
                                "
                            >
                                {{ service.courier_name.substring(0, 3) }}
                            </div>

                            <div>
                                <p
                                    class="text-sm font-bold text-gray-800"
                                    :class="{
                                        'text-brand-700':
                                            selectedService?.id === service.id,
                                    }"
                                >
                                    {{ service.service_type }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    Est: {{ service.duration }}
                                </p>
                            </div>
                        </div>

                        <div class="text-right">
                            <p
                                class="text-sm font-bold text-gray-700"
                                :class="{
                                    'text-brand-600':
                                        selectedService?.id === service.id,
                                }"
                            >
                                {{ formatIDR(service.price) }}
                            </p>
                            <span
                                v-if="selectedService?.id === service.id"
                                class="flex items-center justify-end gap-1 text-xs text-brand-600"
                            >
                                Selected <Check class="h-3 w-3" />
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div
                v-if="isOpen"
                @click="isOpen = false"
                class="fixed inset-0 z-40 cursor-default bg-transparent"
            ></div>
        </div>
    </div>
</template>

<style scoped>
/* Hide Scrollbar for Tabs but keep functionality */
.no-scrollbar::-webkit-scrollbar {
    display: none;
}
.no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}

/* Custom Scrollbar for Dropdown List */
.custom-scrollbar::-webkit-scrollbar {
    width: 5px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: #f9fafb;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #fb7185; /* Rose-400 */
    border-radius: 10px;
}
</style>
