import { isFinalOrderStatus, normalizeOrderStatus } from '@/lib/order-status';
import { computed, ref } from 'vue';

export interface AdminOrderCandidate {
    id: number;
    order_status: string;
    shipping_tracking_number?: string | null;
}

interface PaginatorLike {
    data: AdminOrderCandidate[];
}

/**
 * Selection state and bulk-action eligibility for the admin order listing.
 *
 * Eligibility rules (which selected orders each bulk action applies to)
 * live here, next to their unit tests, instead of inside the page
 * component. The page passes a getter for the current paginator page.
 */
export function useAdminOrderSelection(
    getOrders: () => PaginatorLike | undefined,
) {
    const selectedOrders = ref(new Set<number>());
    const isSelectAllPage = ref(false);

    const pageOrders = computed(() => getOrders()?.data ?? []);

    const canSelectOrder = (order: AdminOrderCandidate): boolean =>
        !isFinalOrderStatus(order.order_status);

    const selectedOrderObjects = computed(() =>
        Array.from(selectedOrders.value)
            .map((id) => pageOrders.value.find((o) => o.id === id))
            .filter((order): order is AdminOrderCandidate => Boolean(order)),
    );

    // 1. Get order number: processing orders without a Komerce number.
    const ordersForGetResi = computed(() =>
        selectedOrderObjects.value.filter(
            (order) =>
                order.order_status === 'processing' &&
                !order.shipping_tracking_number,
        ),
    );

    // 2. Schedule pickup: processing orders that already have one.
    const ordersForSchedulePickup = computed(() =>
        selectedOrderObjects.value.filter(
            (order) =>
                order.order_status === 'processing' &&
                !!order.shipping_tracking_number,
        ),
    );

    // 3. Print labels: pickup-scheduled orders with a Komerce number.
    const ordersForPrintLabels = computed(() =>
        selectedOrderObjects.value.filter(
            (order) =>
                normalizeOrderStatus(order.order_status) ===
                    'pickup_scheduled' && !!order.shipping_tracking_number,
        ),
    );

    // 4. Mark shipped: pickup-scheduled orders (any spelling).
    const ordersForMarkShipped = computed(() =>
        selectedOrderObjects.value.filter(
            (order) =>
                normalizeOrderStatus(order.order_status) === 'pickup_scheduled',
        ),
    );

    // 5. Mark completed: shipped orders.
    const ordersForMarkCompleted = computed(() =>
        selectedOrderObjects.value.filter(
            (order) => order.order_status === 'shipped',
        ),
    );

    // 6. Cancel: everything not finished. The raw list is preserved from
    // the original page logic pending the order-status enum (issue #5).
    const ordersForCancel = computed(() =>
        selectedOrderObjects.value.filter(
            (order) =>
                !['completed', 'cancelled', 'returned'].includes(
                    order.order_status,
                ),
        ),
    );

    const toggleSelectOrder = (id: number) => {
        if (selectedOrders.value.has(id)) {
            selectedOrders.value.delete(id);
        } else {
            selectedOrders.value.add(id);
        }
        updateSelectAllState();
    };

    const toggleSelectAllPage = () => {
        if (isSelectAllPage.value) {
            selectedOrders.value.clear();
        } else {
            pageOrders.value.forEach((order) => {
                if (canSelectOrder(order)) {
                    selectedOrders.value.add(order.id);
                }
            });
        }
        isSelectAllPage.value = !isSelectAllPage.value;
    };

    const updateSelectAllState = () => {
        const selectable = pageOrders.value.filter(canSelectOrder);

        isSelectAllPage.value =
            selectable.length > 0 &&
            selectable.every((order) => selectedOrders.value.has(order.id));
    };

    const clearSelection = () => {
        selectedOrders.value.clear();
        isSelectAllPage.value = false;
    };

    return {
        selectedOrders,
        isSelectAllPage,
        canSelectOrder,
        selectedOrderObjects,
        ordersForGetResi,
        canGetResi: computed(() => ordersForGetResi.value.length > 0),
        ordersForSchedulePickup,
        canSchedulePickup: computed(
            () => ordersForSchedulePickup.value.length > 0,
        ),
        ordersForPrintLabels,
        canPrintLabels: computed(() => ordersForPrintLabels.value.length > 0),
        ordersForMarkShipped,
        canMarkShipped: computed(() => ordersForMarkShipped.value.length > 0),
        ordersForMarkCompleted,
        canMarkCompleted: computed(
            () => ordersForMarkCompleted.value.length > 0,
        ),
        ordersForCancel,
        canCancel: computed(() => ordersForCancel.value.length > 0),
        toggleSelectOrder,
        toggleSelectAllPage,
        updateSelectAllState,
        clearSelection,
    };
}
