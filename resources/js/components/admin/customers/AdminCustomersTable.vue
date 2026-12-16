<script setup lang="ts">
import PaginationLinks from '@/components/Admin/PaginationLinks.vue';
import type { AdminCustomerRow } from '@/lib/admin-types';
import type { Paginator } from '@/lib/catalog-types';
import { formatIDR } from '@/lib/format';
import { Crown, Mail, ShieldAlert, ShieldCheck, User } from 'lucide-vue-next';

/**
 * Customers table card: select column, identity, points,
 * lifetime value, status, activity, empty state and
 * pagination. Extracted verbatim from
 * pages/Admin/Customers/Index.vue.
 */
defineProps<{
    users: Paginator<AdminCustomerRow>;
    selectedUsers: Set<number>;
    isSelectAllPage: boolean;
    search: string;
    filter: string;
    formatDate: (dateString?: string | null) => string;
}>();

defineEmits<{
    'toggle-user': [id: number];
    'toggle-all-page': [];
}>();
</script>

<template>
    <div
        class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-xl shadow-gray-100/50"
    >
        <table class="responsive-table min-w-full divide-y divide-gray-100">
            <thead class="bg-gray-50/80">
                <tr>
                    <th class="w-10 px-6 py-4 text-left">
                        <input
                            type="checkbox"
                            :checked="isSelectAllPage"
                            @change="$emit('toggle-all-page')"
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
                            @change="$emit('toggle-user', user.id)"
                            class="h-4 w-4 cursor-pointer rounded border-gray-300 text-brand-700 focus:ring-brand-600"
                            :disabled="user.is_banned && filter !== 'banned'"
                        />
                    </td>

                    <td data-label="Customer Profile" class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-full border text-sm font-bold shadow-sm"
                                :class="
                                    user.is_banned
                                        ? 'border-red-200 bg-red-100 text-red-600'
                                        : 'border-brand-100 bg-brand-50 text-brand-700'
                                "
                            >
                                {{ user.name?.charAt(0)?.toUpperCase() || 'U' }}
                            </div>
                            <div class="min-w-0 space-y-1">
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
                                        class="flex items-center gap-1 rounded-full border border-red-100 bg-red-50 px-2 py-0.5 text-xs font-extrabold tracking-wider text-red-600 uppercase"
                                    >
                                        <ShieldAlert class="h-3 w-3" />
                                        BANNED
                                    </span>
                                    <span
                                        v-else
                                        class="flex items-center gap-1 rounded-full border border-emerald-100 bg-emerald-50 px-2 py-0.5 text-xs font-extrabold tracking-wider text-emerald-600 uppercase"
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
                                <p class="text-xs font-medium text-gray-400">
                                    Joined {{ formatDate(user.created_at) }}
                                </p>
                            </div>
                        </div>
                    </td>
                    <td
                        data-label="Activity & Orders"
                        class="responsive-table-stack px-6 py-4"
                    >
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
                                    class="text-xs font-bold text-gray-400 uppercase"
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
                                    class="text-xs font-bold text-gray-400 uppercase"
                                    >Completed</span
                                >
                            </div>
                            <div class="h-8 w-px bg-gray-100"></div>
                            <div class="text-center">
                                <span class="block font-bold text-amber-500">{{
                                    user.current_points || 0
                                }}</span>
                                <span
                                    class="text-xs font-bold text-gray-400 uppercase"
                                    >Points</span
                                >
                            </div>
                        </div>
                    </td>
                    <td data-label="Total Spend" class="px-6 py-4">
                        <span
                            class="inline-block rounded-lg border px-3 py-1.5 text-sm font-bold shadow-sm"
                            :class="{
                                'border-emerald-100 bg-emerald-50 text-emerald-700':
                                    Number(user.orders_sum_total_amount || 0) <
                                    1000000,
                                'border-amber-100 bg-amber-50 text-amber-700':
                                    Number(user.orders_sum_total_amount || 0) >=
                                        1000000 &&
                                    Number(user.orders_sum_total_amount || 0) <
                                        2000000,
                                'border-brand-100 bg-brand-50 text-brand-700':
                                    Number(user.orders_sum_total_amount || 0) >=
                                    2000000,
                                'opacity-60': user.is_banned,
                            }"
                        >
                            {{ formatIDR(user.orders_sum_total_amount) }}
                            <span
                                v-if="
                                    Number(user.orders_sum_total_amount || 0) >=
                                        2000000 && !user.is_banned
                                "
                                class="ml-1"
                                ><Crown class="ml-1 inline h-3.5 w-3.5"
                            /></span>
                        </span>
                    </td>
                    <td data-label="Status" class="px-6 py-4">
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
</template>
