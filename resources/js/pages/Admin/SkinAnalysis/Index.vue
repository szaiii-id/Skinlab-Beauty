<script setup lang="ts">
import PaginationLinks from '@/components/Admin/PaginationLinks.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { Paginator } from '@/lib/catalog-types';
import type { RewardRow } from '@/lib/reward-types';
import type { SkinProfileRow } from '@/lib/skin-types';
import { Head, Link, router } from '@inertiajs/vue3';
import {
    Activity,
    ChevronRight,
    Droplets,
    Filter,
    Gift,
    Loader2,
    Search,
    Sparkles,
    Sun,
    Wind,
} from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { ref, watch } from 'vue';

// Import the Modal Component
import GiftVoucherModal from '@/components/rewards/GiftVoucherModal.vue';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    profiles: Paginator<SkinProfileRow>;
    filters: { search?: string | null; type?: string | null };
    counts: Record<string, number>;
    giftRewards: RewardRow[];
}>();

// State
const search = ref(props.filters.search || '');
const typeFilter = ref(props.filters.type || 'all');
const searchDebounce = ref<number | undefined>(undefined);

// Bulk Action State
const selectedIds = ref<Set<number>>(new Set()); // We use Set for efficient toggling
const isProcessingBulk = ref(false);
const showGiftModal = ref(false);

// Watchers for Search & Filter
watch([search, typeFilter], () => {
    clearTimeout(searchDebounce.value);
    searchDebounce.value = setTimeout(() => {
        router.get(
            route('admin.skin-analysis.index'),
            {
                search: search.value,
                type: typeFilter.value,
            },
            {
                preserveState: true,
                replace: true,
                onBefore: () => selectedIds.value.clear(),
            },
        );
    }, 300);
});

// Checkbox Logic
const toggleSelectAll = () => {
    if (selectedIds.value.size === props.profiles.data.length) {
        selectedIds.value.clear();
    } else {
        props.profiles.data.forEach((p) => selectedIds.value.add(p.id));
    }
};

const toggleSelect = (id: number) => {
    if (selectedIds.value.has(id)) selectedIds.value.delete(id);
    else selectedIds.value.add(id);
};

// Bulk Recommend Logic (AI Recommendation)
const submitBulkRecommend = () => {
    Swal.fire({
        title: `Auto-Recommend to ${selectedIds.value.size} Users?`,
        html: `<p class="text-sm text-slate-600">The system will automatically select the <b>Best Product</b> matching each user's Skin Type and send a notification.</p>`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Run AI!',
        confirmButtonColor: '#e11d48',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            isProcessingBulk.value = true;
            router.post(
                route('admin.skin-analysis.bulk-recommend'),
                {
                    ids: Array.from(selectedIds.value), // Convert Set to Array
                },
                {
                    onSuccess: () => {
                        selectedIds.value.clear();
                        Swal.fire(
                            'Success!',
                            'Bulk recommendations have been sent.',
                            'success',
                        );
                    },
                    onError: () =>
                        Swal.fire(
                            'Error',
                            'Failed to process request.',
                            'error',
                        ),
                    onFinish: () => (isProcessingBulk.value = false),
                },
            );
        }
    });
};

// Helper: Skin Type Colors
const getSkinTypeClass = (type?: string | null) => {
    switch (type) {
        case 'Oily Skin':
            return 'bg-amber-50 text-amber-700 border-amber-100 ring-1 ring-amber-500/10';
        case 'Dry Skin':
            return 'bg-sky-50 text-sky-700 border-sky-100 ring-1 ring-sky-500/10';
        case 'Combination Skin':
            return 'bg-violet-50 text-violet-700 border-violet-100 ring-1 ring-violet-500/10';
        case 'Normal Skin':
            return 'bg-emerald-50 text-emerald-700 border-emerald-100 ring-1 ring-emerald-500/10';
        default:
            return 'bg-slate-50 text-slate-600 border-slate-100 ring-1 ring-slate-500/10';
    }
};

