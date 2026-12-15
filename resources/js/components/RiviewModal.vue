<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import {
    Camera,
    ChevronDown,
    MessageSquarePlus,
    Star,
    Trash2,
    X,
} from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { computed, ref, watch } from 'vue';

const props = defineProps<{
    show?: boolean;
    product?: { id: number; name: string; image?: string | null } | null;
    orderId?: number | null;
}>();

const emit = defineEmits(['close']);

const form = useForm<{
    product_id: number | string;
    order_id: number | string;
    rating: number;
    comment: string;
    image: File | null;
}>({
    product_id: '',
    order_id: '',
    rating: 0,
    comment: '',
    image: null,
});

const imagePreview = ref<string | null>(null);

// Dynamic Helper Text
const ratingText = computed(() => {
    const texts = [
        'Tap a Star',
        'Terrible',
        'Bad',
        'Average',
        'Good',
        'Perfect!',
    ];
    return texts[form.rating];
});

// Reset form on open
watch(
    () => props.show,
    (newVal) => {
        if (newVal && props.product) {
            form.reset();
            form.product_id = props.product.id;
            form.order_id = props.orderId ?? '';
            form.rating = 0;
            imagePreview.value = null;
        }
    },
);

const setRating = (star: number) => (form.rating = star);

const handleImageUpload = (event: Event) => {
    const file = (event.target as HTMLInputElement).files?.[0];
    if (file) {
        form.image = file;
        imagePreview.value = URL.createObjectURL(file);
    }
};

const removeImage = () => {
    form.image = null;
    imagePreview.value = null;
};

const submitReview = () => {
    if (form.rating === 0) return;

    form.post(route('reviews.store'), {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => {
            emit('close');
            Swal.fire({
                icon: 'success',
                title: 'Review Submitted',
                text: 'Thanks for your feedback!',
                confirmButtonColor: '#e11d48',
            });
        },
    });
};
</script>

