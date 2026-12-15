<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import {
    AlertCircle,
    CheckCircle2,
    ChevronDown,
    DollarSign,
    RefreshCw,
    UploadCloud,
    X,
} from 'lucide-vue-next';
import Swal from 'sweetalert2';

const props = defineProps<{
    show?: boolean;
    order: { id: number; order_number?: string } | null;
}>();

const emit = defineEmits(['close', 'success']);

const form = useForm<{
    reason: string;
    description: string;
    solution: string;
    evidence: File | null;
}>({
    reason: 'Damaged / Not Working',
    description: '',
    solution: 'refund',
    evidence: null,
});

const handleFileChange = (event: Event) => {
    const input = event.target as HTMLInputElement | null;
    form.evidence = input?.files?.[0] ?? null;
};

const submitReturn = () => {
    // 1. Validate Evidence
    if (!form.evidence) {
        Swal.fire({
            icon: 'warning',
            title: 'Missing Evidence',
            text: 'Please upload a photo or video proof.',
            confirmButtonColor: '#ea580c',
        });
        return;
    }

    // 2. Validate Order ID
    if (!props.order?.id) {
        Swal.fire('Error', 'Order data is missing. Please refresh.', 'error');
        return;
    }

    // 3. Send Request
    const url = route('orders.return', props.order.id);

    form.post(url, {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => {
            emit('success');
            emit('close');
            form.reset();
            Swal.fire({
                icon: 'success',
                title: 'Request Submitted',
                text: 'Your return request has been sent for approval.',
                confirmButtonColor: '#ea580c',
            });
        },
        onError: (errors) => {
            console.error('Validation Errors:', errors);
            const firstError = Object.values(errors)[0];
            Swal.fire({
                icon: 'error',
                title: 'Submission Failed',
                text: firstError || 'Please check your input.',
                confirmButtonColor: '#ef4444',
            });
        },
    });
};
</script>

