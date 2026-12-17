// @vitest-environment happy-dom
import type { CartItemRow } from '@/lib/order-types';
import { describe, expect, it, vi } from 'vitest';
import { useCartPage } from './useCartPage';

const routerGet = vi.fn((..._args: unknown[]) => {
    void _args;
});
const swalFire = vi.fn(async (..._args: unknown[]) => {
    void _args;
    return { isConfirmed: false };
});
let mockUser: { is_banned?: boolean } | null = { is_banned: false };

vi.mock('@inertiajs/vue3', () => ({
    router: {
        get: (...args: unknown[]) => routerGet(...args),
        patch: vi.fn(),
        delete: vi.fn(),
    },
    usePage: () => ({ props: { auth: { user: mockUser } } }),
}));

vi.mock('sweetalert2', () => ({
    default: { fire: (...args: unknown[]) => swalFire(...args) },
}));

function item(overrides: Partial<CartItemRow> = {}): CartItemRow {
    return {
        variant_id: 1,
        name: 'Produk',
        price: 100000,
        stock: 10,
        quantity: 2,
        ...overrides,
    };
}

describe('useCartPage totals & selection', () => {
    it('sums only selected items using final_price with price fallback', () => {
        const cart = {
            '1': item({
                variant_id: 1,
                price: 100000,
                final_price: 80000,
                quantity: 2,
            }),
            '2': item({ variant_id: 2, price: '50000', quantity: 1 }),
        };
        const { cartTotal, toggleSelectItem } = useCartPage(() => cart);

        // Both selected initially: 80000*2 + 50000*1.
        expect(cartTotal.value).toBe(210000);

        toggleSelectItem('2');
        expect(cartTotal.value).toBe(160000);
    });

    it('tracks all-selected state and toggles all', () => {
        const cart = { '1': item(), '2': item({ variant_id: 2 }) };
        const { isAllSelected, toggleSelectAll, selectedItemsCount } =
            useCartPage(() => cart);

        expect(isAllSelected.value).toBe(true);
        toggleSelectAll();
        expect(selectedItemsCount.value).toBe(0);
        expect(isAllSelected.value).toBe(false);

        toggleSelectAll();
        expect(selectedItemsCount.value).toBe(2);
        expect(isAllSelected.value).toBe(true);
    });

    it('empty cart is never "all selected"', () => {
        const { isAllSelected } = useCartPage(() => ({}));
        expect(isAllSelected.value).toBe(false);
    });
});

describe('useCartPage checkout guards', () => {
    it('blocks checkout for banned users without navigating', async () => {
        mockUser = { is_banned: true };
        routerGet.mockClear();
        swalFire.mockClear();

        const cart = { '1': item() };
        const { checkout } = useCartPage(() => cart);
        await checkout();

        expect(swalFire).toHaveBeenCalled();
        expect(routerGet).not.toHaveBeenCalled();
        mockUser = { is_banned: false };
    });

    it('warns when nothing is selected', async () => {
        routerGet.mockClear();
        swalFire.mockClear();

        const cart = { '1': item() };
        const { checkout, toggleSelectItem } = useCartPage(() => cart);
        toggleSelectItem('1');
        await checkout();

        expect(routerGet).not.toHaveBeenCalled();
        expect(swalFire).toHaveBeenCalledWith(
            expect.objectContaining({
                icon: 'info',
                title: 'Pilih item dulu',
                text: 'Pilih minimal 1 item untuk checkout.',
            }),
        );
    });

    it('navigates to checkout with selected ids and quantity map', async () => {
        routerGet.mockClear();

        const cart = {
            '7': item({ variant_id: 7, quantity: 3 }),
            '9': item({ variant_id: 9, quantity: 1 }),
        };
        const { checkout, toggleSelectItem } = useCartPage(() => cart);
        toggleSelectItem('9');
        await checkout();

        expect(routerGet).toHaveBeenCalledWith('/checkout', {
            items: ['7'],
            quantity: { '7': 3 },
            from_cart: true,
        });
    });
});