<template>
    <div v-if="show">
        <div
            class="fixed inset-0 z-[100] bg-gray-900/60 backdrop-blur-sm transition-opacity"
            @click="$emit('close')"
        ></div>

        <div
            class="pointer-events-none fixed inset-0 z-[101] hidden items-center justify-center p-4 md:flex"
        >
            <div
                class="pointer-events-auto flex max-h-[85vh] w-full max-w-lg animate-in flex-col overflow-hidden rounded-3xl bg-white shadow-2xl ring-1 ring-white/20 duration-200 zoom-in-95"
            >
                <div
                    class="z-10 flex shrink-0 items-center justify-between border-b border-gray-100 bg-white px-6 py-4 shadow-sm"
                >
                    <h3
                        class="flex items-center gap-2 text-xl font-black text-gray-900"
                    >
                        <MessageSquarePlus class="h-6 w-6 text-rose-600" />
                        Write a Review
                    </h3>
                    <button
                        @click="$emit('close')"
                        class="rounded-full p-2 text-gray-500 transition-colors hover:bg-gray-100"
                    >
                        <X class="h-6 w-6" />
                    </button>
                </div>

                <div class="custom-scrollbar overflow-y-auto bg-white p-6">
                    <div
                        class="mb-6 flex items-center gap-4 rounded-2xl border border-rose-100 bg-rose-50 p-3"
                    >
                        <div
                            class="h-14 w-14 flex-shrink-0 rounded-xl border border-rose-100 bg-white p-1 shadow-sm"
                        >
                            <img
                                :src="
                                    product?.image || '/images/placeholder.png'
                                "
                                class="h-full w-full rounded-lg object-cover"
                            />
                        </div>
                        <div>
                            <p
                                class="mb-0.5 text-[10px] font-bold tracking-wider text-rose-500 uppercase"
                            >
                                Purchased Item
                            </p>
                            <p
                                class="line-clamp-2 text-sm leading-snug font-bold text-gray-900"
                            >
                                {{ product?.name }}
                            </p>
                        </div>
                    </div>

                    <div class="mb-8 border-b border-gray-100 pb-6 text-center">
                        <p class="mb-3 text-sm font-bold text-gray-600">
                            How was the quality?
                        </p>
                        <div class="mb-2 flex justify-center gap-3">
                            <button
                                v-for="star in 5"
                                :key="star"
                                @click="setRating(star)"
                                type="button"
                                class="group transition-all duration-200 hover:scale-110 focus:outline-none"
                            >
                                <Star
                                    class="h-10 w-10 transition-colors duration-200"
                                    :class="
                                        star <= form.rating
                                            ? 'fill-amber-400 text-amber-400 drop-shadow-sm'
                                            : 'text-gray-300 group-hover:text-amber-300'
                                    "
                                    stroke-width="2"
                                />
                            </button>
                        </div>
                        <p
                            class="h-6 text-sm font-bold transition-all duration-300"
                            :class="
                                form.rating > 0
                                    ? 'text-rose-600'
                                    : 'text-gray-300'
                            "
                        >
                            {{ ratingText }}
                        </p>
                        <p
                            v-if="form.errors.rating"
                            class="mt-2 inline-block rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-500"
                        >
                            {{ form.errors.rating }}
                        </p>
                    </div>

                    <div class="mb-6">
                        <label
                            class="mb-2 ml-1 block text-sm font-bold text-gray-800"
                            >Add Photo (Optional)</label
                        >

                        <div
                            v-if="!imagePreview"
                            class="group relative cursor-pointer"
                        >
                            <input
                                type="file"
                                @change="handleImageUpload"
                                accept="image/*"
                                class="absolute inset-0 z-10 h-full w-full cursor-pointer opacity-0"
                            />
                            <div
                                class="flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50 p-5 transition-all group-hover:border-rose-400 group-hover:bg-rose-50"
                            >
                                <div
                                    class="mb-2 flex h-12 w-12 items-center justify-center rounded-full bg-white text-gray-400 shadow-sm transition-all group-hover:scale-110 group-hover:text-rose-500"
                                >
                                    <Camera class="h-6 w-6" />
                                </div>
                                <p
                                    class="text-xs font-bold text-gray-600 group-hover:text-rose-600"
                                >
                                    Tap to upload photo
                                </p>
                                <p class="mt-1 text-[10px] text-gray-400">
                                    JPG, PNG (Max 2MB)
                                </p>
                            </div>
                        </div>

                        <div
                            v-else
                            class="group relative h-48 w-full overflow-hidden rounded-2xl border border-gray-200 shadow-sm"
                        >
                            <img
                                :src="imagePreview"
                                class="h-full w-full object-cover"
                            />
                            <div
                                class="absolute inset-0 flex items-center justify-center gap-2 bg-black/50 opacity-0 transition-opacity group-hover:opacity-100"
                            >
                                <button
                                    @click="removeImage"
                                    class="flex items-center gap-1 rounded-full bg-white px-4 py-2 text-xs font-bold text-red-600 shadow-lg hover:bg-red-50"
                                >
                                    <Trash2 class="h-4 w-4" /> Remove
                                </button>
                            </div>
                        </div>
                        <p
                            v-if="form.errors.image"
                            class="mt-1 ml-1 text-xs font-bold text-red-500"
                        >
                            {{ form.errors.image }}
                        </p>
                    </div>

                    <div class="relative mb-2">
                        <label
                            class="mb-2 ml-1 block text-sm font-bold text-gray-800"
                            >Tell us more</label
                        >
                        <textarea
                            v-model="form.comment"
                            rows="3"
                            class="w-full resize-none rounded-2xl border border-gray-300 bg-white p-4 text-sm text-gray-900 shadow-sm transition-all placeholder:text-gray-400 focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10"
                            placeholder="What did you like? What could be better?"
                        ></textarea>
                        <div class="mt-1 flex justify-end px-1">
                            <span class="text-[10px] font-medium text-gray-400"
                                >{{ form.comment.length }} chars</span
                            >
                        </div>
                        <p
                            v-if="form.errors.comment"
                            class="mt-1 ml-1 text-xs font-bold text-red-500"
                        >
                            {{ form.errors.comment }}
                        </p>
                    </div>
                </div>

                <div
                    class="flex shrink-0 justify-end gap-3 border-t border-gray-100 bg-gray-50 px-6 py-4"
                >
                    <button
                        @click="$emit('close')"
                        class="rounded-xl border border-gray-200 bg-white px-6 py-3 text-sm font-bold text-gray-600 shadow-sm transition-all hover:bg-gray-100"
                    >
                        Cancel
                    </button>
                    <button
                        @click="submitReview"
                        :disabled="form.processing || form.rating === 0"
                        class="flex items-center gap-2 rounded-xl bg-gradient-to-r from-rose-600 to-pink-600 px-6 py-3 text-sm font-bold text-white transition-all hover:-translate-y-0.5 hover:shadow-lg hover:shadow-rose-200 active:translate-y-0 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <span v-if="form.processing" class="animate-spin"
                            >⏳</span
                        >
                        {{ form.processing ? 'Sending...' : 'Submit Review' }}
                    </button>
                </div>
            </div>
        </div>

        <div
            class="fixed inset-x-0 bottom-0 z-[101] flex max-h-[90vh] animate-in flex-col duration-300 slide-in-from-bottom md:hidden"
        >
            <div
                class="flex flex-1 flex-col overflow-hidden rounded-t-[2rem] bg-white shadow-[0_-10px_40px_rgba(0,0,0,0.2)]"
            >
                <div
                    class="flex w-full justify-center bg-white pt-3 pb-2"
                    @click="$emit('close')"
                >
                    <div class="h-1.5 w-12 rounded-full bg-gray-300"></div>
                </div>

                <div
                    class="sticky top-0 z-10 flex items-center justify-between border-b border-gray-100 bg-white px-5 pb-4"
                >
                    <div>
                        <h3
                            class="flex items-center gap-2 text-lg font-bold text-gray-900"
                        >
                            Review Product
                        </h3>
                        <p class="text-xs text-gray-500">
                            Share your experience
                        </p>
                    </div>
                    <button
                        @click="$emit('close')"
                        class="rounded-full bg-gray-100 p-2 text-gray-500"
                    >
                        <ChevronDown class="h-5 w-5" />
                    </button>
                </div>

                <div class="flex-1 space-y-6 overflow-y-auto bg-gray-50/30 p-5">
                    <div
                        class="flex items-center gap-4 rounded-2xl border border-gray-100 bg-white p-3 shadow-sm"
                    >
                        <div
                            class="h-14 w-14 flex-shrink-0 rounded-xl bg-gray-50 p-1"
                        >
                            <img
                                :src="
                                    product?.image || '/images/placeholder.png'
                                "
                                class="h-full w-full rounded-lg object-cover"
                            />
                        </div>
                        <div>
                            <p
                                class="line-clamp-2 text-sm leading-snug font-bold text-gray-900"
                            >
                                {{ product?.name }}
                            </p>
                            <p class="mt-0.5 text-xs text-gray-500">
                                Order #{{ orderId }}
                            </p>
                        </div>
                    </div>

                    <div
                        class="rounded-2xl border border-gray-100 bg-white p-6 text-center shadow-sm"
                    >
                        <p
                            class="mb-3 text-xs font-bold tracking-wide text-gray-500 uppercase"
                        >
                            Rate Quality
                        </p>
                        <div class="mb-2 flex justify-center gap-3">
                            <button
                                v-for="star in 5"
                                :key="star"
                                @click="setRating(star)"
                                type="button"
                                class="transition-transform focus:outline-none active:scale-125"
                            >
                                <Star
                                    class="h-10 w-10 transition-colors"
                                    :class="
                                        star <= form.rating
                                            ? 'fill-amber-400 text-amber-400'
                                            : 'text-gray-200'
                                    "
                                    stroke-width="2"
                                />
                            </button>
                        </div>
                        <p
                            class="h-5 text-sm font-bold"
                            :class="
                                form.rating > 0
                                    ? 'text-rose-600'
                                    : 'text-gray-300'
                            "
                        >
                            {{ ratingText }}
                        </p>
                        <p
                            v-if="form.errors.rating"
                            class="mt-2 text-xs font-bold text-red-500"
                        >
                            {{ form.errors.rating }}
                        </p>
                    </div>

                    <div
                        class="rounded-2xl border border-gray-100 bg-white p-4 shadow-sm"
                    >
                        <label
                            class="mb-2 block text-xs font-bold tracking-wide text-gray-800 uppercase"
                            >Add Photo (Optional)</label
                        >

                        <div
                            v-if="!imagePreview"
                            class="group relative cursor-pointer"
                        >
                            <input
                                type="file"
                                @change="handleImageUpload"
                                accept="image/*"
                                class="absolute inset-0 z-10 h-full w-full cursor-pointer opacity-0"
                            />
                            <div
                                class="flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-200 bg-gray-50 p-4"
                            >
                                <Camera class="mb-1 h-8 w-8 text-gray-400" />
                                <p class="text-xs font-bold text-gray-600">
                                    Upload Photo
                                </p>
                            </div>
                        </div>

                        <div
                            v-else
                            class="relative h-40 w-full overflow-hidden rounded-xl border border-gray-200"
                        >
                            <img
                                :src="imagePreview"
                                class="h-full w-full object-cover"
                            />
                            <button
                                @click="removeImage"
                                class="absolute top-2 right-2 rounded-full bg-red-600 p-1.5 text-white shadow-lg"
                            >
                                <Trash2 class="h-4 w-4" />
                            </button>
                        </div>
                    </div>

                    <div
                        class="rounded-2xl border border-gray-100 bg-white p-4 shadow-sm"
                    >
                        <label
                            class="mb-2 block text-xs font-bold tracking-wide text-gray-800 uppercase"
                            >Your Review</label
                        >
                        <textarea
                            v-model="form.comment"
                            rows="3"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 p-3 text-sm text-gray-900 focus:border-rose-500 focus:ring-2 focus:ring-rose-500"
                            placeholder="Write your experience here..."
                        ></textarea>
                        <div class="mt-1 text-right">
                            <span class="text-[10px] text-gray-400"
                                >{{ form.comment.length }} chars</span
                            >
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100 bg-white p-4">
                    <button
                        @click="submitReview"
                        :disabled="form.processing || form.rating === 0"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-rose-600 to-pink-600 py-3.5 font-bold text-white shadow-lg shadow-rose-200 transition-all active:scale-95 disabled:opacity-50 disabled:shadow-none"
                    >
                        <span v-if="form.processing" class="animate-spin"
                            >⏳</span
                        >
                        {{
                            form.processing ? 'Submitting...' : 'Submit Review'
                        }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 8px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: #f3f4f6;
    border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background-color: #4b5563;
    border-radius: 4px;
    border: 2px solid #f3f4f6;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background-color: #1f2937;
}
</style>
