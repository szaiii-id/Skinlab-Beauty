<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const user = computed(
    () =>
        (
            usePage().props.auth as
                | { user?: { name: string; role?: string } | null }
                | undefined
        )?.user ?? { name: '' },
);

// Logic sapaan berdasarkan waktu
const greeting = computed(() => {
    const hours = new Date().getHours();
    if (hours < 12) return 'Good Morning';
    if (hours < 18) return 'Good Afternoon';
    return 'Good Evening';
});
</script>

<template>
    <header
        class="sticky top-0 z-20 flex h-20 items-center justify-between border-b border-gray-200 bg-white/80 px-8 backdrop-blur-md"
    >
        <div>
            <h2 class="text-xl font-bold tracking-tight text-gray-800">
                {{ greeting }}, {{ user.name.split(' ')[0] }}!
            </h2>
            <p class="mt-0.5 text-xs font-medium text-gray-500">
                Here is what's happening with your store today.
            </p>
        </div>

        <div class="flex items-center gap-6">
            <a
                href="/"
                target="_blank"
                class="hidden items-center text-xs font-semibold text-gray-500 transition-colors hover:text-brand-700 md:flex"
            >
                <svg
                    class="mr-1.5 h-4 w-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"
                    ></path>
                </svg>
                Visit Store
            </a>

            <div class="hidden h-8 w-px bg-gray-200 md:block"></div>

            <div class="flex items-center gap-3">
                <div class="hidden text-right sm:block">
                    <p class="text-sm font-bold text-gray-800">
                        {{ user.name }}
                    </p>
                    <span
                        class="inline-block rounded-full bg-brand-100 px-2 py-0.5 text-[10px] font-bold tracking-wider text-brand-700 uppercase"
                    >
                        {{ user.role }}
                    </span>
                </div>
                <div
                    class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-600 text-sm font-bold text-white shadow-md ring-2 shadow-brand-100 ring-white"
                >
                    {{ user.name.charAt(0) }}
                </div>
            </div>
        </div>
    </header>
</template>
