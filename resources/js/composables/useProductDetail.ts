import { useCart } from '@/composables/useCart';
import { useWishlist } from '@/composables/useWishlist';
import type { CatalogProduct, CatalogReview } from '@/lib/catalog-types';
import { router, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import type { Swiper as SwiperType } from 'swiper';
import { computed, ref, watch } from 'vue';

/**
 * All state and actions for the product detail page
 * (pages/Catalog/Show.vue): variant selection, gallery sync,
 * pricing/discount derivations, quantity, share, cart,
 * buy-now and wishlist actions with their toast popups.
 * Extracted verbatim from the page component.
 */
export function useProductDetail(
    product: CatalogProduct,
    getWishlistItems: () => (string | number)[],
) {
    // --- STATE ---
    const defaultVariant =
        product.variants.find((v) => v.stock > 0) || product.variants[0];
    const selectedVariantId = ref<number | string>(
        defaultVariant?.variant_id || '',
    );
    const quantity = ref(1);
    const isDescExpanded = ref(false);

    // Notification
    const showCartPopup = ref(false);
    const showWishlistPopup = ref(false);
    const showSharePopup = ref(false);
    const wishlistMessage = ref('');

    // Swiper instance is owned here so variant selection can slide the gallery.
    const swiperInstance = ref<SwiperType | null>(null);

    // Composables
    const { addToCart, isAddingToCart } = useCart();
    const { addToWishlist, removeFromWishlist, isAdding, isRemoving } =
        useWishlist();

    // --- LOGIC IMAGE ---
    const allImages = computed(() => {
        const images: { src: string; id: string | number }[] = [];
        if (product.thumbnail)
            images.push({ src: product.thumbnail, id: 'main' });
        if (product.variants?.length > 0) {
            product.variants.forEach((v) => {
                if (
                    v.image_url &&
                    !images.some((img) => img.src === v.image_url)
                ) {
                    images.push({ src: v.image_url, id: v.variant_id });
                }
            });
        }
        if (images.length === 0)
            images.push({ src: '/images/placeholder.svg', id: 'default' });
        return images;
    });

    const onSwiper = (swiper: SwiperType) => {
        swiperInstance.value = swiper;
    };

    watch(selectedVariantId, (newId) => {
        quantity.value = 1;
        if (swiperInstance.value) {
            const variant = product.variants.find(
                (v) => v.variant_id === newId,
            );
            if (variant && variant.image_url) {
                const index = allImages.value.findIndex(
                    (img) => img.src === variant.image_url,
                );
                if (index !== -1) swiperInstance.value.slideTo(index);
            }
        }
    });

    // --- COMPUTED ---
    const currentVariant = computed(() =>
        product.variants.find((v) => v.variant_id === selectedVariantId.value),
    );
    const isOutOfStock = computed(
        () => !currentVariant.value || currentVariant.value.stock <= 0,
    );
    const isLowStock = computed(
        () =>
            currentVariant.value &&
            currentVariant.value.stock > 0 &&
            currentVariant.value.stock < 5,
    );
    const isWished = computed(() =>
        getWishlistItems().includes(
            currentVariant.value?.variant_id.toString() ?? '',
        ),
    );

    const averageRating = computed(() => {
        if (!product.reviews?.length) return 0;
        const total = product.reviews.reduce(
            (acc: number, r: CatalogReview) => acc + r.rating,
            0,
        );
        return Number((total / product.reviews.length).toFixed(1));
    });

    // --- LOGIC HARGA & DISKON ---
    const displayPrice = computed(() => {
        if (!currentVariant.value) return 0;
        return Number(currentVariant.value.price);
    });

    const displayFinalPrice = computed(() => {
        if (!currentVariant.value) return 0;
        return Number(
            currentVariant.value.final_price ?? currentVariant.value.price,
        );
    });

    const hasDiscount = computed(() => {
        const original = displayPrice.value;
        const final = displayFinalPrice.value;
        return final < original && original > 0;
    });

    const discountPercentage = computed(() => {
        if (!hasDiscount.value) return 0;
        const price = displayPrice.value;
        const final = displayFinalPrice.value;
        return Math.round(((price - final) / price) * 100);
    });

    const discountLabel = computed(() => {
        if (!hasDiscount.value) return '';
        return currentVariant.value?.discount_info?.type === 'percent'
            ? `${discountPercentage.value}% OFF`
            : 'SAVE';
    });

    const shortDescription = computed(() => {
        const desc = product.description || '';
        return desc.length <= 180 ? desc : desc.substring(0, 180) + '...';
    });
    const showReadMoreBtn = computed(
        () => (product.description || '').length > 180,
    );

    const addToCartButtonClasses = computed(() =>
        showCartPopup.value
            ? 'bg-emerald-50 border-emerald-500 text-emerald-700'
            : 'bg-white border-rose-200 text-gray-600 hover:border-rose-400 hover:text-rose-600',
    );
    const wishlistButtonClasses = computed(() =>
        isWished.value
            ? 'bg-rose-50 border-rose-200 text-rose-600 shadow-inner'
            : 'bg-white border-gray-200 hover:border-rose-300 text-gray-400 hover:text-rose-500',
    );

    // --- ACTIONS ---
    const increment = () => {
        if (currentVariant.value && quantity.value < currentVariant.value.stock)
            quantity.value++;
    };
    const decrement = () => {
        if (quantity.value > 1) quantity.value--;
    };

    const goBack = () => {
        if (window.history.length > 1) window.history.back();
        else router.visit('/catalog');
    };

    const handleShare = async () => {
        const shareData = {
            title: product.name,
            text: `Check out ${product.name} on Skin Lab Beauty!`,
            url: window.location.href,
        };
        if (navigator.share && window.isSecureContext) {
            try {
                await navigator.share(shareData);
            } catch {
                console.log('Share closed');
            }
        } else {
            try {
                await navigator.clipboard.writeText(window.location.href);
                showSharePopup.value = true;
                setTimeout(() => {
                    showSharePopup.value = false;
                }, 2500);
            } catch {
                Swal.fire({
                    toast: true,
                    position: 'top',
                    icon: 'error',
                    title: 'Gagal menyalin tautan',
                    showConfirmButton: false,
                    timer: 2500,
                });
            }
        }
    };

    const handleAddToCartClick = () => {
        if (!selectedVariantId.value) return;
        addToCart(selectedVariantId.value, quantity.value, {
            onSuccess: () => {
                showCartPopup.value = true;
                setTimeout(() => {
                    showCartPopup.value = false;
                }, 2500);
            },
            onError: () =>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal menambahkan ke keranjang',
                    text: 'Coba lagi beberapa saat lagi. Jika masalah berlanjut, muat ulang halaman ini.',
                    confirmButtonText: 'Mengerti',
                }),
        });
    };

    const handleBuyNowClick = () => {
        if (!selectedVariantId.value || isOutOfStock.value) return;
        const user = usePage().props.auth.user;
        if (!user) {
            router.get('/login');
            return;
        }
        if (user.is_banned) {
            return Swal.fire({
                icon: 'error',
                title: 'Account Restricted',
                text: 'Suspended.',
                confirmButtonColor: '#e11d48',
            });
        }
        router.get('/checkout', {
            items: [selectedVariantId.value],
            quantity: quantity.value,
        });
    };

    const handleWishlistClick = () => {
        if (!currentVariant.value) return;
        const user = usePage().props.auth.user;
        if (!user) {
            router.get('/login');
            return;
        }
        const action = isWished.value ? removeFromWishlist : addToWishlist;
        action(currentVariant.value.variant_id, {
            onSuccess: () => {
                wishlistMessage.value = isWished.value
                    ? 'Dihapus dari wishlist'
                    : 'Ditambahkan ke wishlist!';
                showWishlistPopup.value = true;
                setTimeout(() => {
                    showWishlistPopup.value = false;
                }, 2500);
            },
        });
    };

    return {
        selectedVariantId,
        quantity,
        isDescExpanded,
        showCartPopup,
        showWishlistPopup,
        showSharePopup,
        wishlistMessage,
        addToCart,
        isAddingToCart,
        isAdding,
        isRemoving,
        allImages,
        onSwiper,
        currentVariant,
        isOutOfStock,
        isLowStock,
        isWished,
        averageRating,
        displayPrice,
        displayFinalPrice,
        hasDiscount,
        discountLabel,
        shortDescription,
        showReadMoreBtn,
        addToCartButtonClasses,
        wishlistButtonClasses,
        increment,
        decrement,
        goBack,
        handleShare,
        handleAddToCartClick,
        handleBuyNowClick,
        handleWishlistClick,
    };
}
