<script setup lang="ts">
import BanRequestDetailModal from '@/components/admin/ban-requests/BanRequestDetailModal.vue';
import BanRequestRejectModal from '@/components/admin/ban-requests/BanRequestRejectModal.vue';
import BanRequestsTable from '@/components/admin/ban-requests/BanRequestsTable.vue';
import { useBanRequests } from '@/composables/useBanRequests';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { AdminSummaryUser, BanRequestRow } from '@/lib/admin-types';
import type { Paginator } from '@/lib/catalog-types';
import { Head } from '@inertiajs/vue3';
import { ShieldAlert } from 'lucide-vue-next';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    requests: Paginator<BanRequestRow>;
    filters: { status?: string | null };
    currentAdmin: AdminSummaryUser;
}>();

const {
    activeTab,
    showRejectModal,
    showDetailModal,
    selectedRequest,
    rejectReason,
    isProcessing,
    formatDate,
    getReasonLabel,
    tabs,
    changeTab,
    openDetail,
    approveRequest,
    openRejectModal,
    submitReject,
} = useBanRequests(props.filters.status);
</script>

<template>
    <Head title="Permintaan Blokir" />

    <div class="mx-auto max-w-7xl">
        <div class="mb-8">
            <h1
                class="flex flex-wrap items-center gap-3 text-2xl font-extrabold tracking-tight text-gray-900 md:text-3xl"
            >
                <ShieldAlert class="h-8 w-8 text-brand-700" />
                Manajemen Permintaan Blokir
            </h1>
            <p class="mt-2 text-gray-500">
                Tinjau dan kelola permintaan blokir pengguna dari admin.
            </p>
        </div>

        <div
            class="no-scrollbar mb-6 flex gap-2 overflow-x-auto border-b border-gray-100 pb-1"
        >
            <button
                v-for="tab in tabs"
                :key="tab.id"
                @click="changeTab(tab.id)"
                class="relative top-px flex shrink-0 items-center gap-2 rounded-t-lg px-4 py-2.5 text-sm font-medium transition-all"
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

        <BanRequestsTable
            :requests="requests"
            :format-date="formatDate"
            :get-reason-label="getReasonLabel"
            @detail="openDetail"
        />
    </div>

    <BanRequestDetailModal
        :show="showDetailModal"
        :request="selectedRequest"
        :is-processing="isProcessing"
        :current-admin="currentAdmin"
        :format-date="formatDate"
        :get-reason-label="getReasonLabel"
        @close="showDetailModal = false"
        @approve="approveRequest"
        @open-reject="openRejectModal"
    />

    <BanRequestRejectModal
        :show="showRejectModal"
        :reason="rejectReason"
        :is-processing="isProcessing"
        :target-name="selectedRequest?.user?.name"
        @close="showRejectModal = false"
        @submit="submitReject"
        @update:reason="(v) => (rejectReason = v)"
    />
</template>
