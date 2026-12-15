<script setup lang="ts">
import type { BannerRow } from '@/lib/admin-types';

/**
 * Promo campaign card in the admin banners grid.
 * Extracted verbatim from pages/Admin/Banner/Index.vue.
 */
defineProps<{
    banner: BannerRow;
}>();

defineEmits<{
    edit: [banner: BannerRow];
    'toggle-active': [id: number];
    delete: [id: number];
}>();
</script>

<template>
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
        <div
            class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition-all duration-300 hover:shadow-lg"
        >
            <div class="relative aspect-[21/9] bg-gray-100">
                <img
                    :src="banner.image ?? undefined"
                    class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
                />

                <!-- STATUS BADGES -->
                <div class="absolute top-3 left-3 z-10 flex gap-2">
                    <span
                        v-if="!banner.is_active"
                        class="rounded-lg bg-gray-900/90 px-2.5 py-1 text-[10px] font-extrabold text-white uppercase shadow-sm backdrop-blur-md"
                        >Disabled</span
                    >
                    <span
                        v-else-if="banner.status_label === 'LIVE NOW'"
                        class="animate-pulse rounded-lg bg-gradient-to-r from-green-500 to-emerald-600 px-2.5 py-1 text-[10px] font-extrabold text-white uppercase shadow-sm"
                        >Live</span
                    >
                    <span
                        v-else-if="banner.status_label === 'EXPIRED'"
                        class="rounded-lg bg-brand-600/90 px-2.5 py-1 text-[10px] font-extrabold text-white uppercase shadow-sm backdrop-blur-md"
                        >Expired</span
                    >
                    <span
                        v-else
                        class="rounded-lg bg-amber-500/90 px-2.5 py-1 text-[10px] font-extrabold text-white uppercase shadow-sm backdrop-blur-md"
                        >Upcoming</span
                    >
                </div>

                <!-- HOVER ACTIONS -->
                <div
                    class="absolute inset-0 z-20 flex items-center justify-center gap-3 bg-black/40 opacity-0 backdrop-blur-[2px] transition-opacity group-hover:opacity-100"
                >
                    <button
                        @click="$emit('edit', banner)"
                        class="rounded-full bg-white p-2.5 text-gray-800 shadow-lg transition-all hover:scale-110 hover:text-brand-700"
                        title="Edit"
                    >
                        <svg
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"
                            ></path>
                        </svg>
                    </button>
                    <button
                        @click="$emit('delete', banner.id)"
                        class="rounded-full bg-white p-2.5 text-gray-800 shadow-lg transition-all hover:scale-110 hover:text-brand-700"
                        title="Delete"
                    >
                        <svg
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                            ></path>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="p-5">
                <div class="mb-3 flex items-start justify-between">
                    <div class="overflow-hidden pr-4">
                        <h3 class="truncate text-base font-bold text-gray-900">
                            {{ banner.title }}
                        </h3>
                        <p
                            class="mt-1 truncate text-xs font-medium text-gray-600"
                        >
                            {{ banner.subtitle || 'No subtitle provided' }}
                        </p>
                    </div>
                    <button
                        @click="$emit('toggle-active', banner.id)"
                        :class="
                            banner.is_active ? 'bg-brand-600' : 'bg-gray-300'
                        "
                        class="relative h-6 w-11 shrink-0 cursor-pointer rounded-full transition-colors duration-300 focus:outline-none"
                    >
                        <span
                            :class="
                                banner.is_active
                                    ? 'translate-x-5'
                                    : 'translate-x-1'
                            "
                            class="absolute top-1 left-0 h-4 w-4 rounded-full bg-white shadow-sm transition-transform duration-300"
                        ></span>
                    </button>
                </div>

                <div
                    class="flex items-center justify-between border-t border-gray-100 pt-3 text-[11px]"
                >
                    <div
                        class="flex items-center gap-1.5 font-bold text-gray-500"
                    >
                        <svg
                            class="h-3.5 w-3.5 text-brand-600"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                            ></path>
                        </svg>
                        <span
                            :class="{
                                'text-green-600':
                                    banner.status_label === 'LIVE NOW',
                                'text-red-500':
                                    banner.status_label === 'EXPIRED',
                            }"
                            >{{ banner.status_label }}</span
                        >
                    </div>

                    <div
                        class="flex items-center gap-1.5 rounded-md border border-brand-100 bg-brand-50 px-2.5 py-1 font-extrabold text-brand-700"
                    >
                        <svg
                            class="h-3.5 w-3.5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"
                            ></path>
                        </svg>
                        {{ banner.variants ? banner.variants.length : 0 }}
                        Items
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
