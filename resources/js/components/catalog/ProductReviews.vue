<script setup lang="ts">
import type { CatalogReview } from '@/lib/catalog-types';
import { ImageIcon, ShieldCheck, Star, Store, X } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const props = withDefaults(
    defineProps<{
        reviews?: CatalogReview[];
    }>(),
    { reviews: () => [] },
);

// --- LIGHTBOX STATE ---
const showLightbox = ref(false);
const activeImage = ref<string | null>(null);

const openLightbox = (imageUrl: string) => {
    activeImage.value = imageUrl;
    showLightbox.value = true;
    document.body.style.overflow = 'hidden';
};

const closeLightbox = () => {
    showLightbox.value = false;
    activeImage.value = null;
    document.body.style.overflow = 'auto';
};

// --- STATS LOGIC ---
const averageRating = computed(() => {
    if (!props.reviews.length) return 0;
    const sum = props.reviews.reduce((acc, r) => acc + r.rating, 0);
    return Number((sum / props.reviews.length).toFixed(1));
});

const totalReviews = computed(() => props.reviews.length);

const starCounts = computed(() => {
    const counts: Record<number, number> = { 5: 0, 4: 0, 3: 0, 2: 0, 1: 0 };
    props.reviews.forEach((r) => counts[r.rating]++);
    return counts;
});

const getPercentage = (star: number) => {
    if (!totalReviews.value) return 0;
    return Math.round((starCounts.value[star] / totalReviews.value) * 100);
};

// --- HELPERS ---
const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};

const getInitials = (name?: string | null) =>
    name ? name.charAt(0).toUpperCase() : 'U';
</script>

