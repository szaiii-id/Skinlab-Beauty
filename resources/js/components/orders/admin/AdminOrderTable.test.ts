// @vitest-environment happy-dom
import { mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vitest';
import AdminOrderTable from './AdminOrderTable.vue';

vi.mock('@inertiajs/vue3', () => ({
    Link: {
        props: ['href'],
        template: '<a :href="href"><slot /></a>',
    },
}));

const orders = {
    data: [
        {
            id: 145,
            order_number: 'INV-2026-001',
            order_status: 'processing',
            payment_status: 'unpaid',
            total_amount: 250000,
            created_at: '2026-12-16 10:00:00',
            shipping_tracking_number: null,
            user: { id: 2, name: 'Sari Dewi', email: 'sari@example.test' },
        },
    ],
    links: [],
};

const global = {
    mocks: {
        route: (name: string, id?: number) =>
            name === 'admin.orders.show' ? `/skinlab-center/orders/${id}` : '/',
    },
};

const baseProps = {
    orders,
    selectedOrders: new Set<number>(),
    isSelectAllPage: false,
    canSelectOrder: () => true,
};

describe('AdminOrderTable', () => {
    it('uses the responsive card layout with a label on every cell', () => {
        const wrapper = mount(AdminOrderTable, { props: baseProps, global });

        const table = wrapper.find('table');
        expect(table.classes()).toContain('responsive-table');

        const cells = wrapper.findAll('tbody td');
        expect(cells.length).toBeGreaterThan(0);
        cells.forEach((cell) => {
            expect(cell.attributes('data-label')).toBeTruthy();
        });
    });

    it('renders Indonesian status and payment labels with a nowrap order number', () => {
        const wrapper = mount(AdminOrderTable, { props: baseProps, global });
        const text = wrapper.text();

        expect(text).toContain('INV-2026-001');
        expect(text).toContain('Diproses');
        expect(text).toContain('Belum dibayar');
        expect(wrapper.html()).toContain('whitespace-nowrap');
    });

    it('does not ship emoji as iconography', () => {
        const wrapper = mount(AdminOrderTable, { props: baseProps, global });

        expect(wrapper.text()).not.toMatch(
            /[\u{1F300}-\u{1FAFF}\u{2600}-\u{27BF}\u{2B00}-\u{2BFF}\u{FE0F}]/u,
        );
    });

    it('shows a helpful empty state with a reset action when filters match nothing', () => {
        const wrapper = mount(AdminOrderTable, {
            props: {
                ...baseProps,
                orders: { data: [], links: [] },
            },
            global,
        });

        expect(wrapper.text()).toContain('Tidak ada pesanan');
        expect(wrapper.text()).toContain('Atur ulang filter');
    });
});
