<script setup lang="ts">
import { useAddressForm } from '@/composables/useAddressForm';
import type { AddressPayload, UserAddressRow } from '@/lib/address-types';
import AddressFormFields from './AddressFormFields.vue';

const props = defineProps<{
    show?: boolean;
    address?: UserAddressRow | null;
}>();

const emit = defineEmits<{
    close: [];
    saved: [];
}>();

const {
    provinces,
    cities,
    districts,
    postalCodeEdited,
    isSubmitting,
    errorMessage,
    form,
    isFormValid,
    close,
    handleMapLocation,
    onProvinceChange,
    onCityChange,
    handleSubmit,
} = useAddressForm(
    () => props.show,
    () => props.address,
    () => emit('close'),
    () => emit('saved'),
);

const setFormField = (field: keyof AddressPayload, value: string | boolean) => {
    (form as unknown as Record<string, unknown>)[field] = value;
};
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-[9999] flex items-end justify-center p-0 md:items-center md:p-4"
        @click.self="close"
    >
        <div
            class="absolute inset-0 bg-white/80 backdrop-blur-sm transition-opacity"
        ></div>

        <div
            class="relative flex h-full w-full animate-in flex-col overflow-hidden rounded-none border border-gray-100 bg-white shadow-2xl duration-200 slide-in-from-bottom md:h-auto md:max-h-[95vh] md:max-w-4xl md:rounded-2xl md:zoom-in-95"
        >
            <div
                class="pt-safe-top flex-shrink-0 border-b border-rose-100 bg-gradient-to-r from-rose-50 to-pink-50 px-6 py-4"
            >
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div
                            class="flex h-8 w-8 items-center justify-center rounded-lg bg-rose-100"
                        >
                            <svg
                                class="h-4 w-4 text-rose-600"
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
                        <h3 class="text-lg font-semibold text-gray-900">
                            {{ address ? 'Edit Address' : 'Add New Address' }}
                        </h3>
                    </div>
                    <button
                        @click="close"
                        class="group flex h-8 w-8 items-center justify-center rounded-lg border border-gray-200 bg-white transition-all duration-200 hover:border-rose-200 hover:bg-rose-50"
                    >
                        <svg
                            class="h-4 w-4 text-gray-500 transition-colors group-hover:text-rose-600"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"
                            />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="custom-scrollbar flex-1 overflow-y-auto p-4 md:p-6">
                <form @submit.prevent="handleSubmit" class="space-y-6">
                    <AddressFormFields
                        :form="form"
                        :provinces="provinces"
                        :cities="cities"
                        :districts="districts"
                        :postal-code-edited="postalCodeEdited"
                        :error-message="errorMessage"
                        @province-change="onProvinceChange"
                        @city-change="onCityChange"
                        @map-location="handleMapLocation"
                        @update-field="setFormField"
                    />
                    <div class="h-4 md:hidden"></div>
                </form>
            </div>

            <div
                class="pb-safe-bottom flex space-x-3 rounded-none border-t border-gray-100 bg-white p-4 md:rounded-b-2xl md:p-6"
            >
                <button
                    type="button"
                    @click="close"
                    class="flex-1 rounded-xl border border-gray-300 bg-white px-6 py-3 font-medium text-gray-700 transition-all hover:border-gray-400 hover:bg-gray-50"
                >
                    Cancel
                </button>
                <button
                    type="button"
                    @click="handleSubmit"
                    :disabled="isSubmitting.value || !isFormValid"
                    class="flex flex-1 items-center justify-center space-x-2 rounded-xl bg-gradient-to-r from-rose-600 to-pink-600 px-6 py-3 font-medium text-white shadow-lg shadow-rose-200 transition-all hover:from-rose-700 hover:to-pink-700 disabled:cursor-not-allowed disabled:from-gray-400 disabled:to-gray-400"
                >
                    <span v-if="isSubmitting.value">Saving...</span>
                    <span v-else>{{
                        address ? 'Update Address' : 'Save Address'
                    }}</span>
                </button>
            </div>
        </div>
    </div>
</template>
<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #e5e7eb;
    border-radius: 4px;
}

/* Safe Area Utilities */
.pt-safe-top {
    padding-top: env(safe-area-inset-top, 20px);
}
.pb-safe-bottom {
    padding-bottom: env(safe-area-inset-bottom, 20px);
}
</style>
