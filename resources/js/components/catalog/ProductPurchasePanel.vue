<script setup lang="ts">
import type { CatalogProduct, CatalogVariant } from '@/lib/catalog-types';
import { formatIDR } from '@/lib/format';
import {
    AlertCircle,
    ChevronDown,
    ChevronUp,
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

defineProps<{
    product: CatalogProduct;
    currentVariant?: CatalogVariant | null;
    isOutOfStock: boolean;
    isLowStock?: boolean;
    isWished: boolean;
    averageRating: number;
    displayFinalPrice: number;
    displayPrice: number;
    hasDiscount: boolean;
    discountLabel: string;
    shortDescription: string;
    showReadMoreBtn: boolean;
    isDescExpanded: boolean;
    selectedVariantId: number | string;
    quantity: number;
    isAdding: boolean;
    isRemoving: boolean;
    isAddingToCart: boolean;
    showCartPopup: boolean;
    addToCartButtonClasses: string;
    wishlistButtonClasses: string;
}>();

defineEmits<{
    share: [];
    increment: [];
    decrement: [];
    wishlist: [];
    'add-to-cart': [];
    'buy-now': [];
    'update:isDescExpanded': [value: boolean];
    'update:selectedVariantId': [value: number | string];
}>();
</script>

<template>
    <div class="mt-10 flex flex-col md:mt-0 md:w-7/12">
        <div class="mb-6 border-b border-gray-100 pb-6">
            <div class="mb-3 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span
                        v-if="product.brand"
                        class="text-xs font-black tracking-[0.15em] text-rose-500 uppercase"
                        >{{ product.brand.name }}</span
                    >
                    <span class="h-1 w-1 rounded-full bg-gray-300"></span>
                    <span
                        v-if="product.category"
                        class="text-xs font-bold tracking-widest text-gray-400 uppercase"
                        >{{ product.category.name }}</span
                    >
                </div>
                <button
                    @click="$emit('share')"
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
                    <Star class="h-4 w-4 fill-current text-amber-400" />
                    <span class="pt-0.5 text-sm font-bold text-gray-800">{{
                        averageRating > 0 ? averageRating.toFixed(1) : 'New'
                    }}</span>
                    <span class="ml-1 pt-0.5 text-xs text-gray-400"
                        >({{ product.reviews?.length || 0 }} reviews)</span
                    >
                </div>
                <div v-if="product.tags" class="flex flex-wrap gap-2">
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
                <div v-if="hasDiscount" class="mb-1 flex flex-col">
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
            <div class="mb-6 text-sm leading-relaxed text-gray-600">
                <p
                    :class="{
                        'line-clamp-3': !isDescExpanded && showReadMoreBtn,
                    }"
                    class="transition-all duration-300"
                >
                    {{
                        isDescExpanded ? product.description : shortDescription
                    }}
                </p>
                <button
                    v-if="showReadMoreBtn"
                    @click="$emit('update:isDescExpanded', !isDescExpanded)"
                    class="group mt-2 flex items-center gap-1 text-xs font-bold text-rose-600 transition-colors hover:text-rose-700"
                >
                    {{ isDescExpanded ? 'Show Less' : 'Read More' }}
                    <component
                        :is="isDescExpanded ? ChevronUp : ChevronDown"
                        class="h-3 w-3 transition-transform group-hover:translate-y-0.5"
                    />
                </button>
            </div>

            <div class="grid grid-cols-2 gap-3 md:grid-cols-3">
                <div
                    class="flex items-center gap-2 rounded-xl border border-gray-100 bg-gray-50 p-3"
                >
                    <ShieldCheck class="h-5 w-5 text-emerald-500" />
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
                    <PackageCheck class="h-5 w-5 text-blue-500" />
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

        <div class="mt-auto flex flex-col gap-6 border-t border-gray-100 pt-6">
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
                                $emit(
                                    'update:selectedVariantId',
                                    variant.variant_id,
                                )
                            "
                            :class="[
                                variant.variant_id === selectedVariantId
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

                <div v-if="isOutOfStock" class="flex flex-col items-end">
                    <span
                        class="mb-1 text-xs font-bold tracking-wider text-gray-500 uppercase"
                        >STOCK STATUS</span
                    >
                    <div class="flex items-center gap-2">
                        <AlertCircle class="h-4 w-4 text-gray-500" />
                        <span class="text-xl font-black text-gray-600"
                            >SOLD OUT</span
                        >
                    </div>
                </div>
            </div>

            <div class="hidden items-stretch gap-4 md:flex">
                <div class="flex shrink-0 items-center gap-2">
                    <button
                        @click="$emit('decrement')"
                        :disabled="quantity <= 1 || isOutOfStock"
                        class="flex h-11 w-11 items-center justify-center rounded-xl border-2 border-gray-100 bg-white text-gray-600 transition-all hover:border-rose-300 hover:text-rose-600 active:scale-95"
                    >
                        <Minus class="h-4 w-4" />
                    </button>
                    <input
                        type="text"
                        :value="quantity"
                        readonly
                        class="w-10 border-none bg-transparent p-0 text-center text-xl font-black text-gray-900 focus:ring-0"
                    />
                    <button
                        @click="$emit('increment')"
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
                    @click="$emit('wishlist')"
                    :disabled="!currentVariant || isAdding || isRemoving"
                    :class="wishlistButtonClasses"
                    class="flex h-[56px] w-[56px] shrink-0 items-center justify-center rounded-2xl border-2 transition-all hover:shadow-lg active:scale-95"
                    title="Wishlist"
                    aria-label="Wishlist"
                >
                    <Heart
                        class="h-6 w-6 transition-transform hover:scale-110"
                        :class="isWished ? 'fill-current' : ''"
                    />
                </button>

                <button
                    @click="$emit('add-to-cart')"
                    :disabled="isOutOfStock || isAddingToCart || showCartPopup"
                    :class="addToCartButtonClasses"
                    class="flex h-[56px] w-[56px] shrink-0 items-center justify-center rounded-2xl border-2 transition-all hover:shadow-lg active:scale-95 disabled:opacity-50"
                    title="Add to Cart"
                    aria-label="Add to Cart"
                >
                    <ShoppingCart
                        class="h-6 w-6 transition-transform hover:scale-110"
                    />
                </button>

                <button
                    @click="$emit('buy-now')"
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
                <span class="text-xs font-bold text-gray-500 uppercase"
                    >Quantity</span
                >
                <div class="flex items-center gap-3">
                    <button
                        @click="$emit('decrement')"
                        :disabled="quantity <= 1 || isOutOfStock"
                        class="flex h-8 w-8 items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-600 shadow-sm active:scale-95"
                    >
                        <Minus class="h-4 w-4" />
                    </button>
                    <span
                        class="w-6 text-center text-base font-black text-gray-900"
                        >{{ quantity }}</span
                    >
                    <button
                        @click="$emit('increment')"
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

    <div
        class="fixed right-0 bottom-0 left-0 z-[60] flex gap-3 border-t border-gray-200 bg-white px-4 pt-3 pb-6 shadow-[0_-4px_20px_rgba(0,0,0,0.1)] md:hidden"
    >
        <button
            @click="$emit('wishlist')"
            :disabled="!currentVariant || isAdding || isRemoving"
            :class="wishlistButtonClasses"
            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border transition-all active:scale-95"
            aria-label="Wishlist"
            title="Wishlist"
        >
            <Heart class="h-6 w-6" :class="isWished ? 'fill-current' : ''" />
        </button>

        <button
            @click="$emit('add-to-cart')"
            :disabled="isOutOfStock || isAddingToCart || showCartPopup"
            class="flex h-12 w-14 items-center justify-center rounded-xl border border-rose-200 bg-white text-rose-600 transition-all hover:bg-rose-50 active:scale-95"
            aria-label="Add to Cart"
            title="Add to Cart"
        >
            <ShoppingCart class="h-6 w-6" />
        </button>

        <button
            @click="$emit('buy-now')"
            :disabled="isOutOfStock || isAddingToCart"
            class="flex h-12 flex-1 items-center justify-center gap-2 rounded-xl bg-rose-600 text-sm font-bold text-white shadow-lg shadow-rose-200 transition-all active:scale-95 disabled:bg-gray-300"
        >
            {{ isOutOfStock ? 'Sold Out' : 'Buy Now' }}
        </button>
    </div>
</template>
