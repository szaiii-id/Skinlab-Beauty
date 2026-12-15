<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

/**
 * One navigation link in the admin sidebar: active-state
 * styling, icon slot, label, and optional count badge.
 * Extracted from components/Admin/AdminSidebar.vue.
 */
withDefaults(
    defineProps<{
        href: string;
        active: boolean;
        label: string;
        badge?: number;
        comfortable?: boolean;
    }>(),
    { badge: undefined, comfortable: false },
);
</script>

<template>
    <Link
        :href="href"
        class="group relative flex items-center overflow-hidden rounded-xl px-4 text-sm font-medium transition-all duration-200"
        :class="[
            comfortable ? 'py-3' : 'py-2.5',
            active
                ? 'bg-brand-600 text-white shadow-lg shadow-brand-100'
                : 'text-gray-600 hover:bg-brand-50 hover:text-brand-700',
        ]"
    >
        <slot />
        <span class="flex-1">{{ label }}</span>
        <span
            v-if="badge"
            class="ml-auto rounded-full bg-brand-600 px-2 py-0.5 text-[10px] font-bold text-white shadow-sm"
        >
            {{ badge }}
        </span>
    </Link>
</template>
