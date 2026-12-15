<script setup lang="ts">
import type { Component } from 'vue';

export interface AdminOrderStatusTab {
    id: string;
    label: string;
    icon: Component;
    color?: string;
    bg?: string;
}

defineProps<{
    tabs: AdminOrderStatusTab[];
    counts?: Record<string, number>;
}>();

const modelValue = defineModel<string>({ default: 'all' });
</script>

<template>
    <div class="mb-6 flex flex-wrap gap-3">
        <button
            v-for="tab in tabs"
            :key="tab.id"
            @click="modelValue = tab.id"
            class="relative flex items-center gap-2 rounded-lg border-2 px-4 py-2.5 text-sm font-medium transition-all"
            :class="
                modelValue === tab.id
                    ? tab.id === 'schedule_pickup'
                        ? 'border-pink-300 bg-gradient-to-r from-pink-100 to-rose-100 text-pink-700 shadow-sm'
                        : 'border-rose-300 bg-gradient-to-r from-rose-50 to-pink-50 text-rose-700 shadow-sm'
                    : 'border-gray-100 border-transparent bg-white text-gray-600 hover:border-pink-100 hover:bg-gray-50'
            "
        >
            <component :is="tab.icon" class="h-4 w-4" />
            {{ tab.label }}

            <span
                v-if="
                    !['all', 'completed', 'cancelled'].includes(tab.id) &&
                    counts &&
                    counts[tab.id] > 0
                "
                class="ml-1.5 flex h-5 min-w-[20px] items-center justify-center rounded-full border border-white bg-rose-600 px-1.5 text-[10px] font-bold text-white shadow-sm"
            >
                {{ counts[tab.id] }}
            </span>
        </button>
    </div>
</template>
