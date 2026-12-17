<script setup lang="ts">
import type { ReviewForm } from '@/composables/useReviewForm';
import { Camera, Star, Trash2 } from 'lucide-vue-next';
import { computed } from 'vue';

/**
 * Review form fields shared by the desktop modal and the
 * mobile bottom sheet (previously duplicated markup):
 * product summary, star rating, comment, and optional
 * photo evidence with preview.
 * Extracted from components/RiviewModal.vue.
 */
const props = defineProps<{
    form: ReviewForm;
    product?: { id: number; name: string; image?: string | null } | null;
    imagePreview: string | null;
}>();

defineEmits<{
    rate: [star: number];
    'image-change': [event: Event];
    'remove-image': [];
    'update:comment': [value: string];
}>();

// Dynamic Helper Text
const ratingText = computed(() => {
    const texts = [
        'Ketuk bintang',
        'Sangat buruk',
        'Buruk',
        'Biasa saja',
        'Bagus',
        'Sempurna!',
    ];
    return texts[props.form.rating];
});
</script>

<template>
    <div
        class="mb-6 flex items-center gap-4 rounded-2xl border border-brand-100 bg-brand-50 p-3"
    >
        <div
            class="h-14 w-14 flex-shrink-0 rounded-xl border border-brand-100 bg-white p-1 shadow-sm"
        >
            <img
                :src="product?.image || '/images/placeholder.svg'"
                :alt="product?.name || 'Foto produk yang dibeli'"
                class="h-full w-full rounded-lg object-cover"
            />
        </div>
        <div>
            <p
                class="mb-0.5 text-xs font-bold tracking-wider text-brand-700 uppercase"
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
            Bagaimana kualitasnya?
        </p>
        <div class="mb-2 flex justify-center gap-3">
            <button
                v-for="star in 5"
                :key="star"
                :aria-label="`Beri ${star} bintang`"
                @click="$emit('rate', star)"
                type="button"
                class="group focus:outline-none"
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
            :class="form.rating > 0 ? 'text-brand-600' : 'text-ink-soft'"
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
        <label class="mb-2 ml-1 block text-sm font-bold text-gray-800"
            >Tambah Foto
            <span class="font-normal text-gray-500">(Opsional)</span></label
        >

        <div v-if="!imagePreview" class="group relative cursor-pointer">
            <input
                type="file"
                aria-label="Unggah foto ulasan"
                @change="$emit('image-change', $event)"
                accept="image/*"
                class="absolute inset-0 z-10 h-full w-full cursor-pointer opacity-0"
            />
            <div
                class="flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50 p-5 transition-all group-hover:border-brand-400 group-hover:bg-brand-50"
            >
                <div
                    class="mb-2 flex h-12 w-12 items-center justify-center rounded-full bg-white text-gray-400 shadow-sm transition-all group-hover:text-brand-500"
                >
                    <Camera class="h-6 w-6" />
                </div>
                <p
                    class="text-xs font-bold text-gray-600 group-hover:text-brand-600"
                >
                    Ketuk untuk mengunggah foto
                </p>
                <p class="mt-1 text-xs text-ink-soft">JPG, PNG (Max 2MB)</p>
            </div>
        </div>

        <div
            v-else
            class="group relative h-48 w-full overflow-hidden rounded-2xl border border-gray-200 shadow-sm"
        >
            <img :src="imagePreview" class="h-full w-full object-cover" />
            <div
                class="absolute inset-0 flex items-center justify-center gap-2 bg-black/50 opacity-0 transition-opacity group-hover:opacity-100"
            >
                <button
                    @click="$emit('remove-image')"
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
        <label class="mb-2 ml-1 block text-sm font-bold text-gray-800"
            >Ceritakan lebih lanjut</label
        >
        <textarea
            :value="form.comment"
            @input="
                $emit(
                    'update:comment',
                    ($event.target as HTMLTextAreaElement).value,
                )
            "
            rows="3"
            class="w-full resize-none rounded-2xl border border-gray-300 bg-white p-4 text-sm text-gray-900 shadow-sm transition-all placeholder:text-gray-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10"
            placeholder="Apa yang kamu suka? Apa yang bisa lebih baik?"
        ></textarea>
        <div class="mt-1 flex justify-end px-1">
            <span class="text-xs font-medium text-ink-soft"
                >{{ form.comment.length }} karakter</span
            >
        </div>
        <p
            v-if="form.errors.comment"
            class="mt-1 ml-1 text-xs font-bold text-red-500"
        >
            {{ form.errors.comment }}
        </p>
    </div>
</template>
