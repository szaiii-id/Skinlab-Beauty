// @vitest-environment happy-dom
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { useRegions } from './useRegions';

const mockGet = vi.fn();

vi.mock('axios', () => ({
    default: {
        create: () => ({
            get: (...args: unknown[]) => mockGet(...args),
        }),
    },
}));

beforeEach(() => {
    mockGet.mockReset();
    vi.spyOn(console, 'error').mockImplementation(() => undefined);
});

describe('useRegions', () => {
    it('loads provinces and toggles loading', async () => {
        let resolveGet: ((value: unknown) => void) | undefined;
        mockGet.mockReturnValue(
            new Promise((resolve) => {
                resolveGet = resolve;
            }),
        );

        const regions = useRegions();
        const pending = regions.loadProvinces();
        expect(regions.loading.value).toBe(true);

        resolveGet?.({
            data: { data: [{ code: '31', name: 'DKI Jakarta' }] },
        });
        await pending;

        expect(mockGet).toHaveBeenCalledWith('/regions/provinces');
        expect(regions.provinces.value).toEqual([
            { code: '31', name: 'DKI Jakarta' },
        ]);
        expect(regions.loading.value).toBe(false);
        expect(regions.error.value).toBeNull();
    });

    it('surfaces the server error message on failure', async () => {
        mockGet.mockRejectedValue({
            response: { data: { message: 'Provinsi tidak ditemukan' } },
        });

        const regions = useRegions();
        await regions.loadProvinces();

        expect(regions.error.value).toBe('Provinsi tidak ditemukan');
        expect(regions.loading.value).toBe(false);
        expect(regions.provinces.value).toEqual([]);
    });

    it('falls back to a local message when the response has none', async () => {
        mockGet.mockRejectedValue(new Error('network down'));

        const regions = useRegions();
        await regions.loadCities('31');

        expect(regions.error.value).toBe('Gagal memuat kota');
    });

    it('empty province code clears cities without a request', async () => {
        const regions = useRegions();
        regions.cities.value = [{ code: '3171', name: 'Jakarta Selatan' }];

        await regions.loadCities('');

        expect(regions.cities.value).toEqual([]);
        expect(mockGet).not.toHaveBeenCalled();
    });

    it('loads cities for a province and districts for a city', async () => {
        mockGet
            .mockResolvedValueOnce({
                data: { data: [{ code: '3171', name: 'Jakarta Selatan' }] },
            })
            .mockResolvedValueOnce({
                data: { data: [{ code: '3171010', name: 'Kebayoran Baru' }] },
            });

        const regions = useRegions();
        await regions.loadCities('31');
        await regions.loadDistricts('3171');

        expect(mockGet).toHaveBeenCalledWith('/regions/cities/31');
        expect(mockGet).toHaveBeenCalledWith('/regions/districts/3171');
        expect(regions.cities.value).toEqual([
            { code: '3171', name: 'Jakarta Selatan' },
        ]);
        expect(regions.districts.value).toEqual([
            { code: '3171010', name: 'Kebayoran Baru' },
        ]);
    });

    it('empty city code clears districts without a request', async () => {
        const regions = useRegions();
        regions.districts.value = [{ code: '3171010', name: 'Kebayoran Baru' }];

        await regions.loadDistricts('');

        expect(regions.districts.value).toEqual([]);
        expect(mockGet).not.toHaveBeenCalled();
    });
});
