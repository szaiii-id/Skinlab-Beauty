<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { ReturnRequestRow } from '@/lib/admin-types';
import { formatIDR } from '@/lib/format';
import { Head, Link, router } from '@inertiajs/vue3';
import {
    ArrowLeft,
    CheckCircle,
    Download,
    FileText,
    Image as ImageIcon,
    Info,
    Package,
    User,
    Video,
    XCircle,
} from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { ref } from 'vue';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    returnRequest: ReturnRequestRow;
}>();

const isProcessing = ref(false);

// Helper: Status Color
const getStatusColor = (status: string) => {
    switch (status) {
        case 'pending':
            return 'bg-amber-100 text-amber-800 border-amber-200';
        case 'approved':
            return 'bg-emerald-100 text-emerald-800 border-emerald-200';
        case 'rejected':
            return 'bg-red-100 text-red-800 border-red-200';
        default:
            return 'bg-gray-100 text-gray-800';
    }
};

// Helper: Format Date
const formatDate = (date: string) =>
    new Date(date).toLocaleDateString('en-GB', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });

// Helper: Detect File Type
const isVideo = (path?: string | null) => {
    if (!path) return false;
    const ext = (path.split('.').pop() ?? '').toLowerCase();
    return ['mp4', 'mov', 'avi', 'webm'].includes(ext);
};

// Action Handler (Approve/Reject) with Manual Restock Checkbox
const handleAction = (action: string) => {
    const isApprove = action === 'approve';

    // HTML for Approve (With Restock Checkbox)
    const approveHtml = `
        <div class="text-left">
            <p class="mb-4 text-sm text-gray-600">
                Please verify the warehouse inspection result.
            </p>
            
            <div class="flex items-center gap-3 mb-4 p-3 bg-gray-50 rounded-lg border border-gray-200 hover:border-emerald-300 transition-colors">
                <input type="checkbox" id="swal-restock" class="w-5 h-5 text-emerald-600 rounded focus:ring-emerald-500 border-gray-300 cursor-pointer">
                <label for="swal-restock" class="text-sm font-bold text-gray-800 cursor-pointer select-none flex-1">
                    Return to Stock?
                    <span class="block text-xs font-normal text-gray-500 mt-0.5">Check this ONLY if item is in good condition & resellable.</span>
                </label>
            </div>

            <label class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1 block">Admin Note (Optional)</label>
            <textarea id="swal-note" class="w-full border-gray-300 rounded-lg text-sm focus:ring-emerald-500 focus:border-emerald-500 p-2.5" rows="2" placeholder="e.g. Item sealed, good condition..."></textarea>
        </div>
    `;

    // HTML for Reject
    const rejectHtml = `
        <div class="text-left">
            <p class="mb-3 text-sm text-red-600 font-medium bg-red-50 p-2 rounded">
                This action will deny the refund/exchange and complete the order.
            </p>
            <label class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1 block">Rejection Reason (Required)</label>
            <textarea id="swal-note" class="w-full border-gray-300 rounded-lg text-sm focus:ring-red-500 focus:border-red-500 p-2.5" rows="3" placeholder="Explain why it's rejected (e.g. No video proof)..."></textarea>
        </div>
    `;

    Swal.fire({
        title: isApprove ? 'Approve Return Request' : 'Reject Return Request',
        html: isApprove ? approveHtml : rejectHtml,
        icon: isApprove ? 'question' : 'warning',
        showCancelButton: true,
        confirmButtonColor: isApprove ? '#10b981' : '#ef4444',
        confirmButtonText: isApprove ? 'Confirm Approval' : 'Confirm Rejection',
        cancelButtonColor: '#6b7280',
        reverseButtons: true,
        focusConfirm: false,
        preConfirm: () => {
            const note =
                (
                    document.getElementById(
                        'swal-note',
                    ) as HTMLTextAreaElement | null
                )?.value ?? '';

            // Validate Note for Rejection
            if (!isApprove && !note) {
                Swal.showValidationMessage(
                    'Please provide a reason for rejection.',
                );
                return false;
            }

            return {
                note: note,
                restock:
                    (
                        document.getElementById(
                            'swal-restock',
                        ) as HTMLInputElement | null
                    )?.checked ?? false,
            };
        },
    }).then((result) => {
        if (result.isConfirmed) {
            const data = result.value;
            isProcessing.value = true;

            router.put(
                route('admin.returns.update', props.returnRequest.id),
                {
                    action: action,
                    admin_note: data.note,
                    restock: data.restock, // Send checkbox status
                },
                {
                    onFinish: () => (isProcessing.value = false),
                },
            );
        }
    });
};
</script>

