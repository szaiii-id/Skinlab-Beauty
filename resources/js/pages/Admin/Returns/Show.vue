<script setup lang="ts">
import ReturnEvidenceCard from '@/components/admin/returns/ReturnEvidenceCard.vue';
import { useReturnRequestAction } from '@/composables/useReturnRequestAction';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { ReturnRequestRow } from '@/lib/admin-types';
import { formatIDR } from '@/lib/format';
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowLeft,
    CheckCircle,
    FileText,
    Info,
    Package,
    User,
    XCircle,
} from 'lucide-vue-next';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    returnRequest: ReturnRequestRow;
}>();

const { isProcessing, handleAction } = useReturnRequestAction(
    () => props.returnRequest.id,
);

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
</script>

<template>
    <Head title="Detail Pengembalian" />

    <div class="mx-auto max-w-6xl">
        <div class="mb-6 flex items-center gap-3">
            <Link
                :href="route('admin.returns.index')"
                class="rounded-full border border-gray-200 bg-white p-2 text-gray-500 shadow-sm transition-all hover:border-amber-200 hover:text-amber-600"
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
                <ReturnEvidenceCard
                    :evidence-file="returnRequest.evidence_file"
                />

                <div
                    class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm"
                >
                    <h3
                        class="mb-4 flex items-center gap-2 text-lg font-bold text-gray-900"
                    >
                        <FileText class="h-5 w-5 text-brand-600" />
                        Details
                    </h3>

                    <div class="mb-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div
                            class="rounded-xl border border-amber-100 bg-amber-50 p-4"
                        >
                            <span
                                class="text-xs font-bold tracking-wider text-amber-600 uppercase"
                                >Kategori Alasan</span
                            >
                            <p class="mt-1 font-bold text-gray-900">
                                {{ returnRequest.reason }}
                            </p>
                        </div>
                        <div
                            class="rounded-xl border border-brand-100 bg-brand-50 p-4"
                        >
                            <span
                                class="text-xs font-bold tracking-wider text-brand-600 uppercase"
                                >Solusi yang Diminta</span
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
                            >Deskripsi Pelanggan</span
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
                    class="sticky top-6 rounded-2xl border border-amber-200 bg-white p-6 shadow-xl shadow-amber-100/50"
                >
                    <div class="mb-3 flex items-center gap-2">
                        <Info class="h-5 w-5 text-amber-500" />
                        <h3 class="text-lg font-bold text-gray-900">
                            Take Action
                        </h3>
                    </div>
                    <p
                        class="mb-6 border-l-4 border-amber-200 pl-3 text-sm text-gray-500"
                    >
                        Please verify the evidence before making a decision.
                        Once processed, it cannot be undone.
                    </p>

                    <div class="space-y-3">
                        <button
                            @click="handleAction('approve')"
                            :disabled="isProcessing"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 py-3.5 font-bold text-white shadow-lg shadow-brand-200 transition-all hover:bg-brand-700 disabled:opacity-50"
                        >
                            <CheckCircle class="h-5 w-5" /> Setujui Permintaan
                        </button>

                        <button
                            @click="handleAction('reject')"
                            :disabled="isProcessing"
                            class="flex w-full items-center justify-center gap-2 rounded-xl border-2 border-red-100 bg-white py-3.5 font-bold text-red-600 transition-all hover:border-red-200 hover:bg-red-50 disabled:opacity-50"
                        >
                            <XCircle class="h-5 w-5" /> Tolak Permintaan
                        </button>
                    </div>
                </div>

                <div
                    v-else
                    class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm"
                >
                    <h3 class="mb-3 text-lg font-bold text-gray-900">
                        Keputusan Admin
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
                                <span
                                    v-if="returnRequest.status === 'approved'"
                                    class="flex items-center gap-1.5"
                                >
                                    <CheckCircle class="h-4 w-4" /> Disetujui
                                </span>
                                <span v-else class="flex items-center gap-1.5">
                                    <XCircle class="h-4 w-4" /> Ditolak
                                </span>
                            </p>
                            <span
                                v-if="returnRequest.status === 'approved'"
                                class="rounded border bg-white px-2 py-0.5 text-xs font-bold tracking-wider uppercase"
                                :class="
                                    returnRequest.is_restocked
                                        ? 'border-emerald-200 text-emerald-600'
                                        : 'border-amber-200 text-amber-600'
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
                            Catatan Admin:
                        </p>
                        <p v-if="returnRequest.admin_note" class="italic">
                            "{{ returnRequest.admin_note }}"
                        </p>
                        <p v-else class="italic opacity-70">
                            Belum ada catatan.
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
                        Ringkasan Pesanan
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
                            <span class="text-gray-500">Nomor Pesanan</span>
                            <Link
                                :href="
                                    route(
                                        'admin.orders.show',
                                        returnRequest.order_id,
                                    )
                                "
                                class="font-mono font-bold text-amber-600 hover:underline"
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
                            <span class="text-gray-500">Pembayaran</span>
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
