<script setup lang="ts">
import BannerCard from '@/components/admin/banner/BannerCard.vue';
import BannerFormModal from '@/components/admin/banner/BannerFormModal.vue';
import { useBannerCampaigns } from '@/composables/useBannerCampaigns';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { AvailableBannerVariant, BannerRow } from '@/lib/admin-types';
import type { Paginator } from '@/lib/catalog-types';
import { Head } from '@inertiajs/vue3';

const props = withDefaults(
    defineProps<{
        banners: Paginator<BannerRow>;
        availableVariants?: AvailableBannerVariant[];
    }>(),
    { availableVariants: () => [] },
);

const {
    showModal,
    isEditing,
    previewUrl,
    search,
    clientErrors,
    form,
    filteredVariants,
    isSelected,
    getVariantForm,
    toggleVariant,
    openModal,
    handleImage,
    submit,
    deleteBanner,
    toggleActive,
} = useBannerCampaigns(() => props.availableVariants);

const setFormField = (
    field: 'title' | 'subtitle' | 'start_date' | 'end_date',
    value: string,
) => {
    form[field] = value;
};
</script>

<template>
    <Head title="Promo Campaigns" />

    <AdminLayout>
        <!-- HEADER -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1
                    class="text-2xl font-extrabold tracking-tight text-gray-900"
                >
                    Promo Campaigns
                </h1>
                <p class="mt-1 text-sm font-medium text-gray-600">
                    Manage banners and variant discounts.
                </p>
            </div>
            <button
                @click="openModal()"
                class="flex items-center gap-2 rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition-all hover:shadow-md"
            >
                + New Campaign
            </button>
        </div>

        <!-- GRID CARD -->
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            <BannerCard
                v-for="banner in banners.data"
                :key="banner.id"
                :banner="banner"
                @edit="openModal"
                @toggle-active="toggleActive"
                @delete="deleteBanner"
            />
        </div>

        <BannerFormModal
            :show="showModal"
            :is-editing="isEditing"
            :form="form"
            :preview-url="previewUrl"
            :client-errors="clientErrors"
            :search="search"
            :filtered-variants="filteredVariants"
            :is-selected="isSelected"
            :get-variant-form="getVariantForm"
            :toggle-variant="toggleVariant"
            @close="showModal = false"
            @submit="submit"
            @image-change="handleImage"
            @update:search="(v) => (search = v)"
            @update-field="setFormField"
        />
    </AdminLayout>
</template>
