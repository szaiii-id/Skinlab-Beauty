<script setup lang="ts">
import AdminCustomersHeader from '@/components/admin/customers/AdminCustomersHeader.vue';
import AdminCustomersTable from '@/components/admin/customers/AdminCustomersTable.vue';
import BanRequestModal from '@/components/admin/customers/BanRequestModal.vue';
import GiftVoucherModal from '@/components/rewards/GiftVoucherModal.vue';
import { useAdminCustomers } from '@/composables/useAdminCustomers';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { AdminCustomerRow, AdminSummaryUser } from '@/lib/admin-types';
import type { Paginator } from '@/lib/catalog-types';
import type { RewardRow } from '@/lib/reward-types';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    users: Paginator<AdminCustomerRow>;
    filters: { search?: string | null; filter?: string | null };
    giftRewards: RewardRow[];
    currentAdmin: AdminSummaryUser;
}>();

const {
    search,
    filter,
    selectedUsers,
    isSelectAllPage,
    showGiftModal,
    showBanModal,
    isSubmittingBan,
    isSubmittingUnban,
    banReason,
    banDescription,
    banEvidence,
    filterInfo,
    isSuperAdmin,
    adminRole,
    canRequestBan,
    formatDate,
    toggleSelectUser,
    toggleSelectAllPage,
    openBanModal,
    submitBanRequest,
    submitUnban,
    openGiftModal,
} = useAdminCustomers(() => props.users, props.filters, props.currentAdmin);
</script>

<template>
    <Head title="Manajemen Pelanggan" />

    <div class="mx-auto max-w-7xl">
        <AdminCustomersHeader
            :filter-info="filterInfo"
            :users-total="users.total ?? 0"
            :current-admin="currentAdmin"
            :admin-role="adminRole"
            :is-super-admin="isSuperAdmin"
            :selected-users-size="selectedUsers.size"
            :filter="filter"
            :search="search"
            :can-request-ban="canRequestBan"
            :is-submitting-unban="isSubmittingUnban"
            @unban="submitUnban"
            @open-ban="openBanModal"
            @open-gift="openGiftModal"
            @update:filter="(v) => (filter = v)"
            @update:search="(v) => (search = v)"
        />

        <AdminCustomersTable
            :users="users"
            :selected-users="selectedUsers"
            :is-select-all-page="isSelectAllPage"
            :search="search"
            :filter="filter"
            :format-date="formatDate"
            @toggle-user="toggleSelectUser"
            @toggle-all-page="toggleSelectAllPage"
        />
    </div>

    <BanRequestModal
        :show="showBanModal"
        :is-super-admin="isSuperAdmin"
        :is-submitting-ban="isSubmittingBan"
        :ban-reason="banReason"
        :ban-description="banDescription"
        :ban-evidence="banEvidence"
        :selected-users="selectedUsers"
        @close="showBanModal = false"
        @submit="submitBanRequest"
        @update:ban-reason="(v) => (banReason = v)"
        @update:ban-description="(v) => (banDescription = v)"
        @update:ban-evidence="(v) => (banEvidence = v)"
    />

    <GiftVoucherModal
        :show="showGiftModal"
        :users="selectedUsers"
        :rewards="giftRewards"
        :submit-url="route('admin.customers.send-gift')"
        @close="showGiftModal = false"
        @success="
            () => {
                selectedUsers.clear();
                isSelectAllPage = false;
            }
        "
    />
</template>
