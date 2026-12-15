<script setup lang="ts">
import PaginationLinks from '@/components/Admin/PaginationLinks.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { AdminSummaryUser, BanRequestRow } from '@/lib/admin-types';
import type { Paginator } from '@/lib/catalog-types';
import { Head, router } from '@inertiajs/vue3';
import axios from 'axios';
import {
    CheckCircle2,
    Clock,
    FileText,
    Filter,
    Loader2,
    ShieldAlert,
    XCircle,
} from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { ref } from 'vue';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    requests: Paginator<BanRequestRow>;
    filters: { status?: string | null };
    currentAdmin: AdminSummaryUser;
}>();

// State
const activeTab = ref(props.filters.status || 'pending');
const showRejectModal = ref(false);
const showDetailModal = ref(false);
const selectedRequest = ref<BanRequestRow | null>(null);
const rejectReason = ref('');
const isProcessing = ref(false);

// Formatters
const formatDate = (dateString?: string | null) => {
    if (!dateString) return '-';
    return new Date(dateString).toLocaleDateString('en-GB', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const getReasonLabel = (reason?: string | null) => {
    if (!reason) return '-';
    const labels: Record<string, string> = {
        return_abuse: 'Return Abuse',
        fraud: 'Fraud / Scam',
        toxic_behavior: 'Toxic Behavior',
        payment_issue: 'Payment Issue',
        policy_violation: 'Policy Violation',
        other: 'Other',
    };
    return labels[reason] || reason;
};

// Filter Logic
const tabs = [
    { id: 'pending', label: 'Pending Review', icon: Clock },
    { id: 'approved', label: 'Approved (Banned)', icon: CheckCircle2 },
    { id: 'rejected', label: 'Rejected', icon: XCircle },
];

const changeTab = (tabId: string) => {
    activeTab.value = tabId;
    router.get(
        route('admin.ban-requests.index'),
        { status: tabId },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        },
    );
};

// Actions
const openDetail = (req: BanRequestRow) => {
    selectedRequest.value = req;
    showDetailModal.value = true;
};

// --- FUNGSI APPROVE ---
const approveRequest = async (req: BanRequestRow) => {
    const result = await Swal.fire({
        title: 'Approve & Ban User?',
        html: `
            <div class="text-left">
                <p class="text-gray-900 font-medium mb-2">You are about to ban <strong>${req.user?.name}</strong>.</p>
                <p class="text-sm text-red-600 font-bold bg-red-50 p-2 rounded border border-red-100">
                    ⚠️ This user will be blocked immediately.
                </p>
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, Ban User',
    });

    if (result.isConfirmed) {
        isProcessing.value = true;
        try {
            await axios.post(route('admin.ban-requests.approve', req.id));
            showDetailModal.value = false;

            Swal.fire({
                title: 'Banned!',
                text: 'User has been banned successfully.',
                icon: 'success',
                confirmButtonColor: '#10b981',
            });

            router.reload({ only: ['requests'] });
        } catch (error) {
            console.error(error);
            Swal.fire('Error', 'Failed to approve request.', 'error');
        } finally {
            isProcessing.value = false;
        }
    }
};

// --- FUNGSI REJECT ---
const openRejectModal = (req: BanRequestRow) => {
    selectedRequest.value = req;
    rejectReason.value = '';
    showRejectModal.value = true;
};

const submitReject = async () => {
    if (!rejectReason.value.trim() || !selectedRequest.value) return;

    isProcessing.value = true;
    try {
        await axios.post(
            route('admin.ban-requests.reject', selectedRequest.value.id),
            {
                notes: rejectReason.value,
            },
        );
        showRejectModal.value = false;
        showDetailModal.value = false;
        Swal.fire('Rejected', 'The ban request has been rejected.', 'success');
        router.reload({ only: ['requests'] });
    } catch (error) {
        console.error(error);
        Swal.fire('Error', 'Failed to reject request.', 'error');
    } finally {
        isProcessing.value = false;
    }
};
</script>

<template>
    <Head title="Ban Requests" />

    <div class="mx-auto max-w-7xl">
        <div class="mb-8">
            <h1
                class="flex items-center gap-3 text-3xl font-extrabold tracking-tight text-gray-900"
            >
                <ShieldAlert class="h-8 w-8 text-brand-700" />
                Ban Requests Management
            </h1>
            <p class="mt-2 text-gray-500">
                Review and manage user ban requests submitted by admins.
            </p>
        </div>

        <div class="mb-6 flex flex-wrap gap-2 border-b border-gray-100 pb-1">
            <button
                v-for="tab in tabs"
                :key="tab.id"
                @click="changeTab(tab.id)"
                class="relative top-px flex items-center gap-2 rounded-t-lg px-4 py-2.5 text-sm font-medium transition-all"
                :class="
                    activeTab === tab.id
                        ? 'z-10 border-x border-t border-gray-100 border-b-white bg-white text-brand-700 shadow-sm'
                        : 'border-transparent text-gray-500 hover:bg-gray-50 hover:text-gray-700'
                "
            >
                <component :is="tab.icon" class="h-4 w-4" />
                {{ tab.label }}
            </button>
        </div>

        <div
            class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-xl shadow-gray-100/50"
        >
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50/50">
                    <tr>
                        <th
                            class="px-6 py-4 text-left text-xs font-bold tracking-wider text-gray-400 uppercase"
                        >
                            Target User
                        </th>
                        <th
                            class="px-6 py-4 text-left text-xs font-bold tracking-wider text-gray-400 uppercase"
                        >
                            Reason & Description
                        </th>
                        <th
                            class="px-6 py-4 text-left text-xs font-bold tracking-wider text-gray-400 uppercase"
                        >
                            Requested By
                        </th>
                        <th
                            class="px-6 py-4 text-left text-xs font-bold tracking-wider text-gray-400 uppercase"
                        >
                            Status
                        </th>
                        <th
                            class="px-6 py-4 text-right text-xs font-bold tracking-wider text-gray-400 uppercase"
                        >
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr
                        v-for="req in requests.data"
                        :key="req.id"
                        class="group transition-colors hover:bg-brand-50/30"
                    >
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex h-10 w-10 items-center justify-center rounded-full border border-brand-100 bg-brand-100 font-bold text-brand-700"
                                >
                                    {{ req.user?.name?.charAt(0) || '?' }}
                                </div>
                                <div>
                                    <div
                                        class="font-bold text-gray-900 transition-colors group-hover:text-brand-700"
                                    >
                                        {{ req.user?.name || 'Unknown User' }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ req.user?.email }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td class="max-w-xs px-6 py-4">
                            <span
                                class="mb-1 inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-bold tracking-wider uppercase"
                                :class="{
                                    'border-red-100 bg-red-50 text-red-700':
                                        req.reason === 'fraud',
                                    'border-orange-100 bg-orange-50 text-orange-700':
                                        req.reason === 'return_abuse',
                                    'border-gray-100 bg-gray-50 text-gray-700':
                                        !['fraud', 'return_abuse'].includes(
                                            req.reason,
                                        ),
                                }"
                            >
                                {{ getReasonLabel(req.reason) }}
                            </span>
                            <p
                                class="mt-1 line-clamp-2 text-sm text-gray-600"
                                :title="req.description ?? undefined"
                            >
                                {{ req.description }}
                            </p>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-gray-900">
                                {{ req.requester?.name }}
                            </div>
                            <div
                                class="mt-0.5 flex items-center gap-1 text-xs text-gray-500"
                            >
                                <span
                                    class="rounded bg-gray-100 px-1.5 py-0.5 text-[10px] font-bold text-gray-600 uppercase"
                                >
                                    {{ req.requester?.role }}
                                </span>
                                <span>• {{ formatDate(req.created_at) }}</span>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <span
                                v-if="req.status === 'pending'"
                                class="inline-flex items-center gap-1.5 rounded-full bg-yellow-100 px-3 py-1 text-xs font-bold text-yellow-700"
                            >
                                <Clock class="h-3 w-3" /> Pending
                            </span>
                            <span
                                v-else-if="req.status === 'approved'"
                                class="inline-flex items-center gap-1.5 rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700"
                            >
                                <CheckCircle2 class="h-3 w-3" /> Approved
                            </span>
                            <span
                                v-else
                                class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-3 py-1 text-xs font-bold text-gray-600"
                            >
                                <XCircle class="h-3 w-3" /> Rejected
                            </span>
                        </td>

                        <td class="px-6 py-4 text-right">
                            <button
                                @click="openDetail(req)"
                                class="group/btn inline-flex items-center justify-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-bold text-gray-700 shadow-sm transition-all hover:border-brand-100 hover:bg-brand-50 hover:text-brand-700"
                                title="Review Request"
                            >
                                <FileText
                                    class="h-3.5 w-3.5 text-gray-500 transition-colors group-hover/btn:text-brand-700"
                                />
                                Review
                            </button>
                        </td>
                    </tr>

                    <tr v-if="requests.data.length === 0">
                        <td
                            colspan="5"
                            class="px-6 py-12 text-center text-gray-500"
                        >
                            <div
                                class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-full bg-gray-50"
                            >
                                <Filter class="h-8 w-8 text-gray-300" />
                            </div>
                            <p>No requests found in this status.</p>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div
                v-if="requests.links.length > 3"
                class="border-t border-gray-100 bg-gray-50/50 px-6 py-4"
            >
                <div class="flex justify-end gap-1">
                    <PaginationLinks
                        :links="requests.links"
                        item-class="inline-flex min-h-11 items-center rounded px-3 py-1 text-sm"
                        active-class="bg-brand-600 font-bold text-white"
                        inactive-class="text-gray-500 hover:bg-white"
                    />
                </div>
            </div>
        </div>
    </div>

    <div
        v-if="showDetailModal"
        class="fixed inset-0 z-50 flex animate-in items-center justify-center bg-black/60 p-4 backdrop-blur-sm fade-in"
    >
        <div
            class="w-full max-w-2xl animate-in overflow-hidden rounded-2xl bg-white shadow-2xl duration-200 zoom-in-95"
        >
            <div
                class="flex items-center justify-between border-b border-gray-100 bg-gray-50/50 px-6 py-4"
            >
                <h3 class="text-lg font-bold text-gray-900">
                    Request Details #{{ selectedRequest?.id }}
                </h3>
                <button
                    @click="showDetailModal = false"
                    class="text-gray-400 hover:text-gray-600"
                >
                    ✕
                </button>
            </div>

            <div class="max-h-[70vh] overflow-y-auto p-6">
                <div
                    v-if="selectedRequest?.status !== 'pending'"
                    class="mb-6 flex items-start gap-3 rounded-xl border p-4"
                    :class="
                        selectedRequest?.status === 'approved'
                            ? 'border-red-100 bg-red-50'
                            : 'border-gray-200 bg-gray-50'
                    "
                >
                    <div class="mt-0.5">
                        <CheckCircle2
                            v-if="selectedRequest?.status === 'approved'"
                            class="h-5 w-5 text-red-600"
                        />
                        <XCircle v-else class="h-5 w-5 text-gray-500" />
                    </div>
                    <div>
                        <h4
                            class="text-sm font-bold"
                            :class="
                                selectedRequest?.status === 'approved'
                                    ? 'text-red-900'
                                    : 'text-gray-900'
                            "
                        >
                            {{
                                selectedRequest?.status === 'approved'
                                    ? 'Request Approved (User Banned)'
                                    : 'Request Rejected'
                            }}
                        </h4>

                        <p class="mt-1 text-sm text-gray-700">
                            Reviewed by
                            <strong>{{
                                selectedRequest?.reviewer?.name
                            }}</strong>
                            on {{ formatDate(selectedRequest?.reviewed_at) }}
                        </p>

                        <p
                            v-if="selectedRequest?.review_notes"
                            class="mt-2 rounded-lg border border-red-100 bg-white/60 p-3 text-sm font-medium whitespace-pre-wrap text-gray-900"
                        >
                            {{ selectedRequest?.review_notes }}
                        </p>
                    </div>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <div class="space-y-4">
                        <div>
                            <label
                                class="text-xs font-bold text-gray-400 uppercase"
                                >Target User</label
                            >
                            <div
                                class="mt-1 flex items-center gap-3 rounded-lg border border-gray-100 bg-gray-50 p-3"
                            >
                                <div
                                    class="flex h-10 w-10 items-center justify-center rounded-full border border-brand-100 bg-brand-100 text-sm font-bold text-brand-700"
                                >
                                    {{ selectedRequest?.user?.name?.charAt(0) }}
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900">
                                        {{ selectedRequest?.user?.name }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ selectedRequest?.user?.email }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label
                                class="text-xs font-bold text-gray-400 uppercase"
                                >Reason Category</label
                            >
                            <p class="mt-1 text-sm font-medium text-gray-900">
                                {{ getReasonLabel(selectedRequest?.reason) }}
                            </p>
                        </div>

                        <div>
                            <label
                                class="text-xs font-bold text-gray-400 uppercase"
                                >Requested By</label
                            >
                            <p class="mt-1 text-sm text-gray-900">
                                {{ selectedRequest?.requester?.name }}
                                <span class="text-gray-400"
                                    >({{
                                        selectedRequest?.requester?.role
                                    }})</span
                                >
                            </p>
                            <p class="text-xs text-gray-400">
                                {{ formatDate(selectedRequest?.created_at) }}
                            </p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label
                                class="text-xs font-bold text-gray-400 uppercase"
                                >Description</label
                            >
                            <div
                                class="mt-1 rounded-lg border border-gray-200 bg-gray-50 p-3 text-sm leading-relaxed font-medium text-gray-900"
                            >
                                {{ selectedRequest?.description }}
                            </div>
                        </div>

                        <div v-if="selectedRequest?.evidence">
                            <label
                                class="text-xs font-bold text-gray-400 uppercase"
                                >Evidence / Notes</label
                            >
                            <div
                                class="mt-1 rounded-lg border border-gray-200 bg-gray-50 p-3 font-sans text-sm font-medium whitespace-pre-wrap text-gray-900"
                            >
                                {{
                                    selectedRequest?.evidence?.notes ||
                                    (typeof selectedRequest?.evidence ===
                                    'string'
                                        ? selectedRequest?.evidence
                                        : 'No notes provided.')
                                }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div
                v-if="
                    selectedRequest?.status === 'pending' &&
                    currentAdmin.is_super_admin
                "
                class="flex justify-end gap-3 border-t border-gray-100 bg-gray-50 px-6 py-4"
            >
                <button
                    @click="openRejectModal(selectedRequest)"
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-bold text-gray-600 shadow-sm transition-colors hover:bg-gray-50"
                >
                    Reject Request
                </button>
                <button
                    @click="approveRequest(selectedRequest)"
                    class="flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2 text-sm font-bold text-white shadow-md transition-all hover:scale-105 hover:shadow-lg"
                >
                    <span v-if="isProcessing" class="flex items-center gap-2">
                        <Loader2 class="h-4 w-4 animate-spin" /> Processing...
                    </span>
                    <span v-else>Approve & Ban User</span>
                </button>
            </div>
            <div
                v-else
                class="flex justify-end border-t border-gray-100 bg-gray-50 px-6 py-4"
            >
                <button
                    @click="showDetailModal = false"
                    class="rounded-lg border border-gray-300 bg-white px-5 py-2 text-sm font-bold text-gray-700 shadow-sm transition-all hover:bg-gray-50"
                >
                    Close
                </button>
            </div>
        </div>
    </div>

    <div
        v-if="showRejectModal"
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
                    <strong>{{ selectedRequest?.user?.name }}</strong
                    >?
                </p>

                <textarea
                    v-model="rejectReason"
                    rows="3"
                    class="w-full rounded-lg border-gray-300 bg-white text-sm text-gray-900 placeholder-gray-400 focus:border-brand-600 focus:ring-brand-600"
                    placeholder="E.g. Insufficient evidence..."
                ></textarea>

                <div class="mt-6 flex justify-end gap-3">
                    <button
                        @click="showRejectModal = false"
                        class="px-4 py-2 font-medium text-gray-500 hover:text-gray-700"
                    >
                        Cancel
                    </button>
                    <button
                        @click="submitReject"
                        :disabled="!rejectReason || isProcessing"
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
