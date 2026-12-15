<script setup lang="ts">
import ProductReviews from '@/components/catalog/ProductReviews.vue';
import { useCart } from '@/composables/useCart';
import { useWishlist } from '@/composables/useWishlist';
import AppNavbarLayout from '@/layouts/app/AppNavbarLayout.vue';
import type { CatalogProduct, CatalogReview } from '@/lib/catalog-types';
import { formatIDR } from '@/lib/format';
import { Head, router, usePage } from '@inertiajs/vue3';
import type { Swiper as SwiperType } from 'swiper';
import { computed, ref, watch } from 'vue';
// Icons Lengkap
import {
    AlertCircle,
    ChevronDown,
    ChevronUp,
    Copy,
    Heart,
    Minus,
    PackageCheck,
    Plus,
    Share2,
    ShieldCheck,
    ShoppingCart,
    Star,
    Truck,
    Zap,
} from 'lucide-vue-next';

// Swiper
import Swal from 'sweetalert2';
import 'swiper/css';
import 'swiper/css/effect-fade';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import { EffectFade, Navigation, Pagination } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/vue';

defineOptions({ layout: AppNavbarLayout });

const props = withDefaults(
    defineProps<{
        product: CatalogProduct;
        wishlistItems?: (string | number)[];
    }>(),
    { wishlistItems: () => [] },
);

// --- STATE ---
const defaultVariant =
    props.product.variants.find((v) => v.stock > 0) ||
    props.product.variants[0];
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

// Swiper
const modules = [Pagination, Navigation, EffectFade];
const swiperInstance = ref<SwiperType | null>(null);

// Composables
const { addToCart, isAddingToCart } = useCart();
const { addToWishlist, removeFromWishlist, isAdding, isRemoving } =
    useWishlist();

// --- LOGIC IMAGE ---
const allImages = computed(() => {
    const images: { src: string; id: string | number }[] = [];
    if (props.product.thumbnail)
        images.push({ src: props.product.thumbnail, id: 'main' });
    if (props.product.variants?.length > 0) {
        props.product.variants.forEach((v) => {
            if (v.image_url && !images.some((img) => img.src === v.image_url)) {
                images.push({ src: v.image_url, id: v.variant_id });
            }
        });
    }
    if (images.length === 0)
        images.push({ src: '/images/default-product.png', id: 'default' });
    return images;
});

const onSwiper = (swiper: SwiperType) => {
    swiperInstance.value = swiper;
};

watch(selectedVariantId, (newId) => {
    quantity.value = 1;
    if (swiperInstance.value) {
        const variant = props.product.variants.find(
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
    props.product.variants.find(
        (v) => v.variant_id === selectedVariantId.value,
    ),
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
    (props.wishlistItems || []).includes(
        currentVariant.value?.variant_id.toString() ?? '',
    ),
);

const averageRating = computed(() => {
    if (!props.product.reviews?.length) return 0;
    const total = props.product.reviews.reduce(
        (acc: number, r: CatalogReview) => acc + r.rating,
        0,
    );
    return Number((total / props.product.reviews.length).toFixed(1));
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
    const desc = props.product.description || '';
    return desc.length <= 180 ? desc : desc.substring(0, 180) + '...';
});
const showReadMoreBtn = computed(
    () => (props.product.description || '').length > 180,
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
        title: props.product.name,
        text: `Check out ${props.product.name} on Skin Lab Beauty!`,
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
            alert('Unable to copy link.');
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
        onError: () => alert('Error adding to cart'),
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
                ? 'Removed from Wishlist'
                : 'Added to Wishlist!';
            showWishlistPopup.value = true;
            setTimeout(() => {
                showWishlistPopup.value = false;
            }, 2500);
        },
    });
};
</script>

