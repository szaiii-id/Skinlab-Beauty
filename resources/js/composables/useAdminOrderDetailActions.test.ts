// @vitest-environment happy-dom
import { router } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { ref } from 'vue';
import {
    useAdminOrderDetailActions,
    type AdminOrderDetail,
} from './useAdminOrderDetailActions';

vi.mock('@inertiajs/vue3', () => ({
    router: {
        post: vi.fn(),
        put: vi.fn(),
        reload: vi.fn(),
    },
    useForm: (data: Record<string, unknown>) => ({
        ...data,
        processing: false,
        post: vi.fn(),
        put: vi.fn(),
    }),
}));

vi.mock('sweetalert2', () => ({
    default: {
        fire: vi.fn(async () => ({ isConfirmed: true })),
    },
}));

const order = (
    overrides: Partial<AdminOrderDetail> = {},
): AdminOrderDetail => ({
    id: 7,
    order_number: 'ORD-7',
    order_status: 'processing',
    shipping_tracking_number: null,
    shipping_courier: 'jne - REG',
    resi_number: null,
    ...overrides,
});

function setup(overrides: Partial<AdminOrderDetail> = {}) {
    const current = ref(order(overrides));

    return useAdminOrderDetailActions(() => current.value);
}

beforeEach(() => {
    vi.clearAllMocks();
    vi.stubGlobal(
        'route',
        (name: string, id?: number) => `/${name}/${id ?? ''}`,
    );
    window.open = vi.fn();
});

describe('permission matrix', () => {
    it('processing without tracking can do nothing but book', () => {
        const actions = setup();

        expect(actions.canPrintLabel.value).toBe(false);
        expect(actions.canMarkAsShipped.value).toBe(false);
        expect(actions.canMarkAsCompleted.value).toBe(false);
        expect(actions.isPickupScheduled.value).toBe(false);
    });

    it('pickup_scheduled spellings unlock print and shipped', () => {
        for (const status of [
            'pickup_scheduled',
            'PICKUP_SCHEDULED',
            'schedule_pickup',
        ]) {
            const actions = setup({
                order_status: status,
                shipping_tracking_number: 'KMR-1',
            });

            expect(actions.normalizedStatus.value).toBe('pickup_scheduled');
            expect(actions.canPrintLabel.value).toBe(true);
            expect(actions.canMarkAsShipped.value).toBe(true);
            expect(actions.isPickupScheduled.value).toBe(true);
        }
    });

    it('shipped unlocks print and complete; completed keeps print', () => {
        const shipped = setup({
            order_status: 'shipped',
            shipping_tracking_number: 'KMR-1',
        });
        expect(shipped.canPrintLabel.value).toBe(true);
        expect(shipped.canMarkAsCompleted.value).toBe(true);

        const completed = setup({
            order_status: 'completed',
            shipping_tracking_number: 'KMR-1',
        });
        expect(completed.canPrintLabel.value).toBe(true);
        expect(completed.canMarkAsShipped.value).toBe(false);
    });

    it('print requires a tracking number even when shipped', () => {
        const actions = setup({ order_status: 'shipped' });

        expect(actions.canPrintLabel.value).toBe(false);
    });
});

describe('actions', () => {
    it('printLabel warns and does not open a tab when not allowed', () => {
        const actions = setup();

        actions.printLabel();

        expect(Swal.fire).toHaveBeenCalledWith(
            expect.objectContaining({ title: 'Label belum bisa dicetak' }),
        );
        expect(window.open).not.toHaveBeenCalled();
    });

    it('printLabel opens the label route when allowed', () => {
        const actions = setup({
            order_status: 'pickup_scheduled',
            shipping_tracking_number: 'KMR-1',
        });

        actions.printLabel();

        expect(window.open).toHaveBeenCalledWith(
            '/admin.orders.label/7',
            '_blank',
        );
    });

    it('markAsCompleted warns instead of submitting when not shipped', () => {
        const actions = setup();

        actions.markAsCompleted();

        expect(Swal.fire).toHaveBeenCalledWith(
            expect.objectContaining({
                title: 'Pesanan belum bisa diselesaikan',
            }),
        );
        expect(actions.form.put).not.toHaveBeenCalled();
    });

    it('markAsCompleted submits completed status when shipped', async () => {
        const actions = setup({ order_status: 'shipped' });

        actions.markAsCompleted();
        // Swal.fire mock resolves { isConfirmed: true } synchronously queued.
        await Promise.resolve();
        await Promise.resolve();

        expect(actions.form.put).toHaveBeenCalledWith(
            '/admin.orders.update/7',
            expect.anything(),
        );
        expect(actions.form.order_status).toBe('completed');
    });

    it('requestBooking posts to the book endpoint after confirmation', async () => {
        const actions = setup();

        actions.requestBooking();
        await Promise.resolve();
        await Promise.resolve();

        expect(router.post).toHaveBeenCalledWith(
            '/admin.orders.book/7',
            {},
            expect.anything(),
        );
    });

    it('submitSchedule refuses without a tracking number', () => {
        const actions = setup();

        actions.submitSchedule();

        expect(Swal.fire).toHaveBeenCalledWith(
            expect.objectContaining({ title: 'Nomor resi belum ada' }),
        );
        expect(actions.scheduleForm.post).not.toHaveBeenCalled();
    });
});
