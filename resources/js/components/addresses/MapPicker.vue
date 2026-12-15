<template>
    <div class="map-picker">
        <div class="relative mb-4">
            <div class="flex space-x-2">
                <div class="relative flex-1">
                    <input
                        ref="searchInput"
                        v-model="searchQuery"
                        @input="onSearchInput"
                        @focus="showSearchResults = true"
                        type="text"
                        placeholder="Cari alamat, tempat, atau lokasi..."
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-900 transition-all duration-200 placeholder:text-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    />
                    <div v-if="searching" class="absolute top-3 right-3">
                        <div
                            class="h-5 w-5 animate-spin rounded-full border-b-2 border-blue-600"
                        ></div>
                    </div>
                </div>
                <button
                    @click="useCurrentLocation"
                    class="flex items-center space-x-2 rounded-xl bg-green-600 px-4 py-3 text-white transition-colors hover:bg-green-700"
                    :disabled="gettingLocation"
                    title="Gunakan lokasi saya"
                >
                    <svg
                        v-if="gettingLocation"
                        class="h-4 w-4 animate-spin text-white"
                        fill="none"
                        viewBox="0 0 24 24"
                    >
                        <circle
                            class="opacity-25"
                            cx="12"
                            cy="12"
                            r="10"
                            stroke="currentColor"
                            stroke-width="4"
                        ></circle>
                        <path
                            class="opacity-75"
                            fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                        ></path>
                    </svg>
                    <svg
                        v-else
                        class="h-4 w-4"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                        />
                    </svg>
                </button>
            </div>

            <div
                v-if="showSearchResults && searchResults.length > 0"
                class="absolute z-50 mt-2 max-h-60 w-full overflow-y-auto rounded-xl border border-gray-300 bg-white shadow-xl"
                style="top: 100%"
            >
                <div
                    v-for="(result, index) in searchResults"
                    :key="index"
                    @click="selectSearchResult(result)"
                    class="group cursor-pointer border-b border-gray-100 px-4 py-3 transition-colors last:border-b-0 hover:bg-blue-50"
                >
                    <div class="flex items-start space-x-3">
                        <div
                            class="mt-0.5 flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-blue-100"
                        >
                            <svg
                                class="h-3 w-3 text-blue-600"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                                />
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                                />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p
                                class="truncate text-sm font-medium text-gray-900 group-hover:text-blue-700"
                            >
                                {{ result.display_name }}
                            </p>
                            <p
                                v-if="result.postcode"
                                class="mt-1 font-mono text-xs text-green-600"
                            >
                                📮 {{ result.postcode }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="map-container relative z-0 mb-4">
            <div
                id="map"
                ref="mapElement"
                class="z-0 h-80 w-full rounded-lg border border-gray-300"
            ></div>
        </div>

        <div
            v-if="selectedLocation"
            class="rounded-lg border border-green-200 bg-green-50 p-4"
        >
            <div class="flex items-start space-x-3">
                <div
                    class="mt-0.5 flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-green-100"
                >
                    <svg
                        class="h-3 w-3 text-green-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                        />
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="mb-2 text-sm font-semibold text-green-800">
                        📍 Lokasi Terpilih
                    </p>
                    <p class="text-sm leading-relaxed text-green-700">
                        {{ selectedLocation.address }}
                    </p>
                    <div class="mt-2 grid grid-cols-2 gap-3 text-sm">
                        <div>
                            <p class="text-gray-600">Latitude</p>
                            <p class="font-mono text-green-700">
                                {{ selectedLocation.lat.toFixed(6) }}
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-600">Longitude</p>
                            <p class="font-mono text-green-700">
                                {{ selectedLocation.lng.toFixed(6) }}
                            </p>
                        </div>
                    </div>
                    <p
                        v-if="selectedLocation.postal_code"
                        class="mt-2 font-mono text-xs text-green-600"
                    >
                        📮 Postal Code: {{ selectedLocation.postal_code }}
                    </p>
                </div>
            </div>
        </div>

        <div v-else class="rounded-lg border border-gray-200 bg-gray-50 p-4">
            <div class="flex items-start space-x-3">
                <div
                    class="mt-0.5 flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-gray-100"
                >
                    <svg
                        class="h-3 w-3 text-gray-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                        />
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="mb-1 text-sm font-medium text-gray-800">
                        Belum ada lokasi terpilih
                    </p>
                    <p class="text-sm leading-relaxed text-gray-600">
                        Klik di peta atau gunakan pencarian untuk memilih
                        lokasi. Postal code akan terisi otomatis.
                    </p>
                </div>
            </div>
        </div>

        <div
            v-if="mapLoading"
            class="flex items-center justify-center rounded-lg border border-gray-200 bg-gray-50 py-8"
        >
            <div
                class="h-8 w-8 animate-spin rounded-full border-b-2 border-blue-600"
            ></div>
            <p class="ml-3 font-medium text-gray-700">Memuat peta...</p>
        </div>
    </div>
</template>

<script setup lang="ts">
import { useMapPicker } from '@/composables/useMapPicker';
import type { SelectedLocation } from '@/lib/address-types';

const props = withDefaults(
    defineProps<{
        initialLat?: number | string;
        initialLng?: number | string;
    }>(),
    { initialLat: -6.2088, initialLng: 106.8456 },
);

const emit = defineEmits<{
    'location-selected': [location: SelectedLocation];
}>();

const {
    mapElement,
    searchInput,
    searchQuery,
    searchResults,
    searching,
    gettingLocation,
    mapLoading,
    showSearchResults,
    selectedLocation,
    onSearchInput,
    selectSearchResult,
    useCurrentLocation,
} = useMapPicker(
    () => ({ lat: props.initialLat, lng: props.initialLng }),
    (location) => emit('location-selected', location),
);
</script>

<style scoped>
.map-picker {
    font-family: 'Inter', sans-serif;
    position: relative;
}
.map-container {
    position: relative;
    z-index: 0;
}
#map {
    min-height: 320px;
    background: #f8fafc;
}
:deep(.leaflet-container) {
    background: #f8fafc;
    font-family: 'Inter', sans-serif;
    font-size: 14px;
}
</style>
