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
import type { SelectedLocation } from '@/lib/address-types';
import type { Map as LeafletMap, LeafletMouseEvent, Marker } from 'leaflet';
import { nextTick, onMounted, onUnmounted, ref } from 'vue';

interface PhotonResult {
    display_name: string;
    lat: number;
    lon: number;
    postcode?: string;
}

interface PhotonFeature {
    geometry: { coordinates: [number, number] };
    properties: {
        name?: string;
        city?: string;
        country?: string;
        postcode?: string;
    };
}

interface ReverseGeocodeResult {
    locality?: string;
    city?: string;
    principalSubdivision?: string;
    countryName?: string;
    postcode?: string;
}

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

// Reactive states
const map = ref<LeafletMap | null>(null);
const mapElement = ref<HTMLElement | null>(null);
const searchInput = ref<HTMLInputElement | null>(null);
const marker = ref<Marker<any> | null>(null);
const selectedLocation = ref<SelectedLocation | null>(null);
const searchQuery = ref('');
const searchResults = ref<PhotonResult[]>([]);
const searching = ref(false);
const gettingLocation = ref(false);
const mapLoading = ref(true);
const showSearchResults = ref(false);

// Debounce timer
let searchTimeout: number | undefined;

// Close dropdown when clicking outside
const handleClickOutside = (event: MouseEvent) => {
    const searchContainer = (event.target as HTMLElement | null)?.closest(
        '.map-picker',
    );
    if (!searchContainer) {
        showSearchResults.value = false;
    }
};

onMounted(async () => {
    document.addEventListener('click', handleClickOutside);
    await nextTick();
    await initializeMap();

    // [FIX] Parse ke float untuk memastikan tipe data benar
    const initLat = parseFloat(String(props.initialLat));
    const initLng = parseFloat(String(props.initialLng));

    if (!isNaN(initLat) && !isNaN(initLng) && initLat !== 0) {
        setSelectedLocation(initLat, initLng);
    }
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
    destroyMap();
    clearTimeout(searchTimeout);
});

const destroyMap = () => {
    if (map.value) {
        map.value.remove();
        map.value = null;
    }
};

const initializeMap = (): Promise<void> => {
    return new Promise<void>((resolve) => {
        if (!mapElement.value) {
            mapLoading.value = false;
            resolve();
            return;
        }

        import('leaflet')
            .then((L) => {
                Reflect.deleteProperty(L.Icon.Default.prototype, '_getIconUrl');
                L.Icon.Default.mergeOptions({
                    iconRetinaUrl:
                        'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon-2x.png',
                    iconUrl:
                        'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon.png',
                    shadowUrl:
                        'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
                });

                const lat = parseFloat(String(props.initialLat)) || -6.2088;
                const lng = parseFloat(String(props.initialLng)) || 106.8456;

                const element = mapElement.value;
                if (!element) {
                    mapLoading.value = false;
                    resolve();
                    return;
                }

                const instance = L.map(element).setView([lat, lng], 13);
                map.value = instance;

                L.tileLayer(
                    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
                    {
                        attribution: '© OpenStreetMap contributors',
                        maxZoom: 19,
                    },
                ).addTo(instance);

                instance.on('click', (e: LeafletMouseEvent) => {
                    setSelectedLocation(e.latlng.lat, e.latlng.lng);
                });

                instance.whenReady(() => {
                    mapLoading.value = false;
                    resolve();
                });
            })
            .catch((error) => {
                console.error('Error loading Leaflet:', error);
                mapLoading.value = false;
                resolve();
            });
    });
};

const setSelectedLocation = (lat: number, lng: number) => {
    const mapInstance = map.value;
    if (!mapInstance) return;

    import('leaflet').then((L) => {
        if (marker.value) {
            mapInstance.removeLayer(marker.value as never);
        }
        marker.value = L.marker([lat, lng]).addTo(mapInstance as never);
        mapInstance.setView([lat, lng], 16);
        reverseGeocode(lat, lng);
    });
};

