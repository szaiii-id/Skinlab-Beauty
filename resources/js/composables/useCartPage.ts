import type { CartItemRow } from '@/lib/order-types';
import { router, usePage } from '@inertiajs/vue3';
import { AlertCircle, PackageCheck, PackageX } from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { computed, onMounted, onUnmounted, ref, type Component } from 'vue';

export interface CartStockStatus {
    label: string;
    color: string;
    bg: string;
    icon: Component;
    animate?: boolean;
}

/**
 * All state and actions for the cart page (pages/Cart/Index.vue):
 * paged visibility with an IntersectionObserver, selection,
 * totals, stock/discount helpers, quantity updates, removal,
 * and checkout. Extracted verbatim from the page component;
 * `getCart` reads the current Inertia cart prop.
 */
export function useCartPage(getCart: () => Record<string, CartItemRow>) {
    // --- INFINITE SCROLL ---
    const ITEMS_PER_PAGE = 6;
    const displayLimit = ref(ITEMS_PER_PAGE);
    const observerTarget = ref<HTMLElement | null>(null);
    let observer: IntersectionObserver | null = null;

    const allCartEntries = computed(() => Object.entries(getCart() || {}));
    const visibleCart = computed(() =>
        Object.fromEntries(allCartEntries.value.slice(0, displayLimit.value)),
    );
    const hasMoreItems = computed(
        () => displayLimit.value < allCartEntries.value.length,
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

    // --- LOGIC ---
    const selectedItems = ref<Set<string | number>>(
        new Set(Object.keys(getCart() || {})),
    );
    const getImageUrl = (path?: string | null) =>
        path
            ? path.startsWith('http')
                ? path
                : `/storage/${path}`
            : '/images/placeholder.svg';

    const cartTotal = computed(() => {
        let total = 0;
        Object.entries(getCart() || {}).forEach(([variantId, item]) => {
            if (selectedItems.value.has(variantId)) {
                const price = item.final_price || item.price;
                total += Number(price) * item.quantity;
            }
        });
        return total;
    });

    const cartItemsCount = computed(() => Object.keys(getCart() || {}).length);
    const selectedItemsCount = computed(() => selectedItems.value.size);
    const isAllSelected = computed(
        () =>
            selectedItemsCount.value === cartItemsCount.value &&
            cartItemsCount.value > 0,
    );

    // Helper Stok
    const getStockStatus = (stock: number): CartStockStatus => {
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

    const getDiscountPercent = (item: CartItemRow) => {
        if (
            !item.final_price ||
            item.final_price === 0 ||
            item.final_price >= item.price
        )
            return 0;
        return Math.round(
            ((Number(item.price) - Number(item.final_price)) /
                Number(item.price)) *
                100,
        );
    };

    const getSavedAmount = (item: CartItemRow) => {
        const price = Number(item.price) || 0;
        const finalPrice = Number(item.final_price) || 0;
        if (finalPrice === 0 || finalPrice >= price) return 0;
        return price - finalPrice;
    };

    // --- ACTIONS ---
    const toggleSelectAll = () => {
        selectedItems.value = isAllSelected.value
            ? new Set()
            : new Set(Object.keys(getCart() || {}));
    };
    const toggleSelectItem = (id: string | number) => {
        if (selectedItems.value.has(id)) {
            selectedItems.value.delete(id);
        } else {
            selectedItems.value.add(id);
        }
    };
    const isSelected = (id: string | number) =>
        selectedItems.value.has(String(id));

    const updateQuantity = (variantId: string | number, quantity: number) => {
        if (quantity < 1) return;
        router.patch(
            `/cart/${variantId}`,
            { quantity },
            { preserveScroll: true },
        );
    };

    const removeFromCart = (variantId: string | number) => {
        Swal.fire({
            title: 'Hapus item?',
            text: 'Item ini akan dihapus dari keranjangmu.',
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
            if (result.isConfirmed) {
                router.delete(`/cart/${variantId}`, { preserveScroll: true });
                selectedItems.value.delete(variantId);
            }
        });
    };

    const checkout = () => {
        const user = usePage().props.auth.user;
        if (user && user.is_banned) {
            return Swal.fire({
                icon: 'error',
                title: 'Akun dibatasi',
                text: 'Kamu tidak dapat melakukan pembelian saat ini. Hubungi dukungan untuk bantuan.',
                confirmButtonText: 'Hubungi dukungan',
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton:
                        'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                    cancelButton:
                        'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                },
            });
        }
        if (selectedItemsCount.value === 0)
            return Swal.fire({
                icon: 'info',
                title: 'Pilih item dulu',
                text: 'Pilih minimal 1 item untuk checkout.',
                confirmButtonText: 'Mengerti',
            });
        const items = Array.from(selectedItems.value);
        const qtyMap: Record<string, number> = {};
        items.forEach((id) => {
            if (getCart()[String(id)])
                qtyMap[String(id)] = getCart()[String(id)].quantity;
        });
        router.get('/checkout', { items, quantity: qtyMap, from_cart: true });
    };

    return {
        displayLimit,
        observerTarget,
        visibleCart,
        hasMoreItems,
        selectedItems,
        getImageUrl,
        cartTotal,
        cartItemsCount,
        selectedItemsCount,
        isAllSelected,
        getStockStatus,
        getDiscountPercent,
        getSavedAmount,
        toggleSelectAll,
        toggleSelectItem,
        isSelected,
        updateQuantity,
        removeFromCart,
        checkout,
    };
}
