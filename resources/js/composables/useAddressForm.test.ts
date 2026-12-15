// @vitest-environment happy-dom
import type { UserAddressRow } from '@/lib/address-types';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { nextTick, ref } from 'vue';
import { useAddressForm } from './useAddressForm';

const loadProvinces = vi.fn(async () => undefined);
const loadCities = vi.fn(async () => undefined);
const loadDistricts = vi.fn(async () => undefined);
const provincesRef = ref<{ code: string; name: string }[]>([]);
const citiesRef = ref<{ code: string; name: string }[]>([
    { code: '3171', name: 'Jakarta Selatan' },
]);
const districtsRef = ref<{ code: string; name: string }[]>([
    { code: '3171010', name: 'Kebayoran Baru' },
]);

vi.mock('@/composables/useRegions', () => ({
    useRegions: () => ({
        provinces: provincesRef,
        cities: citiesRef,
        districts: districtsRef,
        loadProvinces,
        loadCities,
        loadDistricts,
    }),
}));

const createAddress = vi.fn();
const updateAddress = vi.fn();

vi.mock('@/composables/useAddress', () => ({
    useAddress: () => ({ createAddress, updateAddress }),
}));

const existingAddress: UserAddressRow = {
    id: 9,
    receiver_name: 'Budi',
    phone_number: '0812000000',
    province_code: '31',
    city_code: '3171',
    district_code: '3171010',
    full_address: 'Jl. Merdeka No. 1',
    postal_code: '12110',
    type: 'office',
    is_default: true,
    latitude: -6.2,
    longitude: 106.8,
};

function setup(addressValue: UserAddressRow | null = null) {
    const show = ref(false);
    const current = ref<UserAddressRow | null>(addressValue);
    const onClose = vi.fn();
    const onSaved = vi.fn();
    const formApi = useAddressForm(
        () => show.value,
        () => current.value,
        onClose,
        onSaved,
    );
    return { show, current, onClose, onSaved, formApi };
}

beforeEach(() => {
    loadProvinces.mockClear();
    loadCities.mockClear();
    loadDistricts.mockClear();
    createAddress.mockReset();
    updateAddress.mockReset();
    citiesRef.value = [{ code: '3171', name: 'Jakarta Selatan' }];
    districtsRef.value = [{ code: '3171010', name: 'Kebayoran Baru' }];
});

describe('useAddressForm validation', () => {
    it('is invalid until every required field is filled', () => {
        const { formApi } = setup();

        expect(Boolean(formApi.isFormValid.value)).toBe(false);

        Object.assign(formApi.form, {
            receiver_name: 'Budi',
            phone_number: '0812',
            province_code: '31',
            city_code: '3171',
            district_code: '3171010',
            full_address: 'Jl. Merdeka',
            postal_code: '12110',
        });

        expect(Boolean(formApi.isFormValid.value)).toBe(true);
    });
});

describe('useAddressForm map location', () => {
    it('autofills postal code from the map until the user edits it manually', async () => {
        const { formApi } = setup();

        formApi.handleMapLocation({
            lat: -6.2,
            lng: 106.8,
            address: 'Jl. Merdeka',
            postal_code: '12110',
        });
        expect(formApi.form.latitude).toBe(-6.2);
        expect(formApi.form.longitude).toBe(106.8);
        expect(formApi.form.postal_code).toBe('12110');
        // Let the watcher flush, as it would between real keystrokes.
        await nextTick();

        // Manual correction (second character onwards marks it edited).
        formApi.form.postal_code = '12119';
        await nextTick();
        expect(formApi.postalCodeEdited.value).toBe(true);

        formApi.handleMapLocation({
            lat: -6.3,
            lng: 106.9,
            address: 'Jl. Lain',
            postal_code: '99999',
        });
        expect(formApi.form.postal_code).toBe('12119');
        expect(formApi.form.latitude).toBe(-6.3);
    });
});