<template>
    <Head :title="product.name" />

    <Transition
        enter-active-class="ease-out duration-300 transform"
        enter-from-class="opacity-0 translate-y-[-1rem]"
        enter-to-class="opacity-100 translate-y-0"
        leave-active-class="ease-in duration-200"
        leave-from-class="opacity-100 translate-y-0"
        leave-to-class="opacity-0 translate-y-[-1rem]"
    >
        <div
            v-if="showCartPopup"
            class="fixed top-24 right-4 z-[100] flex w-auto min-w-[300px] items-center gap-4 rounded-2xl border border-l-4 border-emerald-100 border-l-emerald-500 bg-white/95 p-4 shadow-xl backdrop-blur-md md:right-8"
        >
            <div class="rounded-full bg-emerald-100 p-2.5 shadow-sm">
                <ShoppingCart class="h-5 w-5 text-emerald-600" />
            </div>
            <div>
                <h4 class="text-sm font-bold text-gray-800">Added to Cart</h4>
                <p class="mt-0.5 text-xs text-gray-500">Ready for checkout!</p>
            </div>
        </div>
    </Transition>
    <Transition
        enter-active-class="ease-out duration-300 transform"
        enter-from-class="opacity-0 translate-y-[-1rem]"
        enter-to-class="opacity-100 translate-y-0"
        leave-active-class="ease-in duration-200"
        leave-from-class="opacity-100 translate-y-0"
        leave-to-class="opacity-0 translate-y-[-1rem]"
    >
        <div
            v-if="showWishlistPopup"
            class="fixed top-24 right-4 z-[100] flex w-auto min-w-[300px] items-center gap-4 rounded-2xl border border-l-4 border-rose-100 border-l-rose-500 bg-white/95 p-4 shadow-xl backdrop-blur-md md:right-8"
        >
            <div class="rounded-full bg-rose-100 p-2.5 shadow-sm">
                <Heart class="h-5 w-5 fill-current text-rose-600" />
            </div>
            <div>
                <h4 class="text-sm font-bold text-gray-800">
                    Wishlist Updated
                </h4>
                <p class="mt-0.5 text-xs text-gray-500">
                    {{ wishlistMessage }}
                </p>
            </div>
        </div>
    </Transition>
    <Transition
        enter-active-class="ease-out duration-300 transform"
        enter-from-class="opacity-0 translate-y-[-1rem]"
        enter-to-class="opacity-100 translate-y-0"
        leave-active-class="ease-in duration-200"
        leave-from-class="opacity-100 translate-y-0"
        leave-to-class="opacity-0 translate-y-[-1rem]"
    >
        <div
            v-if="showSharePopup"
            class="fixed top-24 right-4 z-[100] flex w-auto min-w-[300px] items-center gap-4 rounded-2xl border border-l-4 border-blue-100 border-l-blue-500 bg-white/95 p-4 shadow-xl backdrop-blur-md md:right-8"
        >
            <div class="rounded-full bg-blue-100 p-2.5 shadow-sm">
                <Copy class="h-5 w-5 text-blue-600" />
            </div>
            <div>
                <h4 class="text-sm font-bold text-gray-800">Link Copied!</h4>
                <p class="mt-0.5 text-xs text-gray-500">
                    Share it with your friends.
                </p>
            </div>
        </div>
    </Transition>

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
                    <div
                        class="relative flex h-fit flex-col md:sticky md:top-6 md:w-5/12"
                    >
                        <button
                            @click="goBack"
                            class="group mb-6 inline-flex items-center gap-2 self-start text-xs font-bold tracking-widest text-gray-400 uppercase transition-colors duration-300 hover:text-gray-800"
                        >
                            <span
                                class="flex h-8 w-8 items-center justify-center rounded-full border border-gray-100 bg-white shadow-sm transition-all group-hover:border-gray-300"
                                ><ChevronDown class="h-4 w-4 rotate-90"
                            /></span>
                            Back
                        </button>

                        <div
                            class="group relative aspect-square w-full overflow-hidden rounded-3xl border border-gray-100 bg-white shadow-sm"
                        >
                            <Swiper
                                :modules="modules"
                                :slides-per-view="1"
                                :space-between="0"
                                :effect="'fade'"
                                :fadeEffect="{ crossFade: true }"
                                :pagination="{
                                    clickable: true,
                                    dynamicBullets: true,
                                }"
                                :navigation="true"
                                :loop="allImages.length > 1"
                                @swiper="onSwiper"
                                class="h-full w-full"
                            >
                                <SwiperSlide
                                    v-for="(img, index) in allImages"
                                    :key="index"
                                >
                                    <div
                                        class="relative flex h-full w-full cursor-zoom-in items-center justify-center p-8"
                                    >
                                        <img
                                            :src="img.src"
                                            :alt="product.name"
                                            class="h-full w-auto max-w-full object-contain mix-blend-multiply drop-shadow-xl transition-transform duration-700 hover:scale-110"
                                            :class="{
                                                'opacity-50 grayscale':
                                                    isOutOfStock,
                                            }"
                                        />
                                        <div
                                            v-if="isOutOfStock"
                                            class="absolute inset-0 z-20 flex items-center justify-center bg-white/60 backdrop-blur-[2px]"
                                        >
                                            <span
                                                class="rounded-full border border-white/20 bg-gray-900 px-6 py-2.5 text-sm font-black tracking-[0.2em] text-white uppercase shadow-xl"
                                                >Sold Out</span
                                            >
                                        </div>
                                    </div>
                                </SwiperSlide>
                            </Swiper>
                        </div>
                    </div>

                    <div class="mt-10 flex flex-col md:mt-0 md:w-7/12">
                        <div class="mb-6 border-b border-gray-100 pb-6">
                            <div class="mb-3 flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <span
                                        v-if="product.brand"
                                        class="text-xs font-black tracking-[0.15em] text-rose-500 uppercase"
                                        >{{ product.brand.name }}</span
                                    >
                                    <span
                                        class="h-1 w-1 rounded-full bg-gray-300"
                                    ></span>
                                    <span
                                        v-if="product.category"
                                        class="text-xs font-bold tracking-widest text-gray-400 uppercase"
                                        >{{ product.category.name }}</span
                                    >
                                </div>
                                <button
                                    @click="handleShare"
                                    class="rounded-full p-2 text-gray-300 transition-colors hover:bg-rose-50 hover:text-rose-500"
                                    title="Share"
                                >
                                    <Share2 class="h-5 w-5" />
                                </button>
                            </div>

                            <h1
                                class="mb-4 font-serif text-3xl leading-tight font-black tracking-tight text-gray-900 md:text-5xl"
                            >
                                {{ product.name }}
                            </h1>

                            <div class="flex items-center gap-4">
                                <div
                                    class="flex items-center gap-1.5 rounded-full border border-amber-100 bg-amber-50/50 px-3 py-1.5"
                                >
                                    <Star
                                        class="h-4 w-4 fill-current text-amber-400"
                                    />
                                    <span
                                        class="pt-0.5 text-sm font-bold text-gray-800"
                                        >{{
                                            averageRating > 0
                                                ? averageRating.toFixed(1)
                                                : 'New'
                                        }}</span
                                    >
                                    <span
                                        class="ml-1 pt-0.5 text-xs text-gray-400"
                                        >({{
                                            product.reviews?.length || 0
                                        }}
                                        reviews)</span
                                    >
                                </div>
                                <div
                                    v-if="product.tags"
                                    class="flex flex-wrap gap-2"
                                >
                                    <span
                                        v-for="tag in product.tags.slice(0, 3)"
                                        :key="tag"
                                        class="rounded-full border border-gray-200 bg-white px-2.5 py-1 text-[10px] font-bold tracking-wide text-gray-500 uppercase"
                                        >{{ tag }}</span
                                    >
                                </div>
                            </div>
                        </div>

                        <div v-if="currentVariant" class="mb-6">
                            <div class="flex items-end gap-3">
                                <p
                                    class="text-4xl leading-none font-black tracking-tighter text-gray-900 md:text-5xl"
                                >
                                    {{ formatIDR(displayFinalPrice) }}
                                </p>
                                <div
                                    v-if="hasDiscount"
                                    class="mb-1 flex flex-col"
                                >
                                    <span
                                        class="mb-0.5 w-fit rounded bg-rose-100 px-2 py-0.5 text-[10px] font-black text-rose-600"
                                        >{{ discountLabel }}</span
                                    >
                                    <span
                                        class="text-lg font-medium text-gray-400 line-through decoration-rose-300 decoration-2"
                                        >{{ formatIDR(displayPrice) }}</span
                                    >
                                </div>
                            </div>
                        </div>

                        <div class="mb-8">
                            <h3
                                class="mb-3 border-l-4 border-rose-500 pl-3 text-xs font-extrabold tracking-widest text-gray-900 uppercase"
                            >
                                Details
                            </h3>
                            <div
                                class="mb-6 text-sm leading-relaxed text-gray-600"
                            >
                                <p
                                    :class="{
                                        'line-clamp-3':
                                            !isDescExpanded && showReadMoreBtn,
                                    }"
                                    class="transition-all duration-300"
                                >
                                    {{
                                        isDescExpanded
                                            ? product.description
                                            : shortDescription
                                    }}
                                </p>
                                <button
                                    v-if="showReadMoreBtn"
                                    @click="isDescExpanded = !isDescExpanded"
                                    class="group mt-2 flex items-center gap-1 text-xs font-bold text-rose-600 transition-colors hover:text-rose-700"
                                >
                                    {{
                                        isDescExpanded
                                            ? 'Show Less'
                                            : 'Read More'
                                    }}
                                    <component
                                        :is="
                                            isDescExpanded
                                                ? ChevronUp
                                                : ChevronDown
                                        "
                                        class="h-3 w-3 transition-transform group-hover:translate-y-0.5"
                                    />
                                </button>
                            </div>

                            <div class="grid grid-cols-2 gap-3 md:grid-cols-3">
                                <div
                                    class="flex items-center gap-2 rounded-xl border border-gray-100 bg-gray-50 p-3"
                                >
                                    <ShieldCheck
                                        class="h-5 w-5 text-emerald-500"
                                    />
                                    <div class="flex flex-col">
                                        <span
                                            class="text-[10px] font-bold text-gray-900 uppercase"
                                            >100% Original</span
                                        >
                                        <span class="text-[9px] text-gray-400"
                                            >Money back guarantee</span
                                        >
                                    </div>
                                </div>
                                <div
                                    class="flex items-center gap-2 rounded-xl border border-gray-100 bg-gray-50 p-3"
                                >
                                    <PackageCheck
                                        class="h-5 w-5 text-blue-500"
                                    />
                                    <div class="flex flex-col">
                                        <span
                                            class="text-[10px] font-bold text-gray-900 uppercase"
                                            >BPOM Certified</span
                                        >
                                        <span class="text-[9px] text-gray-400"
                                            >Safe for skin</span
                                        >
                                    </div>
                                </div>
                                <div
                                    class="flex items-center gap-2 rounded-xl border border-gray-100 bg-gray-50 p-3"
                                >
                                    <Truck class="h-5 w-5 text-rose-500" />
                                    <div class="flex flex-col">
                                        <span
                                            class="text-[10px] font-bold text-gray-900 uppercase"
                                            >Fast Delivery</span
                                        >
                                        <span class="text-[9px] text-gray-400"
                                            >Nationwide shipping</span
                                        >
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div
                            class="mt-auto flex flex-col gap-6 border-t border-gray-100 pt-6"
                        >
                            <div
                                class="mb-2 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center"
                            >
                                <div class="w-full sm:w-auto">
                                    <label
                                        class="mb-3 block text-xs font-extrabold tracking-widest text-gray-900 uppercase"
                                        >Select Variant</label
                                    >
                                    <div class="flex flex-wrap gap-2">
                                        <button
                                            v-for="variant in product.variants"
                                            :key="variant.variant_id"
                                            @click="
                                                selectedVariantId =
                                                    variant.variant_id
                                            "
                                            :class="[
                                                variant.variant_id ===
                                                selectedVariantId
                                                    ? 'border-transparent bg-rose-50 font-bold text-rose-600 shadow-sm ring-2 ring-rose-500'
                                                    : 'border-gray-200 bg-white text-gray-600 hover:border-gray-400 hover:text-gray-900',
                                                variant.stock === 0
                                                    ? 'decoration-line-through cursor-not-allowed border-dashed bg-gray-50 text-gray-400 opacity-50'
                                                    : '',
                                            ]"
                                            class="min-w-[70px] rounded-lg border px-4 py-2 text-xs transition-all duration-200"
                                        >
                                            {{ variant.volume }}
                                        </button>
                                    </div>
                                </div>

                                <div
                                    v-if="currentVariant && !isOutOfStock"
                                    class="flex flex-col items-end"
                                >
                                    <span
                                        class="mb-1 text-xs font-bold tracking-wider text-gray-500 uppercase"
                                        >STOCK AVAILABLE</span
                                    >
                                    <div class="flex items-center gap-2">
                                        <PackageCheck
                                            v-if="!isLowStock"
                                            class="h-4 w-4 text-emerald-600"
                                        />
                                        <AlertCircle
                                            v-if="isLowStock"
                                            class="h-4 w-4 animate-pulse text-amber-600"
                                        />
                                        <span
                                            class="text-xl font-black"
                                            :class="
                                                isLowStock
                                                    ? 'text-amber-700'
                                                    : 'text-emerald-700'
                                            "
                                        >
                                            {{ currentVariant.stock }}
                                        </span>
                                    </div>
                                    <div v-if="isLowStock" class="mt-1">
                                        <span
                                            class="text-xs font-bold tracking-wider text-amber-600 uppercase"
                                            >Low stock</span
                                        >
                                    </div>
                                </div>

                                <div
                                    v-if="isOutOfStock"
                                    class="flex flex-col items-end"
                                >
                                    <span
                                        class="mb-1 text-xs font-bold tracking-wider text-gray-500 uppercase"
                                        >STOCK STATUS</span
                                    >
                                    <div class="flex items-center gap-2">
                                        <AlertCircle
                                            class="h-4 w-4 text-gray-500"
                                        />
                                        <span
                                            class="text-xl font-black text-gray-600"
                                            >SOLD OUT</span
                                        >
                                    </div>
                                </div>
                            </div>

                            <div class="hidden items-stretch gap-4 md:flex">
                                <div class="flex shrink-0 items-center gap-2">
                                    <button
                                        @click="decrement"
                                        :disabled="
                                            quantity <= 1 || isOutOfStock
                                        "
                                        class="flex h-11 w-11 items-center justify-center rounded-xl border-2 border-gray-100 bg-white text-gray-600 transition-all hover:border-rose-300 hover:text-rose-600 active:scale-95"
                                    >
                                        <Minus class="h-4 w-4" />
                                    </button>
                                    <input
                                        type="text"
                                        v-model="quantity"
                                        readonly
                                        class="w-10 border-none bg-transparent p-0 text-center text-xl font-black text-gray-900 focus:ring-0"
                                    />
                                    <button
                                        @click="increment"
                                        :disabled="
                                            !currentVariant ||
                                            quantity >= currentVariant.stock ||
                                            isOutOfStock
                                        "
                                        class="flex h-11 w-11 items-center justify-center rounded-xl border-2 border-gray-100 bg-white text-gray-600 transition-all hover:border-rose-300 hover:text-rose-600 active:scale-95"
                                    >
                                        <Plus class="h-4 w-4" />
                                    </button>
                                </div>

                                <button
                                    @click="handleWishlistClick"
                                    :disabled="
                                        !currentVariant ||
                                        isAdding ||
                                        isRemoving
                                    "
                                    :class="wishlistButtonClasses"
                                    class="flex h-[56px] w-[56px] shrink-0 items-center justify-center rounded-2xl border-2 transition-all hover:shadow-lg active:scale-95"
                                    title="Wishlist"
                                >
                                    <Heart
                                        class="h-6 w-6 transition-transform hover:scale-110"
                                        :class="isWished ? 'fill-current' : ''"
                                    />
                                </button>

                                <button
                                    @click="handleAddToCartClick"
                                    :disabled="
                                        isOutOfStock ||
                                        isAddingToCart ||
                                        showCartPopup
                                    "
                                    :class="addToCartButtonClasses"
                                    class="flex h-[56px] w-[56px] shrink-0 items-center justify-center rounded-2xl border-2 transition-all hover:shadow-lg active:scale-95 disabled:opacity-50"
                                    title="Add to Cart"
                                >
                                    <ShoppingCart
                                        class="h-6 w-6 transition-transform hover:scale-110"
                                    />
                                </button>

                                <button
                                    @click="handleBuyNowClick"
                                    :disabled="isOutOfStock || isAddingToCart"
                                    class="group flex h-[56px] flex-1 items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-rose-500 to-pink-600 text-sm font-bold text-white shadow-xl shadow-rose-200 transition-all duration-300 hover:shadow-2xl hover:shadow-rose-400/50 active:scale-95 disabled:cursor-not-allowed disabled:from-gray-300 disabled:to-gray-300 disabled:shadow-none"
                                >
                                    <Zap
                                        class="h-5 w-5 fill-white/20 group-hover:animate-pulse"
                                    />
                                    {{ isOutOfStock ? 'SOLD OUT' : 'BUY NOW' }}
                                </button>
                            </div>

                            <div
                                class="mb-4 flex items-center justify-between rounded-xl border border-gray-100 bg-gray-50 p-3 md:hidden"
                            >
                                <span
                                    class="text-xs font-bold text-gray-500 uppercase"
                                    >Quantity</span
                                >
                                <div class="flex items-center gap-3">
                                    <button
                                        @click="decrement"
                                        :disabled="
                                            quantity <= 1 || isOutOfStock
                                        "
                                        class="flex h-8 w-8 items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-600 shadow-sm active:scale-95"
                                    >
                                        <Minus class="h-4 w-4" />
                                    </button>
                                    <span
                                        class="w-6 text-center text-base font-black text-gray-900"
                                        >{{ quantity }}</span
                                    >
                                    <button
                                        @click="increment"
                                        :disabled="
                                            !currentVariant ||
                                            quantity >= currentVariant.stock ||
                                            isOutOfStock
                                        "
                                        class="flex h-8 w-8 items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-600 shadow-sm active:scale-95"
                                    >
                                        <Plus class="h-4 w-4" />
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <ProductReviews :reviews="product.reviews" />
        </div>
    </div>

    <div
        class="fixed right-0 bottom-0 left-0 z-[60] flex gap-3 border-t border-gray-200 bg-white px-4 pt-3 pb-6 shadow-[0_-4px_20px_rgba(0,0,0,0.1)] md:hidden"
    >
        <button
            @click="handleWishlistClick"
            :disabled="!currentVariant || isAdding || isRemoving"
            :class="wishlistButtonClasses"
            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border transition-all active:scale-95"
        >
            <Heart class="h-6 w-6" :class="isWished ? 'fill-current' : ''" />
        </button>

        <button
            @click="handleAddToCartClick"
            :disabled="isOutOfStock || isAddingToCart || showCartPopup"
            class="flex h-12 w-14 items-center justify-center rounded-xl border border-rose-200 bg-white text-rose-600 transition-all hover:bg-rose-50 active:scale-95"
        >
            <ShoppingCart class="h-6 w-6" />
        </button>

        <button
            @click="handleBuyNowClick"
            :disabled="isOutOfStock || isAddingToCart"
            class="flex h-12 flex-1 items-center justify-center gap-2 rounded-xl bg-rose-600 text-sm font-bold text-white shadow-lg shadow-rose-200 transition-all active:scale-95 disabled:bg-gray-300"
        >
            {{ isOutOfStock ? 'Sold Out' : 'Buy Now' }}
        </button>
    </div>
</template>

<style>
.swiper-button-next,
.swiper-button-prev {
    color: #111827 !important;
    background: rgba(255, 255, 255, 0.7);
    width: 44px;
    height: 44px;
    border-radius: 50%;
    backdrop-filter: blur(8px);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.5);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.swiper-button-next:hover,
.swiper-button-prev:hover {
    background: #fff;
    transform: scale(1.1);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    color: #e11d48 !important;
}
.swiper-button-next:after,
.swiper-button-prev:after {
    font-size: 18px !important;
    font-weight: 800;
}
.swiper-pagination-bullet-active {
    background-color: #e11d48 !important;
    transform: scale(1.2);
}
.pb-safe {
    padding-bottom: env(safe-area-inset-bottom, 20px);
}
</style>
