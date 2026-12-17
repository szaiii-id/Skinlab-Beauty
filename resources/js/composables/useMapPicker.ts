import type { SelectedLocation } from '@/lib/address-types';
import type { Map as LeafletMap, LeafletMouseEvent, Marker } from 'leaflet';
import Swal from 'sweetalert2';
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

/**
 * Leaflet map state and geocoding for the address MapPicker:
 * map lifecycle, click-to-select with reverse geocoding,
 * Photon place search, and browser geolocation.
 * Extracted verbatim from components/addresses/MapPicker.vue.
 */
export function useMapPicker(
    coords: () => { lat: number | string; lng: number | string },
    emitLocation: (location: SelectedLocation) => void,
) {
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
        const initLat = parseFloat(String(coords().lat));
        const initLng = parseFloat(String(coords().lng));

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
                    Reflect.deleteProperty(
                        L.Icon.Default.prototype,
                        '_getIconUrl',
                    );
                    L.Icon.Default.mergeOptions({
                        iconRetinaUrl:
                            'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon-2x.png',
                        iconUrl:
                            'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon.png',
                        shadowUrl:
                            'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
                    });

                    const lat = parseFloat(String(coords().lat)) || -6.2088;
                    const lng = parseFloat(String(coords().lng)) || 106.8456;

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

            const data = (await response.json()) as {
                features: PhotonFeature[];
            };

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

            emitLocation(selectedLocation.value);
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

            emitLocation(selectedLocation.value);
        } catch (error) {
            console.error('Reverse geocode error:', error);
        }
    };

    const useCurrentLocation = () => {
        gettingLocation.value = true;
        if (!navigator.geolocation) {
            Swal.fire({
                icon: 'error',
                title: 'Lokasi tidak didukung',
                text: 'Browser kamu tidak mendukung deteksi lokasi. Isi alamat secara manual di formulir.',
                confirmButtonText: 'Mengerti',
            });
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
                Swal.fire({
                    icon: 'error',
                    title: 'Lokasi tidak dapat diakses',
                    text: 'Periksa izin lokasi pada browser, atau isi alamat secara manual di formulir.',
                    confirmButtonText: 'Mengerti',
                });
                gettingLocation.value = false;
            },
            { enableHighAccuracy: true },
        );
    };

    return {
        map,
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
        searchLocation,
        selectSearchResult,
        useCurrentLocation,
    };
}