describe('useAddressForm cascading regions', () => {
    it('changing province resets city/district and loads cities', async () => {
        const { formApi } = setup();
        formApi.form.city_code = '3171';
        formApi.form.district_code = '3171010';
        formApi.form.province_code = '31';

        await formApi.onProvinceChange();

        expect(formApi.form.city_code).toBe('');
        expect(formApi.form.district_code).toBe('');
        expect(formApi.cities.value).toEqual([]);
        expect(formApi.districts.value).toEqual([]);
        expect(loadCities).toHaveBeenCalledWith('31');
    });

    it('clearing the province resets without loading', async () => {
        const { formApi } = setup();
        formApi.form.province_code = '';

        await formApi.onProvinceChange();

        expect(loadCities).not.toHaveBeenCalled();
    });

    it('changing city resets district and loads districts', async () => {
        const { formApi } = setup();
        formApi.form.district_code = '3171010';
        formApi.form.city_code = '3171';

        await formApi.onCityChange();

        expect(formApi.form.district_code).toBe('');
        expect(formApi.districts.value).toEqual([]);
        expect(loadDistricts).toHaveBeenCalledWith('3171');
    });
});

describe('useAddressForm open watcher', () => {
    it('edit mode populates the form, protects postal code, and cascades regions', async () => {
        const { show, formApi } = setup(existingAddress);

        show.value = true;
        await nextTick();
        await nextTick();

        expect(formApi.form.receiver_name).toBe('Budi');
        expect(formApi.form.type).toBe('office');
        expect(formApi.form.is_default).toBe(true);
        expect(formApi.postalCodeEdited.value).toBe(true);
        expect(loadCities).toHaveBeenCalledWith('31');
        expect(loadDistricts).toHaveBeenCalledWith('3171');
    });

    it('create mode resets a dirty form to defaults', async () => {
        const { show, formApi } = setup(null);
        formApi.form.receiver_name = 'Leftover';
        formApi.form.type = 'office';
        formApi.form.is_default = true;
        formApi.postalCodeEdited.value = true;

        show.value = true;
        await nextTick();
        await nextTick();

        expect(formApi.form.receiver_name).toBe('');
        expect(formApi.form.type).toBe('home');
        expect(formApi.form.is_default).toBe(false);
        expect(formApi.postalCodeEdited.value).toBe(false);
    });
});

describe('useAddressForm submit', () => {
    it('creates a new address and notifies saved + close on success', async () => {
        createAddress.mockResolvedValue({ success: true });
        const { onClose, onSaved, formApi } = setup(null);

        await formApi.handleSubmit();

        expect(createAddress).toHaveBeenCalledTimes(1);
        expect(updateAddress).not.toHaveBeenCalled();
        expect(onSaved).toHaveBeenCalledTimes(1);
        expect(onClose).toHaveBeenCalledTimes(1);
        expect(formApi.isSubmitting.value).toBe(false);
    });

    it('updates the existing address in edit mode', async () => {
        updateAddress.mockResolvedValue({ success: true });
        const { show, formApi } = setup(existingAddress);

        // The modal populates the form from the row when it opens.
        show.value = true;
        await nextTick();
        await nextTick();

        await formApi.handleSubmit();

        expect(updateAddress).toHaveBeenCalledWith(
            9,
            expect.objectContaining({ receiver_name: 'Budi' }),
        );
        expect(createAddress).not.toHaveBeenCalled();
    });

    it('shows the server error and stays open on failure result', async () => {
        createAddress.mockResolvedValue({
            success: false,
            error: 'Kode pos tidak valid',
        });
        const { onClose, onSaved, formApi } = setup(null);

        await formApi.handleSubmit();

        expect(formApi.errorMessage.value).toBe('Kode pos tidak valid');
        expect(onSaved).not.toHaveBeenCalled();
        expect(onClose).not.toHaveBeenCalled();
        expect(formApi.isSubmitting.value).toBe(false);
    });

    it('shows a generic message when the request throws', async () => {
        createAddress.mockRejectedValue(new Error('network down'));
        const { formApi } = setup(null);

        await formApi.handleSubmit();

        expect(formApi.errorMessage.value).toBe(
            'An unexpected error occurred.',
        );
        expect(formApi.isSubmitting.value).toBe(false);
    });

    it('close clears the error message', async () => {
        createAddress.mockResolvedValue({ success: false, error: 'Boom' });
        const { onClose, formApi } = setup(null);
        await formApi.handleSubmit();
        expect(formApi.errorMessage.value).toBe('Boom');

        formApi.close();

        expect(formApi.errorMessage.value).toBe('');
        expect(onClose).toHaveBeenCalledTimes(1);
    });
});
