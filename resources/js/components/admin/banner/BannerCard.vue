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
    <div
        class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition-all duration-300 hover:shadow-lg"
    >
        <div class="relative aspect-[21/9] bg-gray-100">
            <img
                v-if="banner.image"
                :src="banner.image"
                :alt="banner.title"
                class="h-full w-full object-cover duration-700"
            />
            <div
                v-else
                class="flex h-full w-full items-center justify-center bg-brand-50 text-sm font-bold tracking-widest text-brand-400 uppercase"
            >
                SkinLab Beauty
            </div>

            <!-- STATUS BADGES -->
            <div class="absolute top-3 left-3 z-10 flex gap-2">
                <span
                    v-if="!banner.is_active"
                    class="rounded-lg bg-gray-900/90 px-2.5 py-1 text-xs font-extrabold text-white uppercase shadow-sm"
                    >Nonaktif</span
                >
                <span
                    v-else-if="banner.status_label === 'LIVE NOW'"
                    class="rounded-lg bg-emerald-500 px-2.5 py-1 text-xs font-extrabold text-white uppercase shadow-sm"
                    >Aktif</span
                >
                <span
                    v-else-if="banner.status_label === 'EXPIRED'"
                    class="rounded-lg bg-brand-600/90 px-2.5 py-1 text-xs font-extrabold text-white uppercase shadow-sm"
                    >Berakhir</span
                >
                <span
                    v-else
                    class="rounded-lg bg-amber-500/90 px-2.5 py-1 text-xs font-extrabold text-white uppercase shadow-sm"
                    >Akan datang</span
                >
            </div>
        </div>

        <div class="p-5">
            <div class="mb-3 flex items-start justify-between gap-3">
                <div class="min-w-0 overflow-hidden">
                    <h3 class="truncate text-base font-bold text-gray-900">
                        {{ banner.title }}
                    </h3>
                    <p class="mt-1 truncate text-xs font-medium text-gray-600">
                        {{ banner.subtitle || 'Tanpa subjudul' }}
                    </p>
                </div>
                <button
                    @click="$emit('toggle-active', banner.id)"
                    :class="banner.is_active ? 'bg-brand-600' : 'bg-gray-300'"
                    class="relative h-6 w-11 shrink-0 cursor-pointer rounded-full transition-colors duration-300 focus:outline-none"
                    role="switch"
                    :aria-checked="banner.is_active"
                    :aria-label="
                        (banner.is_active
                            ? 'Nonaktifkan banner '
                            : 'Aktifkan banner ') + banner.title
                    "
                >
                    <span
                        :class="
                            banner.is_active ? 'translate-x-5' : 'translate-x-1'
                        "
                        class="absolute top-1 left-0 h-4 w-4 rounded-full bg-white shadow-sm duration-300"
                    ></span>
                </button>
            </div>

            <div
                class="flex flex-wrap items-center justify-between gap-2 border-t border-gray-100 pt-3 text-xs"
            >
                <div class="flex items-center gap-1.5 font-bold text-gray-500">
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
                            'text-emerald-600':
                                banner.status_label === 'LIVE NOW',
                            'text-red-500': banner.status_label === 'EXPIRED',
                        }"
                        >{{ banner.status_label }}</span
                    >
                </div>

                <div class="flex items-center gap-1.5">
                    <span
                        class="flex items-center gap-1 rounded-md border border-brand-100 bg-brand-50 px-2.5 py-1 font-extrabold text-brand-700"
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
                        varian
                    </span>

                    <button
                        @click="$emit('edit', banner)"
                        class="flex h-11 w-11 items-center justify-center rounded-xl border border-gray-200 text-gray-500 transition-all hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700"
                        :aria-label="'Edit banner ' + banner.title"
                        :title="'Edit banner ' + banner.title"
                    >
                        <svg
                            class="h-4 w-4"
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
                        class="flex h-11 w-11 items-center justify-center rounded-xl border border-gray-200 text-gray-500 transition-all hover:border-red-200 hover:bg-red-50 hover:text-red-600"
                        :aria-label="'Hapus banner ' + banner.title"
                        :title="'Hapus banner ' + banner.title"
                    >
                        <svg
                            class="h-4 w-4"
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
        </div>
    </div>
</template>
