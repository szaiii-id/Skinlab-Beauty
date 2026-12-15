<script setup lang="ts">
/**
 * Order status filter tabs with per-status counts.
 * Extracted verbatim from pages/Orders/Index.vue.
 */
defineProps<{
    tabs: { id: string; label: string }[];
    currentStatus: string;
    counts: Record<string, number>;
}>();

defineEmits<{
    select: [status: string];
}>();
</script>

<template>
    <div class="flex w-full flex-wrap gap-2">
        <button
            v-for="tab in tabs"
            :key="tab.id"
            @click="$emit('select', tab.id)"
            class="flex items-center gap-2 rounded-lg border px-3 py-2 text-xs font-semibold transition-all duration-200 sm:px-4 sm:py-2.5 sm:text-sm"
            :class="
                currentStatus === tab.id
                    ? 'border-rose-600 bg-rose-600 text-white shadow-md'
                    : 'border-gray-200 bg-white text-gray-600 hover:border-gray-300 hover:bg-gray-50'
            "
        >
            {{ tab.label }}

            <span
                v-if="counts[tab.id] > 0"
                class="min-w-[20px] rounded-full px-1.5 py-0.5 text-center text-[10px] font-bold"
                :class="
                    currentStatus === tab.id
                        ? 'bg-white/20 text-white'
                        : 'bg-gray-100 text-gray-600'
                "
            >
                {{ counts[tab.id] }}
            </span>
        </button>
    </div>
</template>
