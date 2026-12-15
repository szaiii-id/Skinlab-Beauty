<script setup lang="ts">
import { useAddress } from '@/composables/useAddress';
import { useRegions } from '@/composables/useRegions';
import type {
    AddressPayload,
    SelectedLocation,
    UserAddressRow,
} from '@/lib/address-types';
import { computed, reactive, watch } from 'vue';
import MapPicker from './MapPicker.vue';

// Props & Emits
const props = defineProps<{
    show?: boolean;
    address?: UserAddressRow | null;
}>();

const emit = defineEmits(['close', 'saved']);

// Composables (Logic)
const {
    provinces,
    cities,
    districts,
    loadProvinces,
    loadCities,
    loadDistricts,
} = useRegions();
const { createAddress, updateAddress } = useAddress();

// State
const isSubmitting = reactive({ value: false });
const postalCodeEdited = reactive({ value: false });
const errorMessage = reactive({ value: '' });

// Form Data
const form = reactive<AddressPayload>({
    receiver_name: '',
    phone_number: '',
    province_code: '',
    city_code: '',
    district_code: '',
    full_address: '',
    postal_code: '',
    type: 'home',
    is_default: false,
    latitude: null,
    longitude: null,
});

// Validation
const isFormValid = computed(() => {
    return (
        form.receiver_name &&
        form.phone_number &&
        form.province_code &&
        form.city_code &&
        form.district_code &&
        form.full_address &&
        form.postal_code
    );
});

// --- METHODS ---

const close = () => {
    errorMessage.value = '';
    emit('close');
};

const handleMapLocation = (location: SelectedLocation) => {
    form.latitude = location.lat;
    form.longitude = location.lng;

    // Auto-fill postal code
    if (location.postal_code && !postalCodeEdited.value) {
        form.postal_code = location.postal_code;
    }
};

const onProvinceChange = async () => {
    form.city_code = '';
    form.district_code = '';
    cities.value = [];
    districts.value = [];
    if (form.province_code) await loadCities(form.province_code);
};

const onCityChange = async () => {
    form.district_code = '';
    districts.value = [];
    if (form.city_code) await loadDistricts(form.city_code);
};

// Watchers
watch(
    () => props.show,
    async (isOpen) => {
        if (isOpen) {
            if (provinces.value.length === 0) await loadProvinces();

            if (props.address) {
                // Edit Mode
                Object.assign(form, props.address);
                form.is_default = Boolean(props.address.is_default);
                postalCodeEdited.value = true;

                if (form.province_code) await loadCities(form.province_code);
                if (form.city_code) await loadDistricts(form.city_code);
            } else {
                // Create Mode (Reset)
                (Object.keys(form) as (keyof typeof form)[]).forEach((key) => {
                    form[key] = (key === 'is_default' ? false : '') as never;
                });
                form.type = 'home';
                postalCodeEdited.value = false;
            }
        }
    },
);

watch(
    () => form.postal_code,
    (newVal, oldVal) => {
        if (oldVal && newVal !== oldVal) postalCodeEdited.value = true;
    },
);

