<script setup lang="ts">
import type { AdminProductForm } from '@/composables/useProductForm';
import type { CatalogBrandRef, CatalogCategoryRef } from '@/lib/catalog-types';

/**
 * Organization card (brand, category selects).
 * Extracted verbatim from pages/Admin/Product/Create.vue.
 */
defineProps<{
    form: AdminProductForm;
    brands: CatalogBrandRef[];
    categories: CatalogCategoryRef[];
}>();

defineEmits<{
    'update-field': [
        field: 'name' | 'description' | 'brand_id' | 'category_id',
        value: string,
    ];
}>();
</script>

<template>
    <div
        class="flex h-full flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm"
    >
        <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-4">
            <h3
                class="text-xs font-extrabold tracking-wide text-gray-500 uppercase"
            >
                1. Organization
            </h3>
        </div>
        <div class="flex-1 space-y-5 p-6">
            <div>
                <label class="mb-1.5 block text-xs font-bold text-gray-700"
                    >Brand</label
                >
                <select
                    :value="form.brand_id"
                    @change="
                        $emit(
                            'update-field',
                            'brand_id',
                            ($event.target as HTMLSelectElement).value,
                        )
                    "
                    class="w-full cursor-pointer rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-900 shadow-sm transition-all hover:border-brand-600 focus:ring-2 focus:ring-brand-600"
                >
                    <option value="" disabled>Select Brand</option>
                    <option
                        v-for="brand in brands"
                        :key="brand.id"
                        :value="brand.id"
                    >
                        {{ brand.name }}
                    </option>
                </select>
                <p
                    v-if="form.errors.brand_id"
                    class="mt-1 text-[10px] font-bold text-red-500"
                >
                    {{ form.errors.brand_id }}
                </p>
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-bold text-gray-700"
                    >Category</label
                >
                <select
                    :value="form.category_id"
                    @change="
                        $emit(
                            'update-field',
                            'category_id',
                            ($event.target as HTMLSelectElement).value,
                        )
                    "
                    class="w-full cursor-pointer rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-900 shadow-sm transition-all hover:border-brand-600 focus:ring-2 focus:ring-brand-600"
                >
                    <option value="" disabled>Select Category</option>
                    <option
                        v-for="cat in categories"
                        :key="cat.id"
                        :value="cat.id"
                    >
                        {{ cat.name }}
                    </option>
                </select>
                <p
                    v-if="form.errors.category_id"
                    class="mt-1 text-[10px] font-bold text-red-500"
                >
                    {{ form.errors.category_id }}
                </p>
            </div>
        </div>
    </div>
</template>
