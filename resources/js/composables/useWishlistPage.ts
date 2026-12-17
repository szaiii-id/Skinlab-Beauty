import type { CartItemRow } from '@/lib/order-types';
import { router } from '@inertiajs/vue3';
import { AlertCircle, PackageCheck, PackageX } from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { computed, onMounted, onUnmounted, ref, type Component } from 'vue';

export interface WishlistStockStatus {
    label: string;
    color: string;
    bg: string;
    icon: Component;
    animate?: boolean;
}

/**
 * Paged visibility, helpers, and actions for the wishlist
 * page (pages/Wishlist/Index.vue): IntersectionObserver
 * paging, stock/discount derivations, remove (confirmed),
 * and move-to-cart.
 * Extracted verbatim from the page component; `getWishlist`
 * reads the current Inertia wishlist prop.
 */
export function useWishlistPage(
    getWishlist: () => Record<string, CartItemRow>,
) {
    const ITEMS_PER_PAGE = 6;
    const displayLimit = ref(ITEMS_PER_PAGE);
    const observerTarget = ref<HTMLElement | null>(null);
    let observer: IntersectionObserver | null = null;

    const allWishlistEntries = computed(() =>
        Object.values(getWishlist() || {}),
    );
    const visibleWishlist = computed(() =>
        allWishlistEntries.value.slice(0, displayLimit.value),
    );
    const hasMoreItems = computed(
        () => displayLimit.value < allWishlistEntries.value.length,
    );

    const loadMore = () => {
        if (hasMoreItems.value)
            setTimeout(() => {
                displayLimit.value += ITEMS_PER_PAGE;
            }, 300);
    };

    onMounted(() => {
        observer = new IntersectionObserver(
            (entries) => {
                if (entries[0].isIntersecting && hasMoreItems.value) loadMore();
            },
            { rootMargin: '100px' },
        );
        if (observerTarget.value) observer.observe(observerTarget.value);
    });
    onUnmounted(() => {
        if (observer) observer.disconnect();
    });

    const wishlistItemsCount = computed(() => allWishlistEntries.value.length);

    // --- HELPERS ---

    const getImageUrl = (path?: string | null) => {
        if (!path) return '/images/placeholder.svg';
        return path.startsWith('http') ? path : `/storage/${path}`;
    };

    const getDiscountPercent = (item: CartItemRow) => {
        const price = Number(item.price);
        const finalPrice = Number(item.final_price);
        if (!finalPrice || finalPrice === 0 || finalPrice >= price) return 0;
        return Math.round(((price - finalPrice) / price) * 100);
    };

    const getSavedAmount = (item: CartItemRow) => {
        const price = Number(item.price) || 0;
        const finalPrice = Number(item.final_price) || 0;
        if (finalPrice === 0 || finalPrice >= price) return 0;
        return price - finalPrice;
    };

    // Helper Stok
    const getStockStatus = (stock: number): WishlistStockStatus => {
        if (stock <= 0)
            return {
                label: 'Habis',
                color: 'text-gray-400',
                bg: 'bg-gray-100 border-gray-200',
                icon: PackageX,
            };
        if (stock < 5)
            return {
                label: `Tersisa ${stock} lagi`,
                color: 'text-amber-600',
                bg: 'bg-amber-50 border-amber-100',
                icon: AlertCircle,
                animate: true,
            };
        return {
            label: 'Tersedia',
            color: 'text-emerald-600',
            bg: 'bg-emerald-50 border-emerald-100',
            icon: PackageCheck,
        };
    };

    // --- ACTIONS ---
    const removeFromWishlist = (item: CartItemRow) => {
        Swal.fire({
            title: 'Hapus dari wishlist?',
            text: 'Item ini akan dihapus dari daftar wishlist.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-2xl',
                confirmButton:
                    'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                cancelButton:
                    'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
            },
        }).then((result) => {
            if (result.isConfirmed)
                router.delete(`/wishlist/${item.variant_id}`, {
                    preserveScroll: true,
                });
        });
    };

    const moveToCart = (item: CartItemRow) => {
        if (item.stock <= 0) return;
        router.post(
            `/wishlist/${item.variant_id}/move-to-cart`,
            {},
            {
                preserveScroll: true,
                onSuccess: () =>
                    Swal.fire({
                        icon: 'success',
                        title: 'Dipindahkan ke keranjang',
                        timer: 1500,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end',
                    }),
                onError: () =>
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal memindahkan',
                        text: 'Item tidak dapat dipindahkan. Stoknya mungkin baru saja habis — muat ulang halaman lalu coba lagi.',
                        confirmButtonText: 'Mengerti',
                    }),
            },
        );
    };

    return {
        observerTarget,
        visibleWishlist,
        hasMoreItems,
        wishlistItemsCount,
        getImageUrl,
        getDiscountPercent,
        getSavedAmount,
        getStockStatus,
        removeFromWishlist,
        moveToCart,
    };
}
