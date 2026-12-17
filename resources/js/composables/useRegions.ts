import type { RegionOption } from '@/lib/address-types';
import axios from 'axios';
import { ref } from 'vue';

export const useRegions = () => {
    const provinces = ref<RegionOption[]>([]);
    const cities = ref<RegionOption[]>([]);
    const districts = ref<RegionOption[]>([]);
    const loading = ref(false);
    const error = ref<string | null>(null);

    const api = axios.create({
        baseURL: '/api',
        withCredentials: true,
    });

    const loadProvinces = async () => {
        loading.value = true;
        error.value = null;
        try {
            const response = await api.get<{ data: RegionOption[] }>(
                '/regions/provinces',
            );
            provinces.value = response.data.data;
        } catch (err) {
            error.value =
                (err as { response?: { data?: { message?: string } } }).response
                    ?.data?.message || 'Gagal memuat provinsi';
            console.error('Error loading provinces:', err);
        } finally {
            loading.value = false;
        }
    };

    const loadCities = async (provinceCode: string) => {
        if (!provinceCode) {
            cities.value = [];
            return;
        }

        loading.value = true;
        error.value = null;
        try {
            const response = await api.get<{ data: RegionOption[] }>(
                `/regions/cities/${provinceCode}`,
            );
            cities.value = response.data.data;
        } catch (err) {
            error.value =
                (err as { response?: { data?: { message?: string } } }).response
                    ?.data?.message || 'Gagal memuat kota';
            console.error('Error loading cities:', err);
        } finally {
            loading.value = false;
        }
    };

    const loadDistricts = async (cityCode: string) => {
        if (!cityCode) {
            districts.value = [];
            return;
        }

        loading.value = true;
        error.value = null;
        try {
            const response = await api.get<{ data: RegionOption[] }>(
                `/regions/districts/${cityCode}`,
            );
            districts.value = response.data.data;
        } catch (err) {
            error.value =
                (err as { response?: { data?: { message?: string } } }).response
                    ?.data?.message || 'Gagal memuat kecamatan';
            console.error('Error loading districts:', err);
        } finally {
            loading.value = false;
        }
    };

    return {
        provinces,
        cities,
        districts,
        loading,
        error,
        loadProvinces,
        loadCities,
        loadDistricts,
    };
};
