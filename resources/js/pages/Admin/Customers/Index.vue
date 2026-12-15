<script setup lang="ts">
import PaginationLinks from '@/components/Admin/PaginationLinks.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { AdminCustomerRow, AdminSummaryUser } from '@/lib/admin-types';
import type { Paginator } from '@/lib/catalog-types';
import { formatIDR } from '@/lib/format';
import type { RewardRow } from '@/lib/reward-types';
import { Head, router } from '@inertiajs/vue3';
import axios from 'axios';
import {
    AlertTriangle,
    Bed,
    CheckCircle2,
    ChevronDown,
    Crown,
    Filter,
    Gift,
    Loader2,
    Mail,
    Search,
    ShieldAlert,
    ShieldCheck,
    ShoppingBag,
    TrendingUp,
    User,
} from 'lucide-vue-next';
import Swal from 'sweetalert2';
import type { Component } from 'vue';
import { computed, ref, watch } from 'vue';

// IMPORT THE SEPARATED COMPONENT
import GiftVoucherModal from '@/components/rewards/GiftVoucherModal.vue';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    users: Paginator<AdminCustomerRow>;
    filters: { search?: string | null; filter?: string | null };
    giftRewards: RewardRow[];
    currentAdmin: AdminSummaryUser;
}>();

// State
const search = ref(props.filters?.search || '');
const filter = ref(props.filters?.filter ?? 'all');

const selectedUsers = ref<Set<number>>(new Set());
const isSelectAllPage = ref(false);
const searchDebounce = ref<number | undefined>(undefined);

// Gift Modal State (Boolean only, logic is in component)
const showGiftModal = ref(false);

// Ban & Unban State
const showBanModal = ref(false);
const isSubmittingBan = ref(false);
const isSubmittingUnban = ref(false);
const banReason = ref('return_abuse');
const banDescription = ref('');
const banEvidence = ref('');

// Computed Filters
const filterInfo = computed(() => {
    const infos: Record<
        string,
        { label: string; icon: Component; desc: string }
    > = {
        all: {
            label: 'All Customers',
            icon: TrendingUp,
            desc: 'Active customers sorted by last activity',
        },
        sleeping_beauty: {
            label: 'Sleeping Beauty',
            icon: Bed,
            desc: 'No order in 90+ days',
        },
        loyal_queen: {
            label: 'Loyal Queen',
            icon: Crown,
            desc: 'Spent ≥ 2M OR 5+ orders',
        },
        first_time_buyers: {
            label: 'First Time Buyers',
            icon: ShoppingBag,
            desc: 'First purchase within 30 days',
        },
        banned: {
            label: 'Banned Users',
            icon: ShieldAlert,
            desc: 'Users blocked from access',
        },
    };
    return infos[filter.value] || infos.all;
});

const isSuperAdmin = computed(() => {
    return (
        props.currentAdmin?.is_super_admin ||
        props.currentAdmin?.role === 'super_admin' ||
        false
    );
});

const adminRole = computed(() => props.currentAdmin?.role || 'marketing');

const canRequestBan = computed(
    () =>
        props.currentAdmin?.can_request_ban ||
        props.currentAdmin?.is_active ||
        true,
);

// Formatter

const formatDate = (dateString?: string | null) => {
    if (!dateString) return 'Never';
    const date = new Date(dateString);
    const now = new Date();
    const diffDays = Math.floor(
        (now.getTime() - date.getTime()) / (1000 * 60 * 60 * 24),
    );
    if (diffDays === 0) return 'Today';
    if (diffDays === 1) return 'Yesterday';
    if (diffDays < 7) return `${diffDays} days ago`;
    if (diffDays < 30) return `${Math.floor(diffDays / 7)} weeks ago`;
    return date.toLocaleDateString('en-GB', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
};

// Watchers
watch([search, filter], () => {
    clearTimeout(searchDebounce.value);
    searchDebounce.value = setTimeout(() => {
        router.get(
            route('admin.customers.index'),
            { search: search.value, filter: filter.value },
            {
                preserveState: true,
                replace: true,
                onBefore: () => {
                    selectedUsers.value.clear();
                    isSelectAllPage.value = false;
                },
            },
        );
    }, 300);
});

// Selection Logic
const toggleSelectUser = (id: number) => {
    if (selectedUsers.value.has(id)) selectedUsers.value.delete(id);
    else selectedUsers.value.add(id);
    updateSelectAllState();
};

const toggleSelectAllPage = () => {
    if (isSelectAllPage.value) selectedUsers.value.clear();
    else props.users.data.forEach((u) => selectedUsers.value.add(u.id));
    isSelectAllPage.value = !isSelectAllPage.value;
};

const updateSelectAllState = () => {
    if (props.users.data.length === 0) {
        isSelectAllPage.value = false;
        return;
    }
    isSelectAllPage.value = props.users.data.every((u) =>
        selectedUsers.value.has(u.id),
    );
};

// ============ BAN LOGIC ============
const openBanModal = () => {
    if (selectedUsers.value.size === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'No Users Selected',
            text: 'Please select at least one user.',
        });
        return;
    }
    banReason.value = 'return_abuse';
    banDescription.value = '';
    banEvidence.value = '';
    showBanModal.value = true;
};