<template>
    <div
        class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm md:rounded-3xl"
    >
        <div
            class="border-b border-gray-100 bg-gradient-to-b from-gray-50/50 to-white p-6 md:p-8"
        >
            <h2 class="mb-6 text-xl font-black text-gray-900 md:text-2xl">
                Customer Reviews
            </h2>

            <div
                class="flex flex-col items-center gap-8 md:grid md:grid-cols-3"
            >
                <div
                    class="w-full border-b border-gray-100 pb-6 text-center md:border-r md:border-b-0 md:pr-8 md:pb-0 md:text-left"
                >
                    <div
                        class="mb-1 flex items-end justify-center gap-2 md:justify-start"
                    >
                        <span
                            class="text-5xl font-black tracking-tighter text-gray-900 md:text-6xl"
                            >{{ averageRating.toFixed(1) }}</span
                        >
                        <span
                            class="mb-2 text-lg font-bold text-gray-400 md:text-xl"
                            >/ 5</span
                        >
                    </div>
                    <div
                        class="mb-2 flex justify-center gap-1 text-amber-400 md:justify-start"
                    >
                        <Star
                            v-for="i in 5"
                            :key="i"
                            class="h-5 w-5"
                            :class="
                                i <= Math.round(averageRating)
                                    ? 'fill-current'
                                    : 'text-gray-200'
                            "
                        />
                    </div>
                    <p class="text-sm font-medium text-gray-500">
                        {{ totalReviews }} verified reviews
                    </p>
                </div>

                <div class="col-span-2 w-full space-y-2">
                    <div
                        v-for="star in [5, 4, 3, 2, 1]"
                        :key="star"
                        class="flex items-center gap-3"
                    >
                        <div
                            class="flex w-8 shrink-0 items-center gap-1 md:w-12"
                        >
                            <span class="text-sm font-bold text-gray-700">{{
                                star
                            }}</span>
                            <Star
                                class="h-3.5 w-3.5 fill-gray-400 text-gray-400"
                            />
                        </div>
                        <div
                            class="h-2 flex-1 overflow-hidden rounded-full bg-gray-100 md:h-2.5"
                        >
                            <div
                                class="h-full rounded-full bg-amber-400 transition-all duration-500 ease-out"
                                :style="{ width: getPercentage(star) + '%' }"
                            ></div>
                        </div>
                        <span
                            class="w-8 text-right text-xs font-medium text-gray-400"
                            >{{ getPercentage(star) }}%</span
                        >
                    </div>
                </div>
            </div>
        </div>

        <div class="p-6 md:p-8">
            <div v-if="reviews.length > 0" class="space-y-8 md:space-y-10">
                <div
                    v-for="review in reviews"
                    :key="review.id"
                    class="border-b border-gray-50 pb-8 last:border-0 last:pb-0 md:pb-10"
                >
                    <div class="flex gap-4">
                        <div class="shrink-0">
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-full border border-white bg-gradient-to-br from-rose-100 to-pink-200 text-base font-black text-rose-700 shadow-sm ring-2 ring-rose-50 md:h-12 md:w-12 md:text-lg"
                            >
                                {{ getInitials(review.user?.name) }}
                            </div>
                        </div>

                        <div class="min-w-0 flex-1">
                            <div
                                class="mb-1.5 flex flex-col sm:flex-row sm:items-center sm:justify-between"
                            >
                                <div>
                                    <h4
                                        class="flex flex-wrap items-center gap-2 text-sm font-bold text-gray-900 md:text-base"
                                    >
                                        {{ review.user?.name || 'Anonymous' }}
                                        <span
                                            class="inline-flex items-center gap-0.5 rounded-full border border-emerald-100 bg-emerald-50 px-2 py-0.5 text-[10px] font-bold tracking-wider text-emerald-700 uppercase"
                                        >
                                            <ShieldCheck class="h-3 w-3" />
                                            Verified
                                        </span>
                                    </h4>
                                </div>
                                <span
                                    class="mt-1 text-xs font-medium text-gray-400 sm:mt-0"
                                    >{{ formatDate(review.created_at) }}</span
                                >
                            </div>

                            <div class="mb-3 flex text-amber-400">
                                <Star
                                    v-for="i in 5"
                                    :key="i"
                                    class="h-3.5 w-3.5"
                                    :class="
                                        i <= review.rating
                                            ? 'fill-current'
                                            : 'text-gray-200'
                                    "
                                />
                            </div>

                            <div v-if="review.image" class="mb-4">
                                <div
                                    @click="
                                        openLightbox(`/storage/${review.image}`)
                                    "
                                    class="group relative h-16 w-16 cursor-zoom-in overflow-hidden rounded-xl border border-gray-200 bg-gray-50 shadow-sm transition-all hover:shadow-md md:h-20 md:w-20"
                                >
                                    <img
                                        :src="`/storage/${review.image}`"
                                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110"
                                    />
                                    <div
                                        class="absolute inset-0 flex items-center justify-center bg-black/0 transition-colors group-hover:bg-black/20"
                                    >
                                        <ImageIcon
                                            class="h-5 w-5 text-white opacity-0 drop-shadow-md transition-opacity group-hover:opacity-100 md:h-6 md:w-6"
                                        />
                                    </div>
                                </div>
                            </div>

                            <p
                                class="mb-4 text-sm leading-relaxed font-medium break-words text-gray-700"
                            >
                                {{ review.comment || 'No comment provided.' }}
                            </p>

                            <div
                                v-if="review.admin_reply"
                                class="relative mt-4 rounded-xl border border-gray-100 bg-gray-50 p-4 md:rounded-2xl"
                            >
                                <div
                                    class="absolute -top-2 left-6 h-4 w-4 rotate-45 transform border-t border-l border-gray-100 bg-gray-50"
                                ></div>

                                <div
                                    class="relative z-10 mb-2 flex items-center justify-between"
                                >
                                    <div class="flex items-center gap-2">
                                        <div
                                            class="flex h-5 w-5 items-center justify-center rounded-full bg-rose-600 text-white shadow-sm md:h-6 md:w-6"
                                        >
                                            <Store class="h-3 w-3" />
                                        </div>
                                        <span
                                            class="text-xs font-bold text-gray-900 md:text-sm"
                                            >Skin Lab Beauty</span
                                        >
                                        <span
                                            class="rounded bg-rose-100 px-1.5 py-0.5 text-[9px] font-bold text-rose-600 uppercase"
                                            >Seller</span
                                        >
                                    </div>
                                    <span
                                        class="text-[10px] font-medium text-gray-400 md:text-xs"
                                    >
                                        {{
                                            formatDate(
                                                review.reply_at ||
                                                    review.updated_at ||
                                                    review.created_at,
                                            )
                                        }}
                                    </span>
                                </div>
                                <p
                                    class="pl-7 text-xs leading-relaxed text-gray-600 md:pl-8 md:text-sm"
                                >
                                    {{ review.admin_reply }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div v-else class="py-12 text-center md:py-16">
                <div
                    class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full border border-gray-100 bg-gray-50 md:h-20 md:w-20"
                >
                    <Star class="h-6 w-6 text-gray-300 md:h-8 md:w-8" />
                </div>
                <h3 class="text-base font-bold text-gray-900 md:text-lg">
                    No reviews yet
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    Be the first to share your experience with this product!
                </p>
            </div>
        </div>

        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="showLightbox"
                class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/90 p-4 backdrop-blur-sm"
                @click="closeLightbox"
            >
                <button
                    class="absolute top-4 right-4 z-50 rounded-full bg-white/10 p-2 text-white/70 backdrop-blur-md transition-all hover:bg-white/20 hover:text-white md:top-6 md:right-6"
                    @click="closeLightbox"
                >
                    <X class="h-6 w-6 md:h-8 md:w-8" />
                </button>

                <img
                    :src="activeImage ?? undefined"
                    class="max-h-[85vh] max-w-full animate-in rounded-lg object-contain shadow-2xl duration-300 select-none zoom-in-95"
                    @click.stop
                />
            </div>
        </Transition>
    </div>
</template>
