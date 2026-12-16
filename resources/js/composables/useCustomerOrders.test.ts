// @vitest-environment happy-dom
import type { CustomerOrderRow, OrderItemRow } from '@/lib/order-types';
import { mount } from '@vue/test-utils';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { defineComponent, h, nextTick, ref } from 'vue';
import type { CustomerOrdersPaginator } from './useCustomerOrders';
import { useCustomerOrders } from './useCustomerOrders';

const routerGet = vi.fn();
const routerPost = vi.fn();
const routerReload = vi.fn();
const axiosGet = vi.fn();
const swalFire = vi.fn();

vi.mock('@inertiajs/vue3', () => ({
    router: {
        get: (...args: unknown[]) => routerGet(...args),
        post: (...args: unknown[]) => routerPost(...args),
        reload: (...args: unknown[]) => routerReload(...args),
    },
}));

vi.mock('axios', () => ({
    default: {
        get: (...args: unknown[]) => axiosGet(...args),
    },
}));

vi.mock('sweetalert2', () => ({
    default: { fire: (...args: unknown[]) => swalFire(...args) },
}));

type RouterGetOptions = {
    onSuccess?: (page: { props: { orders: CustomerOrdersPaginator } }) => void;
    onFinish?: () => void;
};

let ioCallback: ((entries: { isIntersecting: boolean }[]) => void) | undefined;
let ioDisconnected = false;

class FakeIntersectionObserver {
    constructor(callback: (entries: { isIntersecting: boolean }[]) => void) {
        ioCallback = callback;
    }
    observe(): void {
        // no-op
    }
    unobserve(): void {
        // no-op
    }
    disconnect(): void {
        ioDisconnected = true;
    }
}

function orderFixture(
    overrides: Record<string, unknown> = {},
): CustomerOrderRow {
    return {
        id: 5,
        order_number: 'ORD-5',
        shipping_tracking_number: null,
        resi_number: null,
        items: [],
        ...overrides,
    } as unknown as CustomerOrderRow;
}

function paginator(
    data: CustomerOrderRow[],
    next: string | null,
): CustomerOrdersPaginator {
    return {
        data,
        links: { next },
    } as unknown as CustomerOrdersPaginator;
}

function setup(getOrders: () => CustomerOrdersPaginator) {
    return useCustomerOrders(getOrders);
}

function mountWithObserver(getOrders: () => CustomerOrdersPaginator) {
    let api!: ReturnType<typeof useCustomerOrders>;
    const Host = defineComponent({
        setup() {
            api = useCustomerOrders(getOrders);
            return () =>
                h('div', {
                    ref: api.observerTarget,
                    'data-testid': 'sentinel',
                });
        },
    });
    const wrapper = mount(Host);
    return { wrapper, api: () => api };
}

beforeEach(() => {
    routerGet.mockReset();
    routerPost.mockReset();
    routerReload.mockReset();
    axiosGet.mockReset();
    swalFire.mockReset();
    ioCallback = undefined;
    ioDisconnected = false;
    (globalThis as Record<string, unknown>).route = vi.fn(
        (name: string, param?: unknown) =>
            `/${name}${param !== undefined ? `/${param}` : ''}`,
    );
    vi.stubGlobal('IntersectionObserver', FakeIntersectionObserver);
    vi.spyOn(console, 'error').mockImplementation(() => undefined);
    delete (window as unknown as Record<string, unknown>).snap;
});

describe('useCustomerOrders initialization and sync', () => {
    it('initializes from the paginator and syncs when props change', async () => {
        const page = ref(paginator([orderFixture({ id: 1 })], 'page-2-url'));
        const api = setup(() => page.value);

        expect(api.allOrders.value).toHaveLength(1);
        expect(api.nextUrl.value).toBe('page-2-url');
        expect(api.hasMorePages.value).toBe(true);

        page.value = paginator([orderFixture({ id: 9 })], null);
        await nextTick();

        expect(api.allOrders.value.map((o) => o.id)).toEqual([9]);
        expect(api.hasMorePages.value).toBe(false);
    });
});

describe('useCustomerOrders infinite scroll', () => {
    it('intersecting the sentinel loads and appends the next page once', () => {
        let captured: RouterGetOptions = {};
        routerGet.mockImplementation(
            (_url: unknown, _data: unknown, options: RouterGetOptions) => {
                captured = options;
            },
        );
        const { api } = mountWithObserver(() =>
            paginator([orderFixture({ id: 1 })], 'page-2-url'),
        );

        ioCallback?.([{ isIntersecting: true }]);

        expect(routerGet).toHaveBeenCalledWith(
            'page-2-url',
            {},
            expect.objectContaining({
                preserveState: true,
                only: ['orders'],
            }),
        );
        expect(api().isLoading.value).toBe(true);

        // Guard: a second intersection while loading must not re-request.
        ioCallback?.([{ isIntersecting: true }]);
        expect(routerGet).toHaveBeenCalledTimes(1);

        captured.onSuccess?.({
            props: { orders: paginator([orderFixture({ id: 2 })], null) },
        });
        captured.onFinish?.();

        expect(api().allOrders.value.map((o) => o.id)).toEqual([1, 2]);
        expect(api().nextUrl.value).toBeNull();
        expect(api().isLoading.value).toBe(false);
    });

    it('does not load when the sentinel is absent or no next page exists', () => {
        mountWithObserver(() => paginator([orderFixture()], null));

        ioCallback?.([{ isIntersecting: true }]);
        ioCallback?.([{ isIntersecting: false }]);

        expect(routerGet).not.toHaveBeenCalled();
    });

    it('disconnects the observer on unmount', () => {
        const { wrapper } = mountWithObserver(() =>
            paginator([orderFixture()], 'page-2-url'),
        );

        wrapper.unmount();

        expect(ioDisconnected).toBe(true);
    });
});

