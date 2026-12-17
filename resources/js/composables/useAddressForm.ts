import { useAddress } from '@/composables/useAddress';
import { useRegions } from '@/composables/useRegions';
import type {
    AddressPayload,
    SelectedLocation,
    UserAddressRow,
} from '@/lib/address-types';
import { computed, reactive, watch } from 'vue';

/**
 * Form state and submission for the address create/edit
 * modal (components/addresses/AddressFormModal.vue):
 * region cascading selects, map-location autofill with
 * manual postal-code protection, validation, and save.
 * Extracted verbatim from the modal component. Getter
 * functions keep the watcher reactive to prop changes.
 */
export function useAddressForm(
    getShow: () => boolean | undefined,
    address: () => UserAddressRow | null | undefined,
    onClose: () => void,
    onSaved: () => void,
) {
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
        onClose();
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
    watch(getShow, async (isOpen) => {
        if (isOpen) {
            if (provinces.value.length === 0) await loadProvinces();

            const existing = address();
            if (existing) {
                // Edit Mode
                Object.assign(form, existing);
                form.is_default = Boolean(existing.is_default);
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
    });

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
            const existing = address();
            if (existing) {
                result = await updateAddress(existing.id, form);
            } else {
                result = await createAddress(form);
            }

            if (result.success) {
                onSaved();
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

    return {
        provinces,
        cities,
        districts,
        isSubmitting,
        postalCodeEdited,
        errorMessage,
        form,
        isFormValid,
        close,
        handleMapLocation,
        onProvinceChange,
        onCityChange,
        handleSubmit,
    };
}
