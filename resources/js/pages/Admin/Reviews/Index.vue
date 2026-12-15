<script setup lang="ts">
import PaginationLinks from '@/components/Admin/PaginationLinks.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { AdminReviewRow } from '@/lib/admin-types';
import type { Paginator } from '@/lib/catalog-types';
import { Head, router, useForm } from '@inertiajs/vue3';
import {
    Eye,
    EyeOff,
    Filter,
    ImageIcon,
    MessageSquare,
    Quote,
    Reply,
    Search,
    Send,
    ShieldCheck,
    Star,
    Trash2,
    User,
    X,
} from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { ref, watch } from 'vue';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    reviews: Paginator<AdminReviewRow>;
    filters: { search?: string | null; rating?: string | number | null };
}>();

// --- State Management ---
const search = ref(props.filters.search || '');
const ratingFilter = ref(props.filters.rating || 'all');

// --- Modal State (Reply) ---
const showReplyModal = ref(false);
const selectedReview = ref<AdminReviewRow | null>(null);
const replyForm = useForm({
    reply: '',
});

// --- LIGHTBOX STATE (POPUP GAMBAR) ---
const showLightbox = ref(false);
const activeImage = ref<string | null>(null);

const openLightbox = (imageUrl: string) => {
    activeImage.value = imageUrl;
    showLightbox.value = true;
    // Mencegah scroll pada body background saat popup terbuka
    document.body.style.overflow = 'hidden';
};

const closeLightbox = () => {
    showLightbox.value = false;
    activeImage.value = null;
    // Mengaktifkan kembali scroll
    document.body.style.overflow = 'auto';
};

// --- Search & Filter Watcher ---
let timeout: ReturnType<typeof setTimeout> | undefined;
watch([search, ratingFilter], () => {
    clearTimeout(timeout);
    timeout = setTimeout(() => {
        router.get(
            route('admin.reviews.index'),
            {
                search: search.value,
                rating: ratingFilter.value,
            },
            { preserveState: true, replace: true },
        );
    }, 300);
});

// --- Actions ---

const toggleHidden = (review: AdminReviewRow) => {
    router.patch(
        route('admin.reviews.toggle', review.id),
        {},
        { preserveScroll: true },
    );
};

const deleteReview = (id: number) => {
    Swal.fire({
        title: 'Delete Review?',
        text: "This action is permanent. Use 'Hide' for temporary removal.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        confirmButtonText: 'Yes, Delete',
        cancelButtonColor: '#6b7280',
        background: '#fff',
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(route('admin.reviews.destroy', id));
        }
    });
};

// Open Modal & Pre-fill Data
const openReplyModal = (review: AdminReviewRow) => {
    selectedReview.value = review;
    replyForm.reply = review.admin_reply || '';
    showReplyModal.value = true;
};

// Submit Reply Form
const submitReply = () => {
    if (!replyForm.reply.trim() || !selectedReview.value) return;

    replyForm.post(route('admin.reviews.reply', selectedReview.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            showReplyModal.value = false;
            replyForm.reset();
            Swal.fire({
                icon: 'success',
                title: 'Sent!',
                text: 'Reply has been posted successfully.',
                timer: 1500,
                showConfirmButton: false,
            });
        },
    });
};

