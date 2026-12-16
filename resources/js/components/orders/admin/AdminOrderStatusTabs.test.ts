// @vitest-environment happy-dom
import { mount } from '@vue/test-utils';
import { describe, expect, it } from 'vitest';
import { defineComponent, h } from 'vue';
import AdminOrderStatusTabs from './AdminOrderStatusTabs.vue';

const Icon = defineComponent({
    name: 'StubIcon',
    setup: () => () => h('svg', { 'data-stub-icon': '' }),
});

const tabs = [
    { id: 'all', label: 'Semua', icon: Icon },
    { id: 'pending', label: 'Menunggu', icon: Icon },
    { id: 'processing', label: 'Diproses', icon: Icon },
];

describe('AdminOrderStatusTabs', () => {
    it('renders every status as a tab inside a scrollable control', () => {
        const wrapper = mount(AdminOrderStatusTabs, {
            props: { tabs, modelValue: 'all', counts: { pending: 4 } },
        });

        expect(wrapper.find('[role="tablist"]').exists()).toBe(true);
        expect(wrapper.classes().join(' ')).toContain('overflow-x-auto');
        expect(wrapper.findAll('[role="tab"]')).toHaveLength(3);
        expect(wrapper.text()).toContain('Semua');
        expect(wrapper.text()).toContain('Menunggu');
    });

    it('marks only the active tab and exposes counts for actionable statuses', () => {
        const wrapper = mount(AdminOrderStatusTabs, {
            props: { tabs, modelValue: 'pending', counts: { pending: 4 } },
        });

        const [all, pending, processing] = wrapper.findAll('[role="tab"]');

        expect(all.attributes('aria-selected')).toBe('false');
        expect(pending.attributes('aria-selected')).toBe('true');
        expect(processing.attributes('aria-selected')).toBe('false');
        expect(pending.text()).toContain('4');
        expect(all.text()).not.toContain('4');
    });

    it('updates the model when a tab is clicked', async () => {
        const wrapper = mount(AdminOrderStatusTabs, {
            props: { tabs, modelValue: 'all', counts: {} },
        });

        await wrapper.findAll('[role="tab"]')[2].trigger('click');

        expect(wrapper.emitted('update:modelValue')?.at(-1)).toEqual([
            'processing',
        ]);
    });
});