const handleSubmit = async () => {
    isSubmitting.value = true;
    errorMessage.value = '';

    try {
        let result;
        if (props.address) {
            result = await updateAddress(props.address.id, form);
        } else {
            result = await createAddress(form);
        }

        if (result.success) {
            emit('saved');
            close();
        } else {
            errorMessage.value = result.error || 'Failed to save address.';
        }
    } catch {
        errorMessage.value = 'An unexpected error occurred.';
    } finally {
        isSubmitting.value = false;
    }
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
                    <div class="space-y-4">
                        <div class="flex items-center space-x-2">
                            <div class="h-2 w-2 rounded-full bg-rose-400"></div>
                            <h4 class="text-sm font-semibold text-gray-700">
                                Recipient Information
                            </h4>
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <label
                                    class="block text-sm font-medium text-gray-700"
                                    >Full Name *</label
                                >
                                <input
                                    v-model="form.receiver_name"
                                    type="text"
                                    required
                                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-900 transition-all duration-200 placeholder:text-gray-400 focus:border-rose-500 focus:ring-2 focus:ring-rose-500 focus:outline-none"
                                    placeholder="Enter full name"
                                />
                            </div>

                            <div class="space-y-2">
                                <label
                                    class="block text-sm font-medium text-gray-700"
                                    >Phone Number *</label
                                >
                                <input
                                    v-model="form.phone_number"
                                    type="tel"
                                    required
                                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-900 transition-all duration-200 placeholder:text-gray-400 focus:border-rose-500 focus:ring-2 focus:ring-rose-500 focus:outline-none"
                                    placeholder="0812..."
                                />
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-center space-x-2">
                            <div class="h-2 w-2 rounded-full bg-rose-400"></div>
                            <h4 class="text-sm font-semibold text-gray-700">
                                Address Details
                            </h4>
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <div class="space-y-2">
                                <label
                                    class="block text-sm font-medium text-gray-700"
                                    >Province *</label
                                >
                                <select
                                    v-model="form.province_code"
                                    @change="onProvinceChange"
                                    required
                                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-900 focus:border-rose-500 focus:ring-rose-500"
                                >
                                    <option value="" disabled>
                                        Select Province
                                    </option>
                                    <option
                                        v-for="p in provinces"
                                        :key="p.code"
                                        :value="p.code"
                                    >
                                        {{ p.name }}
                                    </option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label
                                    class="block text-sm font-medium text-gray-700"
                                    >City *</label
                                >
                                <select
                                    v-model="form.city_code"
                                    @change="onCityChange"
                                    :disabled="!form.province_code"
                                    required
                                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-900 focus:border-rose-500 focus:ring-rose-500 disabled:bg-gray-50"
                                >
                                    <option value="" disabled>
                                        Select City
                                    </option>
                                    <option
                                        v-for="c in cities"
                                        :key="c.code"
                                        :value="c.code"
                                    >
                                        {{ c.name }}
                                    </option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label
                                    class="block text-sm font-medium text-gray-700"
                                    >District *</label
                                >
                                <select
                                    v-model="form.district_code"
                                    :disabled="!form.city_code"
                                    required
                                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-900 focus:border-rose-500 focus:ring-rose-500 disabled:bg-gray-50"
                                >
                                    <option value="" disabled>
                                        Select District
                                    </option>
                                    <option
                                        v-for="d in districts"
                                        :key="d.code"
                                        :value="d.code"
                                    >
                                        {{ d.name }}
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label
                                class="block text-sm font-medium text-gray-700"
                                >Full Address *</label
                            >
                            <textarea
                                v-model="form.full_address"
                                required
                                rows="3"
                                class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-900 focus:border-rose-500 focus:ring-rose-500"
                                placeholder="Street name, No. House, RT/RW..."
                            ></textarea>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <div
                                    class="h-2 w-2 rounded-full bg-blue-400"
                                ></div>
                                <h4 class="text-sm font-semibold text-gray-700">
                                    Map & Postal Code
                                </h4>
                            </div>
                            <div class="text-xs text-gray-500">
                                Auto-filled from map
                            </div>
                        </div>

                        <div
                            class="overflow-hidden rounded-xl border border-gray-300 shadow-sm"
                        >
                            <MapPicker
                                @location-selected="handleMapLocation"
                                :initial-lat="Number(form.latitude) || -6.2"
                                :initial-lng="
                                    Number(form.longitude) || 106.816666
                                "
                            />
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <label
                                    class="block text-sm font-medium text-gray-700"
                                    >Postal Code *</label
                                >
                                <div class="relative">
                                    <input
                                        v-model="form.postal_code"
                                        type="text"
                                        maxlength="5"
                                        required
                                        class="w-full rounded-xl border bg-white px-4 py-3 text-gray-900 focus:border-rose-500 focus:ring-2 focus:ring-rose-500"
                                        :class="
                                            postalCodeEdited.value
                                                ? 'border-blue-300'
                                                : 'border-gray-300'
                                        "
                                        placeholder="Auto-filled"
                                    />
                                    <div
                                        v-if="
                                            form.postal_code &&
                                            !postalCodeEdited.value
                                        "
                                        class="absolute top-3 right-3"
                                    >
                                        <svg
                                            class="h-5 w-5 text-green-500"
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
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label
                                    class="block text-sm font-medium text-gray-700"
                                    >Address Type</label
                                >
                                <select
                                    v-model="form.type"
                                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-900 focus:ring-rose-500"
                                >
                                    <option value="home">Home</option>
                                    <option value="office">Office</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div
                        class="flex items-center space-x-3 rounded-xl border border-rose-100 bg-rose-50 p-4"
                    >
                        <input
                            v-model="form.is_default"
                            type="checkbox"
                            id="is_default"
                            class="h-5 w-5 cursor-pointer rounded border-gray-300 text-rose-600 focus:ring-rose-500"
                        />
                        <label
                            for="is_default"
                            class="cursor-pointer text-sm font-medium text-gray-700"
                            >Set as primary address</label
                        >
                    </div>

                    <div
                        v-if="errorMessage.value"
                        class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700"
                    >
                        {{ errorMessage.value }}
                    </div>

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
