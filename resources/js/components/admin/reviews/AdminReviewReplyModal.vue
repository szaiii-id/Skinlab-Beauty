<script setup lang="ts">
import type { AdminReviewReplyForm } from '@/composables/useAdminReviews';
import type { AdminReviewRow } from '@/lib/admin-types';
import { Loader2, Quote, Reply, Send, Star, X } from 'lucide-vue-next';

/**
 * Admin reply modal for a customer review: shows the
 * original review and the reply editor.
 * Extracted verbatim from pages/Admin/Reviews/Index.vue.
 */
defineProps<{
    show: boolean;
    review: AdminReviewRow | null;
    form: AdminReviewReplyForm;
}>();

defineEmits<{
    close: [];
    submit: [];
    'update:reply': [value: string];
}>();
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-[100] flex items-center justify-center px-4 sm:px-0"
    >
        <div
            class="fixed inset-0 bg-gray-900/60 transition-opacity"
            @click="$emit('close')"
        ></div>
        <div
            class="relative w-full max-w-lg animate-in overflow-hidden rounded-2xl bg-white shadow-2xl ring-1 ring-gray-100 transition-all duration-300 zoom-in-95"
        >
            <div
                class="flex items-center justify-between border-b border-gray-100 bg-white px-8 py-5"
            >
                <div>
                    <h3
                        class="flex items-center gap-2 text-xl font-black text-gray-900"
                    >
                        <Reply class="h-5 w-5 text-brand-700" /> Balas Ulasan
                    </h3>
                    <p class="mt-1 text-xs text-gray-500">
                        Balaslah pelangganmu dengan profesional.
                    </p>
                </div>
                <button
                    @click="$emit('close')"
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
                            review?.user?.name
                        }}</span>
                        <div class="flex">
                            <Star
                                v-for="i in 5"
                                :key="i"
                                class="h-3 w-3"
                                :class="
                                    i <= (review?.rating ?? 0)
                                        ? 'fill-amber-400 text-amber-400'
                                        : 'text-gray-300'
                                "
                            />
                        </div>
                    </div>
                    <p
                        class="relative z-10 line-clamp-3 text-sm leading-relaxed text-gray-600 italic"
                    >
                        "{{ review?.comment || 'No textual comment.' }}"
                    </p>
                </div>
                <div class="relative">
                    <label
                        class="mb-2 ml-1 block text-xs font-bold tracking-wider text-gray-500 uppercase"
                        >Balasanmu</label
                    >
                    <textarea
                        :value="form.reply"
                        @input="
                            $emit(
                                'update:reply',
                                ($event.target as HTMLTextAreaElement).value,
                            )
                        "
                        rows="5"
                        class="w-full resize-none rounded-2xl border-gray-200 bg-white p-4 text-sm text-gray-900 shadow-sm transition-all placeholder:text-gray-400 focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10"
                        placeholder="Type a thank you note or apology here..."
                    ></textarea>
                    <div class="mt-2 ml-1 flex justify-between">
                        <p
                            v-if="form.errors.reply"
                            class="text-xs font-bold text-red-500"
                        >
                            {{ form.errors.reply }}
                        </p>
                        <p v-else class="text-xs text-gray-400">
                            Tetap sopan ya.
                        </p>
                    </div>
                </div>
            </div>
            <div
                class="flex justify-end gap-3 border-t border-gray-100 bg-gray-50 px-8 py-5"
            >
                <button
                    @click="$emit('close')"
                    class="rounded-xl border border-transparent px-5 py-2.5 text-sm font-bold text-gray-600 transition-all hover:border-gray-200 hover:bg-white hover:text-gray-800 hover:shadow-sm"
                >
                    Batal
                </button>
                <button
                    @click="$emit('submit')"
                    :disabled="form.processing || !form.reply"
                    class="flex items-center gap-2 rounded-xl bg-brand-600 px-6 py-2.5 text-sm font-bold text-white transition-all hover:-translate-y-0.5 hover:shadow-lg hover:shadow-brand-100 active:translate-y-0 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    <Loader2
                        v-if="form.processing"
                        class="h-4 w-4 animate-spin"
                        aria-hidden="true"
                    /><Send v-else class="h-4 w-4" />
                    {{ form.processing ? 'Memposting…' : 'Kirim Balasan' }}
                </button>
            </div>
        </div>
    </div>
</template>
