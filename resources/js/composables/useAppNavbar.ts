import { requestPermission } from '@/firebase';
import type { CatalogBrandRef, CatalogCategoryRef } from '@/lib/catalog-types';
import type { OrderUser } from '@/lib/order-types';
import { usePage } from '@inertiajs/vue3';
import { computed, onMounted, ref, watch } from 'vue';

/**
 * Shared navbar state: shared Inertia props (categories,
 * brands, counters, current user), active-link detection,
 * and the mobile menu/accordion state that resets on route
 * change. Extracted verbatim from components/AppNavbar.vue;
 * includes the push-notification permission request import
 * side effect of the original component via onMounted in
 * the component itself.
 */
export function useAppNavbar() {
    const page = usePage();
    const categories = computed<CatalogCategoryRef[]>(
        () => (page.props.categories as CatalogCategoryRef[] | undefined) || [],
    );
    const brands = computed<CatalogBrandRef[]>(
        () => (page.props.brands as CatalogBrandRef[] | undefined) || [],
    );
    const cartCount = computed(
        () => (page.props.cartCount as number | undefined) || 0,
    );
    const user = computed(
        () =>
            (page.props.auth as { user?: OrderUser | null } | undefined)
                ?.user ?? null,
    );
    const pendingOrdersCount = computed(
        () => (page.props.pendingOrdersCount as number | undefined) || 0,
    );

    const wishlistCount = ref(
        (page.props.wishlistCount as number | undefined) || 0,
    );
    watch(
        () => page.props.wishlistCount,
        (newCount) => {
            wishlistCount.value = (newCount as number | undefined) || 0;
        },
    );

    onMounted(() => {
        requestPermission();
    });

    // Helper Active State
    const isActive = (url: string) =>
        page.url === url || page.url.startsWith(url);

    const accountHref = computed(() => (user.value ? '/dashboard' : '/login'));

    // State Mobile Menu (Drawer Kiri)
    const isMobileMenuOpen = ref(false);
    const isMobileCategoryOpen = ref(false);
    const isMobileBrandOpen = ref(false);

    // --- [LOGIC AUTO-CLOSE] ---
    // Memantau perubahan URL. Jika user pindah halaman (klik link apapun), menu akan tertutup.
    watch(
        () => page.url,
        () => {
            isMobileMenuOpen.value = false;
            // Reset accordion juga agar rapi saat dibuka kembali
            isMobileCategoryOpen.value = false;
            isMobileBrandOpen.value = false;
        },
    );

    return {
        page,
        categories,
        brands,
        cartCount,
        user,
        pendingOrdersCount,
        wishlistCount,
        isActive,
        accountHref,
        isMobileMenuOpen,
        isMobileCategoryOpen,
        isMobileBrandOpen,
    };
}
