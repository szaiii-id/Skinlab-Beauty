// @vitest-environment happy-dom
import type { AdminProductEdit } from '@/lib/catalog-types';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { useProductForm } from './useProductForm';

const postMock = vi.fn();
const visitMock = vi.fn();
const swalFire = vi.fn(async (..._args: unknown[]) => {
    void _args;
    return { isConfirmed: true };
});

vi.mock('@inertiajs/vue3', () => ({
    useForm: (initial: Record<string, unknown>) => ({
        ...initial,
        errors: {},
        processing: false,
        post: postMock,
    }),
    router: {
        visit: (...args: unknown[]) => visitMock(...args),
    },
}));

vi.mock('sweetalert2', () => ({
    default: { fire: (...args: unknown[]) => swalFire(...args) },
}));

const editProduct: AdminProductEdit = {
    id: 7,
    name: 'Serum',
    description: 'desc',
    brand_id: 1,
    category_id: 2,
    thumbnail: null,
    suitability_tags: ['dry'],
    variants: [
        {
            variant_id: 11,
            volume: '50ml',
            price: 100000,
            stock: 5,
            image_url: null,
        },
        {
            variant_id: 12,
            volume: '100 gram',
            price: 180000,
            stock: 3,
            image_url: null,
        },
        { variant_id: 13, volume: '', price: 1, stock: 1, image_url: null },
        { variant_id: 14, volume: 'abc', price: 1, stock: 1, image_url: null },
    ],
};

beforeEach(() => {
    postMock.mockClear();
    visitMock.mockClear();
    swalFire.mockClear();
    (globalThis as Record<string, unknown>).route = vi.fn(
        (name: string, param?: unknown) =>
            `/${name}${param !== undefined ? `/${param}` : ''}`,
    );
    URL.createObjectURL = vi.fn(() => 'blob:fake-preview');
});

describe('useProductForm initialization', () => {
    it('create mode starts with post method and one default variant row', () => {
        const { isEditing, form } = useProductForm(null);

        expect(isEditing).toBe(false);
        expect(form._method).toBe('post');
        expect(form.id).toBeNull();
        expect(form.variants).toHaveLength(1);
        expect(form.variants[0].volume_val).toBe('');
        expect(form.variants[0].volume_unit).toBe('ml');
    });

    it('edit mode splits stored volumes into value and unit', () => {
        const { isEditing, form } = useProductForm(editProduct);

        expect(isEditing).toBe(true);
        expect(form._method).toBe('put');
        expect(form.id).toBe(7);
        expect(form.variants[0].volume_val).toBe('50');
        expect(form.variants[0].volume_unit).toBe('ml');
        expect(form.variants[1].volume_val).toBe('100');
        expect(form.variants[1].volume_unit).toBe('gram');
        expect(form.variants[2].volume_val).toBe('');
        expect(form.variants[2].volume_unit).toBe('ml');
        // Non-numeric volumes fall back to the raw string as the value.
        expect(form.variants[3].volume_val).toBe('abc');
        expect(form.variants[3].volume_unit).toBe('ml');
    });
});

describe('useProductForm variant rows', () => {
    it('addVariant appends a default row and removeVariant removes it', () => {
        const { form, addVariant, removeVariant } = useProductForm(null);

        addVariant();
        expect(form.variants).toHaveLength(2);
        expect(form.variants[1].volume_unit).toBe('ml');

        removeVariant(0);
        expect(form.variants).toHaveLength(1);
    });

    it('refuses to remove the last remaining variant', () => {
        const { form, removeVariant } = useProductForm(null);

        removeVariant(0);

        expect(form.variants).toHaveLength(1);
        expect(swalFire).toHaveBeenCalledWith(
            expect.objectContaining({ icon: 'warning' }),
        );
    });

    it('handleVariantImage stores the file and a preview URL', () => {
        const { form, handleVariantImage } = useProductForm(null);
        const file = new File(['x'], 'variant.png', { type: 'image/png' });
        const event = {
            target: { files: [file] },
        } as unknown as Event;

        handleVariantImage(0, event);

        expect(form.variants[0].image_file).toBe(file);
        expect(form.variants[0].preview).toBe('blob:fake-preview');
    });
});

describe('useProductForm submit', () => {
    it('merges volume value and unit before posting to the update route', () => {
        const { form, submit } = useProductForm(editProduct);
        form.variants[0].volume_val = '75';
        form.variants[0].volume_unit = 'ml';

        submit();

        expect(form.variants[0].volume).toBe('75ml');
        expect(postMock).toHaveBeenCalledWith(
            '/admin.products.update/7',
            expect.objectContaining({ forceFormData: true }),
        );
    });

    it('posts to the store route in create mode', () => {
        const { form, submit } = useProductForm(null);
        form.variants[0].volume_val = '30';
        form.variants[0].volume_unit = 'ml';

        submit();

        expect(form.variants[0].volume).toBe('30ml');
        expect(postMock).toHaveBeenCalledWith(
            '/admin.products.store',
            expect.objectContaining({ forceFormData: true }),
        );
    });
});
