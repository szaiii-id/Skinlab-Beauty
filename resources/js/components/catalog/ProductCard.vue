<script setup lang="ts">
import type {
    CatalogProduct,
    CatalogReview,
    CatalogVariant,
} from '@/lib/catalog-types';
import { formatIDR } from '@/lib/format';
import { Link, usePage } from '@inertiajs/vue3';
import { ArrowRight } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps<{
    product: CatalogProduct;
}>();

const page = usePage();

// --- LOGIC (TETAP SAMA) ---
const user = computed(() => page.props.auth.user);
const isPerfectMatch = computed(() => {
    const profile = user.value?.skin_profile || null;
    if (!profile || !profile.skin_type) return false;
    const productTags = props.product.suitability_tags;
    if (!productTags || productTags.length === 0) return false;
    const userSkinType = profile.skin_type;
    const cleanUserType = userSkinType.split(' ')[0];
    return (
        productTags.includes(userSkinType) ||
        productTags.includes(cleanUserType)
    );
});
const reviewCount = computed(
    () => props.product.review_count || props.product.reviews?.length || 0,
);
const ratingValue = computed(() => {
    if (props.product.rating !== undefined && props.product.rating !== null) {
        return Number(props.product.rating);
    }
    const reviews = props.product.reviews ?? [];
    if (reviews.length > 0) {
        const total = reviews.reduce<number>(
            (acc: number, review: CatalogReview) => acc + Number(review.rating),
            0,
        );
        return Number((total / reviews.length).toFixed(1));
    }
    return 0;
});
const displayPrice = computed(() => {
    const price =
        props.product.variants?.length > 0
            ? props.product.variants[0].price
            : props.product.price || 0;
    return Number(price);
});
const displayFinalPrice = computed(() => {
    if (props.product.variants?.length > 0) {
        const v = props.product.variants[0];
        return Number(v.final_price ?? v.price);
    }
    return Number(props.product.price || 0);
});
const hasDiscount = computed(() => {
    const original = displayPrice.value;
    const final = displayFinalPrice.value;
    return final < original && original > 0;
});
const displayImage = computed(() =>
    props.product.variants?.length > 0 && props.product.variants[0].image_url
        ? props.product.variants[0].image_url
        : props.product.thumbnail || null,
);
const displayBrand = computed(() => props.product.brand?.name || '');
const discountBadge = computed(() =>
    props.product.variants?.length > 0
        ? props.product.variants[0].discount_info
        : null,
);
const totalStock = computed(() =>
    props.product.variants?.length > 0
        ? props.product.variants.reduce(
              (sum: number, v: CatalogVariant) => sum + v.stock,
              0,
          )
        : 0,
);
const displayTags = computed(() =>
    props.product.tags ? props.product.tags.slice(0, 3) : [],
);
</script>

