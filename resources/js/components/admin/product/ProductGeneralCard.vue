<script setup lang="ts">
import type { AdminProductForm } from '@/composables/useProductForm';

/**
 * General information card (name, description).
 * Extracted verbatim from pages/Admin/Product/Create.vue.
 */
defineProps<{ form: AdminProductForm }>();

defineEmits<{
    'update-field': [
        field: 'name' | 'description' | 'brand_id' | 'category_id',
        value: string,
    ];
}>();
</script>

<template>
    <div
        class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm"
    >
        <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-4">
            <h3 class="text-sm font-bold tracking-wide text-gray-900 uppercase">
                General Information
            </h3>
        </div>
        <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">
            <div class="md:col-span-1">
                <label class="mb-2 block text-sm font-bold text-gray-700"
                    >Product Name</label
                >
                <input
                    :value="form.name"
                    @input="
                        $emit(
                            'update-field',
                            'name',
                            ($event.target as HTMLInputElement).value,
                        )
                    "
                    type="text"
                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 font-medium text-gray-900 transition-all placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-none"
                    placeholder="e.g. 5% Niacinamide Barrier Serum"
                />
                <p
                    v-if="form.errors.name"
                    class="mt-1 text-xs font-medium text-red-500"
                >
                    {{ form.errors.name }}
                </p>
            </div>
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-bold text-gray-700"
                    >Description</label
                >
                <textarea
                    :value="form.description"
                    @input="
                        $emit(
                            'update-field',
                            'description',
                            ($event.target as HTMLInputElement).value,
                        )
                    "
                    rows="3"
                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 font-medium text-gray-900 transition-all placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-none"
                    placeholder="Describe the product benefits..."
                ></textarea>
                <p
                    v-if="form.errors.description"
                    class="mt-1 text-xs font-medium text-red-500"
                >
                    {{ form.errors.description }}
                </p>
            </div>
        </div>
    </div>
</template>
