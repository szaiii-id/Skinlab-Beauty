import type { AddressPayload, UserAddressRow } from '@/lib/address-types';
import axios from 'axios';
import { ref } from 'vue';

export type AddressMutationResult =
    | { success: true; data?: unknown }
    | {
          success: false;
          error: string;
          details?: unknown;
          errors?: Record<string, string[]>;
      };

export const useAddress = () => {
    const addresses = ref<UserAddressRow[]>([]);
    const loading = ref(false);
    const error = ref<string | null>(null);

    const api = axios.create({
        baseURL: '/api',
        withCredentials: true,
    });

    const loadAddresses = async () => {
        loading.value = true;
        error.value = null;
        try {
            const response = await api.get<{ data: UserAddressRow[] }>(
                '/addresses',
            );
            addresses.value = response.data.data;
        } catch (err) {
            error.value =
                (err as { response?: { data?: { message?: string } } }).response
                    ?.data?.message || 'Gagal memuat alamat';
        } finally {
            loading.value = false;
        }
    };

    const createAddress = async (
        addressData: AddressPayload,
    ): Promise<AddressMutationResult> => {
        loading.value = true;
        error.value = null;
        try {
            const response = await api.post('/addresses', addressData);

            await loadAddresses();
            return { success: true, data: response.data };
        } catch (err) {
            const axiosError = err as {
                response?: {
                    data?: {
                        message?: string;
                        error?: string;
                        errors?: Record<string, string[]>;
                    };
                };
            };
            const errorMessage =
                axiosError.response?.data?.message ||
                axiosError.response?.data?.error ||
                'Gagal membuat alamat';

            error.value = errorMessage;
            return {
                success: false,
                error: errorMessage,
                details: axiosError.response?.data,
                errors: axiosError.response?.data?.errors,
            };
        } finally {
            loading.value = false;
        }
    };

    const updateAddress = async (
        id: number,
        addressData: Partial<AddressPayload>,
    ): Promise<AddressMutationResult> => {
        loading.value = true;
        error.value = null;
        try {
            const response = await api.put(`/addresses/${id}`, addressData);

            await loadAddresses();
            return { success: true, data: response.data };
        } catch (err) {
            const axiosError = err as {
                response?: {
                    data?: {
                        message?: string;
                        error?: string;
                        errors?: Record<string, string[]>;
                    };
                };
            };
            const errorMessage =
                axiosError.response?.data?.message ||
                axiosError.response?.data?.error ||
                'Gagal mengupdate alamat';

            error.value = errorMessage;
            return {
                success: false,
                error: errorMessage,
                details: axiosError.response?.data,
                errors: axiosError.response?.data?.errors,
            };
        } finally {
            loading.value = false;
        }
    };

    const deleteAddress = async (id: number) => {
        loading.value = true;
        error.value = null;
        try {
            await api.delete(`/addresses/${id}`);
            await loadAddresses();
            return { success: true };
        } catch (err) {
            error.value =
                (err as { response?: { data?: { message?: string } } }).response
                    ?.data?.message || 'Gagal menghapus alamat';
            return { success: false, error: error.value };
        } finally {
            loading.value = false;
        }
    };

    const setDefaultAddress = async (id: number) => {
        loading.value = true;
        error.value = null;
        try {
            await api.patch(`/addresses/${id}/set-default`);
            await loadAddresses();
            return { success: true };
        } catch (err) {
            error.value =
                (err as { response?: { data?: { message?: string } } }).response
                    ?.data?.message || 'Gagal mengatur alamat default';
            return { success: false, error: error.value };
        } finally {
            loading.value = false;
        }
    };

    return {
        addresses,
        loading,
        error,
        loadAddresses,
        createAddress,
        updateAddress,
        deleteAddress,
        setDefaultAddress,
    };
};
