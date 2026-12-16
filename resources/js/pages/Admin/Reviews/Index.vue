<script setup lang="ts">
import AdminReviewLightbox from '@/components/admin/reviews/AdminReviewLightbox.vue';
import AdminReviewReplyModal from '@/components/admin/reviews/AdminReviewReplyModal.vue';
import AdminReviewsList from '@/components/admin/reviews/AdminReviewsList.vue';
import { useAdminReviews } from '@/composables/useAdminReviews';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { AdminReviewRow } from '@/lib/admin-types';
import type { Paginator } from '@/lib/catalog-types';
import { Head } from '@inertiajs/vue3';
import { Filter, Search } from 'lucide-vue-next';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    reviews: Paginator<AdminReviewRow>;
    filters: { search?: string | null; rating?: string | number | null };
}>();

const {
    search,
    ratingFilter,
    showReplyModal,
    selectedReview,
    replyForm,
    showLightbox,
    activeImage,
    openLightbox,
    closeLightbox,
    toggleHidden,
    deleteReview,
    openReplyModal,
    submitReply,
    formatDate,
} = useAdminReviews(props.filters);

const clearFilters = () => {
    ratingFilter.value = 'all';
    search.value = '';
};
</script>

<template>
    <Head title="Reviews" />

    <div class="mx-auto min-h-screen max-w-7xl">
        <div
            class="mb-10 flex flex-col justify-between gap-6 md:flex-row md:items-end"
        >
            <div>
                <h1
                    class="flex items-center gap-3 text-2xl font-black tracking-tight text-gray-900 md:text-3xl"
                >
                    <span class="bg-brand-600 bg-clip-text text-transparent"
                        >User Reviews</span
                    >
                </h1>
                <p class="mt-2 font-medium text-gray-500">
                    Manage customer feedback & reputation
                </p>
            </div>

            <div class="flex w-full flex-wrap gap-3 md:w-auto">
                <div class="relative">
                    <Filter
                        class="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-gray-400"
                    />
                    <select
                        :value="ratingFilter"
                        @change="
                            (e) =>
                                (ratingFilter = (e.target as HTMLSelectElement)
                                    .value)
                        "
                        class="cursor-pointer appearance-none rounded-xl border border-gray-200 bg-white py-2.5 pr-8 pl-10 text-sm font-bold text-gray-700 shadow-sm transition-colors hover:border-brand-600 focus:border-brand-600 focus:ring-brand-600"
                    >
                        <option value="all">All Stars</option>
                        <option value="5">5 Stars Only</option>
                        <option value="4">4 Stars Only</option>
                        <option value="3">3 Stars Only</option>
                        <option value="2">2 Stars Only</option>
                        <option value="1">1 Star Only</option>
                    </select>
                </div>

                <div class="relative flex-1 md:w-64">
                    <Search
                        class="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-gray-400"
                    />
                    <input
                        :value="search"
                        @input="
                            (e) =>
                                (search = (e.target as HTMLInputElement).value)
                        "
                        type="text"
                        placeholder="Search content..."
                        class="w-full rounded-xl border border-gray-200 bg-white py-2.5 pr-4 pl-10 text-sm text-gray-900 shadow-sm transition-all placeholder:text-gray-400 focus:border-brand-600 focus:ring-brand-600"
                    />
                </div>
            </div>
        </div>

        <AdminReviewsList
            :reviews="reviews"
            :format-date="formatDate"
            @view-image="openLightbox"
            @reply="openReplyModal"
            @toggle-hidden="toggleHidden"
            @delete="deleteReview"
            @clear-filters="clearFilters"
        />

        <AdminReviewReplyModal
            :show="showReplyModal"
            :review="selectedReview"
            :form="replyForm"
            @close="showReplyModal = false"
            @submit="submitReply"
            @update:reply="(v) => (replyForm.reply = v)"
        />

        <AdminReviewLightbox
            :show="showLightbox"
            :image="activeImage"
            @close="closeLightbox"
        />
    </div>
</template>
