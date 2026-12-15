import type { AdminCounts } from '@/lib/admin-types';
import { usePage } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';

/**
 * Role gating, shared admin counters, scroll persistence,
 * and active-route detection for AdminSidebar.
 * Extracted verbatim from components/Admin/AdminSidebar.vue.
 */
export function useAdminSidebar() {
    const page = usePage();

    // --- ROLE PERMISSION HELPER (BARU) ---
    // Fungsi ini mengecek apakah user yang login punya hak akses
    const userRole = computed(
        () =>
            (page.props.auth as { user?: { role?: string } | null } | undefined)
                ?.user?.role || '',
    );
    // Admin-only counters shared via Inertia (empty array for customers).
    const counts = computed<AdminCounts>(
        () =>
            (page.props.counts as AdminCounts | undefined) || {
                open_orders: 0,
                pending_returns: 0,
                pending_bans: 0,
                pending_reviews: 0,
            },
    );

    const can = (roles: string[]) => {
        return roles.includes(userRole.value);
    };
    // -------------------------------------

    // --- SCROLL PERSISTENCE ---
    const sidebarNav = ref<HTMLElement | null>(null);

    const handleScroll = () => {
        if (sidebarNav.value) {
            localStorage.setItem(
                'sidebarScrollPos',
                sidebarNav.value.scrollTop.toString(),
            );
        }
    };

    onMounted(() => {
        const savedPos = localStorage.getItem('sidebarScrollPos');
        if (sidebarNav.value && savedPos) {
            sidebarNav.value.scrollTop = parseInt(savedPos);
        }
    });
    // --------------------------

    // --- FUNGSI IS ACTIVE YANG REAKTIF ---
    const isActive = (routeName: string) => {
        try {
            return (
                route().current(routeName) || route().current(routeName + '*')
            );
        } catch {
            return false;
        }
    };

    return {
        userRole,
        counts,
        can,
        sidebarNav,
        handleScroll,
        isActive,
    };
}