const onSearchInput = () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        if (searchQuery.value.trim()) {
            searchLocation();
        } else {
            searchResults.value = [];
            showSearchResults.value = false;
        }
    }, 500);
};

// [FIX 403 ERROR] GANTI NOMINATIM -> PHOTON KOMOOT
const searchLocation = async () => {
    searching.value = true;
    searchResults.value = [];
    showSearchResults.value = true;

    try {
        // Photon API: Gratis dan tidak kena blokir CORS (403) seperti Nominatim
        const response = await fetch(
            `https://photon.komoot.io/api/?q=${encodeURIComponent(searchQuery.value)}&limit=5`,
        );

        if (!response.ok)
            throw new Error(`HTTP error! status: ${response.status}`);

        const data = (await response.json()) as { features: PhotonFeature[] };

        // Mapping format Photon
        searchResults.value = data.features.map((f) => ({
            display_name: [
                f.properties.name,
                f.properties.city,
                f.properties.country,
            ]
                .filter(Boolean)
                .join(', '),
            lat: f.geometry.coordinates[1],
            lon: f.geometry.coordinates[0],
            postcode: f.properties.postcode,
        }));
    } catch (error) {
        console.error('Search error:', error);
        searchResults.value = [];
    } finally {
        searching.value = false;
    }
};

// [FIX HELPERS] Disesuaikan untuk data dari Photon

const selectSearchResult = (result: PhotonResult) => {
    const lat = Number(result.lat);
    const lng = Number(result.lon);
    const postalCode = result.postcode ?? null;

    setMarkerAndEmit(lat, lng, result.display_name, postalCode);

    searchQuery.value = result.display_name;
    searchResults.value = [];
    showSearchResults.value = false;
};

const setMarkerAndEmit = (
    lat: number,
    lng: number,
    address: string,
    postalCode: string | null = null,
) => {
    const mapInstance = map.value;
    if (!mapInstance) return;

    import('leaflet').then((L) => {
        if (marker.value) {
            mapInstance.removeLayer(marker.value as never);
        }
        marker.value = L.marker([lat, lng]).addTo(mapInstance as never);
        mapInstance.setView([lat, lng], 16);

        selectedLocation.value = {
            lat: lat,
            lng: lng,
            address: address,
            postal_code: postalCode,
        };

        emit('location-selected', selectedLocation.value);
    });
};

// [FIX 403 ERROR] GANTI NOMINATIM -> BIGDATACLOUD
const reverseGeocode = async (lat: number, lng: number) => {
    try {
        // BigDataCloud API: Client-side geocoding gratis yang tidak kena CORS
        const response = await fetch(
            `https://api.bigdatacloud.net/data/reverse-geocode-client?latitude=${lat}&longitude=${lng}&localityLanguage=id`,
        );
        const data = (await response.json()) as ReverseGeocodeResult;

        // Format alamat
        const addressName = [
            data.locality,
            data.city,
            data.principalSubdivision,
            data.countryName,
        ]
            .filter(Boolean)
            .join(', ');

        const postalCode = data.postcode || null;

        selectedLocation.value = {
            lat: lat,
            lng: lng,
            address: addressName,
            postal_code: postalCode,
        };

        emit('location-selected', selectedLocation.value);
    } catch (error) {
        console.error('Reverse geocode error:', error);
    }
};

const useCurrentLocation = () => {
    gettingLocation.value = true;
    if (!navigator.geolocation) {
        alert('Geolocation tidak didukung');
        gettingLocation.value = false;
        return;
    }
    navigator.geolocation.getCurrentPosition(
        (position) => {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            setSelectedLocation(lat, lng);
            gettingLocation.value = false;
        },
        (error) => {
            console.error('Geolocation error:', error);
            alert('Tidak dapat mengakses lokasi');
            gettingLocation.value = false;
        },
        { enableHighAccuracy: true },
    );
};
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
