<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import {
    AlertCircle,
    CheckCircle2,
    ChevronDown,
    FileText,
    X,
} from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { ref, watch } from 'vue';

const props = defineProps<{
    show?: boolean;
    order: { id: number; order_number?: string; order_status: string } | null;
}>();

const emit = defineEmits(['close', 'success']);

const cancelOptions = [
    'Want to change shipping address',
    'Want to modify order details (color/size)',
    'Forgot to use voucher code',
    'Changed mind / Not buying anymore',
    'Other',
];

const selectedReason = ref(cancelOptions[0]);
const customReason = ref('');

const form = useForm({
    reason: '',
});

// Reset form when modal opens/closes
watch(
    () => props.show,
    (val) => {
        if (val) {
            selectedReason.value = cancelOptions[0];
            customReason.value = '';
            form.reset();
        }
    },
);

const submitCancel = () => {
    if (!props.order) return;

    // Validate "Other" reason
    if (selectedReason.value === 'Other') {
        if (!customReason.value.trim() || customReason.value.length < 5) {
            form.setError(
                'reason',
                'Please provide a detailed reason (minimum 5 characters).',
            );
            return;
        }
        form.reason = customReason.value;
    } else {
        form.reason = selectedReason.value;
    }

    form.post(route('orders.cancel', props.order.id), {
        preserveScroll: true,
        onSuccess: () => {
            emit('success');
            emit('close');
            Swal.fire({
                title: 'Request Submitted!',
                text: 'Cancellation request is being processed.',
                icon: 'success',
                confirmButtonColor: '#e11d48',
            });
        },
        onError: () => {
            Swal.fire(
                'Failed',
                'An error occurred while canceling the order.',
                'error',
            );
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
                class="pointer-events-auto flex max-h-[90vh] w-full max-w-lg animate-in flex-col overflow-hidden rounded-3xl bg-white shadow-2xl ring-1 ring-gray-100 duration-200 zoom-in-95"
            >
                <div
                    class="flex shrink-0 items-center justify-between border-b border-gray-100 bg-white px-8 py-6"
                >
                    <div>
                        <h3
                            class="flex items-center gap-2 text-xl font-black text-gray-900"
                        >
                            Cancel Order
                        </h3>
                        <p class="mt-1 text-xs font-medium text-gray-500">
                            Order
                            <span
                                class="rounded bg-rose-50 px-1.5 py-0.5 font-mono text-rose-600"
                                >#{{ order?.order_number }}</span
                            >
                        </p>
                    </div>
                    <button
                        @click="$emit('close')"
                        class="rounded-full p-2 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-600"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <div class="custom-scrollbar overflow-y-auto bg-white p-8">
                    <div
                        v-if="
                            ['paid', 'processing'].includes(
                                order?.order_status ?? '',
                            )
                        "
                        class="mb-6 flex gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4"
                    >
                        <div
                            class="h-fit rounded-full bg-amber-100 p-2 text-amber-600"
                        >
                            <AlertCircle class="h-5 w-5" />
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-amber-800">
                                Approval Required
                            </h4>
                            <p
                                class="mt-1 text-xs leading-relaxed text-amber-700"
                            >
                                Since the order is paid or processing,
                                cancellation requires admin approval for stock &
                                fund refund.
                            </p>
                        </div>
                    </div>

                    <p class="mb-4 text-sm font-bold text-gray-700">
                        Why do you want to cancel?
                    </p>

                    <div class="mb-6 space-y-3">
                        <div
                            v-for="(option, index) in cancelOptions"
                            :key="index"
                        >
                            <label
                                class="group relative flex cursor-pointer items-center justify-between rounded-xl border-2 p-4 transition-all duration-200"
                                :class="
                                    selectedReason === option
                                        ? 'border-rose-500 bg-rose-50/50'
                                        : 'border-gray-200 hover:border-rose-200 hover:bg-gray-50'
                                "
                            >
                                <div class="flex items-center gap-3">
                                    <input
                                        type="radio"
                                        name="cancel_reason_desktop"
                                        :value="option"
                                        v-model="selectedReason"
                                        class="peer sr-only"
                                    />

                                    <div
                                        class="flex h-5 w-5 items-center justify-center rounded-full border-2 transition-colors"
                                        :class="
                                            selectedReason === option
                                                ? 'border-rose-600 bg-rose-600'
                                                : 'border-gray-300 group-hover:border-rose-400'
                                        "
                                    >
                                        <div
                                            class="h-2 w-2 rounded-full bg-white"
                                            v-if="selectedReason === option"
                                        ></div>
                                    </div>

                                    <span
                                        class="text-sm font-medium transition-colors"
                                        :class="
                                            selectedReason === option
                                                ? 'text-rose-900'
                                                : 'text-gray-600'
                                        "
                                    >
                                        {{ option }}
                                    </span>
                                </div>

                                <CheckCircle2
                                    v-if="selectedReason === option"
                                    class="h-5 w-5 animate-in text-rose-600 fade-in zoom-in"
                                />
                            </label>
                        </div>
                    </div>

                    <div
                        v-if="selectedReason === 'Other'"
                        class="mb-2 animate-in duration-300 fade-in slide-in-from-top-2"
                    >
                        <label
                            class="mb-2 ml-1 block text-xs font-bold tracking-wider text-gray-500 uppercase"
                            >Reason Details</label
                        >
                        <div class="relative">
                            <FileText
                                class="absolute top-3.5 left-3.5 h-4 w-4 text-gray-400"
                            />
                            <textarea
                                v-model="customReason"
                                rows="3"
                                class="w-full resize-none rounded-xl border border-gray-300 py-3 pr-4 pl-10 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition-all focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10"
                                placeholder="Please explain the reason..."
                            ></textarea>
                        </div>
                        <p
                            v-if="form.errors.reason"
                            class="mt-2 flex items-center gap-1 text-xs font-bold text-red-500"
                        >
                            <AlertCircle class="h-3 w-3" />
                            {{ form.errors.reason }}
                        </p>
                    </div>
                </div>

                <div
                    class="flex shrink-0 justify-end gap-3 border-t border-gray-100 bg-gray-50 px-8 py-5"
                >
                    <button
                        @click="$emit('close')"
                        class="rounded-xl border border-transparent px-5 py-2.5 text-sm font-bold text-gray-600 transition-all hover:border-gray-200 hover:bg-white hover:text-gray-900 hover:shadow-sm"
                    >
                        Cancel
                    </button>
                    <button
                        @click="submitCancel"
                        :disabled="form.processing"
                        class="flex items-center gap-2 rounded-xl bg-gradient-to-r from-rose-600 to-pink-600 px-6 py-2.5 text-sm font-bold text-white transition-all hover:-translate-y-0.5 hover:shadow-lg hover:shadow-rose-200 active:translate-y-0 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <span v-if="form.processing" class="animate-spin"
                            >⏳</span
                        >
                        {{
                            form.processing
                                ? 'Processing...'
                                : 'Confirm Cancellation'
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
                            Cancel Order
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
                        v-if="
                            ['paid', 'processing'].includes(
                                order?.order_status ?? '',
                            )
                        "
                        class="flex gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4"
                    >
                        <div
                            class="h-fit rounded-full bg-amber-100 p-2 text-amber-600"
                        >
                            <AlertCircle class="h-4 w-4" />
                        </div>
                        <div>
                            <h4
                                class="text-xs font-bold tracking-wider text-amber-800 uppercase"
                            >
                                Approval Required
                            </h4>
                            <p class="mt-1 text-xs text-amber-700">
                                Cancellation requires admin approval as payment
                                is already processed.
                            </p>
                        </div>
                    </div>

                    <div>
                        <p
                            class="mb-3 ml-1 text-xs font-bold tracking-wide text-gray-500 uppercase"
                        >
                            Select Reason
                        </p>
                        <div class="space-y-3">
                            <label
                                v-for="(option, index) in cancelOptions"
                                :key="index"
                                class="flex items-center justify-between rounded-xl border border-gray-100 bg-white p-4 shadow-sm transition-transform active:scale-[0.98]"
                                :class="{
                                    'border-rose-500 ring-2 ring-rose-500':
                                        selectedReason === option,
                                }"
                            >
                                <div class="flex items-center gap-3">
                                    <input
                                        type="radio"
                                        name="cancel_reason_mobile"
                                        :value="option"
                                        v-model="selectedReason"
                                        class="hidden"
                                    />
                                    <div
                                        class="flex h-5 w-5 items-center justify-center rounded-full border-2"
                                        :class="
                                            selectedReason === option
                                                ? 'border-rose-600'
                                                : 'border-gray-300'
                                        "
                                    >
                                        <div
                                            class="h-2.5 w-2.5 rounded-full bg-rose-600"
                                            v-if="selectedReason === option"
                                        ></div>
                                    </div>
                                    <span
                                        class="text-sm font-medium text-gray-900"
                                        >{{ option }}</span
                                    >
                                </div>
                            </label>
                        </div>
                    </div>

                    <div
                        v-if="selectedReason === 'Other'"
                        class="animate-in rounded-xl border border-gray-100 bg-white p-4 shadow-sm fade-in slide-in-from-top-2"
                    >
                        <label
                            class="mb-2 block text-xs font-bold text-gray-800"
                            >Detailed Reason</label
                        >
                        <textarea
                            v-model="customReason"
                            rows="3"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 p-3 text-sm text-gray-900 focus:border-rose-500 focus:ring-2 focus:ring-rose-500"
                            placeholder="Please explain why..."
                        ></textarea>
                        <p
                            v-if="form.errors.reason"
                            class="mt-2 text-xs font-bold text-red-500"
                        >
                            {{ form.errors.reason }}
                        </p>
                    </div>
                </div>

                <div class="border-t border-gray-100 bg-white p-4">
                    <button
                        @click="submitCancel"
                        :disabled="form.processing"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-rose-600 to-pink-600 py-3.5 font-bold text-white shadow-lg shadow-rose-200 transition-all active:scale-95 disabled:opacity-50 disabled:shadow-none"
                    >
                        <span v-if="form.processing" class="animate-spin"
                            >⏳</span
                        >
                        {{
                            form.processing
                                ? 'Processing...'
                                : 'Confirm Cancellation'
                        }}
                    </button>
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
    background: #f1f1f1;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #d1d5db;
    border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #9ca3af;
}
</style>
