<script setup lang="ts">
import PaginationLinks from '@/components/Admin/PaginationLinks.vue';
import type { AdminReviewRow } from '@/lib/admin-types';
import type { Paginator } from '@/lib/catalog-types';
import {
    Eye,
    EyeOff,
    ImageIcon,
    MessageSquare,
    Reply,
    ShieldCheck,
    Star,
    Trash2,
    User,
} from 'lucide-vue-next';

/**
 * Reviews card grid with empty state and pagination.
 * Extracted verbatim from pages/Admin/Reviews/Index.vue.
 */
defineProps<{
    reviews: Paginator<AdminReviewRow>;
    formatDate: (dateString: string) => string;
}>();

defineEmits<{
    'view-image': [url: string];
    reply: [review: AdminReviewRow];
    'toggle-hidden': [review: AdminReviewRow];
    delete: [id: number];
    'clear-filters': [];
}>();
</script>

<template>
    <div
        v-if="reviews.data.length > 0"
        class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3"
    >
        <div
            v-for="review in reviews.data"
            :key="review.id"
            class="group relative flex flex-col rounded-3xl border bg-white transition-all duration-300"
            :class="[
                review.is_hidden
                    ? 'border-red-100 bg-red-50/30'
                    : 'border-gray-100 hover:border-brand-100 hover:shadow-xl hover:shadow-brand-100',
            ]"
        >
            <div
                v-if="review.is_hidden"
                class="absolute top-4 right-4 z-10 flex items-center gap-1 rounded-full border border-red-200 bg-red-100 px-3 py-1 text-[10px] font-black tracking-wider text-red-600 uppercase"
            >
                <EyeOff class="h-3 w-3" /> Hidden
            </div>

            <div class="mb-3 flex items-center justify-between px-6 pt-6">
                <div class="flex items-center gap-3">
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-white bg-gradient-to-br from-gray-100 to-gray-200 font-bold text-gray-500 shadow-sm"
                    >
                        <span v-if="review.user?.name">{{
                            review.user.name.charAt(0)
                        }}</span>
                        <User v-else class="h-5 w-5" />
                    </div>
                    <div>
                        <p
                            class="flex items-center gap-1 text-sm leading-tight font-bold text-gray-900"
                        >
                            {{ review.user?.name }}
                            <ShieldCheck
                                class="h-3 w-3 text-emerald-500"
                                fill="currentColor"
                            />
                        </p>
                        <p class="mt-0.5 text-xs text-gray-400">
                            {{ formatDate(review.created_at) }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex-1 px-6">
                <div class="mb-3 flex gap-0.5">
                    <Star
                        v-for="i in 5"
                        :key="i"
                        class="h-4 w-4"
                        :class="
                            i <= review.rating
                                ? 'fill-amber-400 text-amber-400'
                                : 'fill-gray-100 text-gray-200'
                        "
                    />
                </div>

                <div v-if="review.image" class="mb-4">
                    <div
                        @click="$emit('view-image', `/storage/${review.image}`)"
                        class="group relative block h-24 w-24 cursor-zoom-in overflow-hidden rounded-2xl border border-gray-200 bg-gray-50 shadow-sm transition-all hover:shadow-md"
                    >
                        <img
                            :src="`/storage/${review.image}`"
                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110"
                        />
                        <div
                            class="absolute inset-0 flex items-center justify-center bg-black/0 transition-colors group-hover:bg-black/10"
                        >
                            <ImageIcon
                                class="h-6 w-6 text-white opacity-0 drop-shadow-sm transition-opacity group-hover:opacity-100"
                            />
                        </div>
                    </div>
                </div>

                <div class="relative mb-4">
                    <MessageSquare
                        class="absolute -top-1 -left-1 h-4 w-4 -scale-x-100 transform text-gray-200"
                    />
                    <p
                        class="relative z-10 pl-5 text-sm leading-relaxed font-medium text-gray-700 italic"
                    >
                        "{{ review.comment || 'No textual comment provided.' }}"
                    </p>
                </div>
            </div>

            <div class="mt-auto px-6">
                <div
                    class="flex items-center gap-2 rounded-xl border border-gray-100 bg-gray-50 p-2 transition-colors group-hover:border-brand-100 group-hover:bg-brand-50/50"
                >
                    <div
                        class="h-8 w-8 flex-shrink-0 rounded-lg border border-gray-100 bg-white p-0.5"
                    >
                        <img
                            :src="
                                review.product?.image_url ||
                                '/images/placeholder.png'
                            "
                            class="h-full w-full rounded-md object-cover"
                        />
                    </div>
                    <p
                        class="line-clamp-1 text-xs font-bold text-gray-600 transition-colors group-hover:text-brand-700"
                    >
                        {{ review.product?.name }}
                    </p>
                </div>
            </div>

            <div v-if="review.admin_reply" class="mt-4 px-6">
                <div
                    class="relative rounded-xl border border-blue-100 bg-blue-50/80 p-3"
                >
                    <div
                        class="absolute -top-2 left-6 h-4 w-4 rotate-45 transform border-t border-l border-blue-100 bg-blue-50"
                    ></div>
                    <p
                        class="mb-1 flex items-center gap-1 text-[10px] font-bold tracking-wide text-blue-600 uppercase"
                    >
                        <Reply class="h-3 w-3" /> You Replied:
                    </p>
                    <p
                        class="text-xs leading-relaxed font-medium text-blue-800"
                    >
                        {{ review.admin_reply }}
                    </p>
                </div>
            </div>

            <div
                class="mt-4 flex items-center justify-between rounded-b-3xl border-t border-gray-100 bg-gray-50/30 p-4"
            >
                <button
                    @click="$emit('reply', review)"
                    class="flex items-center gap-1.5 rounded-lg px-3 py-2 text-xs font-bold transition-all"
                    :class="
                        review.admin_reply
                            ? 'text-blue-600 hover:bg-blue-50'
                            : 'text-gray-600 hover:bg-white hover:text-brand-700 hover:shadow-sm'
                    "
                >
                    <Reply class="h-3.5 w-3.5" />
                    {{ review.admin_reply ? 'Edit Reply' : 'Reply' }}
                </button>

                <div class="flex gap-1">
                    <button
                        @click="$emit('toggle-hidden', review)"
                        class="rounded-lg p-2 text-gray-400 transition-all hover:bg-white hover:shadow-sm"
                        :class="
                            review.is_hidden
                                ? 'text-emerald-600 hover:text-emerald-700'
                                : 'hover:text-gray-600'
                        "
                        :title="
                            review.is_hidden ? 'Show Review' : 'Hide Review'
                        "
                    >
                        <component
                            :is="review.is_hidden ? Eye : EyeOff"
                            class="h-4 w-4"
                        />
                    </button>

                    <button
                        @click="$emit('delete', review.id)"
                        class="rounded-lg p-2 text-gray-400 transition-all hover:bg-white hover:text-red-600 hover:shadow-sm"
                        title="Delete Permanently"
                    >
                        <Trash2 class="h-4 w-4" />
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div
        v-else
        class="flex flex-col items-center justify-center rounded-3xl border border-dashed border-gray-300 bg-white py-20"
    >
        <div
            class="mb-4 flex h-24 w-24 items-center justify-center rounded-full bg-gray-50"
        >
            <Star class="h-10 w-10 text-gray-300" />
        </div>
        <h3 class="text-lg font-bold text-gray-900">No reviews found</h3>
        <p class="mt-1 text-sm text-gray-500">
            Try adjusting your search or filters.
        </p>
        <button
            @click="$emit('clear-filters')"
            class="mt-4 text-sm font-bold text-brand-700 hover:underline"
        >
            Clear Filters
        </button>
    </div>

    <div v-if="reviews.links.length > 3" class="mt-8 flex justify-center">
        <div
            class="flex flex-wrap gap-1 rounded-2xl border border-gray-100 bg-white p-1.5 shadow-sm"
        >
            <PaginationLinks
                :links="reviews.links"
                item-class="inline-flex min-h-11 items-center rounded-xl px-4 py-2 text-sm font-bold transition-all"
                active-class="bg-brand-600 text-white shadow-md shadow-brand-100"
                inactive-class="text-gray-500 hover:bg-gray-50 hover:text-gray-900"
            />
        </div>
    </div>
</template>
