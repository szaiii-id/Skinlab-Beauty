// @vitest-environment happy-dom
import { mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vitest';
import ProductCard from './ProductCard.vue';

vi.mock('@inertiajs/vue3', () => ({
    Link: {
        props: ['href'],
        template: '<a :href="href"><slot /></a>',
    },
    usePage: () => ({ props: { auth: { user: null } } }),
}));

const baseProduct = {
    id: 1,
    slug: 'serum-contoh',
    name: 'Serum Vitamin C Brightening Wajah 20ml untuk analyzing kulit kusam',
    brand: { id: 1, name: 'SkinLab' },
    thumbnail: null,
    suitability_tags: [],
    tags: [],
    rating: 4.5,
    review_count: 12,
};

describe('ProductCard', () => {
    it('renders brand, name, struck price, final price, and discount badge', () => {
        const wrapper = mount(ProductCard, {
            props: {
                product: {
                    ...baseProduct,
                    variants: [
                        {
                            variant_id: 1,
                            price: 200000,
                            final_price: 150000,
                            discount_info: { type: 'percent', value: 25 },
                            stock: 3,
                            image_url: null,
                        },
                    ],
                },
            },
        });

        const text = wrapper.text();

        expect(text).toContain('SkinLab');
        expect(text).toContain('Serum Vitamin C Brightening');
        expect(text).toContain('Rp200.000');
        expect(text).toContain('Rp150.000');
        expect(text).toContain('-25%');
        expect(text).not.toContain('Sold Out');
    });

    it('marks zero-stock variants as sold out', () => {
        const wrapper = mount(ProductCard, {
            props: {
                product: {
                    ...baseProduct,
                    variants: [
                        {
                            variant_id: 1,
                            price: 100000,
                            stock: 0,
                            image_url: null,
                        },
                    ],
                },
            },
        });

        expect(wrapper.text()).toContain('Sold Out');
    });
});