describe('useCustomerOrders actions', () => {
    it('filterStatus navigates with the status query', () => {
        const api = setup(() => paginator([], null));

        api.filterStatus('shipped');

        expect(routerGet).toHaveBeenCalledWith(
            '/orders.index',
            { status: 'shipped' },
            { preserveState: true },
        );
    });

    it('openCancel/openReturn select the order and open their modal', () => {
        const api = setup(() => paginator([], null));
        const order = orderFixture({ id: 3 });

        api.openCancel(order);
        expect(api.selectedOrder.value).toEqual(order);
        expect(api.showCancelModal.value).toBe(true);

        api.openReturn(order);
        expect(api.showReturnModal.value).toBe(true);
    });

    it('openTracking without any resi number does nothing', async () => {
        const api = setup(() => paginator([], null));

        await api.openTracking(orderFixture());

        expect(axiosGet).not.toHaveBeenCalled();
        expect(api.showTrackingModal.value).toBe(false);
    });

    it('openTracking falls back to resi_number and shows the result', async () => {
        axiosGet.mockResolvedValue({
            data: { data: { status: 'delivered' } },
        });
        const api = setup(() => paginator([], null));

        await api.openTracking(orderFixture({ id: 5, resi_number: 'RESI-1' }));

        expect(axiosGet).toHaveBeenCalledWith('/api/orders/5/track');
        expect(api.showTrackingModal.value).toBe(true);
        expect(api.trackingData.value).toEqual({ status: 'delivered' });
        expect(api.isLoadingTrack.value).toBe(false);
    });

    it('openTracking failure shows the human error state', async () => {
        axiosGet.mockRejectedValue(new Error('boom'));
        const api = setup(() => paginator([], null));

        await api.openTracking(
            orderFixture({ id: 5, shipping_tracking_number: 'RESI-2' }),
        );

        expect(api.trackingData.value).toEqual({
            error: 'Failed to load tracking data.',
        });
        expect(api.isLoadingTrack.value).toBe(false);
    });

    it('openReview resolves product id through the fallback chain', () => {
        const api = setup(() => paginator([], null));

        const withVariant = {
            product_id: 41,
            product_name: 'Serum',
            product_variant: {
                product_id: 42,
                product: { image_url: 'img.webp' },
            },
        } as unknown as OrderItemRow;
        api.openReview(withVariant, 5);
        expect(api.reviewData.value).toEqual({
            product: { id: 42, name: 'Serum', image: 'img.webp' },
            orderId: 5,
        });
        expect(api.showReviewModal.value).toBe(true);

        const bare = {
            product_name: 'Cream',
        } as unknown as OrderItemRow;
        api.openReview(bare, 6);
        expect(api.reviewData.value.product?.id).toBe(0);
    });

    it('payNow is a no-op without snap or token, and opens snap otherwise', () => {
        const api = setup(() => paginator([], null));

        api.payNow('tok');
        expect(routerReload).not.toHaveBeenCalled();

        const pay = vi.fn();
        (window as unknown as Record<string, unknown>).snap = { pay };
        api.payNow(null);
        expect(pay).not.toHaveBeenCalled();

        api.payNow('tok');
        expect(pay).toHaveBeenCalledWith(
            'tok',
            expect.objectContaining({
                onSuccess: expect.any(Function),
            }),
        );
    });

    it('confirmReceived posts only after confirmation', async () => {
        const api = setup(() => paginator([], null));
        const order = orderFixture({ id: 5 });

        swalFire.mockResolvedValue({ isConfirmed: false });
        api.confirmReceived(order);
        await nextTick();
        expect(routerPost).not.toHaveBeenCalled();

        let postOptions: { onSuccess?: () => void } = {};
        routerPost.mockImplementation(
            (
                _url: unknown,
                _data: unknown,
                options: { onSuccess?: () => void },
            ) => {
                postOptions = options;
            },
        );
        swalFire.mockResolvedValue({ isConfirmed: true });
        api.confirmReceived(order);
        await nextTick();

        expect(routerPost).toHaveBeenCalledWith(
            '/orders.complete/5',
            {},
            expect.anything(),
        );

        swalFire.mockClear();
        postOptions.onSuccess?.();
        expect(swalFire).toHaveBeenCalledWith(
            expect.objectContaining({
                icon: 'success',
                title: 'Berhasil',
                text: 'Pesanan ditandai selesai.',
            }),
        );
    });

    it('exposes the status tabs in order', () => {
        const api = setup(() => paginator([], null));

        expect(api.tabs.map((t) => t.id)).toEqual([
            'all',
            'pending',
            'processing',
            'shipped',
            'completed',
            'cancelled',
            'return_requested',
        ]);
    });
});