<template>
    <div v-if="show">
        <div
            class="fixed inset-0 z-[100] bg-gray-900/70 backdrop-blur-sm transition-opacity"
            @click="$emit('close')"
        ></div>

        <div
            class="pointer-events-none fixed inset-0 z-[101] hidden items-center justify-center p-4 md:flex"
        >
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
                    <div class="mb-6">
                        <label
                            class="mb-2 block text-sm font-bold text-gray-800"
                            >Why are you returning this?</label
                        >
                        <div class="relative">
                            <select
                                v-model="form.reason"
                                class="block w-full cursor-pointer appearance-none rounded-xl border border-gray-300 bg-gray-50 p-3.5 pr-8 text-sm font-medium text-gray-900 transition-shadow focus:border-orange-500 focus:ring-2 focus:ring-orange-500"
                            >
                                <option>Damaged / Not Working</option>
                                <option>Product Mismatch (Wrong Item)</option>
                                <option>Incomplete Package</option>
                                <option>Defective Quality</option>
                            </select>
                            <div
                                class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500"
                            >
                                <ChevronDown class="h-4 w-4" />
                            </div>
                        </div>
                        <p
                            v-if="form.errors.reason"
                            class="mt-1 text-xs text-red-600"
                        >
                            {{ form.errors.reason }}
                        </p>
                    </div>

                    <div class="mb-6">
                        <label
                            class="mb-2 block text-sm font-bold text-gray-800"
                            >Description</label
                        >
                        <textarea
                            v-model="form.description"
                            rows="3"
                            class="w-full rounded-xl border border-gray-300 bg-gray-50 p-3 text-sm text-gray-900 transition-shadow placeholder:text-gray-400 focus:border-orange-500 focus:ring-2 focus:ring-orange-500"
                            placeholder="Please describe the issue in detail (min 10 chars)..."
                        ></textarea>
                        <p
                            v-if="form.errors.description"
                            class="mt-1 text-xs text-red-600"
                        >
                            {{ form.errors.description }}
                        </p>
                    </div>

                    <div class="mb-6">
                        <label
                            class="mb-3 block text-sm font-bold text-gray-800"
                            >Preferred Solution</label
                        >
                        <div class="grid grid-cols-2 gap-4">
                            <label class="group relative cursor-pointer">
                                <input
                                    type="radio"
                                    value="refund"
                                    v-model="form.solution"
                                    class="peer sr-only"
                                />
                                <div
                                    class="flex h-full flex-col items-center justify-center gap-2 rounded-xl border-2 border-gray-200 bg-white p-4 text-center transition-all peer-checked:border-orange-500 peer-checked:bg-orange-50 hover:border-orange-300"
                                >
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-full bg-orange-100 text-orange-600"
                                    >
                                        <DollarSign class="h-5 w-5" />
                                    </div>
                                    <span
                                        class="text-sm font-bold text-gray-700 peer-checked:text-orange-800"
                                        >Refund Money</span
                                    >
                                </div>
                                <div
                                    class="absolute top-3 right-3 opacity-0 transition-opacity peer-checked:opacity-100"
                                >
                                    <CheckCircle2
                                        class="h-5 w-5 fill-white text-orange-600"
                                    />
                                </div>
                            </label>

                            <label class="group relative cursor-pointer">
                                <input
                                    type="radio"
                                    value="exchange"
                                    v-model="form.solution"
                                    class="peer sr-only"
                                />
                                <div
                                    class="flex h-full flex-col items-center justify-center gap-2 rounded-xl border-2 border-gray-200 bg-white p-4 text-center transition-all peer-checked:border-orange-500 peer-checked:bg-orange-50 hover:border-orange-300"
                                >
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-blue-600"
                                    >
                                        <RefreshCw class="h-5 w-5" />
                                    </div>
                                    <span
                                        class="text-sm font-bold text-gray-700 peer-checked:text-orange-800"
                                        >Exchange Item</span
                                    >
                                </div>
                                <div
                                    class="absolute top-3 right-3 opacity-0 transition-opacity peer-checked:opacity-100"
                                >
                                    <CheckCircle2
                                        class="h-5 w-5 fill-white text-orange-600"
                                    />
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label
                            class="mb-2 block text-sm font-bold text-gray-800"
                            >Upload Evidence</label
                        >
                        <div class="group relative">
                            <input
                                type="file"
                                @change="handleFileChange"
                                class="absolute inset-0 z-10 h-full w-full cursor-pointer opacity-0"
                                accept="image/*,video/*"
                            />
                            <div
                                class="flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 p-6 transition-colors group-hover:border-orange-300 group-hover:bg-orange-50"
                                :class="{
                                    'border-red-500 bg-red-50':
                                        form.errors.evidence,
                                }"
                            >
                                <div v-if="!form.evidence">
                                    <div
                                        class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full border border-gray-200 bg-white shadow-sm"
                                    >
                                        <UploadCloud
                                            class="h-6 w-6 text-gray-400 group-hover:text-orange-500"
                                        />
                                    </div>
                                    <p
                                        class="text-center text-sm font-bold text-gray-700"
                                    >
                                        Click to upload proof
                                    </p>
                                    <p
                                        class="mt-1 text-center text-xs text-gray-500"
                                    >
                                        Photo or Video (Max 50MB)
                                    </p>
                                </div>

                                <div
                                    v-else
                                    class="flex w-full items-center gap-3"
                                >
                                    <div
                                        class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-orange-100"
                                    >
                                        <CheckCircle2
                                            class="h-6 w-6 text-orange-600"
                                        />
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p
                                            class="truncate text-sm font-bold text-gray-900"
                                        >
                                            {{ form.evidence.name }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            {{
                                                (
                                                    form.evidence.size /
                                                    1024 /
                                                    1024
                                                ).toFixed(2)
                                            }}
                                            MB
                                        </p>
                                    </div>
                                    <button
                                        @click.prevent="form.evidence = null"
                                        class="z-20 p-2 text-gray-400 hover:text-red-500"
                                    >
                                        <X class="h-5 w-5" />
                                    </button>
                                </div>
                            </div>
                        </div>
                        <p
                            v-if="form.errors.evidence"
                            class="mt-1 flex items-center gap-1 text-xs font-medium text-red-600"
                        >
                            <AlertCircle class="h-3 w-3" />
                            {{ form.errors.evidence }}
                        </p>

                        <div v-if="form.progress" class="mt-3">
                            <div
                                class="mb-1 flex justify-between text-xs font-bold text-gray-600"
                            >
                                <span>Uploading...</span>
                                <span>{{ form.progress.percentage }}%</span>
                            </div>
                            <div
                                class="h-2 w-full overflow-hidden rounded-full bg-gray-200"
                            >
                                <div
                                    class="h-2 rounded-full bg-orange-500 transition-all duration-300"
                                    :style="{
                                        width: form.progress.percentage + '%',
                                    }"
                                ></div>
                            </div>
                        </div>
                    </div>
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
                        <div class="relative">
                            <select
                                v-model="form.reason"
                                class="block w-full appearance-none rounded-xl border border-gray-200 bg-gray-50 p-3 pr-8 text-sm font-medium text-gray-900 focus:border-orange-500 focus:ring-2 focus:ring-orange-500"
                            >
                                <option>Damaged / Not Working</option>
                                <option>Product Mismatch</option>
                                <option>Incomplete Package</option>
                                <option>Defective Quality</option>
                            </select>
                            <div
                                class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500"
                            >
                                <ChevronDown class="h-4 w-4" />
                            </div>
                        </div>
                    </div>

                    <div
                        class="rounded-xl border border-gray-100 bg-white p-4 shadow-sm"
                    >
                        <label
                            class="mb-2 block text-xs font-bold tracking-wide text-gray-800 uppercase"
                            >Issue Description</label
                        >
                        <textarea
                            v-model="form.description"
                            rows="3"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 p-3 text-sm text-gray-900 focus:border-orange-500 focus:ring-2 focus:ring-orange-500"
                            placeholder="Describe the issue in detail..."
                        ></textarea>
                    </div>

                    <div
                        class="rounded-xl border border-gray-100 bg-white p-4 shadow-sm"
                    >
                        <label
                            class="mb-3 block text-xs font-bold tracking-wide text-gray-800 uppercase"
                            >Preferred Solution</label
                        >
                        <div class="grid grid-cols-2 gap-3">
                            <label class="group relative cursor-pointer">
                                <input
                                    type="radio"
                                    value="refund"
                                    v-model="form.solution"
                                    class="peer sr-only"
                                />
                                <div
                                    class="flex h-full flex-col items-center justify-center gap-1.5 rounded-xl border border-gray-200 bg-gray-50 p-3 text-center transition-all peer-checked:border-orange-500 peer-checked:bg-orange-50"
                                >
                                    <DollarSign
                                        class="h-5 w-5 text-gray-400 peer-checked:text-orange-600"
                                    />
                                    <span
                                        class="text-xs font-bold text-gray-700 peer-checked:text-orange-800"
                                        >Refund</span
                                    >
                                </div>
                            </label>

                            <label class="group relative cursor-pointer">
                                <input
                                    type="radio"
                                    value="exchange"
                                    v-model="form.solution"
                                    class="peer sr-only"
                                />
                                <div
                                    class="flex h-full flex-col items-center justify-center gap-1.5 rounded-xl border border-gray-200 bg-gray-50 p-3 text-center transition-all peer-checked:border-orange-500 peer-checked:bg-orange-50"
                                >
                                    <RefreshCw
                                        class="h-5 w-5 text-gray-400 peer-checked:text-orange-600"
                                    />
                                    <span
                                        class="text-xs font-bold text-gray-700 peer-checked:text-orange-800"
                                        >Exchange</span
                                    >
                                </div>
                            </label>
                        </div>
                    </div>

                    <div
                        class="rounded-xl border border-gray-100 bg-white p-4 shadow-sm"
                    >
                        <label
                            class="mb-2 block text-xs font-bold tracking-wide text-gray-800 uppercase"
                            >Photo/Video Proof</label
                        >
                        <div class="group relative">
                            <input
                                type="file"
                                @change="handleFileChange"
                                class="absolute inset-0 z-10 h-full w-full cursor-pointer opacity-0"
                                accept="image/*,video/*"
                            />

                            <div
                                v-if="!form.evidence"
                                class="flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 p-6"
                            >
                                <UploadCloud
                                    class="mb-2 h-8 w-8 text-gray-400"
                                />
                                <p class="text-xs font-bold text-gray-700">
                                    Upload Proof
                                </p>
                            </div>

                            <div
                                v-else
                                class="flex w-full items-center gap-3 rounded-xl border border-orange-100 bg-orange-50 p-3"
                            >
                                <div
                                    class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-white shadow-sm"
                                >
                                    <CheckCircle2
                                        class="h-5 w-5 text-orange-600"
                                    />
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p
                                        class="truncate text-xs font-bold text-gray-900"
                                    >
                                        {{ form.evidence.name }}
                                    </p>
                                    <p class="text-[10px] text-gray-500">
                                        {{
                                            (
                                                form.evidence.size /
                                                1024 /
                                                1024
                                            ).toFixed(2)
                                        }}
                                        MB
                                    </p>
                                </div>
                                <button
                                    @click.prevent="form.evidence = null"
                                    class="z-20 rounded-full bg-white p-2 text-gray-400 shadow-sm hover:text-red-500"
                                >
                                    <X class="h-4 w-4" />
                                </button>
                            </div>
                        </div>
                    </div>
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
                            form.processing ? 'Submitting...' : 'Submit Request'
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
