<script setup lang="ts">
import { Ban, Loader2 } from 'lucide-vue-next';

defineProps<{
    show: boolean;
    count: number;
    submitting: boolean;
}>();

const reason = defineModel<string>('reason', { default: '' });

defineEmits<{
    close: [];
    submit: [];
}>();
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-[100] flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
    >
        <div
            class="w-full max-w-md animate-in rounded-2xl border-2 border-red-200 bg-white p-6 shadow-2xl zoom-in-95"
        >
            <div class="mb-6 flex items-center gap-3">
                <div
                    class="flex h-12 w-12 items-center justify-center rounded-full border-2 border-red-200 bg-gradient-to-br from-red-100 to-brand-100"
                >
                    <Ban class="h-6 w-6 text-red-600" />
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900">
                        Cancel {{ count }} Orders
                    </h3>
                    <p class="mt-1 text-sm text-gray-600">
                        This action will cancel selected orders and restore
                        stock quantity.
                    </p>
                </div>
            </div>

            <div class="mb-6">
                <label class="mb-2 block text-sm font-semibold text-gray-800">
                    Cancellation Reason <span class="text-red-500">*</span>
                </label>
                <textarea
                    v-model="reason"
                    rows="4"
                    class="w-full resize-none rounded-xl border-2 border-gray-300 bg-white p-3 text-sm text-gray-900 placeholder-gray-400 focus:border-red-500 focus:ring-red-500"
                    placeholder="Please provide detailed reason for cancellation (minimum 5 characters)..."
                ></textarea>
                <div class="mt-2 flex items-center justify-between">
                    <p class="text-xs text-gray-500">
                        This note will be visible in order history.
                    </p>
                    <p
                        class="text-xs"
                        :class="
                            reason.length >= 5
                                ? 'text-green-600'
                                : 'text-red-600'
                        "
                    >
                        {{ reason.length }}/5 characters
                    </p>
                </div>
            </div>

            <div class="flex gap-3">
                <button
                    @click="$emit('close')"
                    class="flex-1 rounded-xl border-2 border-gray-300 py-3 text-sm font-bold text-gray-700 transition-colors hover:bg-gray-50"
                >
                    Cancel
                </button>
                <button
                    @click="$emit('submit')"
                    :disabled="submitting || reason.length < 5"
                    class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-red-600 to-brand-600 py-3 text-sm font-bold text-white shadow-lg shadow-red-200 transition-all hover:from-red-700 hover:to-brand-700 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    <Loader2 v-if="submitting" class="h-4 w-4 animate-spin" />
                    {{
                        submitting ? 'Processing...' : `Cancel ${count} Orders`
                    }}
                </button>
            </div>
        </div>
    </div>
</template>