const submitBanRequest = async () => {
    if (
        !banDescription.value.trim() ||
        banDescription.value.trim().length < 5
    ) {
        Swal.fire({
            icon: 'warning',
            title: 'Description Required',
            text: 'Please provide a valid description (min 5 chars).',
        });
        return;
    }

    const actionText = isSuperAdmin.value ? 'Ban' : 'Request Ban for';
    const confirmResult = await Swal.fire({
        title: `${actionText} ${selectedUsers.value.size} Users?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: isSuperAdmin.value
            ? 'Yes, Ban Them!'
            : 'Yes, Submit Request',
    });

    if (confirmResult.isConfirmed) {
        isSubmittingBan.value = true;
        try {
            const response = await axios.post(
                route('admin.customers.request-ban'),
                {
                    user_ids: Array.from(selectedUsers.value),
                    reason: banReason.value,
                    description: banDescription.value.trim(),
                    evidence_notes: banEvidence.value.trim() || null,
                },
            );

            if (response.data.success) {
                showBanModal.value = false;
                selectedUsers.value.clear();
                isSelectAllPage.value = false;
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.data.message,
                    confirmButtonColor: '#10b981',
                });
                router.reload({ only: ['users'] });
            }
        } catch (error) {
            let errorMsg = 'Something went wrong';
            const axiosError = error as {
                response?: { data?: { message?: string } };
            };
            if (axiosError.response?.data?.message)
                errorMsg = axiosError.response.data.message;
            Swal.fire({ icon: 'error', title: 'Failed', text: errorMsg });
        } finally {
            isSubmittingBan.value = false;
        }
    }
};

// ============ UNBAN LOGIC ============
const submitUnban = async () => {
    if (selectedUsers.value.size === 0) return;

    const result = await Swal.fire({
        title: `Reactivate ${selectedUsers.value.size} Users?`,
        text: 'These users will be able to login and order again.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, Reactivate!',
    });

    if (result.isConfirmed) {
        isSubmittingUnban.value = true;
        try {
            router.post(
                route('admin.customers.unban'),
                {
                    user_ids: Array.from(selectedUsers.value),
                },
                {
                    onSuccess: () => {
                        selectedUsers.value.clear();
                        isSelectAllPage.value = false;
                        Swal.fire(
                            'Reactivated!',
                            'Users have been unbanned.',
                            'success',
                        );
                    },
                    onError: (err) => {
                        Swal.fire(
                            'Error',
                            err.message || 'Failed to unban users.',
                            'error',
                        );
                    },
                    onFinish: () => (isSubmittingUnban.value = false),
                },
            );
        } catch {
            isSubmittingUnban.value = false;
        }
    }
};

// ============ GIFT LOGIC (Using Component) ============
const openGiftModal = () => {
    if (selectedUsers.value.size === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'No Users Selected',
            text: 'Please select users.',
        });
        return;
    }
    showGiftModal.value = true;
};
</script>

<template>
    <Head title="Customer Management" />

    <div class="mx-auto max-w-7xl">
        <div
            class="mb-8 flex flex-col justify-between gap-6 xl:flex-row xl:items-center"
        >
            <div>
                <h1
                    class="bg-brand-600 bg-clip-text text-3xl font-extrabold tracking-tight text-transparent"
                >
                    Customer Management
                </h1>
                <div class="mt-2 flex items-center gap-2">
                    <component
                        :is="filterInfo.icon"
                        class="h-4 w-4 text-gray-500"
                    />
                    <span class="text-sm font-medium text-gray-700">{{
                        filterInfo.label
                    }}</span>
                    <span
                        class="rounded-full bg-gray-100 px-2 py-0.5 text-xs font-bold text-gray-600"
                    >
                        {{ users.total }} users
                    </span>
                    <span
                        class="hidden text-xs font-medium text-gray-500 sm:inline"
                        >• {{ filterInfo.desc }}</span
                    >

                    <span
                        v-if="currentAdmin"
                        class="ml-2 rounded-full border px-2 py-0.5 text-xs font-bold"
                        :class="{
                            'border-blue-100 bg-blue-50 text-blue-700':
                                adminRole === 'marketing',
                            'border-green-100 bg-green-50 text-green-700':
                                adminRole === 'warehouse',
                            'border-purple-100 bg-purple-50 text-purple-700':
                                adminRole === 'super_admin',
                        }"
                    >
                        <span v-if="isSuperAdmin">👑 </span>
                        {{ adminRole.replace('_', ' ') }}
                    </span>
                </div>
            </div>

            <div
                class="flex w-full flex-col items-start gap-3 sm:flex-row sm:items-center xl:w-auto"
            >
                <div
                    v-if="selectedUsers.size > 0"
                    class="flex w-full animate-in flex-wrap items-center gap-2 rounded-xl border border-brand-100 bg-white p-1.5 shadow-lg shadow-brand-100 fade-in slide-in-from-bottom-2 sm:w-auto"
                >
                    <span
                        class="px-3 text-xs font-bold whitespace-nowrap text-brand-700"
                        >{{ selectedUsers.size }} Selected</span
                    >
                    <div class="mx-1 h-5 w-px bg-brand-100"></div>

                    <button
                        v-if="isSuperAdmin && filter === 'banned'"
                        @click="submitUnban"
                        :disabled="isSubmittingUnban"
                        class="flex h-9 items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 text-xs font-bold text-emerald-600 shadow-sm transition-all hover:bg-emerald-100"
                    >
                        <CheckCircle2 class="h-3.5 w-3.5" />
                        {{ isSubmittingUnban ? 'Processing...' : 'Reactivate' }}
                    </button>

                    <button
                        v-if="canRequestBan && filter !== 'banned'"
                        @click="openBanModal"
                        class="flex h-9 items-center gap-1.5 rounded-lg border border-red-200 bg-white px-3 text-xs font-bold text-red-600 shadow-sm transition-all hover:bg-red-50"
                    >
                        <AlertTriangle class="h-3.5 w-3.5" />
                        {{ isSuperAdmin ? 'Quick Ban' : 'Request Ban' }}
                    </button>

                    <button
                        @click="openGiftModal"
                        class="flex h-9 items-center gap-1.5 rounded-lg bg-brand-600 px-4 text-xs font-bold text-white shadow-sm transition-all hover:scale-105 hover:shadow-md"
                    >
                        <Gift class="h-3.5 w-3.5" /> Send Gift
                    </button>
                </div>

                <div
                    v-else
                    class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row"
                >
                    <div class="group relative w-full sm:w-auto">
                        <div
                            class="pointer-events-none absolute top-1/2 left-3.5 z-10 -translate-y-1/2 text-gray-500"
                        >
                            <Filter class="h-4 w-4" />
                        </div>

                        <select
                            v-model="filter"
                            class="h-11 w-full cursor-pointer appearance-none rounded-xl border border-gray-200 bg-white pr-8 pl-10 text-sm font-semibold text-gray-700 shadow-sm transition-all hover:border-gray-300 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 sm:w-48"
                        >
                            <option value="all">Filter: All Users</option>
                            <option value="sleeping_beauty">
                                😴 Sleeping (>90d)
                            </option>
                            <option value="loyal_queen">👑 Loyal Queens</option>
                            <option value="first_time_buyers">
                                🌱 New Buyers
                            </option>
                            <option value="banned">🚫 Banned Users</option>
                        </select>

                        <div
                            class="pointer-events-none absolute top-1/2 right-3 z-10 -translate-y-1/2 text-gray-400"
                        >
                            <ChevronDown class="h-4 w-4" />
                        </div>
                    </div>

                    <div class="group relative w-full sm:w-auto">
                        <div
                            class="pointer-events-none absolute top-1/2 left-3.5 z-10 -translate-y-1/2 text-gray-500"
                        >
                            <Search class="h-4 w-4" />
                        </div>
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Search name/email..."
                            class="h-11 w-full rounded-xl border border-gray-200 pr-4 pl-10 text-sm font-medium text-gray-900 placeholder-gray-400 shadow-sm transition-all focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 sm:w-64"
                        />
                    </div>
                </div>
            </div>
        </div>

        <div
            class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-xl shadow-gray-100/50"
        >
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50/80">
                    <tr>
                        <th class="w-10 px-6 py-4 text-left">
                            <input
                                type="checkbox"
                                :checked="isSelectAllPage"
                                @change="toggleSelectAllPage"
                                class="h-4 w-4 cursor-pointer rounded border-gray-300 text-brand-700 focus:ring-brand-600"
                                :disabled="filter === 'banned'"
                            />
                        </th>
                        <th
                            class="px-6 py-4 text-left text-xs font-extrabold tracking-wider text-gray-400 uppercase"
                        >
                            Customer Profile
                        </th>
                        <th
                            class="px-6 py-4 text-left text-xs font-extrabold tracking-wider text-gray-400 uppercase"
                        >
                            Activity & Orders
                        </th>
                        <th
                            class="px-6 py-4 text-left text-xs font-extrabold tracking-wider text-gray-400 uppercase"
                        >
                            Total Spend
                        </th>
                        <th
                            class="px-6 py-4 text-left text-xs font-extrabold tracking-wider text-gray-400 uppercase"
                        >
                            Status
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr
                        v-for="user in users.data"
                        :key="user.id"
                        class="transition-colors"
                        :class="
                            user.is_banned
                                ? 'bg-red-50/30 hover:bg-red-100/30'
                                : 'hover:bg-brand-50/40'
                        "
                    >
                        <td class="px-6 py-4">
                            <input
                                type="checkbox"
                                :checked="selectedUsers.has(user.id)"
                                @change="toggleSelectUser(user.id)"
                                class="h-4 w-4 cursor-pointer rounded border-gray-300 text-brand-700 focus:ring-brand-600"
                                :disabled="
                                    user.is_banned && filter !== 'banned'
                                "
                            />
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex h-10 w-10 items-center justify-center rounded-full border text-sm font-bold shadow-sm"
                                    :class="
                                        user.is_banned
                                            ? 'border-red-200 bg-red-100 text-red-600'
                                            : 'border-brand-100 bg-brand-50 text-brand-700'
                                    "
                                >
                                    {{
                                        user.name?.charAt(0)?.toUpperCase() ||
                                        'U'
                                    }}
                                </div>
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <p
                                            class="max-w-[150px] truncate text-sm font-extrabold"
                                            :title="user.name"
                                            :class="
                                                user.is_banned
                                                    ? 'text-red-700'
                                                    : 'text-gray-900'
                                            "
                                        >
                                            {{ user.name }}
                                        </p>
                                        <span
                                            v-if="user.is_banned"
                                            class="flex items-center gap-1 rounded-full border border-red-100 bg-red-50 px-2 py-0.5 text-[10px] font-extrabold tracking-wider text-red-600 uppercase"
                                        >
                                            <ShieldAlert class="h-3 w-3" />
                                            BANNED
                                        </span>
                                        <span
                                            v-else
                                            class="flex items-center gap-1 rounded-full border border-emerald-100 bg-emerald-50 px-2 py-0.5 text-[10px] font-extrabold tracking-wider text-emerald-600 uppercase"
                                        >
                                            ACTIVE
                                        </span>
                                    </div>
                                    <p
                                        class="flex items-center gap-1 truncate text-xs font-medium text-gray-500"
                                        :title="user.email"
                                    >
                                        <Mail class="h-3 w-3 text-gray-400" />
                                        {{ user.email }}
                                    </p>
                                    <p
                                        class="text-[11px] font-medium text-gray-400"
                                    >
                                        Joined {{ formatDate(user.created_at) }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4 text-sm">
                                <div class="text-center">
                                    <span
                                        class="block font-bold"
                                        :class="
                                            user.is_banned
                                                ? 'text-gray-500'
                                                : 'text-gray-900'
                                        "
                                    >
                                        {{ user.orders_count || 0 }}
                                    </span>
                                    <span
                                        class="text-[10px] font-bold text-gray-400 uppercase"
                                        >Total</span
                                    >
                                </div>
                                <div class="h-8 w-px bg-gray-100"></div>
                                <div class="text-center">
                                    <span
                                        class="block font-bold text-emerald-500"
                                        >{{
                                            user.completed_orders_count || 0
                                        }}</span
                                    >
                                    <span
                                        class="text-[10px] font-bold text-gray-400 uppercase"
                                        >Completed</span
                                    >
                                </div>
                                <div class="h-8 w-px bg-gray-100"></div>
                                <div class="text-center">
                                    <span
                                        class="block font-bold text-amber-500"
                                        >{{ user.current_points || 0 }}</span
                                    >
                                    <span
                                        class="text-[10px] font-bold text-gray-400 uppercase"
                                        >Points</span
                                    >
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span
                                class="inline-block rounded-lg border px-3 py-1.5 text-sm font-bold shadow-sm"
                                :class="{
                                    'border-emerald-100 bg-emerald-50 text-emerald-700':
                                        Number(
                                            user.orders_sum_total_amount || 0,
                                        ) < 1000000,
                                    'border-amber-100 bg-amber-50 text-amber-700':
                                        Number(
                                            user.orders_sum_total_amount || 0,
                                        ) >= 1000000 &&
                                        Number(
                                            user.orders_sum_total_amount || 0,
                                        ) < 2000000,
                                    'border-brand-100 bg-brand-50 text-brand-700':
                                        Number(
                                            user.orders_sum_total_amount || 0,
                                        ) >= 2000000,
                                    'opacity-60': user.is_banned,
                                }"
                            >
                                {{ formatIDR(user.orders_sum_total_amount) }}
                                <span
                                    v-if="
                                        Number(
                                            user.orders_sum_total_amount || 0,
                                        ) >= 2000000 && !user.is_banned
                                    "
                                    class="ml-1"
                                    >👑</span
                                >
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div v-if="user.is_banned" class="text-sm">
                                <div
                                    class="flex items-center gap-2 font-bold text-red-600"
                                >
                                    <ShieldAlert class="h-4 w-4" /> Banned
                                </div>
                                <p class="mt-0.5 text-xs text-gray-500">
                                    {{
                                        user.ban_reason
                                            ? `Reason: ${user.ban_reason}`
                                            : 'No reason provided'
                                    }}
                                </p>
                                <p class="mt-0.5 text-xs text-gray-400">
                                    Since {{ formatDate(user.banned_at) }}
                                </p>
                            </div>
                            <div v-else class="text-sm">
                                <div
                                    class="flex items-center gap-2 font-bold text-emerald-700"
                                >
                                    <ShieldCheck class="h-4 w-4" /> Active
                                </div>
                                <p class="mt-0.5 text-xs text-gray-500">
                                    Last activity:
                                    {{
                                        formatDate(user.last_order_date) ||
                                        'Never ordered'
                                    }}
                                </p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div v-if="users.data.length === 0" class="py-12 text-center">
                <div
                    class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-gray-100"
                >
                    <User class="h-8 w-8 text-gray-400" />
                </div>
                <h3 class="mb-2 text-lg font-bold text-gray-700">
                    No customers found
                </h3>
                <p class="mx-auto max-w-sm text-sm text-gray-500">
                    {{
                        search || filter !== 'all'
                            ? 'Try changing your search or filter criteria.'
                            : 'No customers registered yet.'
                    }}
                </p>
            </div>

            <div
                v-if="users.links && users.links.length > 3"
                class="border-t border-gray-100 px-6 py-4"
            >
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-500">
                        Showing {{ users.from }} to {{ users.to }} of
                        {{ users.total }} results
                    </div>
                    <div class="flex gap-1">
                        <PaginationLinks
                            :links="users.links"
                            item-class="inline-flex min-h-11 items-center rounded-lg px-3 py-1.5 text-sm font-medium transition-all"
                            active-class="bg-brand-600 text-white shadow-sm"
                            inactive-class="text-gray-700 hover:bg-gray-100"
                            disabled-class="cursor-not-allowed text-gray-400"
                        />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div
        v-if="showBanModal"
        class="fixed inset-0 z-[100] flex items-center justify-center bg-black/60 p-4 backdrop-blur-sm"
    >
        <div
            class="w-full max-w-md animate-in rounded-2xl bg-white p-6 shadow-2xl fade-in zoom-in"
        >
            <div class="mb-6 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-full bg-red-100"
                    >
                        <AlertTriangle class="h-5 w-5 text-red-600" />
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">
                            {{
                                isSuperAdmin
                                    ? 'Quick Ban Users'
                                    : 'Submit Ban Request'
                            }}
                        </h3>
                        <p class="text-sm text-gray-500">
                            {{
                                isSuperAdmin
                                    ? 'Users will be banned immediately.'
                                    : 'Requires super admin approval'
                            }}
                        </p>
                    </div>
                </div>
                <button
                    @click="showBanModal = false"
                    class="text-gray-400 hover:text-gray-600"
                >
                    ✕
                </button>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Ban Reason *
                    </label>
                    <select
                        v-model="banReason"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-red-500 focus:ring-2 focus:ring-red-500"
                    >
                        <option value="return_abuse">
                            Return Abuse (≥3 invalid returns)
                        </option>
                        <option value="fraud">Fraud / Fake Claims</option>
                        <option value="toxic_behavior">Toxic Behavior</option>
                        <option value="payment_issue">Payment Issue</option>
                        <option value="policy_violation">
                            Policy Violation
                        </option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Description *
                    </label>
                    <textarea
                        v-model="banDescription"
                        rows="4"
                        :placeholder="
                            isSuperAdmin
                                ? 'Provide reason for immediate ban...'
                                : 'Provide detailed explanation for the ban request. Include specific incidents, dates, order numbers if available...'
                        "
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-red-500 focus:ring-2 focus:ring-red-500"
                    ></textarea>
                    <p class="mt-1 text-xs text-gray-500">
                        Minimum 5 characters.
                        {{
                            isSuperAdmin
                                ? ''
                                : 'This will be reviewed by super admin.'
                        }}
                    </p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Evidence / Notes (Optional)
                    </label>
                    <textarea
                        v-model="banEvidence"
                        rows="2"
                        placeholder="Screenshot references, chat logs, order IDs, etc..."
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-red-500 focus:ring-2 focus:ring-red-500"
                    ></textarea>
                </div>

                <div class="rounded-lg border border-gray-200 bg-gray-50 p-3">
                    <p class="mb-2 text-sm font-medium text-gray-700">
                        Users to
                        {{ isSuperAdmin ? 'ban' : 'request ban for' }} ({{
                            selectedUsers.size
                        }})
                    </p>
                    <div
                        class="max-h-32 space-y-1 overflow-y-auto text-xs text-gray-600"
                    >
                        <div
                            v-for="userId in Array.from(selectedUsers)"
                            :key="userId"
                            class="flex items-center justify-between rounded px-2 py-1 hover:bg-gray-100"
                        >
                            <span>User ID: {{ userId }}</span>
                            <button
                                @click="selectedUsers.delete(userId)"
                                class="text-xs font-medium text-red-500 hover:text-red-700"
                            >
                                Remove
                            </button>
                        </div>
                    </div>
                </div>

                <div
                    class="rounded-lg border border-yellow-200 bg-yellow-50 p-3"
                    v-if="!isSuperAdmin"
                >
                    <p class="text-sm font-medium text-yellow-800">
                        ⚠️ Note: Ban requests require approval from super admin.
                        Users will only be banned after review.
                    </p>
                </div>
            </div>

            <div class="mt-6 flex gap-3">
                <button
                    @click="showBanModal = false"
                    class="flex-1 rounded-lg border border-gray-300 py-2.5 font-medium text-gray-700 transition-colors hover:bg-gray-50"
                    :disabled="isSubmittingBan"
                >
                    Cancel
                </button>
                <button
                    @click="submitBanRequest"
                    :disabled="
                        isSubmittingBan ||
                        !banDescription.trim() ||
                        banDescription.trim().length < 5
                    "
                    class="flex flex-1 items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-red-500 to-rose-600 py-2.5 font-medium text-white transition-all hover:shadow-lg disabled:cursor-not-allowed disabled:opacity-50"
                >
                    <Loader2
                        v-if="isSubmittingBan"
                        class="h-4 w-4 animate-spin"
                    />
                    {{
                        isSubmittingBan
                            ? 'Processing...'
                            : isSuperAdmin
                              ? 'Ban Now'
                              : 'Submit Request'
                    }}
                </button>
            </div>
        </div>
    </div>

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

<style scoped>
.animate-in {
    animation: animateIn 0.2s ease-out;
}

@keyframes animateIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.fade-in {
    animation: fadeIn 0.2s ease-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

.zoom-in {
    animation: zoomIn 0.3s ease-out;
}

@keyframes zoomIn {
    from {
        opacity: 0;
        transform: scale(0.95);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.slide-in-from-bottom-2 {
    animation: slideInFromBottom 0.3s ease-out;
}

@keyframes slideInFromBottom {
    from {
        transform: translateY(10px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}
</style>