const formatDate = (date: string) =>
    new Date(date).toLocaleDateString('en-GB', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
</script>

<template>
    <Head title="Skin Analysis Database" />

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div
            class="mb-10 flex flex-col justify-between gap-6 md:flex-row md:items-center"
        >
            <div>
                <h1
                    class="flex items-center gap-3 text-3xl font-bold tracking-tight text-slate-800"
                >
                    <div
                        class="rounded-xl border border-brand-100 bg-brand-50 p-2"
                    >
                        <Activity class="h-6 w-6 text-brand-600" />
                    </div>
                    Skin Analysis Database
                </h1>
                <p class="mt-2 ml-14 max-w-2xl text-sm text-slate-500">
                    Monitor skin profiles, track diagnostics, and provide expert
                    consultations.
                </p>
            </div>

            <div
                v-if="selectedIds.size > 0"
                class="flex animate-in items-center gap-3 rounded-xl border border-brand-100 bg-white p-2 pl-5 shadow-lg shadow-brand-100 slide-in-from-right-5 fade-in"
            >
                <span class="mr-2 text-sm font-bold text-brand-700"
                    >{{ selectedIds.size }} Selected</span
                >

                <button
                    @click="showGiftModal = true"
                    class="flex items-center gap-2 rounded-lg border border-brand-100 bg-white px-4 py-2 text-xs font-bold text-brand-700 shadow-sm transition-all hover:bg-brand-50"
                >
                    <Gift class="h-4 w-4" /> Send Gift
                </button>

                <div class="h-6 w-px bg-slate-200"></div>

                <button
                    @click="submitBulkRecommend"
                    :disabled="isProcessingBulk"
                    class="flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2 text-xs font-bold text-white shadow-md transition-all hover:bg-brand-700 disabled:cursor-not-allowed disabled:opacity-70"
                >
                    <Loader2
                        v-if="isProcessingBulk"
                        class="h-4 w-4 animate-spin"
                    />
                    <Sparkles v-else class="h-4 w-4 text-yellow-200" />
                    {{
                        isProcessingBulk
                            ? 'Processing...'
                            : 'Auto Recommend (AI)'
                    }}
                </button>
            </div>
        </div>

        <div class="mb-10 grid grid-cols-2 gap-5 md:grid-cols-4">
            <div
                class="group rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition-shadow hover:shadow-md"
            >
                <div class="mb-2 flex items-start justify-between">
                    <div
                        class="rounded-xl bg-brand-50 p-2.5 text-brand-600 transition-colors group-hover:bg-brand-600 group-hover:text-white"
                    >
                        <Activity class="h-5 w-5" />
                    </div>
                    <span
                        class="rounded-full bg-brand-50 px-2 py-1 text-xs font-semibold text-brand-700"
                        >Total</span
                    >
                </div>
                <p class="text-3xl font-bold text-slate-800">
                    {{ counts.total }}
                </p>
                <p class="mt-1 text-xs font-medium text-slate-400">
                    Analyzed Profiles
                </p>
            </div>

            <div
                class="group rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition-shadow hover:shadow-md"
            >
                <div class="mb-2 flex items-start justify-between">
                    <div
                        class="rounded-xl bg-amber-50 p-2.5 text-amber-500 transition-colors group-hover:bg-amber-500 group-hover:text-white"
                    >
                        <Sun class="h-5 w-5" />
                    </div>
                    <span
                        class="rounded-full bg-amber-50 px-2 py-1 text-xs font-semibold text-amber-600"
                        >Oily</span
                    >
                </div>
                <p class="text-3xl font-bold text-slate-800">
                    {{ counts.oily }}
                </p>
                <p class="mt-1 text-xs font-medium text-slate-400">Customers</p>
            </div>

            <div
                class="group rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition-shadow hover:shadow-md"
            >
                <div class="mb-2 flex items-start justify-between">
                    <div
                        class="rounded-xl bg-sky-50 p-2.5 text-sky-500 transition-colors group-hover:bg-sky-500 group-hover:text-white"
                    >
                        <Droplets class="h-5 w-5" />
                    </div>
                    <span
                        class="rounded-full bg-sky-50 px-2 py-1 text-xs font-semibold text-sky-600"
                        >Dry</span
                    >
                </div>
                <p class="text-3xl font-bold text-slate-800">
                    {{ counts.dry }}
                </p>
                <p class="mt-1 text-xs font-medium text-slate-400">Customers</p>
            </div>

            <div
                class="group rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition-shadow hover:shadow-md"
            >
                <div class="mb-2 flex items-start justify-between">
                    <div
                        class="rounded-xl bg-violet-50 p-2.5 text-violet-500 transition-colors group-hover:bg-violet-500 group-hover:text-white"
                    >
                        <Wind class="h-5 w-5" />
                    </div>
                    <span
                        class="rounded-full bg-violet-50 px-2 py-1 text-xs font-semibold text-violet-600"
                        >Combo</span
                    >
                </div>
                <p class="text-3xl font-bold text-slate-800">
                    {{ counts.combination }}
                </p>
                <p class="mt-1 text-xs font-medium text-slate-400">Customers</p>
            </div>
        </div>

        <div
            class="mb-6 flex flex-col items-center justify-between gap-4 sm:flex-row"
        >
            <div class="group relative w-full sm:w-80">
                <Search
                    class="absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-slate-400 transition-colors group-focus-within:text-brand-600"
                />
                <input
                    v-model="search"
                    type="text"
                    placeholder="Search by name or email..."
                    class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pr-4 pl-10 text-sm font-medium text-slate-700 placeholder-slate-400 shadow-sm transition-all focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20"
                />
            </div>

            <div class="group relative w-full sm:w-56">
                <Filter
                    class="absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-slate-400 transition-colors group-focus-within:text-brand-600"
                />
                <select
                    v-model="typeFilter"
                    class="w-full cursor-pointer appearance-none rounded-xl border border-slate-200 bg-white py-2.5 pr-10 pl-10 text-sm font-medium text-slate-700 shadow-sm transition-all hover:border-slate-300 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20"
                >
                    <option value="all">All Skin Types</option>
                    <option value="Oily Skin">Oily Skin</option>
                    <option value="Dry Skin">Dry Skin</option>
                    <option value="Combination Skin">Combination</option>
                    <option value="Normal Skin">Normal Skin</option>
                </select>
                <div
                    class="pointer-events-none absolute top-1/2 right-3.5 -translate-y-1/2"
                >
                    <svg
                        class="h-4 w-4 text-slate-400"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M19 9l-7 7-7-7"
                        ></path>
                    </svg>
                </div>
            </div>
        </div>

        <div
            class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
        >
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50/80">
                        <tr>
                            <th class="w-10 px-6 py-4">
                                <input
                                    type="checkbox"
                                    :checked="
                                        selectedIds.size ===
                                            profiles.data.length &&
                                        profiles.data.length > 0
                                    "
                                    @change="toggleSelectAll"
                                    class="h-4 w-4 cursor-pointer rounded border-slate-300 text-brand-700 focus:ring-brand-600"
                                />
                            </th>
                            <th
                                class="px-6 py-4 text-left text-xs font-bold tracking-wider text-slate-400 uppercase"
                            >
                                Customer Profile
                            </th>
                            <th
                                class="px-6 py-4 text-left text-xs font-bold tracking-wider text-slate-400 uppercase"
                            >
                                Diagnosis
                            </th>
                            <th
                                class="px-6 py-4 text-left text-xs font-bold tracking-wider text-slate-400 uppercase"
                            >
                                Primary Concerns
                            </th>
                            <th
                                class="px-6 py-4 text-left text-xs font-bold tracking-wider text-slate-400 uppercase"
                            >
                                Last Analysis
                            </th>
                            <th
                                class="px-6 py-4 text-right text-xs font-bold tracking-wider text-slate-400 uppercase"
                            >
                                Action
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        <tr
                            v-for="profile in profiles.data"
                            :key="profile.id"
                            class="group transition-colors"
                            :class="
                                selectedIds.has(profile.id)
                                    ? 'bg-brand-50/30'
                                    : 'hover:bg-slate-50/50'
                            "
                        >
                            <td class="px-6 py-4">
                                <input
                                    type="checkbox"
                                    :checked="selectedIds.has(profile.id)"
                                    @change="toggleSelect(profile.id)"
                                    class="h-4 w-4 cursor-pointer rounded border-slate-300 text-brand-700 focus:ring-brand-600"
                                />
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3.5">
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-full border border-white bg-gradient-to-br from-slate-100 to-slate-200 text-sm font-bold text-slate-600 shadow-inner"
                                    >
                                        {{
                                            profile.user?.name
                                                .charAt(0)
                                                .toUpperCase()
                                        }}
                                    </div>
                                    <div>
                                        <p
                                            class="text-sm font-bold text-slate-800 transition-colors group-hover:text-brand-700"
                                        >
                                            {{ profile.user?.name }}
                                        </p>
                                        <p
                                            class="text-xs font-medium text-slate-500"
                                        >
                                            {{ profile.user?.email }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-bold"
                                    :class="getSkinTypeClass(profile.skin_type)"
                                >
                                    {{ profile.skin_type }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1.5">
                                    <span
                                        v-for="(
                                            concern, idx
                                        ) in profile.skin_concerns.slice(0, 2)"
                                        :key="idx"
                                        class="rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 text-[11px] font-medium text-slate-600"
                                    >
                                        {{ concern }}
                                    </span>
                                    <span
                                        v-if="profile.skin_concerns.length > 2"
                                        class="px-1 py-0.5 text-[10px] font-bold text-slate-400"
                                    >
                                        +{{ profile.skin_concerns.length - 2 }}
                                    </span>
                                </div>
                            </td>

                            <td
                                class="px-6 py-4 text-sm font-medium text-slate-500"
                            >
                                {{ formatDate(profile.updated_at) }}
                            </td>

                            <td class="px-6 py-4 text-right">
                                <Link
                                    :href="
                                        route(
                                            'admin.skin-analysis.show',
                                            profile.id,
                                        )
                                    "
                                    class="group/btn inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-slate-600 transition-all hover:border-brand-100 hover:text-brand-700 hover:shadow-sm"
                                >
                                    Analyze
                                    <ChevronRight
                                        class="h-3.5 w-3.5 text-slate-400 transition-colors group-hover/btn:text-brand-600"
                                    />
                                </Link>
                            </td>
                        </tr>

                        <tr v-if="profiles.data.length === 0">
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div
                                    class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full border border-slate-100 bg-slate-50"
                                >
                                    <Search class="h-8 w-8 text-slate-300" />
                                </div>
                                <h3 class="text-sm font-bold text-slate-900">
                                    No Profiles Found
                                </h3>
                                <p class="mt-1 text-xs text-slate-500">
                                    Try adjusting your search or filters.
                                </p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div
                v-if="profiles.links.length > 3"
                class="flex justify-center border-t border-slate-100 bg-slate-50/30 px-6 py-4"
            >
                <div class="flex gap-1">
                    <PaginationLinks
                        :links="profiles.links"
                        item-class="inline-flex min-h-11 items-center rounded-lg px-3 py-1.5 text-xs font-bold transition-all"
                        active-class="bg-brand-600 text-white shadow-md shadow-brand-100"
                        inactive-class="text-slate-500 hover:bg-white hover:text-slate-700"
                    />
                </div>
            </div>
        </div>
    </div>

    <GiftVoucherModal
        :show="showGiftModal"
        :users="selectedIds"
        :rewards="giftRewards"
        :submit-url="route('admin.customers.send-gift')"
        @close="showGiftModal = false"
        @success="
            () => {
                selectedIds.clear();
            }
        "
    />
</template>
