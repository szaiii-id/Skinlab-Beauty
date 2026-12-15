<script setup lang="ts">
/**
 * Reject ban-request modal (reason required, min. 5 chars).
 * Extracted verbatim from pages/Admin/BanRequests/Index.vue.
 */
defineProps<{
    show: boolean;
    reason: string;
    isProcessing: boolean;
    targetName?: string | null;
}>();

defineEmits<{
    close: [];
    submit: [];
    'update:reason': [value: string];
}>();
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-[60] flex items-center justify-center bg-black/60 p-4 backdrop-blur-sm"
    >
        <div
            class="w-full max-w-md animate-in rounded-xl bg-white shadow-2xl zoom-in-95"
        >
            <div class="p-6">
                <h3 class="mb-4 text-lg font-bold text-gray-900">
                    Reject Request
                </h3>
                <p class="mb-4 text-sm font-medium text-gray-900">
                    Why are you rejecting this ban request for
                    <strong>{{ targetName }}</strong
                    >?
                </p>

                <textarea
                    :value="reason"
                    @input="
                        $emit(
                            'update:reason',
                            ($event.target as HTMLTextAreaElement).value,
                        )
                    "
                    rows="3"
                    class="w-full rounded-lg border-gray-300 bg-white text-sm text-gray-900 placeholder-gray-400 focus:border-brand-600 focus:ring-brand-600"
                    placeholder="E.g. Insufficient evidence..."
                ></textarea>

                <div class="mt-6 flex justify-end gap-3">
                    <button
                        @click="$emit('close')"
                        class="px-4 py-2 font-medium text-gray-500 hover:text-gray-700"
                    >
                        Cancel
                    </button>
                    <button
                        @click="$emit('submit')"
                        :disabled="!reason || isProcessing"
                        class="flex items-center gap-2 rounded-lg bg-gray-800 px-4 py-2 font-bold text-white hover:bg-gray-900 disabled:opacity-50"
                    >
                        <span v-if="isProcessing">Processing...</span>
                        <span v-else>Confirm Rejection</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
