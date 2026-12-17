// @vitest-environment happy-dom
import { mount } from '@vue/test-utils';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { defineComponent, h } from 'vue';
import { useAboutPage } from './useAboutPage';
import { useWishlistPage } from './useWishlistPage';

vi.mock('@inertiajs/vue3', () => ({
    router: { post: vi.fn(), delete: vi.fn() },
}));

vi.mock('sweetalert2', () => ({
    default: { fire: vi.fn(async () => ({ isConfirmed: true })) },
}));

describe('useWishlistPage helpers', () => {
    const { getStockStatus, getDiscountPercent, getSavedAmount } =
        useWishlistPage(() => ({}));

    it('classifies stock states at the thresholds', () => {
        expect(getStockStatus(0).label).toBe('Sold Out');
        expect(getStockStatus(4).label).toContain('Only 4 left');
        expect(getStockStatus(5).label).toBe('In Stock');
    });

    it('computes discount percent only when final price is lower', () => {
        const base = { variant_id: 1, name: 'X', stock: 1, quantity: 1 };
        expect(
            getDiscountPercent({ ...base, price: 100000, final_price: 75000 }),
        ).toBe(25);
        expect(
            getDiscountPercent({ ...base, price: 100000, final_price: 100000 }),
        ).toBe(0);
        expect(getDiscountPercent({ ...base, price: 100000 })).toBe(0);
        expect(
            getDiscountPercent({ ...base, price: 100000, final_price: 0 }),
        ).toBe(0);
    });

    it('computes saved amount and guards invalid prices', () => {
        const base = { variant_id: 1, name: 'X', stock: 1, quantity: 1 };
        expect(
            getSavedAmount({ ...base, price: 100000, final_price: 80000 }),
        ).toBe(20000);
        expect(
            getSavedAmount({ ...base, price: 100000, final_price: 100000 }),
        ).toBe(0);
        expect(getSavedAmount({ ...base, price: 0, final_price: 0 })).toBe(0);
    });
});

describe('useAboutPage counters', () => {
    beforeEach(() => {
        vi.useFakeTimers();
    });

    afterEach(() => {
        vi.useRealTimers();
        vi.restoreAllMocks();
    });

    it('animates counters to the values supplied by the controller', () => {
        let api!: ReturnType<typeof useAboutPage>;
        const Harness = defineComponent({
            setup() {
                api = useAboutPage({
                    products: 12,
                    customers: 340,
                    skin_analyses: 5,
                });

                return () => h('div');
            },
        });
        mount(Harness);

        expect(api.counters.value.products).toBe(0);

        vi.advanceTimersByTime(600);
        expect(api.counters.value.products).toBeGreaterThan(0);
        expect(api.counters.value.products).toBeLessThan(12);

        vi.advanceTimersByTime(1500);
        expect(api.counters.value).toEqual({
            products: 12,
            customers: 340,
            skin_analyses: 5,
        });
    });

    it('shows the final values immediately when motion is reduced', () => {
        vi.stubGlobal(
            'matchMedia',
            vi.fn(() => ({
                matches: true,
                addEventListener: vi.fn(),
                removeEventListener: vi.fn(),
            })),
        );

        let api!: ReturnType<typeof useAboutPage>;
        const Harness = defineComponent({
            setup() {
                api = useAboutPage({
                    products: 8,
                    customers: 21,
                    skin_analyses: 2,
                });

                return () => h('div');
            },
        });
        mount(Harness);

        expect(api.counters.value).toEqual({
            products: 8,
            customers: 21,
            skin_analyses: 2,
        });
    });
});
