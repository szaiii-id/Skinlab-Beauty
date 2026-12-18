<script setup lang="ts">
import ReviewFormFields from '@/components/reviews/ReviewFormFields.vue';
import { useReviewForm } from '@/composables/useReviewForm';
import { ChevronDown, Loader2, MessageSquarePlus, X } from 'lucide-vue-next';

const props = defineProps<{
    show?: boolean;
    product?: { id: number; name: string; image?: string | null } | null;
    orderId?: number | null;
}>();

const emit = defineEmits<{
    close: [];
}>();

const {
    form,
    imagePreview,
    setRating,
    handleImageUpload,
    removeImage,
    submitReview,
} = useReviewForm(
    () => props.show,
    () => props.product,
    () => props.orderId,
    () => emit('close'),
);
</script>

<template>
    <div v-if="show">
        <div
            class="fixed inset-0 z-[100] bg-gray-900/60 transition-opacity"
            @click="$emit('close')"
        ></div>

        <div
            class="pointer-events-none fixed inset-0 z-[101] hidden items-center justify-center p-4 md:flex"
        >
            <div
                class="pointer-events-auto flex max-h-[85vh] w-full max-w-lg animate-in flex-col overflow-hidden rounded-2xl bg-white shadow-2xl ring-1 ring-white/20 duration-200 zoom-in-95"
            >
                <div
                    class="z-10 flex shrink-0 items-center justify-between border-b border-gray-100 bg-white px-6 py-4 shadow-sm"
                >
                    <h3
                        class="flex items-center gap-2 text-xl font-black text-gray-900"
                    >
                        <MessageSquarePlus class="h-6 w-6 text-brand-600" />
                        Tulis Ulasan
                    </h3>
                    <button
                        @click="$emit('close')"
                        class="rounded-full p-2 text-gray-500 transition-colors hover:bg-gray-100"
                    >
                        <X class="h-6 w-6" />
                    </button>
                </div>

                <div class="custom-scrollbar overflow-y-auto bg-white p-6">
                    <ReviewFormFields
                        :form="form"
                        :product="product"
                        :image-preview="imagePreview"
                        @rate="setRating"
                        @image-change="handleImageUpload"
                        @remove-image="removeImage"
                        @update:comment="(v) => (form.comment = v)"
                    />
                </div>

                <div
                    class="flex shrink-0 justify-end gap-3 border-t border-gray-100 bg-gray-50 px-6 py-4"
                >
                    <button
                        @click="$emit('close')"
                        class="rounded-xl border border-gray-200 bg-white px-6 py-3 text-sm font-bold text-gray-600 shadow-sm transition-all hover:bg-gray-100"
                    >
                        Batal
                    </button>
                    <button
                        @click="submitReview"
                        :disabled="form.processing || form.rating === 0"
                        class="flex items-center gap-2 rounded-xl bg-brand-600 px-6 py-3 text-sm font-bold text-white transition-all hover:-translate-y-0.5 hover:shadow-lg hover:shadow-brand-200 active:translate-y-0 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <Loader2
                            v-if="form.processing"
                            class="h-4 w-4 animate-spin"
                            aria-hidden="true"
                        />
                        {{ form.processing ? 'Mengirim…' : 'Kirim Ulasan' }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div
        v-if="show"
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
                        Ulas Produk Ini
                    </h3>
                    <p class="text-xs text-gray-500">Bagikan pengalamanmu</p>
                </div>
                <button
                    aria-label="Tutup"
                    @click="$emit('close')"
                    class="rounded-full bg-gray-100 p-2 text-gray-500"
                >
                    <ChevronDown class="h-5 w-5" />
                </button>
            </div>

            <div class="flex-1 space-y-6 overflow-y-auto bg-gray-50/30 p-5">
                <ReviewFormFields
                    :form="form"
                    :product="product"
                    :image-preview="imagePreview"
                    @rate="setRating"
                    @image-change="handleImageUpload"
                    @remove-image="removeImage"
                    @update:comment="(v) => (form.comment = v)"
                />
            </div>

            <div class="border-t border-gray-100 bg-white p-4">
                <button
                    @click="submitReview"
                    :disabled="form.processing || form.rating === 0"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 py-3.5 font-bold text-white shadow-lg shadow-brand-200 transition-all active:scale-95 disabled:opacity-50 disabled:shadow-none"
                >
                    <Loader2
                        v-if="form.processing"
                        class="h-4 w-4 animate-spin"
                        aria-hidden="true"
                    />
                    {{ form.processing ? 'Mengirim…' : 'Kirim Ulasan' }}
                </button>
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
