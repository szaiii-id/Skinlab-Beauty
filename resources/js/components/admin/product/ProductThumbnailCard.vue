<script setup lang="ts">
import type { AdminProductForm } from '@/composables/useProductForm';

/**
 * Main product image upload card with preview.
 * Extracted verbatim from pages/Admin/Product/Create.vue.
 */
defineProps<{
    form: AdminProductForm;
    thumbnailPreview: string | null;
}>();

defineEmits<{
    'image-change': [event: Event];
}>();
</script>

<template>
    <div
        class="flex h-full flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm"
    >
        <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-4">
            <h3
                class="text-xs font-extrabold tracking-wide text-gray-500 uppercase"
            >
                2. Main Image
            </h3>
        </div>
        <div class="flex flex-1 flex-col justify-center p-6">
            <div
                class="group relative flex aspect-[4/3] w-full cursor-pointer flex-col items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50 transition-all hover:border-brand-600 hover:bg-brand-50/30"
            >
                <img
                    v-if="thumbnailPreview"
                    :src="thumbnailPreview"
                    class="absolute inset-0 h-full w-full rounded-2xl object-cover"
                />
                <div v-else class="p-6 text-center">
                    <div
                        class="mb-3 inline-block rounded-full border border-gray-100 bg-white p-3 shadow-sm transition-transform group-hover:scale-110"
                    >
                        <svg
                            class="h-8 w-8 text-brand-600"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                            ></path>
                        </svg>
                    </div>
                    <p
                        class="text-xs font-extrabold tracking-wide text-gray-700 uppercase"
                    >
                        Upload Cover
                    </p>
                    <p class="mt-1 text-[10px] text-gray-400">
                        Max 2MB (PNG/JPG)
                    </p>
                </div>
                <input
                    type="file"
                    class="absolute inset-0 cursor-pointer opacity-0"
                    @change="$emit('image-change', $event)"
                    accept="image/*"
                />
            </div>
            <p
                v-if="form.errors.thumbnail"
                class="mt-2 text-center text-[10px] font-bold text-red-500"
            >
                {{ form.errors.thumbnail }}
            </p>
        </div>
    </div>
</template>
