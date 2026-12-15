<script setup lang="ts">
import SkinAnalysisProfileColumn from '@/components/admin/skin-analysis/SkinAnalysisProfileColumn.vue';
import SkinAnalysisRecommendationCard from '@/components/admin/skin-analysis/SkinAnalysisRecommendationCard.vue';
import GiftVoucherModal from '@/components/rewards/GiftVoucherModal.vue';
import { useSkinAnalysisShow } from '@/composables/useSkinAnalysisShow';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { CatalogProduct } from '@/lib/catalog-types';
import type { RewardRow } from '@/lib/reward-types';
import type { AdminSkinProfile } from '@/lib/skin-types';
import { Head, Link } from '@inertiajs/vue3';
import { ChevronLeft, Gift } from 'lucide-vue-next';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    profile: AdminSkinProfile;
    products: CatalogProduct[];
    giftRewards: RewardRow[];
}>();

const {
    showGiftModal,
    targetUserSet,
    isDropdownOpen,
    productSearch,
    selectedProductDisplay,
    filteredProducts,
    selectProduct,
    form,
    submitRecommendation,
    formatDate,
} = useSkinAnalysisShow(props.profile, props.products);
</script>

<template>
    <Head title="Analysis Detail" />

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <Link
            :href="route('admin.skin-analysis.index')"
            class="group mb-8 inline-flex items-center gap-2 font-semibold text-slate-500 transition-colors hover:text-brand-700"
        >
            <div
                class="rounded-full p-1.5 transition-colors group-hover:bg-brand-50"
            >
                <ChevronLeft class="h-5 w-5" />
            </div>
            Back to Database
        </Link>

        <div class="grid grid-cols-1 gap-8 xl:grid-cols-3">
            <SkinAnalysisProfileColumn
                :profile="profile"
                :format-date="formatDate"
            />

            <div class="space-y-6 xl:col-span-1">
                <div
                    class="rounded-2xl border border-brand-100 bg-gradient-to-br from-white to-brand-50/50 p-6 shadow-sm"
                >
                    <div class="mb-4 flex items-center gap-3">
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl border border-brand-100 bg-white text-brand-600 shadow-sm"
                        >
                            <Gift class="h-5 w-5" />
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-900">
                                Customer Care
                            </h3>
                            <p class="text-xs text-slate-500">
                                Loyalty & Retention
                            </p>
                        </div>
                    </div>
                    <p class="mb-4 text-sm leading-relaxed text-slate-600">
                        Send a special voucher or gift to encourage this user to
                        make their first purchase.
                    </p>
                    <button
                        @click="showGiftModal = true"
                        class="flex w-full items-center justify-center gap-2 rounded-xl border border-brand-100 bg-white py-3 font-bold text-brand-700 shadow-sm transition-all hover:border-brand-600 hover:bg-brand-50"
                    >
                        <Gift class="h-4 w-4" /> Send Gift Voucher
                    </button>
                </div>

                <SkinAnalysisRecommendationCard
                    :form="form"
                    :is-dropdown-open="isDropdownOpen"
                    :product-search="productSearch"
                    :selected-product-display="selectedProductDisplay"
                    :filtered-products="filteredProducts"
                    @update:dropdown-open="(v) => (isDropdownOpen = v)"
                    @update:product-search="(v) => (productSearch = v)"
                    @select-product="selectProduct"
                    @update-message="(v) => (form.message = v)"
                    @submit="submitRecommendation"
                />
            </div>
        </div>
    </div>

    <GiftVoucherModal
        :show="showGiftModal"
        :users="targetUserSet"
        :rewards="giftRewards"
        :submit-url="route('admin.customers.send-gift')"
        @close="showGiftModal = false"
        @success="showGiftModal = false"
    />
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: #f1f5f9;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}
</style>
