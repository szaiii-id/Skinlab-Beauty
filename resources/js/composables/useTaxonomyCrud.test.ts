// @vitest-environment happy-dom
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { nextTick } from 'vue';
import { useTaxonomyCrud } from './useTaxonomyCrud';

const routerGet = vi.fn();
const routerDelete = vi.fn();
const swalFire = vi.fn();

vi.mock('@inertiajs/vue3', () => ({
    router: {
        get: (...args: unknown[]) => routerGet(...args),
        delete: (...args: unknown[]) => routerDelete(...args),
    },
    useForm: (initial: Record<string, unknown>) => {
        const form = {
            ...initial,
            errors: {},
            processing: false,
            reset: vi.fn(() => {
                Object.assign(form, initial);
            }),
            clearErrors: vi.fn(),
            put: vi.fn(),
            post: vi.fn(),
        };
        return form;
    },
}));

vi.mock('sweetalert2', () => ({
    default: { fire: (...args: unknown[]) => swalFire(...args) },
}));

const routes = {
    index: 'admin.categories.index',
    store: 'admin.categories.store',
    update: 'admin.categories.update',
    destroy: 'admin.categories.destroy',
};
const messages = {
    updated: 'updated',
    created: 'created',
    deleteTitle: 'Delete?',
    deleteText: 'sure?',
    deleted: 'deleted',
};

beforeEach(() => {
    vi.useFakeTimers();
    routerGet.mockClear();
    routerDelete.mockClear();
    swalFire.mockReset();
    (globalThis as Record<string, unknown>).route = vi.fn(
        (name: string, param?: unknown) =>
            `/${name}${param !== undefined ? `/${param}` : ''}`,
    );
});

afterEach(() => {
    vi.useRealTimers();
});

describe('useTaxonomyCrud', () => {
    it('debounces search into a router visit with preserveState', async () => {
        const { search } = useTaxonomyCrud(routes, messages, '');
        search.value = 'serum';
        await nextTick();
        vi.advanceTimersByTime(299);
        expect(routerGet).not.toHaveBeenCalled();

        vi.advanceTimersByTime(1);
        expect(routerGet).toHaveBeenCalledWith(
            '/admin.categories.index',
            { search: 'serum' },
            expect.objectContaining({ preserveState: true, replace: true }),
        );
    });

    it('openEditModal fills the form for editing', () => {
        const { form, isEditing, showModal, openEditModal } = useTaxonomyCrud(
            routes,
            messages,
            '',
        );

        openEditModal({ id: 42, name: 'Serum' });

        expect(isEditing.value).toBe(true);
        expect(showModal.value).toBe(true);
        expect(form.id).toBe(42);
        expect(form.name).toBe('Serum');
    });

    it('openCreateModal resets to create mode', () => {
        const { form, isEditing, openCreateModal, openEditModal } =
            useTaxonomyCrud(routes, messages, '');

        openEditModal({ id: 1, name: 'Lama' });
        openCreateModal();

        expect(isEditing.value).toBe(false);
        expect(form.name).toBe('');
    });

    it('deleteItem does not call router.delete when confirmation is cancelled', async () => {
        swalFire.mockResolvedValue({ isConfirmed: false });
        const { deleteItem } = useTaxonomyCrud(routes, messages, '');

        await deleteItem(7);

        expect(swalFire).toHaveBeenCalled();
        expect(routerDelete).not.toHaveBeenCalled();
    });

    it('deleteItem calls router.delete with the destroy route after confirmation', async () => {
        swalFire.mockResolvedValue({ isConfirmed: true });
        const { deleteItem } = useTaxonomyCrud(routes, messages, '');

        await deleteItem(7);

        expect(routerDelete).toHaveBeenCalledWith(
            '/admin.categories.destroy/7',
            expect.anything(),
        );
    });
});