<template>
    <div
        class="group relative flex h-full flex-col overflow-hidden rounded-card border border-line bg-surface shadow-card transition-all duration-300 hover:-translate-y-1 hover:shadow-raised"
    >
        <Link
            :href="`/products/${product.slug}/${product.id}`"
            class="relative block aspect-[4/5] w-full overflow-hidden bg-surface-warm p-3"
        >
            <img
                v-if="displayImage"
                :src="displayImage"
                :alt="product.name"
                loading="lazy"
                decoding="async"
                class="h-full w-full rounded-lg object-cover object-center transition-transform duration-500 ease-out group-hover:scale-105"
                :class="{ 'opacity-70 grayscale': totalStock === 0 }"
            />
            <div
                v-else
                class="flex h-full w-full flex-col items-center justify-center text-gray-500"
            >
                <span class="text-xs font-medium">No Image</span>
            </div>

            <div
                class="absolute top-2 left-2 z-10 flex flex-col items-start gap-1 md:top-3 md:left-3 md:gap-2"
            >
                <div
                    v-if="isPerfectMatch"
                    class="bg-opacity-95 flex animate-in items-center gap-1 rounded-full border border-emerald-400/50 bg-emerald-500 px-2 py-0.5 text-[11px] font-bold tracking-wide text-white uppercase shadow-md backdrop-blur-sm duration-300 fade-in zoom-in md:px-3 md:py-1 md:text-xs"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-3 w-3 fill-current md:h-3.5 md:w-3.5"
                        viewBox="0 0 24 24"
                    >
                        <path
                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"
                        />
                    </svg>
                    <span class="hidden sm:inline">Perfect Match</span>
                    <span class="sm:hidden">Match</span>
                </div>
                <slot name="badge"></slot>
            </div>

            <div
                v-if="discountBadge && hasDiscount"
                class="absolute top-2 right-2 z-10 rounded-full bg-ink px-2 py-0.5 text-[11px] font-bold tracking-wide text-white uppercase shadow-sm md:top-3 md:right-3 md:px-3 md:py-1"
            >
                {{
                    discountBadge.type === 'percent'
                        ? `-${discountBadge.value}%`
                        : 'SALE'
                }}
            </div>

            <div
                v-if="totalStock === 0"
                class="absolute inset-0 z-20 flex items-center justify-center bg-white/50 backdrop-blur-[1px]"
            >
                <span
                    class="rounded-full border border-white/20 bg-black px-2 py-1 text-[11px] font-bold tracking-widest text-white uppercase md:px-3 md:py-1 md:text-xs"
                >
                    Sold Out
                </span>
            </div>
        </Link>

        <div class="relative flex flex-1 flex-col p-3 md:p-4">
            <div class="mb-1 flex items-center justify-between gap-1">
                <span
                    class="max-w-[60%] truncate text-[11px] font-extrabold tracking-widest text-gray-500 uppercase transition-colors hover:text-brand-700 md:text-xs"
                >
                    {{ displayBrand }}
                </span>
                <span
                    class="flex items-center gap-1 text-[11px] font-semibold md:text-xs"
                    :class="
                        totalStock > 0 ? 'text-emerald-700' : 'text-gray-300'
                    "
                >
                    <span
                        class="h-1.5 w-1.5 rounded-full"
                        :class="
                            totalStock > 0 ? 'bg-emerald-500' : 'bg-gray-300'
                        "
                    ></span>
                    <span>{{ totalStock > 0 ? `${totalStock}` : '-' }}</span>
                </span>
            </div>

            <Link :href="`/products/${product.slug}/${product.id}`">
                <h2
                    class="mb-1 line-clamp-2 min-h-[2.5em] text-xs leading-snug font-bold text-ink transition-colors group-hover:text-brand-700 md:text-sm"
                >
                    {{ product.name }}
                </h2>
            </Link>

            <div class="mb-2 flex items-center gap-1 md:mb-3">
                <svg
                    class="h-3 w-3 md:h-3.5 md:w-3.5"
                    :class="
                        ratingValue > 0
                            ? 'fill-current text-amber-400'
                            : 'fill-current text-gray-300'
                    "
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                >
                    <path
                        d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"
                    />
                </svg>

                <span
                    class="pt-0.5 text-xs font-bold text-gray-800 md:text-[11px]"
                >
                    {{ ratingValue > 0 ? ratingValue.toFixed(1) : 'New' }}
                </span>
                <span
                    class="ml-0.5 pt-0.5 text-[11px] text-gray-500 md:text-xs"
                >
                    ({{ reviewCount }})
                </span>
            </div>

            <div
                class="mb-2 hidden min-h-[20px] flex-wrap gap-1 sm:flex md:mb-4 md:min-h-[22px] md:gap-1.5"
            >
                <span
                    v-for="tag in displayTags"
                    :key="tag"
                    class="rounded border border-gray-100 bg-gray-50 px-1.5 py-0.5 text-[11px] font-bold tracking-wider text-gray-500 uppercase md:text-[11px]"
                >
                    {{ tag }}
                </span>
            </div>

            <div
                class="mt-auto flex items-end justify-between border-t border-gray-50 pt-2 md:pt-3"
            >
                <div class="flex flex-col">
                    <div v-if="hasDiscount" class="flex flex-col leading-none">
                        <span
                            class="mb-0.5 text-xs text-gray-500 line-through decoration-brand-600/40"
                        >
                            {{ formatIDR(displayPrice) }}
                        </span>
                        <span
                            class="text-sm font-extrabold text-brand-700 md:text-base"
                        >
                            {{ formatIDR(displayFinalPrice) }}
                        </span>
                    </div>
                    <div v-else>
                        <span
                            class="text-sm font-bold text-gray-900 md:text-base"
                        >
                            {{ formatIDR(displayPrice) }}
                        </span>
                    </div>
                </div>

                <Link
                    :href="`/products/${product.slug}/${product.id}`"
                    class="group/btn hidden min-h-11 items-center gap-1 rounded-full border border-brand-100 bg-brand-50 px-4 text-xs font-semibold text-brand-700 transition-colors hover:border-brand-600 hover:bg-brand-600 hover:text-white md:flex"
                >
                    <span>View</span>
                    <ArrowRight
                        class="h-3 w-3 transition-transform group-hover/btn:translate-x-0.5"
                    />
                </Link>
            </div>
        </div>
    </div>
</template>
