<script setup lang="ts">
import SkinAnalysisStatsRow from '@/components/admin/skin-analysis/SkinAnalysisStatsRow.vue';
import SkinAnalysisTable from '@/components/admin/skin-analysis/SkinAnalysisTable.vue';
import GiftVoucherModal from '@/components/rewards/GiftVoucherModal.vue';
import { useAdminSkinAnalysisList } from '@/composables/useAdminSkinAnalysisList';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { Paginator } from '@/lib/catalog-types';
import type { RewardRow } from '@/lib/reward-types';
import type { SkinProfileRow } from '@/lib/skin-types';
import { Head } from '@inertiajs/vue3';
import { Gift, Loader2, Sparkles } from 'lucide-vue-next';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    profiles: Paginator<SkinProfileRow>;
    filters: { search?: string | null; type?: string | null };
    counts: Record<string, number>;
    giftRewards: RewardRow[];
}>();

const {
    search,
    typeFilter,
    selectedIds,
    isProcessingBulk,
    showGiftModal,
    toggleSelectAll,
    toggleSelect,
    submitBulkRecommend,
    getSkinTypeClass,
    formatDate,
} = useAdminSkinAnalysisList(() => props.profiles, props.filters);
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

        <SkinAnalysisStatsRow :counts="counts" />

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

        <SkinAnalysisTable
            :profiles="profiles"
            :selected-ids="selectedIds"
            :is-processing-bulk="isProcessingBulk"
            :get-skin-type-class="getSkinTypeClass"
            :format-date="formatDate"
            @toggle-all="toggleSelectAll"
            @toggle="toggleSelect"
        />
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
