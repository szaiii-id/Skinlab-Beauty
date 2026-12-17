// @vitest-environment happy-dom
import type { CustomerOrderRow } from '@/lib/order-types';
import { mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vitest';
import CustomerOrderCard from './CustomerOrderCard.vue';

vi.mock('@inertiajs/vue3', () => ({
    Link: {
        props: ['href'],
        template: '<a :href="href"><slot /></a>',
    },
}));

function completedOrder(): CustomerOrderRow {
    return {
        id: 10,
        order_number: 'ORD-TEST-1',
        order_status: 'completed',
        payment_status: 'paid',
        total_amount: 160000,
        subtotal: 150000,
        shipping_cost: 10000,
        discount_amount: 0,
        created_at: '2026-12-15T10:00:00',
        payment_method: 'cod',
        items: [
            {
                id: 1,
                product_name: 'Serum Uji',
                variant_name: '30ml',
                quantity: 1,
                price: 150000,
                subtotal: 150000,
                product_id: 5,
            } as CustomerOrderRow['items'][number],
        ],
        user: { id: 1, name: 'Pembeli', email: 'pembeli@example.test' },
    } as unknown as CustomerOrderRow;
}

describe('CustomerOrderCard', () => {
    it('renders order number, items and total', () => {
        const wrapper = mount(CustomerOrderCard, {
            props: { order: completedOrder() },
        });

        expect(wrapper.text()).toContain('ORD-TEST-1');
        expect(wrapper.text()).toContain('Serum Uji');
        expect(wrapper.text()).toContain('Rp160.000');
    });

    it('emits review with the item and order id from Ulasan Produk', async () => {
        const order = completedOrder();
        const wrapper = mount(CustomerOrderCard, { props: { order } });

        const button = wrapper
            .findAll('button')
            .find((b) => b.text().includes('Ulasan Produk'));
        expect(button).toBeDefined();
        await button!.trigger('click');

        const events = wrapper.emitted('review');
        expect(events).toHaveLength(1);
        expect(events![0][0]).toMatchObject({ product_name: 'Serum Uji' });
        expect(events![0][1]).toBe(10);
    });

    it('emits return with the order from Ajukan Pengembalian', async () => {
        const order = completedOrder();
        const wrapper = mount(CustomerOrderCard, { props: { order } });

        const button = wrapper
            .findAll('button')
            .find((b) => b.text().includes('Ajukan Pengembalian'));
        expect(button).toBeDefined();
        await button!.trigger('click');

        expect(wrapper.emitted('return')?.[0][0]).toMatchObject({ id: 10 });
    });

    it('offers payment action for unpaid orders with a snap token', () => {
        const order = {
            ...completedOrder(),
            order_status: 'pending',
            payment_status: 'unpaid',
            snap_token: 'snap-token-123',
        } as unknown as CustomerOrderRow;

        const wrapper = mount(CustomerOrderCard, { props: { order } });

        const button = wrapper
            .findAll('button')
            .find((b) => /bayar/i.test(b.text()));
        expect(button).toBeDefined();
    });
});
