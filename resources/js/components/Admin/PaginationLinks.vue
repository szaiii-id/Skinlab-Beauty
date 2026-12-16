<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

export interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

withDefaults(
    defineProps<{
        links: PaginationLink[];
        wrapperClass?: string;
        itemClass?: string;
        activeClass?: string;
        inactiveClass?: string;
        disabledClass?: string;
    }>(),
    {
        wrapperClass: 'flex gap-1',
        itemClass:
            'inline-flex min-h-11 items-center rounded-lg px-3 py-1.5 text-xs font-medium transition-all',
        activeClass: 'bg-brand-600 text-white shadow-sm',
        inactiveClass: 'text-gray-500 hover:bg-white',
        disabledClass: 'cursor-not-allowed text-gray-500',
    },
);
</script>

<template>
    <div :class="wrapperClass">
        <Link
            v-for="(link, k) in links"
            :key="k"
            :href="link.url || '#'"
            :class="[
                itemClass,
                link.active
                    ? activeClass
                    : link.url
                      ? inactiveClass
                      : disabledClass,
            ]"
        >
            <span v-html="link.label" />
        </Link>
    </div>
</template>
