<script setup lang="ts">
import ReturnOrderFields from '@/components/orders/ReturnOrderFields.vue';
import { useReturnOrderForm } from '@/composables/useReturnOrderForm';
import { X } from 'lucide-vue-next';

const props = defineProps<{
    show?: boolean;
    order: { id: number; order_number?: string } | null;
}>();

const emit = defineEmits<{
    close: [];
    success: [];
}>();

const { form, handleFileChange, submitReturn } = useReturnOrderForm(
    () => props.order?.id,
    () => emit('close'),
    () => emit('success'),
);

const setFormField = (
    field: 'reason' | 'description' | 'solution',
    value: string,
) => {
    form[field] = value;
};

const clearEvidence = () => {
    form.evidence = null;
};
</script>

<template>
    <div v-if="show">
        <div
            class="fixed inset-0 z-[100] bg-gray-900/70 backdrop-blur-sm transition-opacity"
            @click="$emit('close')"
        ></div>

        <div>
            <div
                class="pointer-events-auto flex max-h-[90vh] w-full max-w-lg animate-in flex-col rounded-2xl border border-gray-200 bg-white shadow-2xl duration-200 zoom-in-95"
            >
                <div
                    class="flex shrink-0 items-center justify-between rounded-t-2xl border-b border-gray-100 bg-white px-6 py-4"
                >
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">
                            Request Return
                        </h3>
                        <p class="mt-0.5 text-sm text-gray-500">
                            Order #{{ order?.order_number || order?.id }}
                        </p>
                    </div>
                    <button
                        @click="$emit('close')"
                        class="rounded-full bg-gray-50 p-2 text-gray-500 transition-colors hover:bg-gray-100 hover:text-red-600"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <div
                    class="custom-scrollbar flex-1 overflow-y-auto bg-white p-6"
                >
                    <ReturnOrderFields
                        :form="form"
                        @image-change="handleFileChange"
                        @clear-evidence="clearEvidence"
                        @update-field="setFormField"
                    />
                </div>

                <div
                    class="flex shrink-0 justify-end gap-3 rounded-b-2xl border-t border-gray-100 bg-gray-50 px-6 py-4"
                >
                    <button
                        @click="$emit('close')"
                        class="rounded-xl border border-gray-300 bg-white px-5 py-2.5 text-sm font-bold text-gray-700 shadow-sm transition-all hover:bg-gray-100 hover:text-gray-900"
                    >
                        Cancel
                    </button>
                    <button
                        @click="submitReturn"
                        :disabled="form.processing"
                        class="flex items-center gap-2 rounded-xl bg-gradient-to-r from-orange-500 to-orange-600 px-5 py-2.5 text-sm font-bold text-white shadow-md shadow-orange-200 transition-all hover:from-orange-600 hover:to-orange-700 disabled:cursor-not-allowed disabled:opacity-70"
                    >
                        <span v-if="form.processing" class="animate-spin"
                            >⏳</span
                        >
                        {{
                            form.processing ? 'Submitting...' : 'Submit Request'
                        }}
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
                        <h3 class="text-lg font-bold text-gray-900">
                            Request Return
                        </h3>
                        <p class="text-xs text-gray-500">
                            Order #{{ order?.order_number }}
                        </p>
                    </div>
                    <button
                        @click="$emit('close')"
                        class="rounded-full bg-gray-100 p-2 text-gray-500"
                    >
                        <ChevronDown class="h-5 w-5" />
                    </button>
                </div>

                <div class="flex-1 space-y-5 overflow-y-auto bg-gray-50/30 p-5">
                    <div
                        class="rounded-xl border border-gray-100 bg-white p-4 shadow-sm"
                    >
                        <label
                            class="mb-2 block text-xs font-bold tracking-wide text-gray-800 uppercase"
                            >Return Reason</label
                        >
                        <ReturnOrderFields
                            :form="form"
                            @image-change="handleFileChange"
                            @clear-evidence="clearEvidence"
                            @update-field="setFormField"
                        />
                    </div>

                    <div class="border-t border-gray-100 bg-white p-4">
                        <button
                            @click="submitReturn"
                            :disabled="form.processing"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-orange-500 to-orange-600 py-3.5 font-bold text-white shadow-lg shadow-orange-200 transition-transform active:scale-95"
                        >
                            <span v-if="form.processing" class="animate-spin"
                                >⏳</span
                            >
                            {{
                                form.processing
                                    ? 'Submitting...'
                                    : 'Submit Request'
                            }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background-color: #e5e7eb;
    border-radius: 20px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background-color: #d1d5db;
}
</style>
