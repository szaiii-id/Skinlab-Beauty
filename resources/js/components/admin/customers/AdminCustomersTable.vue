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
    <div class="overflow-hidden rounded-2xl border border-line bg-surface">
        <table class="responsive-table min-w-full divide-y divide-line">
            <thead class="bg-surface-warm">
                <tr>
                    <th scope="col" class="w-10 px-4 py-3 text-left">
                        <input
                            type="checkbox"
                            :checked="isSelectAllPage"
                            aria-label="Pilih semua pelanggan di halaman ini"
                            class="h-4 w-4 cursor-pointer rounded border-line text-brand-600 focus:ring-2 focus:ring-brand-600"
                            :disabled="filter === 'banned'"
                            @change="$emit('toggle-all-page')"
                        />
                    </th>
                    <th
                        scope="col"
                        class="px-4 py-3 text-left text-xs font-semibold tracking-wide text-ink-soft uppercase"
                    >
                        Pelanggan
                    </th>
                    <th
                        scope="col"
                        class="px-4 py-3 text-left text-xs font-semibold tracking-wide text-ink-soft uppercase"
                    >
                        Aktivitas
                    </th>
                    <th
                        scope="col"
                        class="px-4 py-3 text-left text-xs font-semibold tracking-wide text-ink-soft uppercase"
                    >
                        Total Belanja
                    </th>
                    <th
                        scope="col"
                        class="px-4 py-3 text-left text-xs font-semibold tracking-wide text-ink-soft uppercase"
                    >
                        Status
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                <tr
                    v-for="user in users.data"
                    :key="user.id"
                    class="transition-colors"
                    :class="
                        user.is_banned
                            ? 'bg-red-50/30 hover:bg-red-50/60'
                            : 'hover:bg-brand-50/40'
                    "
                >
                    <td data-label="Pilih" class="px-4 py-3">
                        <input
                            type="checkbox"
                            :checked="selectedUsers.has(user.id)"
                            :aria-label="`Pilih pelanggan ${user.name}`"
                            class="h-4 w-4 cursor-pointer rounded border-line text-brand-600 focus:ring-2 focus:ring-brand-600"
                            :disabled="user.is_banned && filter !== 'banned'"
                            @change="$emit('toggle-user', user.id)"
                        />
                    </td>

                    <td
                        data-label="Pelanggan"
                        class="responsive-table-stack px-4 py-3"
                    >
                        <div class="flex min-w-0 items-center gap-3">
                            <div
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border text-sm font-semibold"
                                :class="
                                    user.is_banned
                                        ? 'border-red-200 bg-red-100 text-red-700'
                                        : 'border-brand-100 bg-brand-50 text-brand-700'
                                "
                                aria-hidden="true"
                            >
                                {{ user.name?.charAt(0)?.toUpperCase() || 'U' }}
                            </div>
                            <div class="min-w-0 flex-1 space-y-0.5">
                                <p
                                    class="truncate text-sm font-semibold"
                                    :title="user.name"
                                    :class="
                                        user.is_banned
                                            ? 'text-red-700'
                                            : 'text-ink'
                                    "
                                >
                                    {{ user.name }}
                                </p>
                                <p
                                    class="flex min-w-0 items-center gap-1 text-xs text-ink-soft"
                                    :title="user.email"
                                >
                                    <Mail class="h-3 w-3 shrink-0" />
                                    <span class="truncate">{{
                                        user.email
                                    }}</span>
                                </p>
                                <p class="truncate text-xs text-ink-soft/80">
                                    Bergabung {{ formatDate(user.created_at) }}
                                </p>
                            </div>
                        </div>
                    </td>

                    <td
                        data-label="Aktivitas"
                        class="responsive-table-stack px-4 py-3"
                    >
                        <div class="flex items-center gap-4 text-sm">
                            <div class="text-center">
                                <span
                                    class="block font-semibold text-ink tabular-nums"
                                >
                                    {{ user.orders_count || 0 }}
                                </span>
                                <span class="text-xs text-ink-soft">Total</span>
                            </div>
                            <div
                                class="h-8 w-px bg-line"
                                aria-hidden="true"
                            ></div>
                            <div class="text-center">
                                <span
                                    class="block font-semibold text-ink tabular-nums"
                                >
                                    {{ user.completed_orders_count || 0 }}
                                </span>
                                <span class="text-xs text-ink-soft">
                                    Selesai
                                </span>
                            </div>
                            <div
                                class="h-8 w-px bg-line"
                                aria-hidden="true"
                            ></div>
                            <div class="text-center">
                                <span
                                    class="block font-semibold text-ink tabular-nums"
                                >
                                    {{ user.current_points || 0 }}
                                </span>
                                <span class="text-xs text-ink-soft">Poin</span>
                            </div>
                        </div>
                    </td>

                    <td data-label="Total Belanja" class="px-4 py-3">
                        <span
                            class="inline-flex items-center gap-1 rounded-lg border px-2.5 py-1 text-sm font-medium tabular-nums"
                            :class="
                                Number(user.orders_sum_total_amount || 0) >=
                                2000000
                                    ? 'border-brand-200 bg-brand-50 text-brand-700'
                                    : 'border-line bg-surface-warm text-ink'
                            "
                        >
                            {{ formatIDR(user.orders_sum_total_amount) }}
                            <Crown
                                v-if="
                                    Number(user.orders_sum_total_amount || 0) >=
                                        2000000 && !user.is_banned
                                "
                                class="h-3.5 w-3.5"
                                aria-label="Pelanggan loyal"
                            />
                        </span>
                    </td>

                    <td data-label="Status" class="px-4 py-3">
                        <div v-if="user.is_banned" class="text-sm">
                            <div
                                class="flex items-center gap-1.5 font-semibold text-red-700"
                            >
                                <ShieldAlert class="h-4 w-4" />
                                Diblokir
                            </div>
                            <p class="mt-0.5 text-xs text-ink-soft">
                                {{
                                    user.ban_reason
                                        ? `Alasan: ${user.ban_reason}`
                                        : 'Alasan tidak dicatat'
                                }}
                            </p>
                            <p class="mt-0.5 text-xs text-ink-soft/80">
                                Sejak {{ formatDate(user.banned_at) }}
                            </p>
                        </div>
                        <div v-else class="text-sm">
                            <div
                                class="flex items-center gap-1.5 font-semibold text-emerald-700"
                            >
                                <ShieldCheck class="h-4 w-4" />
                                Aktif
                            </div>
                            <p class="mt-0.5 text-xs text-ink-soft">
                                Aktivitas terakhir:
                                {{
                                    formatDate(user.last_order_date) ||
                                    'Belum pernah pesan'
                                }}
                            </p>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>

        <div v-if="users.data.length === 0" class="py-12 text-center">
            <div
                class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-brand-50"
            >
                <User class="h-7 w-7 text-brand-600" />
            </div>
            <h3 class="mb-1 text-base font-semibold text-ink">
                Pelanggan tidak ditemukan
            </h3>
            <p class="mx-auto max-w-sm text-sm text-ink-soft">
                {{
                    search || filter !== 'all'
                        ? 'Coba ubah kata kunci atau filter yang dipakai.'
                        : 'Belum ada pelanggan terdaftar.'
                }}
            </p>
        </div>

        <div
            v-if="users.links && users.links.length > 3"
            class="border-t border-line bg-surface-warm px-4 py-3"
        >
            <div
                class="flex flex-col items-center justify-between gap-3 sm:flex-row"
            >
                <p class="text-sm text-ink-soft">
                    Menampilkan {{ users.from }}–{{ users.to }} dari
                    {{ users.total }} pelanggan
                </p>
                <div class="flex justify-center overflow-x-auto">
                    <PaginationLinks :links="users.links" />
                </div>
            </div>
        </div>
    </div>
</template>
