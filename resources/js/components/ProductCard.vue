<script setup lang="ts">
import { useFormatting } from '@/composables/useFormatting';
import { Link, usePage } from '@inertiajs/vue3';
import { ArrowRight } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
});

const { formatCurrency } = useFormatting();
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
    if (props.product.reviews?.length > 0) {
        const total = props.product.reviews.reduce(
            (acc, review) => acc + Number(review.rating),
            0,
        );
        return (total / props.product.reviews.length).toFixed(1);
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
        ? props.product.variants.reduce((sum, v) => sum + v.stock, 0)
        : 0,
);
const displayTags = computed(() =>
    props.product.tags ? props.product.tags.slice(0, 3) : [],
);
</script>

<template>
    <div
        class="group relative flex h-full flex-col overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl md:rounded-2xl"
    >
        <Link
            :href="`/products/${product.slug}/${product.id}`"
            class="relative block aspect-square w-full overflow-hidden bg-[#F5F5F7] p-3"
        >
            <img
                v-if="displayImage"
                :src="displayImage"
                :alt="product.name"
                class="h-full w-full rounded-lg object-cover object-center mix-blend-multiply transition-transform duration-700 ease-in-out group-hover:scale-105 md:rounded-xl"
                :class="{ 'opacity-70 grayscale': totalStock === 0 }"
            />
            <div
                v-else
                class="flex h-full w-full flex-col items-center justify-center text-gray-300"
            >
                <span class="text-xs font-medium">No Image</span>
            </div>

            <div
                class="absolute top-2 left-2 z-10 flex flex-col items-start gap-1 md:top-3 md:left-3 md:gap-2"
            >
                <div
                    v-if="isPerfectMatch"
                    class="bg-opacity-95 flex animate-in items-center gap-1 rounded-full border border-emerald-400/50 bg-emerald-500 px-2 py-0.5 text-[9px] font-bold tracking-wide text-white uppercase shadow-md backdrop-blur-sm duration-300 fade-in zoom-in md:px-3 md:py-1 md:text-[10px]"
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
                class="bg-opacity-95 absolute top-2 right-2 z-10 rounded-full border border-rose-400/50 bg-rose-600 px-2 py-0.5 text-[9px] font-bold tracking-wide text-white uppercase shadow-sm backdrop-blur-sm md:top-3 md:right-3 md:px-3 md:py-1 md:text-[10px]"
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
                    class="rounded-full border border-white/20 bg-black px-2 py-1 text-[9px] font-bold tracking-widest text-white uppercase md:px-3 md:py-1 md:text-[10px]"
                >
                    Sold Out
                </span>
            </div>
        </Link>

        <div class="relative flex flex-1 flex-col p-2.5 md:p-4">
            <div class="mb-1 flex items-center justify-between gap-1">
                <span
                    class="max-w-[60%] truncate text-[9px] font-extrabold tracking-widest text-gray-400 uppercase transition-colors hover:text-rose-500 md:text-[10px]"
                >
                    {{ displayBrand }}
                </span>
                <span
                    class="flex items-center gap-1 text-[9px] font-semibold md:text-[10px]"
                    :class="
                        totalStock > 0 ? 'text-emerald-600' : 'text-gray-300'
                    "
                >
                    <span
                        class="h-1.5 w-1.5 rounded-full"
                        :class="
                            totalStock > 0 ? 'bg-emerald-500' : 'bg-gray-300'
                        "
                    ></span>
                    <span class="opacity-80">{{
                        totalStock > 0 ? `${totalStock}` : '-'
                    }}</span>
                </span>
            </div>

            <Link :href="`/products/${product.slug}/${product.id}`">
                <h2
                    class="mb-1 line-clamp-2 min-h-[2.5em] text-xs leading-snug font-bold text-gray-900 transition-colors group-hover:text-rose-600 md:text-sm"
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
                    class="pt-0.5 text-[10px] font-bold text-gray-800 md:text-[11px]"
                >
                    {{ ratingValue > 0 ? ratingValue : 'New' }}
                </span>
                <span
                    class="ml-0.5 pt-0.5 text-[9px] text-gray-400 md:text-[10px]"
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
                    class="rounded border border-gray-100 bg-gray-50 px-1.5 py-0.5 text-[8px] font-bold tracking-wider text-gray-500 uppercase md:text-[9px]"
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
                            class="mb-0.5 text-[9px] text-gray-400 line-through decoration-rose-300 md:text-[10px]"
                        >
                            {{ formatCurrency(displayPrice) }}
                        </span>
                        <span
                            class="text-sm font-extrabold text-rose-600 md:text-base"
                        >
                            {{ formatCurrency(displayFinalPrice) }}
                        </span>
                    </div>
                    <div v-else>
                        <span
                            class="text-sm font-bold text-gray-900 md:text-base"
                        >
                            {{ formatCurrency(displayPrice) }}
                        </span>
                    </div>
                </div>

                <Link
                    :href="`/products/${product.slug}/${product.id}`"
                    class="group/btn hidden items-center gap-1 rounded-full border border-rose-100 bg-rose-50 px-4 py-1.5 text-[11px] font-bold tracking-wide text-rose-600 shadow-sm transition-all hover:border-rose-600 hover:bg-rose-600 hover:text-white hover:shadow-md md:flex"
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
