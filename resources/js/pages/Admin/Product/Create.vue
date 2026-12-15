<script setup lang="ts">
import ProductBrandCategoryCard from '@/components/admin/product/ProductBrandCategoryCard.vue';
import ProductGeneralCard from '@/components/admin/product/ProductGeneralCard.vue';
import ProductSuitabilityCard from '@/components/admin/product/ProductSuitabilityCard.vue';
import ProductThumbnailCard from '@/components/admin/product/ProductThumbnailCard.vue';
import ProductVariantsCard from '@/components/admin/product/ProductVariantsCard.vue';
import { useProductForm } from '@/composables/useProductForm';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type {
    AdminProductEdit,
    CatalogBrandRef,
    CatalogCategoryRef,
} from '@/lib/catalog-types';
import { Head, Link } from '@inertiajs/vue3';

const props = withDefaults(
    defineProps<{
        brands?: CatalogBrandRef[];
        categories?: CatalogCategoryRef[];
        skinTypes?: string[];
        skinConcerns?: string[];
        product?: AdminProductEdit | null;
    }>(),
    {
        brands: () => [],
        categories: () => [],
        skinTypes: () => [],
        skinConcerns: () => [],
        product: null,
    },
);

const {
    isEditing,
    thumbnailPreview,
    form,
    handleThumbnailChange,
    handleVariantImage,
    addVariant,
    removeVariant,
    submit,
} = useProductForm(props.product);

const setFormField = (
    field: 'name' | 'description' | 'brand_id' | 'category_id',
    value: string,
) => {
    form[field] = value;
};

const toggleTag = (tag: string) => {
    const index = form.suitability_tags.indexOf(tag);
    if (index >= 0) form.suitability_tags.splice(index, 1);
    else form.suitability_tags.push(tag);
};

const setVariantField = (
    index: number,
    field: 'volume_val' | 'volume_unit' | 'price' | 'stock' | 'sku',
    value: string,
) => {
    form.variants[index][field] = value;
};
</script>

<template>
    <Head :title="isEditing ? 'Edit Product' : 'Create Product'" />

    <AdminLayout>
        <div
            class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <h1
                    class="text-3xl font-extrabold tracking-tight text-gray-900"
                >
                    {{ isEditing ? 'Edit Product' : 'Add Product' }}
                </h1>
                <p class="mt-1 text-sm font-medium text-gray-600">
                    Create a new product card for your catalog.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <Link
                    :href="route('admin.products.index')"
                    class="rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-bold text-gray-700 transition-all hover:bg-gray-50"
                >
                    Cancel
                </Link>
                <button
                    @click="submit"
                    :disabled="form.processing"
                    class="flex items-center gap-2 rounded-xl bg-brand-600 px-6 py-2.5 text-sm font-bold text-white shadow-lg shadow-brand-100 transition-all hover:-translate-y-0.5 hover:shadow-brand-100"
                >
                    <svg
                        v-if="form.processing"
                        class="h-4 w-4 animate-spin text-white"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                    >
                        <circle
                            class="opacity-25"
                            cx="12"
                            cy="12"
                            r="10"
                            stroke="currentColor"
                            stroke-width="4"
                        ></circle>
                        <path
                            class="opacity-75"
                            fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                        ></path>
                    </svg>
                    {{ form.processing ? 'Saving...' : 'Save Product' }}
                </button>
            </div>
        </div>

        <form @submit.prevent="submit" class="space-y-8 pb-10">
            <ProductGeneralCard :form="form" @update-field="setFormField" />

            <div class="grid h-full grid-cols-1 gap-6 md:grid-cols-3">
                <ProductBrandCategoryCard
                    :form="form"
                    :brands="brands"
                    :categories="categories"
                    @update-field="setFormField"
                />

                <ProductThumbnailCard
                    :form="form"
                    :thumbnail-preview="thumbnailPreview"
                    @image-change="handleThumbnailChange"
                />

                <ProductSuitabilityCard
                    :skin-types="skinTypes"
                    :skin-concerns="skinConcerns"
                    :selected-tags="form.suitability_tags"
                    @toggle-tag="toggleTag"
                />
            </div>

            <ProductVariantsCard
                :form="form"
                @add-variant="addVariant"
                @remove-variant="removeVariant"
                @variant-image="handleVariantImage"
                @update-variant-field="setVariantField"
            />
        </form>
    </AdminLayout>
</template>
