<script setup lang="ts">
import type { AdminSummaryUser, BanRequestRow } from '@/lib/admin-types';
import { CheckCircle2, Loader2, XCircle } from 'lucide-vue-next';

/**
 * Ban request detail modal (target user, evidence, notes,
 * approve/reject actions).
 * Extracted verbatim from pages/Admin/BanRequests/Index.vue.
 */
defineProps<{
    show: boolean;
    request: BanRequestRow | null;
    isProcessing: boolean;
    currentAdmin: AdminSummaryUser;
    formatDate: (dateString?: string | null) => string;
    getReasonLabel: (reason?: string | null) => string;
}>();

defineEmits<{
    close: [];
    approve: [request: BanRequestRow];
    'open-reject': [request: BanRequestRow];
}>();
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-50 flex animate-in items-center justify-center bg-black/60 p-4 backdrop-blur-sm fade-in"
    >
        <div
            class="w-full max-w-2xl animate-in overflow-hidden rounded-2xl bg-white shadow-2xl duration-200 zoom-in-95"
        >
            <div
                class="flex items-center justify-between border-b border-gray-100 bg-gray-50/50 px-6 py-4"
            >
                <h3 class="text-lg font-bold text-gray-900">
                    Request Details #{{ request?.id }}
                </h3>
                <button
                    @click="$emit('close')"
                    class="text-gray-400 hover:text-gray-600"
                >
                    ✕
                </button>
            </div>

            <div class="max-h-[70vh] overflow-y-auto p-6">
                <div
                    v-if="request?.status !== 'pending'"
                    class="mb-6 flex items-start gap-3 rounded-xl border p-4"
                    :class="
                        request?.status === 'approved'
                            ? 'border-red-100 bg-red-50'
                            : 'border-gray-200 bg-gray-50'
                    "
                >
                    <div class="mt-0.5">
                        <CheckCircle2
                            v-if="request?.status === 'approved'"
                            class="h-5 w-5 text-red-600"
                        />
                        <XCircle v-else class="h-5 w-5 text-gray-500" />
                    </div>
                    <div>
                        <h4
                            class="text-sm font-bold"
                            :class="
                                request?.status === 'approved'
                                    ? 'text-red-900'
                                    : 'text-gray-900'
                            "
                        >
                            {{
                                request?.status === 'approved'
                                    ? 'Request Approved (User Banned)'
                                    : 'Request Rejected'
                            }}
                        </h4>

                        <p class="mt-1 text-sm text-gray-700">
                            Reviewed by
                            <strong>{{ request?.reviewer?.name }}</strong>
                            on {{ formatDate(request?.reviewed_at) }}
                        </p>

                        <p
                            v-if="request?.review_notes"
                            class="mt-2 rounded-lg border border-red-100 bg-white/60 p-3 text-sm font-medium whitespace-pre-wrap text-gray-900"
                        >
                            {{ request?.review_notes }}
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
                                    {{ request?.user?.name?.charAt(0) }}
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900">
                                        {{ request?.user?.name }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ request?.user?.email }}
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
                                {{ getReasonLabel(request?.reason) }}
                            </p>
                        </div>

                        <div>
                            <label
                                class="text-xs font-bold text-gray-400 uppercase"
                                >Requested By</label
                            >
                            <p class="mt-1 text-sm text-gray-900">
                                {{ request?.requester?.name }}
                                <span class="text-gray-400"
                                    >({{ request?.requester?.role }})</span
                                >
                            </p>
                            <p class="text-xs text-gray-400">
                                {{ formatDate(request?.created_at) }}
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
                                {{ request?.description }}
                            </div>
                        </div>

                        <div v-if="request?.evidence">
                            <label
                                class="text-xs font-bold text-gray-400 uppercase"
                                >Evidence / Notes</label
                            >
                            <div
                                class="mt-1 rounded-lg border border-gray-200 bg-gray-50 p-3 font-sans text-sm font-medium whitespace-pre-wrap text-gray-900"
                            >
                                {{
                                    request?.evidence?.notes ||
                                    (typeof request?.evidence === 'string'
                                        ? request?.evidence
                                        : 'No notes provided.')
                                }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div
                v-if="
                    request?.status === 'pending' && currentAdmin.is_super_admin
                "
                class="flex justify-end gap-3 border-t border-gray-100 bg-gray-50 px-6 py-4"
            >
                <button
                    @click="$emit('open-reject', request)"
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-bold text-gray-600 shadow-sm transition-colors hover:bg-gray-50"
                >
                    Reject Request
                </button>
                <button
                    @click="$emit('approve', request)"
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
                    @click="$emit('close')"
                    class="rounded-lg border border-gray-300 bg-white px-5 py-2 text-sm font-bold text-gray-700 shadow-sm transition-all hover:bg-gray-50"
                >
                    Close
                </button>
            </div>
        </div>
    </div>
</template>