const formatDate = (date: string) =>
    new Date(date).toLocaleDateString('en-GB', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
</script>

<template>
    <Head title="Reviews" />

    <div class="mx-auto min-h-screen max-w-7xl">
        <div
            class="mb-10 flex flex-col justify-between gap-6 md:flex-row md:items-end"
        >
            <div>
                <h1
                    class="flex items-center gap-3 text-4xl font-black tracking-tight text-gray-900"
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
                        v-model="ratingFilter"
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
                        v-model="search"
                        type="text"
                        placeholder="Search content..."
                        class="w-full rounded-xl border border-gray-200 bg-white py-2.5 pr-4 pl-10 text-sm text-gray-900 shadow-sm transition-all placeholder:text-gray-400 focus:border-brand-600 focus:ring-brand-600"
                    />
                </div>
            </div>
        </div>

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
                            @click="openLightbox(`/storage/${review.image}`)"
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
                            "{{
                                review.comment ||
                                'No textual comment provided.'
                            }}"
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
                        @click="openReplyModal(review)"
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
                            @click="toggleHidden(review)"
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
                            @click="deleteReview(review.id)"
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
                @click="
                    ratingFilter = 'all';
                    search = '';
                "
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

        <div
            v-if="showReplyModal"
            class="fixed inset-0 z-[100] flex items-center justify-center px-4 sm:px-0"
        >
            <div
                class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"
                @click="showReplyModal = false"
            ></div>
            <div
                class="relative w-full max-w-lg transform animate-in overflow-hidden rounded-3xl bg-white shadow-2xl ring-1 ring-gray-100 transition-all duration-300 zoom-in-95"
            >
                <div
                    class="flex items-center justify-between border-b border-gray-100 bg-white px-8 py-5"
                >
                    <div>
                        <h3
                            class="flex items-center gap-2 text-xl font-black text-gray-900"
                        >
                            <Reply class="h-5 w-5 text-brand-700" /> Reply to
                            Review
                        </h3>
                        <p class="mt-1 text-xs text-gray-500">
                            Engage with your customer professionally.
                        </p>
                    </div>
                    <button
                        @click="showReplyModal = false"
                        class="rounded-full p-2 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-600"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>
                <div class="p-8">
                    <div
                        class="relative mb-6 rounded-2xl border border-gray-100 bg-gray-50 p-5"
                    >
                        <div class="absolute top-4 right-4 text-gray-200">
                            <Quote class="h-8 w-8 opacity-50" />
                        </div>
                        <div class="mb-2 flex items-center gap-2">
                            <span class="text-sm font-bold text-gray-900">{{
                                selectedReview?.user?.name
                            }}</span>
                            <div class="flex">
                                <Star
                                    v-for="i in 5"
                                    :key="i"
                                    class="h-3 w-3"
                                    :class="
                                        i <= (selectedReview?.rating ?? 0)
                                            ? 'fill-amber-400 text-amber-400'
                                            : 'text-gray-300'
                                    "
                                />
                            </div>
                        </div>
                        <p
                            class="relative z-10 line-clamp-3 text-sm leading-relaxed text-gray-600 italic"
                        >
                            "{{
                                selectedReview?.comment ||
                                'No textual comment.'
                            }}"
                        </p>
                    </div>
                    <div class="relative">
                        <label
                            class="mb-2 ml-1 block text-xs font-bold tracking-wider text-gray-500 uppercase"
                            >Your Response</label
                        >
                        <textarea
                            v-model="replyForm.reply"
                            rows="5"
                            class="w-full resize-none rounded-2xl border-gray-200 bg-white p-4 text-sm text-gray-900 shadow-sm transition-all placeholder:text-gray-400 focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10"
                            placeholder="Type a thank you note or apology here..."
                        ></textarea>
                        <div class="mt-2 ml-1 flex justify-between">
                            <p
                                v-if="replyForm.errors.reply"
                                class="text-xs font-bold text-red-500"
                            >
                                {{ replyForm.errors.reply }}
                            </p>
                            <p v-else class="text-[10px] text-gray-400">
                                Please be polite.
                            </p>
                        </div>
                    </div>
                </div>
                <div
                    class="flex justify-end gap-3 border-t border-gray-100 bg-gray-50 px-8 py-5"
                >
                    <button
                        @click="showReplyModal = false"
                        class="rounded-xl border border-transparent px-5 py-2.5 text-sm font-bold text-gray-600 transition-all hover:border-gray-200 hover:bg-white hover:text-gray-800 hover:shadow-sm"
                    >
                        Cancel
                    </button>
                    <button
                        @click="submitReply"
                        :disabled="replyForm.processing || !replyForm.reply"
                        class="flex items-center gap-2 rounded-xl bg-brand-600 px-6 py-2.5 text-sm font-bold text-white transition-all hover:-translate-y-0.5 hover:shadow-lg hover:shadow-brand-100 active:translate-y-0 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <span v-if="replyForm.processing" class="animate-spin"
                            >⏳</span
                        ><Send v-else class="h-4 w-4" />
                        {{ replyForm.processing ? 'Posting...' : 'Post Reply' }}
                    </button>
                </div>
            </div>
        </div>

        <div
            v-if="showLightbox"
            class="fixed inset-0 z-[9999] flex animate-in items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm duration-200 fade-in"
            @click="closeLightbox"
        >
            <button
                class="absolute top-6 right-6 z-50 rounded-full bg-white/10 p-2 text-white/70 backdrop-blur-md transition-all hover:bg-white/20 hover:text-white"
                @click="closeLightbox"
            >
                <X class="h-8 w-8" />
            </button>

            <img
                :src="activeImage ?? undefined"
                class="max-h-[85vh] max-w-full animate-in rounded-lg object-contain shadow-2xl duration-300 select-none zoom-in-95"
                @click.stop
            />

            <p
                class="absolute bottom-6 text-xs font-bold tracking-widest text-white/60 uppercase"
            >
                Tap outside to close
            </p>
        </div>
    </div>
</template>
