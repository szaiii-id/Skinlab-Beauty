<script setup lang="ts">
import ProductGallery from '@/components/catalog/ProductGallery.vue';
import ProductPurchasePanel from '@/components/catalog/ProductPurchasePanel.vue';
import ProductReviews from '@/components/catalog/ProductReviews.vue';
import ProductToast from '@/components/catalog/ProductToast.vue';
import { useProductDetail } from '@/composables/useProductDetail';
import AppNavbarLayout from '@/layouts/app/AppNavbarLayout.vue';
import type { CatalogProduct } from '@/lib/catalog-types';
import { Head } from '@inertiajs/vue3';
import { Copy, Heart, ShoppingCart } from 'lucide-vue-next';

defineOptions({ layout: AppNavbarLayout });

const props = withDefaults(
    defineProps<{
        product: CatalogProduct;
        wishlistItems?: (string | number)[];
    }>(),
    { wishlistItems: () => [] },
);

const {
    selectedVariantId,
    quantity,
    isDescExpanded,
    showCartPopup,
    showWishlistPopup,
    showSharePopup,
    wishlistMessage,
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
} = useProductDetail(props.product, () => props.wishlistItems);
</script>

<template>
    <Head :title="product.name" />

    <ProductToast
        :show="showCartPopup"
        title="Added to Cart"
        message="Ready for checkout!"
        :icon="ShoppingCart"
        variant="emerald"
    />
    <ProductToast
        :show="showWishlistPopup"
        title="Wishlist Updated"
        :message="wishlistMessage"
        :icon="Heart"
        variant="rose"
        icon-class="fill-current"
    />
    <ProductToast
        :show="showSharePopup"
        title="Link Copied!"
        message="Share it with your friends."
        :icon="Copy"
        variant="blue"
    />

    <div
        class="relative min-h-screen overflow-hidden bg-gradient-to-br from-rose-50 via-slate-50 to-rose-100 py-8 pb-32 md:py-16 md:pb-16"
    >
        <div
            class="pointer-events-none absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMiIgY3k9IjIiIHI9IjEiIGZpbGw9IiM5OTkwOTkiIGZpbGwtb3BhY2l0eT0iMC4wNSIvPjwvc3ZnPg==')] opacity-50"
        ></div>

        <div
            class="relative z-10 mx-auto max-w-7xl space-y-12 px-4 sm:px-6 lg:px-8"
        >
            <div
                class="relative overflow-hidden rounded-[2.5rem] border border-white/60 bg-white/80 shadow-2xl shadow-rose-100/60 backdrop-blur-sm"
            >
                <div class="gap-16 p-4 md:flex md:p-12">
                    <ProductGallery
                        :images="allImages"
                        :product-name="product.name"
                        :is-out-of-stock="isOutOfStock"
                        :on-swiper="onSwiper"
                        @back="goBack"
                    />

                    <ProductPurchasePanel
                        :product="product"
                        :current-variant="currentVariant"
                        :is-out-of-stock="isOutOfStock"
                        :is-low-stock="isLowStock"
                        :is-wished="isWished"
                        :average-rating="averageRating"
                        :display-final-price="displayFinalPrice"
                        :display-price="displayPrice"
                        :has-discount="hasDiscount"
                        :discount-label="discountLabel"
                        :short-description="shortDescription"
                        :show-read-more-btn="showReadMoreBtn"
                        :is-desc-expanded="isDescExpanded"
                        :selected-variant-id="selectedVariantId"
                        :quantity="quantity"
                        :is-adding="isAdding"
                        :is-removing="isRemoving"
                        :is-adding-to-cart="isAddingToCart"
                        :show-cart-popup="showCartPopup"
                        :add-to-cart-button-classes="addToCartButtonClasses"
                        :wishlist-button-classes="wishlistButtonClasses"
                        @share="handleShare"
                        @increment="increment"
                        @decrement="decrement"
                        @wishlist="handleWishlistClick"
                        @add-to-cart="handleAddToCartClick"
                        @buy-now="handleBuyNowClick"
                        @update:is-desc-expanded="(v) => (isDescExpanded = v)"
                        @update:selected-variant-id="
                            (v) => (selectedVariantId = v)
                        "
                    />
                </div>
            </div>

            <ProductReviews :reviews="product.reviews" />
        </div>
    </div>
</template>
