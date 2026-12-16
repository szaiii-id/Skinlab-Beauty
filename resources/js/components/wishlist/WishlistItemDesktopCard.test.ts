// @vitest-environment happy-dom
import type { CartItemRow } from '@/lib/order-types';
import { mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vitest';
import WishlistItemDesktopCard from './WishlistItemDesktopCard.vue';

vi.mock('@inertiajs/vue3', () => ({
    Link: {
        props: ['href'],
        template: '<a :href="href"><slot /></a>',
    },
    router: { get: vi.fn() },
}));

const helpers = {
    getImageUrl: () => '/img.jpg',
    getStockStatus: (stock: number) =>
        stock > 0
            ? { label: 'Tersedia', color: '', bg: '', icon: () => null }
            : { label: 'Habis', color: '', bg: '', icon: () => null },
    getDiscountPercent: () => 0,
    getSavedAmount: () => 0,
};

function item(overrides: Partial<CartItemRow> = {}): CartItemRow {
    return {
        variant_id: 7,
        product_id: 3,
        product_slug: 'serum-uji',
        name: 'Serum Uji',
        volume: '30ml',
        price: 100000,
        stock: 5,
        quantity: 1,
        ...overrides,
    };
}

describe('WishlistItemDesktopCard', () => {
    it('renders name, price and emits move-to-cart', async () => {
        const wrapper = mount(WishlistItemDesktopCard, {
            props: { item: item(), ...helpers },
        });

        expect(wrapper.text()).toContain('Serum Uji');
        expect(wrapper.text()).toContain('Rp100.000');

        const moveButton = wrapper
            .findAll('button')
            .find((b) => /pindah ke keranjang/i.test(b.text()));
        expect(moveButton).toBeDefined();
        await moveButton!.trigger('click');

        expect(wrapper.emitted('move-to-cart')?.[0][0]).toMatchObject({
            variant_id: 7,
        });
    });

    it('emits remove when the trash action is clicked', async () => {
        const wrapper = mount(WishlistItemDesktopCard, {
            props: { item: item(), ...helpers },
        });

        const buttons = wrapper.findAll('button');
        // Trash trigger is the last icon-only button with a trash svg.
        const trash = buttons[buttons.length - 1];
        await trash.trigger('click');

        expect(wrapper.emitted('remove')?.[0][0]).toMatchObject({
            variant_id: 7,
        });
    });

    it('shows sold-out state and disables move-to-cart when stock is zero', () => {
        const wrapper = mount(WishlistItemDesktopCard, {
            props: { item: item({ stock: 0 }), ...helpers },
        });

        expect(wrapper.text()).toContain('Habis');
        const moveButton = wrapper
            .findAll('button')
            .find((b) => /pindah ke keranjang/i.test(b.text()));
        expect(moveButton).toBeDefined();
        expect((moveButton!.element as HTMLButtonElement).disabled).toBe(true);
    });
});
