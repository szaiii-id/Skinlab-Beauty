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
    <div
        class="-mx-4 mb-5 overflow-x-auto px-4 pb-1 sm:mx-0 sm:px-0"
        role="tablist"
        aria-label="Filter status pesanan"
    >
        <div
            class="flex w-max min-w-full gap-1 rounded-xl border border-line bg-surface p-1"
        >
            <button
                v-for="tab in tabs"
                :key="tab.id"
                type="button"
                role="tab"
                :aria-selected="modelValue === tab.id"
                class="inline-flex shrink-0 items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium whitespace-nowrap transition-colors"
                :class="
                    modelValue === tab.id
                        ? 'bg-brand-600 text-white'
                        : 'text-ink-soft hover:bg-brand-50 hover:text-brand-700'
                "
                @click="modelValue = tab.id"
            >
                <component :is="tab.icon" class="h-4 w-4" />
                {{ tab.label }}

                <span
                    v-if="
                        !['all', 'completed', 'cancelled'].includes(tab.id) &&
                        counts &&
                        counts[tab.id] > 0
                    "
                    class="ml-0.5 flex h-5 min-w-5 items-center justify-center rounded-full px-1.5 text-xs font-semibold tabular-nums"
                    :class="
                        modelValue === tab.id
                            ? 'bg-white/25 text-white'
                            : 'bg-brand-100 text-brand-700'
                    "
                >
                    {{ counts[tab.id] }}
                </span>
            </button>
        </div>
    </div>
</template>
