<script setup lang="ts">
import PaginationLinks from '@/components/Admin/PaginationLinks.vue';
import type { BanRequestRow } from '@/lib/admin-types';
import type { Paginator } from '@/lib/catalog-types';
import {
    CheckCircle2,
    Clock,
    FileText,
    Filter,
    XCircle,
} from 'lucide-vue-next';

/**
 * Ban requests table card with pagination.
 * Extracted verbatim from pages/Admin/BanRequests/Index.vue.
 */
defineProps<{
    requests: Paginator<BanRequestRow>;
    formatDate: (dateString?: string | null) => string;
    getReasonLabel: (reason?: string | null) => string;
}>();

defineEmits<{
    detail: [request: BanRequestRow];
}>();
</script>

<template>
    <div
        class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-xl shadow-gray-100/50"
    >
        <table class="responsive-table min-w-full divide-y divide-gray-100">
            <thead class="bg-gray-50/50">
                <tr>
                    <th
                        class="px-6 py-4 text-left text-xs font-bold tracking-wider text-gray-400 uppercase"
                    >
                        Pengguna Target
                    </th>
                    <th
                        class="px-6 py-4 text-left text-xs font-bold tracking-wider text-gray-400 uppercase"
                    >
                        Alasan & Deskripsi
                    </th>
                    <th
                        class="px-6 py-4 text-left text-xs font-bold tracking-wider text-gray-400 uppercase"
                    >
                        Diminta Oleh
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
                    <td data-label="Pengguna Target" class="px-6 py-4">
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

                    <td
                        data-label="Alasan & Deskripsi"
                        class="responsive-table-stack max-w-xs px-6 py-4"
                    >
                        <span
                            class="mb-1 inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-bold tracking-wider uppercase"
                            :class="{
                                'border-red-100 bg-red-50 text-red-700':
                                    req.reason === 'fraud',
                                'border-amber-100 bg-amber-50 text-amber-700':
                                    req.reason === 'return_abuse',
                                'border-gray-100 bg-gray-50 text-gray-700': ![
                                    'fraud',
                                    'return_abuse',
                                ].includes(req.reason),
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

                    <td
                        data-label="Diminta Oleh"
                        class="responsive-table-stack px-6 py-4"
                    >
                        <div class="text-sm font-bold text-gray-900">
                            {{ req.requester?.name }}
                        </div>
                        <div
                            class="mt-0.5 flex items-center gap-1 text-xs text-gray-500"
                        >
                            <span
                                class="rounded bg-gray-100 px-1.5 py-0.5 text-xs font-bold text-gray-600 uppercase"
                            >
                                {{ req.requester?.role }}
                            </span>
                            <span>• {{ formatDate(req.created_at) }}</span>
                        </div>
                    </td>

                    <td data-label="Status" class="px-6 py-4">
                        <span
                            v-if="req.status === 'pending'"
                            class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-700"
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

                    <td data-label="Aksi" class="px-6 py-4 text-right">
                        <button
                            @click="$emit('detail', req)"
                            class="group/btn inline-flex items-center justify-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-bold text-gray-700 shadow-sm transition-all hover:border-brand-100 hover:bg-brand-50 hover:text-brand-700"
                            title="Tinjau permintaan"
                        >
                            <FileText
                                class="h-3.5 w-3.5 text-gray-500 transition-colors group-hover/btn:text-brand-700"
                            />Tinjau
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
                        <p>Tidak ada permintaan pada status ini.</p>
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
</template>
