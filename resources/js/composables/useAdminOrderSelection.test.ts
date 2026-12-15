import { describe, expect, it } from 'vitest';
import { ref } from 'vue';
import {
    useAdminOrderSelection,
    type AdminOrderCandidate,
} from './useAdminOrderSelection';

const order = (
    id: number,
    status: string,
    tracking: string | null = null,
): AdminOrderCandidate => ({
    id,
    order_status: status,
    shipping_tracking_number: tracking,
});

function setup(orders: AdminOrderCandidate[]) {
    const page = ref({ data: orders });

    return useAdminOrderSelection(() => page.value);
}

describe('useAdminOrderSelection', () => {
    it('toggles individual orders and tracks select-all state', () => {
        const selection = setup([
            order(1, 'pending'),
            order(2, 'processing'),
            order(3, 'completed'),
        ]);

        selection.toggleSelectOrder(1);
        expect(selection.selectedOrders.value.has(1)).toBe(true);
        expect(selection.isSelectAllPage.value).toBe(false);

        selection.toggleSelectOrder(2);
        // Both selectable orders selected (completed never counts).
        expect(selection.isSelectAllPage.value).toBe(true);

        selection.toggleSelectOrder(1);
        expect(selection.isSelectAllPage.value).toBe(false);
        expect(selection.selectedOrders.value.has(1)).toBe(false);
    });

    it('select-all selects only non-final orders and clears on second toggle', () => {
        const selection = setup([
            order(1, 'pending'),
            order(2, 'cancelled'),
            order(3, 'canceled'),
            order(4, 'returned'),
            order(5, 'shipped'),
        ]);

        selection.toggleSelectAllPage();

        expect(Array.from(selection.selectedOrders.value).sort()).toEqual([
            1, 5,
        ]);
        expect(selection.isSelectAllPage.value).toBe(true);

        selection.toggleSelectAllPage();

        expect(selection.selectedOrders.value.size).toBe(0);
        expect(selection.isSelectAllPage.value).toBe(false);
    });

    it('classifies bulk-action eligibility per order', () => {
        const selection = setup([
            order(1, 'processing'),
            order(2, 'processing', 'KMR-2'),
            order(3, 'PICKUP_SCHEDULED', 'KMR-3'),
            order(4, 'schedule_pickup'),
            order(5, 'shipped'),
            order(6, 'pending'),
        ]);

        [1, 2, 3, 4, 5, 6].forEach((id) => selection.toggleSelectOrder(id));

        expect(selection.ordersForGetResi.value.map((o) => o.id)).toEqual([1]);
        expect(
            selection.ordersForSchedulePickup.value.map((o) => o.id),
        ).toEqual([2]);
        expect(selection.ordersForPrintLabels.value.map((o) => o.id)).toEqual([
            3,
        ]);
        expect(selection.ordersForMarkShipped.value.map((o) => o.id)).toEqual([
            3, 4,
        ]);
        expect(selection.ordersForMarkCompleted.value.map((o) => o.id)).toEqual(
            [5],
        );
        expect(selection.ordersForCancel.value.map((o) => o.id)).toEqual([
            1, 2, 3, 4, 5, 6,
        ]);
        expect(selection.canGetResi.value).toBe(true);
        expect(selection.canMarkCompleted.value).toBe(true);
    });

    it('clearSelection empties selection and select-all flag', () => {
        const selection = setup([order(1, 'pending')]);

        selection.toggleSelectAllPage();
        selection.clearSelection();

        expect(selection.selectedOrders.value.size).toBe(0);
        expect(selection.isSelectAllPage.value).toBe(false);
        expect(selection.canCancel.value).toBe(false);
    });

    it('handles an empty page without errors', () => {
        const selection = setup([]);

        selection.toggleSelectAllPage();
        selection.updateSelectAllState();

        expect(selection.selectedOrders.value.size).toBe(0);
        expect(selection.isSelectAllPage.value).toBe(false);
    });
});