<template>
    <Head title="Return Detail" />

    <div class="mx-auto max-w-6xl">
        <div class="mb-6 flex items-center gap-3">
            <Link
                :href="route('admin.returns.index')"
                class="rounded-full border border-gray-200 bg-white p-2 text-gray-500 shadow-sm transition-all hover:border-orange-200 hover:text-orange-600"
            >
                <ArrowLeft class="h-5 w-5" />
            </Link>
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-bold text-gray-900">
                        Request #{{ returnRequest.id }}
                    </h1>
                    <span
                        class="rounded-full border px-3 py-1 text-xs font-bold tracking-wide uppercase"
                        :class="getStatusColor(returnRequest.status)"
                    >
                        {{ returnRequest.status }}
                    </span>
                </div>
                <p class="mt-0.5 text-sm text-gray-500">
                    Submitted on {{ formatDate(returnRequest.created_at) }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-2">
                <div
                    class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm"
                >
                    <h3
                        class="mb-4 flex items-center gap-2 text-lg font-bold text-gray-900"
                    >
                        <ImageIcon
                            v-if="!isVideo(returnRequest.evidence_file)"
                            class="h-5 w-5 text-orange-600"
                        />
                        <Video v-else class="h-5 w-5 text-orange-600" />
                        Evidence Proof
                    </h3>

                    <div
                        class="group relative flex min-h-[300px] items-center justify-center overflow-hidden rounded-xl border border-gray-200 bg-gray-50"
                    >
                        <div
                            v-if="isVideo(returnRequest.evidence_file)"
                            class="w-full"
                        >
                            <video
                                controls
                                class="max-h-[500px] w-full rounded-lg"
                            >
                                <source
                                    :src="`/storage/${returnRequest.evidence_file}`"
                                    type="video/mp4"
                                />
                                Your browser does not support the video tag.
                            </video>
                        </div>

                        <div v-else class="w-full p-2">
                            <img
                                :src="`/storage/${returnRequest.evidence_file}`"
                                class="h-auto max-h-[500px] w-full rounded-lg object-contain"
                            />
                        </div>
                    </div>

                    <div class="mt-4 flex justify-end">
                        <a
                            :href="`/storage/${returnRequest.evidence_file}`"
                            download
                            target="_blank"
                            class="inline-flex items-center gap-2 rounded-lg bg-gray-100 px-4 py-2 text-sm font-bold text-gray-700 transition-colors hover:bg-gray-200"
                        >
                            <Download class="h-4 w-4" /> Download Original
                        </a>
                    </div>
                </div>

                <div
                    class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm"
                >
                    <h3
                        class="mb-4 flex items-center gap-2 text-lg font-bold text-gray-900"
                    >
                        <FileText class="h-5 w-5 text-blue-600" />
                        Details
                    </h3>

                    <div class="mb-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div
                            class="rounded-xl border border-orange-100 bg-orange-50 p-4"
                        >
                            <span
                                class="text-xs font-bold tracking-wider text-orange-600 uppercase"
                                >Reason Category</span
                            >
                            <p class="mt-1 font-bold text-gray-900">
                                {{ returnRequest.reason }}
                            </p>
                        </div>
                        <div
                            class="rounded-xl border border-blue-100 bg-blue-50 p-4"
                        >
                            <span
                                class="text-xs font-bold tracking-wider text-blue-600 uppercase"
                                >Requested Solution</span
                            >
                            <p class="mt-1 font-bold text-gray-900 uppercase">
                                {{ returnRequest.solution }}
                            </p>
                        </div>
                    </div>

                    <div
                        class="rounded-xl border border-gray-200 bg-gray-50 p-5"
                    >
                        <span
                            class="text-xs font-bold tracking-wider text-gray-400 uppercase"
                            >Customer Description</span
                        >
                        <p
                            class="mt-2 leading-relaxed font-medium whitespace-pre-wrap text-gray-800"
                        >
                            {{ returnRequest.description }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div
                    v-if="returnRequest.status === 'pending'"
                    class="sticky top-6 rounded-2xl border border-orange-200 bg-white p-6 shadow-xl shadow-orange-100/50"
                >
                    <div class="mb-3 flex items-center gap-2">
                        <Info class="h-5 w-5 text-orange-500" />
                        <h3 class="text-lg font-bold text-gray-900">
                            Take Action
                        </h3>
                    </div>
                    <p
                        class="mb-6 border-l-4 border-orange-200 pl-3 text-sm text-gray-500"
                    >
                        Please verify the evidence before making a decision.
                        Once processed, it cannot be undone.
                    </p>

                    <div class="space-y-3">
                        <button
                            @click="handleAction('approve')"
                            :disabled="isProcessing"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 py-3.5 font-bold text-white shadow-lg shadow-emerald-200 transition-all hover:bg-emerald-700 disabled:opacity-50"
                        >
                            <CheckCircle class="h-5 w-5" /> Approve Request
                        </button>

                        <button
                            @click="handleAction('reject')"
                            :disabled="isProcessing"
                            class="flex w-full items-center justify-center gap-2 rounded-xl border-2 border-red-100 bg-white py-3.5 font-bold text-red-600 transition-all hover:border-red-200 hover:bg-red-50 disabled:opacity-50"
                        >
                            <XCircle class="h-5 w-5" /> Reject Request
                        </button>
                    </div>
                </div>

                <div
                    v-else
                    class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm"
                >
                    <h3 class="mb-3 text-lg font-bold text-gray-900">
                        Admin Decision
                    </h3>
                    <div
                        class="rounded-xl border p-4 text-sm"
                        :class="
                            returnRequest.status === 'approved'
                                ? 'border-emerald-100 bg-emerald-50 text-emerald-800'
                                : 'border-red-100 bg-red-50 text-red-800'
                        "
                    >
                        <div class="mb-2 flex items-center justify-between">
                            <p class="flex items-center gap-2 font-bold">
                                <span v-if="returnRequest.status === 'approved'"
                                    >✅ Approved</span
                                >
                                <span v-else>❌ Rejected</span>
                            </p>
                            <span
                                v-if="returnRequest.status === 'approved'"
                                class="rounded border bg-white px-2 py-0.5 text-[10px] font-bold tracking-wider uppercase"
                                :class="
                                    returnRequest.is_restocked
                                        ? 'border-emerald-200 text-emerald-600'
                                        : 'border-orange-200 text-orange-600'
                                "
                            >
                                {{
                                    returnRequest.is_restocked
                                        ? 'Restocked'
                                        : 'Written Off'
                                }}
                            </span>
                        </div>

                        <hr class="my-2 border-black/10" />

                        <p class="mb-1 text-xs font-bold uppercase opacity-60">
                            Admin Note:
                        </p>
                        <p v-if="returnRequest.admin_note" class="italic">
                            "{{ returnRequest.admin_note }}"
                        </p>
                        <p v-else class="italic opacity-70">
                            No note provided.
                        </p>
                    </div>
                </div>

                <div
                    class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm"
                >
                    <h3
                        class="mb-4 flex items-center gap-2 font-bold text-gray-900"
                    >
                        <Package class="h-5 w-5 text-gray-400" />
                        Order Summary
                    </h3>

                    <div
                        class="mb-5 flex items-center gap-3 border-b border-gray-100 pb-5"
                    >
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-full border border-gray-200 bg-gray-100 font-bold text-gray-600"
                        >
                            <User class="h-6 w-6" />
                        </div>
                        <div class="overflow-hidden">
                            <p class="truncate text-sm font-bold text-gray-900">
                                {{ returnRequest.order?.user?.name }}
                            </p>
                            <p class="truncate text-xs text-gray-500">
                                {{ returnRequest.order?.user?.email }}
                            </p>
                        </div>
                    </div>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Order ID</span>
                            <Link
                                :href="
                                    route(
                                        'admin.orders.show',
                                        returnRequest.order_id,
                                    )
                                "
                                class="font-mono font-bold text-orange-600 hover:underline"
                            >
                                #{{ returnRequest.order?.order_number }}
                            </Link>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Total Amount</span>
                            <span class="font-bold text-gray-900">
                                {{
                                    formatIDR(
                                        returnRequest.order?.total_amount ?? 0,
                                    )
                                }}</span
                            >
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Payment</span>
                            <span
                                class="font-medium text-gray-700 capitalize"
                                >{{ returnRequest.order?.payment_method }}</span
                            >
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
