// @vitest-environment happy-dom
import { mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vitest';
import Payment from './Payment.vue';

vi.mock('@inertiajs/vue3', () => ({
    Head: { template: '<div />' },
    Link: {
        props: ['href'],
        template: '<a :href="href"><slot /></a>',
    },
    router: { reload: vi.fn(), visit: vi.fn() },
}));

vi.mock('sweetalert2', () => ({
    default: { fire: vi.fn() },
}));

// The navbar layout pulls in Firebase messaging, which happy-dom cannot run.
vi.mock('@/layouts/app/AppNavbarLayout.vue', () => ({
    default: { template: '<div><slot /></div>' },
}));

const baseOrder = {
    id: 146,
    order_number: '#INV-2026-146',
    subtotal: 140000,
    shipping_cost: 10000,
    total_amount: 150000,
    payment_method: 'online_payment',
    payment_status: 'unpaid',
    order_status: 'pending',
    snap_token: 'snap-token-146',
    items_count: 2,
    created_at: '2026-12-16 10:00:00',
};

const FORBIDDEN = [
    'Midtrans',
    'gateway',
    'virtual account',
    'e-wallet',
    'Token pembayaran',
    'Payment failed',
];

describe('Checkout/Payment (bahasa sederhana)', () => {
    it.each(FORBIDDEN)('does not expose technical jargon: %s', (jargon) => {
        const wrapper = mount(Payment, {
            props: {
                order: baseOrder,
                midtrans_client_key: 'client-key',
                midtrans_snap_url: 'https://example.test/snap.js',
            },
        });

        expect(wrapper.text()).not.toContain(jargon);
    });

    it('offers online payment with the total amount', () => {
        const wrapper = mount(Payment, {
            props: {
                order: baseOrder,
                midtrans_client_key: 'client-key',
                midtrans_snap_url: 'https://example.test/snap.js',
            },
        });

        const text = wrapper.text();
        expect(text).toContain('Bayar online');
        expect(text).toContain('Selesaikan Pembayaran');
        expect(text).toContain('#INV-2026-146');
        expect(text).toContain('2 item');
        expect(text).toContain('Rp150.000');
    });

    it('shows a plain ready-message when the payment code is not ready', () => {
        const wrapper = mount(Payment, {
            props: {
                order: { ...baseOrder, snap_token: null },
                midtrans_client_key: 'client-key',
                midtrans_snap_url: 'https://example.test/snap.js',
            },
        });

        expect(wrapper.text()).toContain('Kode pembayaran belum siap');
        expect(
            wrapper
                .findAll('button')
                .some((b) => b.text().includes('Selesaikan')),
        ).toBe(false);
    });

    it('explains COD without any online-payment wording', () => {
        const wrapper = mount(Payment, {
            props: {
                order: {
                    ...baseOrder,
                    payment_method: 'cod',
                    snap_token: null,
                },
            },
        });

        const text = wrapper.text();
        expect(text).toContain('Bayar di tempat (COD)');
        expect(text).toContain('kepada kurir');
        expect(text).not.toContain('Bayar online');
    });

    it('shows the paid state and hides the zero-item artifact', () => {
        const wrapper = mount(Payment, {
            props: {
                order: {
                    ...baseOrder,
                    payment_status: 'paid',
                    snap_token: null,
                    items_count: 0,
                },
            },
        });

        const text = wrapper.text();
        expect(text).toContain('Pembayaran diterima');
        expect(text).not.toContain('0 item');
    });
});
