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
        class="group relative flex items-center gap-0 overflow-hidden rounded-xl px-3 text-sm font-medium transition-colors duration-200"
        :class="[
            comfortable ? 'py-2.5' : 'py-2',
            active
                ? 'bg-brand-600 text-white'
                : 'text-ink-soft hover:bg-brand-50 hover:text-brand-700',
        ]"
    >
        <slot />
        <span class="min-w-0 flex-1 truncate">{{ label }}</span>
        <span
            v-if="badge"
            class="ml-2 shrink-0 rounded-full px-2 py-0.5 text-xs font-semibold"
            :class="
                active
                    ? 'bg-white text-brand-700'
                    : 'bg-brand-100 text-brand-700'
            "
        >
            {{ badge }}
        </span>
    </Link>
</template>
