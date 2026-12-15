<script setup lang="ts">
/**
 * Suitability tags card (skin types + concerns checkboxes).
 * Extracted verbatim from pages/Admin/Product/Create.vue.
 */
defineProps<{
    skinTypes: string[];
    skinConcerns: string[];
    selectedTags: string[];
}>();

defineEmits<{
    'toggle-tag': [tag: string];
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
                3. Suitability Tags
            </h3>
        </div>
        <div class="custom-scrollbar flex-1 space-y-6 overflow-y-auto p-6">
            <div>
                <p
                    class="mb-3 text-[10px] font-bold tracking-wider text-gray-400 uppercase"
                >
                    Skin Type
                </p>
                <div class="flex flex-wrap gap-2.5">
                    <label
                        v-for="type in skinTypes"
                        :key="type"
                        class="group cursor-pointer select-none"
                    >
                        <input
                            type="checkbox"
                            :checked="selectedTags.includes(type)"
                            @change="$emit('toggle-tag', type)"
                            :value="type"
                            class="hidden"
                        />
                        <span
                            :class="[
                                'inline-block rounded-xl border px-4 py-2 text-xs font-bold shadow-sm transition-all duration-200',
                                selectedTags.includes(type)
                                    ? 'scale-105 transform border-brand-600 bg-brand-600 text-white shadow-brand-100'
                                    : 'border-gray-200 bg-white text-gray-600 hover:border-brand-600 hover:text-brand-700',
                            ]"
                        >
                            {{ type }}
                        </span>
                    </label>
                </div>
            </div>

            <div>
                <p
                    class="mb-3 text-[10px] font-bold tracking-wider text-gray-400 uppercase"
                >
                    Concerns
                </p>
                <div class="flex flex-wrap gap-2.5">
                    <label
                        v-for="concern in skinConcerns"
                        :key="concern"
                        class="group cursor-pointer select-none"
                    >
                        <input
                            type="checkbox"
                            :checked="selectedTags.includes(concern)"
                            @change="$emit('toggle-tag', concern)"
                            :value="concern"
                            class="hidden"
                        />
                        <span
                            :class="[
                                'inline-block rounded-xl border px-4 py-2 text-xs font-bold shadow-sm transition-all duration-200',
                                selectedTags.includes(concern)
                                    ? 'scale-105 transform border-brand-600 bg-brand-600 text-white shadow-brand-100'
                                    : 'border-gray-200 bg-white text-gray-600 hover:border-brand-600 hover:text-brand-700',
                            ]"
                        >
                            {{ concern }}
                        </span>
                    </label>
                </div>
            </div>
        </div>
    </div>
</template>
