<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import {
    AlertTriangle,
    CheckCircle,
    FileText,
    MessageSquare,
    User,
    X,
    XCircle,
} from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { watch } from 'vue';

const props = defineProps<{
    show?: boolean;
    order?: {
        id: number;
        order_number?: string;
        user?: { name?: string } | null;
        cancellation?: { reason?: string | null } | null;
    } | null;
}>();

const emit = defineEmits(['close']);

// 1. DEFINISIKAN 'reason' DI SINI AGAR BISA DIKIRIM
const form = useForm({
    admin_note: '',
    reason: '', // <--- WAJIB ADA
});

// Reset form saat modal dibuka
watch(
    () => props.show,
    (val) => {
        if (val) form.reset();
    },
);

// 1. APPROVE
const approveCancellation = () => {
    const order = props.order;
    if (!order) return;
    Swal.fire({
        title: 'Approve Cancellation?',
        text: 'Order will be cancelled and stock will be restored.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        confirmButtonText: 'Yes, Approve Cancel',
        cancelButtonText: 'Close',
        reverseButtons: true,
    }).then((result) => {
        if (result.isConfirmed) {
            // 2. ISI REASON SECARA MANUAL SEBELUM POST
            form.reason = 'Approved by Admin (Cancellation Request)';

            // 3. KIRIM (Pastikan route pakai 'admin.')
            form.post(route('admin.orders.cancel', order.id), {
                preserveScroll: true,
                onSuccess: () => {
                    emit('close');
                    Swal.fire(
                        'Approved',
                        'Request approved successfully.',
                        'success',
                    );
                },
                onError: (errors) => {
                    // Debugging jika masih gagal
                    console.error('Error Approve:', errors);
                    Swal.fire(
                        'Failed',
                        'Validation error. Check console.',
                        'error',
                    );
                },
            });
        }
    });
};

