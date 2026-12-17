// @vitest-environment happy-dom
import { mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vitest';
import DashboardStats from './DashboardStats.vue';

vi.mock('@inertiajs/vue3', () => ({
    Link: {
        props: ['href'],
        template: '<a :href="href"><slot /></a>',
    },
}));

const stats = {
    points: 1200,
    voucher_count: 2,
    skin_type: 'Berminyak',
    routine_progress: 60,
    routine_count: '3/5',
};

describe('DashboardStats', () => {
    it('renders one card per metric inside a real grid, not a carousel', () => {
        const wrapper = mount(DashboardStats, { props: { stats } });

        // The old implementation clipped the third card inside an overflow
        // carousel; the grid must be visible without horizontal scrolling.
        expect(wrapper.html()).toContain('grid-cols-1');
        expect(wrapper.html()).toContain('md:grid-cols-3');
        expect(wrapper.html()).not.toContain('min-w-[85%]');
        expect(wrapper.html()).not.toContain('snap-x');

        const text = wrapper.text();
        expect(text).toContain('Kondisi Kulit');
        expect(text).toContain('Berminyak');
        expect(text).toContain('Progres Hari Ini');
        expect(text).toContain('3/5');
        expect(text).toContain('Dompet Voucher');
        expect(text).toContain('2 voucher tersedia');
    });

    it('exposes the routine progress as an accessible progressbar', () => {
        const wrapper = mount(DashboardStats, { props: { stats } });

        const progressbar = wrapper.find('[role="progressbar"]');

        expect(progressbar.exists()).toBe(true);
        expect(progressbar.attributes('aria-valuenow')).toBe('60');
        expect(progressbar.attributes('aria-valuemin')).toBe('0');
        expect(progressbar.attributes('aria-valuemax')).toBe('100');
        expect(progressbar.attributes('aria-label')).toContain('Progres');
    });

    it('falls back to a clear empty state when no skin analysis exists', () => {
        const wrapper = mount(DashboardStats, {
            props: {
                stats: { ...stats, skin_type: null, routine_progress: 0 },
            },
        });

        const text = wrapper.text();
        expect(text).toContain('Belum dianalisis');
        expect(text).toContain('Mulai analisis');
        expect(text).toContain('0%');
    });
});
