<script setup lang="ts">
import type {
    AddressPayload,
    RegionOption,
    SelectedLocation,
} from '@/lib/address-types';
import MapPicker from './MapPicker.vue';

/**
 * Address form fields: recipient, cascading region selects,
 * full address, map picker with postal code, address type,
 * and default toggle.
 * Extracted verbatim from components/addresses/AddressFormModal.vue.
 */
defineProps<{
    form: AddressPayload;
    provinces: RegionOption[];
    cities: RegionOption[];
    districts: RegionOption[];
    postalCodeEdited: { value: boolean };
    errorMessage: { value: string };
}>();

defineEmits<{
    'province-change': [];
    'city-change': [];
    'map-location': [location: SelectedLocation];
    'update-field': [
        field:
            | 'receiver_name'
            | 'phone_number'
            | 'province_code'
            | 'city_code'
            | 'district_code'
            | 'full_address'
            | 'postal_code'
            | 'type'
            | 'is_default',
        value: string | boolean,
    ];
}>();
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center space-x-2">
            <div class="h-2 w-2 rounded-full bg-brand-400"></div>
            <h4 class="text-sm font-semibold text-gray-700">
                Recipient Information
            </h4>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700"
                    >Nama Lengkap *</label
                >
                <input
                    :value="form.receiver_name"
                    @input="
                        $emit(
                            'update-field',
                            'receiver_name',
                            ($event.target as HTMLInputElement).value,
                        )
                    "
                    type="text"
                    required
                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-900 transition-all duration-200 placeholder:text-gray-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500 focus:outline-none"
                    placeholder="Enter full name"
                />
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700"
                    >Nomor Telepon *</label
                >
                <input
                    :value="form.phone_number"
                    @input="
                        $emit(
                            'update-field',
                            'phone_number',
                            ($event.target as HTMLInputElement).value,
                        )
                    "
                    type="tel"
                    required
                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-900 transition-all duration-200 placeholder:text-gray-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500 focus:outline-none"
                    placeholder="0812..."
                />
            </div>
        </div>
    </div>

    <div class="space-y-4">
        <div class="flex items-center space-x-2">
            <div class="h-2 w-2 rounded-full bg-brand-400"></div>
            <h4 class="text-sm font-semibold text-gray-700">Detail Alamat</h4>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700"
                    >Provinsi *</label
                >
                <select
                    :value="form.province_code"
                    @change="
                        (e) => {
                            $emit(
                                'update-field',
                                'province_code',
                                (e.target as HTMLSelectElement).value,
                            );
                            $emit('province-change');
                        }
                    "
                    required
                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-900 focus:border-brand-500 focus:ring-brand-500"
                >
                    <option value="" disabled>Pilih provinsi</option>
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
                <label class="block text-sm font-medium text-gray-700"
                    >Kota *</label
                >
                <select
                    :value="form.city_code"
                    @change="
                        (e) => {
                            $emit(
                                'update-field',
                                'city_code',
                                (e.target as HTMLSelectElement).value,
                            );
                            $emit('city-change');
                        }
                    "
                    :disabled="!form.province_code"
                    required
                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-900 focus:border-brand-500 focus:ring-brand-500 disabled:bg-gray-50"
                >
                    <option value="" disabled>Pilih kota</option>
                    <option v-for="c in cities" :key="c.code" :value="c.code">
                        {{ c.name }}
                    </option>
                </select>
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700"
                    >Kecamatan *</label
                >
                <select
                    :value="form.district_code"
                    @change="
                        $emit(
                            'update-field',
                            'district_code',
                            ($event.target as HTMLSelectElement).value,
                        )
                    "
                    :disabled="!form.city_code"
                    required
                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-900 focus:border-brand-500 focus:ring-brand-500 disabled:bg-gray-50"
                >
                    <option value="" disabled>Pilih kecamatan</option>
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
            <label class="block text-sm font-medium text-gray-700"
                >Alamat Lengkap *</label
            >
            <textarea
                :value="form.full_address"
                @input="
                    $emit(
                        'update-field',
                        'full_address',
                        ($event.target as HTMLInputElement).value,
                    )
                "
                required
                rows="3"
                class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-900 focus:border-brand-500 focus:ring-brand-500"
                placeholder="Street name, No. House, RT/RW..."
            ></textarea>
        </div>
    </div>

    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <div class="h-2 w-2 rounded-full bg-brand-400"></div>
                <h4 class="text-sm font-semibold text-gray-700">
                    Map & Postal Code
                </h4>
            </div>
            <div class="text-xs text-gray-500">Terisi otomatis dari peta</div>
        </div>

        <div
            class="overflow-hidden rounded-xl border border-gray-300 shadow-sm"
        >
            <MapPicker
                @location-selected="$emit('map-location', $event)"
                :initial-lat="Number(form.latitude) || -6.2"
                :initial-lng="Number(form.longitude) || 106.816666"
            />
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700"
                    >Kode Pos *</label
                >
                <div class="relative">
                    <input
                        :value="form.postal_code"
                        @input="
                            $emit(
                                'update-field',
                                'postal_code',
                                ($event.target as HTMLInputElement).value,
                            )
                        "
                        type="text"
                        maxlength="5"
                        required
                        class="w-full rounded-xl border bg-white px-4 py-3 text-gray-900 focus:border-brand-500 focus:ring-2 focus:ring-brand-500"
                        :class="
                            postalCodeEdited.value
                                ? 'border-brand-300'
                                : 'border-gray-300'
                        "
                        placeholder="Auto-filled"
                    />
                    <div
                        v-if="form.postal_code && !postalCodeEdited.value"
                        class="absolute top-3 right-3"
                    >
                        <svg
                            class="h-5 w-5 text-emerald-500"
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
                <label class="block text-sm font-medium text-gray-700"
                    >Jenis Alamat</label
                >
                <select
                    :value="form.type"
                    @change="
                        $emit(
                            'update-field',
                            'type',
                            ($event.target as HTMLSelectElement).value,
                        )
                    "
                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-900 focus:ring-brand-500"
                >
                    <option value="home">Rumah</option>
                    <option value="office">Kantor</option>
                    <option value="other">Lainnya</option>
                </select>
            </div>
        </div>
    </div>

    <div
        class="flex items-center space-x-3 rounded-xl border border-brand-100 bg-brand-50 p-4"
    >
        <input
            :checked="form.is_default"
            @change="
                $emit(
                    'update-field',
                    'is_default',
                    ($event.target as HTMLInputElement).checked,
                )
            "
            type="checkbox"
            id="is_default"
            class="h-5 w-5 cursor-pointer rounded border-gray-300 text-brand-600 focus:ring-brand-500"
        />
        <label
            for="is_default"
            class="cursor-pointer text-sm font-medium text-gray-700"
            >Jadikan alamat utama</label
        >
    </div>

    <div
        v-if="errorMessage.value"
        class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700"
    >
        {{ errorMessage.value }}
    </div>
</template>
