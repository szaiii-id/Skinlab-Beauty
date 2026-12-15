// @vitest-environment happy-dom
import { mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vitest';
import PaginationLinks from './PaginationLinks.vue';

vi.mock('@inertiajs/vue3', () => ({
    Link: {
        props: ['href'],
        template: '<a :href="href"><slot /></a>',
    },
}));

const links = [
    { url: null, label: '&laquo; Previous', active: false },
    { url: '/admin/products?page=1', label: '1', active: true },
    { url: '/admin/products?page=2', label: '2', active: false },
    { url: '/admin/products?page=3', label: 'Next &raquo;', active: false },
];

describe('PaginationLinks', () => {
    it('renders every link with href and applies state classes', () => {
        const wrapper = mount(PaginationLinks, {
            props: {
                links,
                activeClass: 'is-active',
                inactiveClass: 'is-idle',
                disabledClass: 'is-disabled',
            },
        });

        const anchors = wrapper.findAll('a');

        expect(anchors).toHaveLength(4);
        expect(anchors[0].attributes('href')).toBe('#');
        expect(anchors[0].classes()).toContain('is-disabled');
        expect(anchors[1].attributes('href')).toContain('page=1');
        expect(anchors[1].classes()).toContain('is-active');
        expect(anchors[2].classes()).toContain('is-idle');
        expect(wrapper.text()).toContain('Next');
    });
});
