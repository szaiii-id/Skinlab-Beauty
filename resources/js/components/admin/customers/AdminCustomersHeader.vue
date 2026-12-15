<script setup lang="ts">
import type { AdminSummaryUser } from '@/lib/admin-types';
import {
    AlertTriangle,
    CheckCircle2,
    ChevronDown,
    Crown,
    Filter,
    Gift,
    Search,
} from 'lucide-vue-next';
import type { Component } from 'vue';

/**
 * Page header for admin customers: title with active-filter
 * summary, admin role badge, bulk-action toolbar (when users
 * are selected) or filter/search controls.
 * Extracted verbatim from pages/Admin/Customers/Index.vue.
 */
defineProps<{
    filterInfo: { label: string; icon: Component; desc: string };
    usersTotal: number;
    currentAdmin?: AdminSummaryUser | null;
    adminRole: string;
    isSuperAdmin: boolean;
    selectedUsersSize: number;
    filter: string;
    search: string;
    canRequestBan: boolean;
    isSubmittingUnban: boolean;
}>();

defineEmits<{
    unban: [];
    'open-ban': [];
    'open-gift': [];
    'update:filter': [value: string];
    'update:search': [value: string];
}>();
</script>

<template>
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
                    {{ usersTotal }} users
                </span>
                <span class="hidden text-xs font-medium text-gray-500 sm:inline"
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
                    <Crown
                        v-if="isSuperAdmin"
                        class="mr-1 inline h-3.5 w-3.5"
                    />
                    {{ adminRole.replace('_', ' ') }}
                </span>
            </div>
        </div>

        <div
            class="flex w-full flex-col items-start gap-3 sm:flex-row sm:items-center xl:w-auto"
        >
            <div
                v-if="selectedUsersSize > 0"
                class="flex w-full animate-in flex-wrap items-center gap-2 rounded-xl border border-brand-100 bg-white p-1.5 shadow-lg shadow-brand-100 fade-in slide-in-from-bottom-2 sm:w-auto"
            >
                <span
                    class="px-3 text-xs font-bold whitespace-nowrap text-brand-700"
                    >{{ selectedUsersSize }} Selected</span
                >
                <div class="mx-1 h-5 w-px bg-brand-100"></div>

                <button
                    v-if="isSuperAdmin && filter === 'banned'"
                    @click="$emit('unban')"
                    :disabled="isSubmittingUnban"
                    class="flex h-9 items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 text-xs font-bold text-emerald-600 shadow-sm transition-all hover:bg-emerald-100"
                >
                    <CheckCircle2 class="h-3.5 w-3.5" />
                    {{ isSubmittingUnban ? 'Processing...' : 'Reactivate' }}
                </button>

                <button
                    v-if="canRequestBan && filter !== 'banned'"
                    @click="$emit('open-ban')"
                    class="flex h-9 items-center gap-1.5 rounded-lg border border-red-200 bg-white px-3 text-xs font-bold text-red-600 shadow-sm transition-all hover:bg-red-50"
                >
                    <AlertTriangle class="h-3.5 w-3.5" />
                    {{ isSuperAdmin ? 'Quick Ban' : 'Request Ban' }}
                </button>

                <button
                    @click="$emit('open-gift')"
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
                        :value="filter"
                        @change="
                            $emit(
                                'update:filter',
                                ($event.target as HTMLSelectElement).value,
                            )
                        "
                        class="h-11 w-full cursor-pointer appearance-none rounded-xl border border-gray-200 bg-white pr-8 pl-10 text-sm font-semibold text-gray-700 shadow-sm transition-all hover:border-gray-300 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 sm:w-48"
                    >
                        <option value="all">Filter: All Users</option>
                        <option value="sleeping_beauty">Sleeping (>90d)</option>
                        <option value="loyal_queen">Loyal Queens</option>
                        <option value="first_time_buyers">New Buyers</option>
                        <option value="banned">Banned Users</option>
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
                        :value="search"
                        @input="
                            $emit(
                                'update:search',
                                ($event.target as HTMLInputElement).value,
                            )
                        "
                        type="text"
                        placeholder="Search name/email..."
                        class="h-11 w-full rounded-xl border border-gray-200 pr-4 pl-10 text-sm font-medium text-gray-900 placeholder-gray-400 shadow-sm transition-all focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 sm:w-64"
                    />
                </div>
            </div>
        </div>
    </div>
</template>