// 2. REJECT
const rejectCancellation = () => {
    const order = props.order;
    if (!order) return;
    if (!form.admin_note || form.admin_note.trim().length < 5) {
        Swal.fire(
            'Required',
            'Please provide a valid rejection reason (min 5 chars).',
            'error',
        );
        return;
    }

    Swal.fire({
        title: 'Reject Request?',
        text: "Order status will return to 'Processing'.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3b82f6',
        confirmButtonText: 'Yes, Reject & Continue',
        cancelButtonText: 'Close',
        reverseButtons: true,
    }).then((result) => {
        if (result.isConfirmed) {
            form.post(route('admin.orders.reject-cancellation', order.id), {
                preserveScroll: true,
                onSuccess: () => {
                    emit('close');
                    Swal.fire(
                        'Rejected',
                        'Request rejected. Order continued.',
                        'success',
                    );
                },
            });
        }
    });
};
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-[100] flex items-center justify-center px-4 sm:px-0"
    >
        <div
            class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"
            @click="$emit('close')"
        ></div>

        <div
            class="relative flex max-h-[90vh] w-full max-w-lg transform animate-in flex-col overflow-hidden rounded-2xl bg-white shadow-2xl transition-all zoom-in-95"
        >
            <div
                class="flex shrink-0 items-center justify-between border-b border-gray-100 bg-orange-50/80 px-6 py-5"
            >
                <h3
                    class="flex items-center gap-2 text-lg font-black text-orange-900"
                >
                    <div class="rounded-lg bg-orange-100 p-1.5">
                        <AlertTriangle class="h-5 w-5 text-orange-600" />
                    </div>
                    Review Cancel Request
                </h3>
                <button
                    @click="$emit('close')"
                    class="rounded-full p-2 text-gray-400 transition-all hover:bg-white hover:text-gray-600"
                >
                    <X class="h-5 w-5" />
                </button>
            </div>

            <div class="custom-scrollbar overflow-y-auto p-6">
                <div
                    class="mb-6 flex items-center justify-between rounded-xl border border-gray-200 bg-white p-4 shadow-sm"
                >
                    <div>
                        <p
                            class="text-[10px] font-bold tracking-wider text-gray-400 uppercase"
                        >
                            Order Number
                        </p>
                        <p
                            class="mt-0.5 font-mono text-base font-bold text-gray-900"
                        >
                            #{{ order?.order_number }}
                        </p>
                    </div>
                    <div class="text-right">
                        <p
                            class="text-[10px] font-bold tracking-wider text-gray-400 uppercase"
                        >
                            Customer
                        </p>
                        <div
                            class="mt-0.5 flex items-center justify-end gap-1.5"
                        >
                            <div
                                class="flex h-5 w-5 items-center justify-center rounded-full bg-gray-100"
                            >
                                <User class="h-3 w-3 text-gray-500" />
                            </div>
                            <p class="text-sm font-bold text-gray-800">
                                {{ order?.user?.name }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mb-6">
                    <label
                        class="mb-2 flex items-center gap-2 text-xs font-bold tracking-wider text-gray-500 uppercase"
                    >
                        <MessageSquare class="h-3 w-3" /> Reason for
                        Cancellation
                    </label>
                    <div
                        class="relative rounded-xl border border-orange-100 bg-orange-50 p-4"
                    >
                        <span
                            class="absolute top-2 right-3 font-serif text-4xl leading-none text-orange-200"
                            >”</span
                        >
                        <p
                            class="relative z-10 text-sm leading-relaxed font-medium text-orange-900 italic"
                        >
                            {{
                                order?.cancellation?.reason ||
                                'No specific reason provided.'
                            }}
                        </p>
                    </div>
                </div>

                <div class="mb-2">
                    <label
                        class="mb-2 block text-xs font-bold tracking-wider text-gray-500 uppercase"
                    >
                        Admin Response / Rejection Note
                    </label>
                    <div class="relative">
                        <FileText
                            class="absolute top-3.5 left-3.5 h-4 w-4 text-gray-400"
                        />
                        <textarea
                            v-model="form.admin_note"
                            rows="3"
                            class="w-full resize-none rounded-xl border border-gray-300 bg-gray-50 py-3 pr-4 pl-10 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition-all focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/10"
                            placeholder="Explain why you are rejecting this request..."
                        ></textarea>
                    </div>
                    <div class="mt-2 flex items-center justify-between">
                        <p
                            v-if="form.errors.admin_note"
                            class="text-xs font-bold text-red-500"
                        >
                            {{ form.errors.admin_note }}
                        </p>
                        <p v-else class="ml-auto text-[10px] text-gray-400">
                            * Required only if rejecting
                        </p>
                    </div>
                </div>
            </div>

            <div
                class="flex shrink-0 gap-3 border-t border-gray-100 bg-gray-50 px-6 py-5"
            >
                <button
                    @click="rejectCancellation"
                    :disabled="form.processing"
                    class="flex flex-1 items-center justify-center gap-2 rounded-xl border border-gray-300 bg-white py-3 font-bold text-gray-700 shadow-sm transition-all hover:border-gray-400 hover:bg-gray-100 hover:text-gray-900 disabled:opacity-50"
                >
                    <XCircle class="h-4 w-4 text-gray-500" /> Reject Request
                </button>

                <button
                    @click="approveCancellation"
                    :disabled="form.processing"
                    class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-red-600 to-rose-600 py-3 font-bold text-white transition-all hover:-translate-y-0.5 hover:shadow-lg hover:shadow-red-200 active:translate-y-0 disabled:opacity-50"
                >
                    <span v-if="form.processing" class="animate-spin">⏳</span>
                    <CheckCircle v-else class="h-4 w-4" />
                    {{ form.processing ? 'Processing...' : 'Approve Cancel' }}
                </button>
            </div>
        </div>
    </div>
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: #f9fafb;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #d1d5db;
    border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #9ca3af;
}
</style>
