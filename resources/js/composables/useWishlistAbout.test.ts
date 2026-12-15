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

    it('animates counters to their targets over the animation window', () => {
        let api!: ReturnType<typeof useAboutPage>;
        const Harness = defineComponent({
            setup() {
                api = useAboutPage();
                return () => h('div');
            },
        });
        mount(Harness);

        expect(api.counters.value.products).toBe(0);

        vi.advanceTimersByTime(1000);
        expect(api.counters.value.products).toBeGreaterThan(0);
        expect(api.counters.value.products).toBeLessThan(150);

        vi.advanceTimersByTime(1500);
        expect(api.counters.value.products).toBe(150);
        expect(api.counters.value.customers).toBe(10000);
        expect(api.counters.value.years).toBe(2);
    });
});
