<script setup lang="ts">
import type { AdminSkinProfile } from '@/lib/skin-types';
import { Activity, Calendar, ShoppingBag, User } from 'lucide-vue-next';

/**
 * Skin diagnosis column of the admin skin-analysis detail
 * page: customer identity, primary skin type, concerns.
 * Extracted verbatim from pages/Admin/SkinAnalysis/Show.vue.
 */
defineProps<{
    profile: AdminSkinProfile;
    formatDate: (date: string) => string;
}>();
</script>

<template>
    <div class="space-y-6 xl:col-span-2">
        <div
            class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm"
        >
            <div
                class="flex items-center gap-4 border-b border-gray-100 bg-gray-50 px-6 py-5 sm:gap-5 sm:px-8 sm:py-6"
            >
                <div
                    class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full border-2 border-brand-50 bg-white text-2xl font-bold text-brand-600 shadow-md sm:h-16 sm:w-16"
                >
                    {{ profile.user.name.charAt(0).toUpperCase() }}
                </div>
                <div class="min-w-0">
                    <h2
                        class="text-xl font-bold break-words text-gray-800 sm:text-2xl"
                    >
                        {{ profile.user.name }}
                    </h2>
                    <div
                        class="mt-1 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs font-medium text-gray-500 sm:text-sm"
                    >
                        <span class="flex items-center gap-1.5">
                            <User class="h-3.5 w-3.5 text-gray-400" />
                            Anggota sejak
                            {{ formatDate(profile.user.created_at) }}
                        </span>
                        <span class="flex items-center gap-1.5">
                            <Calendar class="h-3.5 w-3.5 text-gray-400" />
                            Dianalisis:
                            {{ formatDate(profile.updated_at) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                <div class="mb-4 flex items-center gap-3">
                    <div class="rounded-lg bg-brand-100 p-2 text-brand-700">
                        <Activity class="h-5 w-5" />
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">
                        Diagnosis Kulit
                    </h3>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div
                        class="flex flex-col justify-center rounded-2xl border border-brand-100 bg-brand-50/50 p-6"
                    >
                        <span
                            class="mb-2 text-xs font-bold tracking-wider text-brand-600 uppercase"
                            >Tipe Kulit Utama</span
                        >
                        <p
                            class="text-3xl font-black tracking-tight text-brand-700"
                        >
                            {{ profile.skin_type }}
                        </p>
                        <p class="mt-2 text-sm font-medium text-brand-700/70">
                            Berdasarkan analisis kuis
                        </p>
                    </div>

                    <div
                        class="rounded-2xl border border-gray-100 bg-gray-50 p-6"
                    >
                        <span
                            class="mb-3 block text-xs font-bold tracking-wider text-gray-400 uppercase"
                            >Keluhan Teridentifikasi</span
                        >
                        <div class="flex flex-wrap gap-2">
                            <span
                                v-for="concern in profile.skin_concerns"
                                :key="concern"
                                class="rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-bold text-gray-700 shadow-sm"
                            >
                                {{ concern }}
                            </span>
                            <span
                                v-if="!profile.skin_concerns.length"
                                class="text-sm text-gray-400 italic"
                                >Tidak ada keluhan khusus teridentifikasi.</span
                            >
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div
            class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8"
        >
            <div class="mb-6 flex flex-wrap items-center justify-between gap-2">
                <h3
                    class="flex items-center gap-2 text-lg font-bold text-gray-800"
                >
                    <ShoppingBag class="h-5 w-5 text-gray-400" />
                    Riwayat Pembelian
                </h3>
                <span
                    class="rounded bg-gray-50 px-2 py-1 text-xs font-bold text-gray-400"
                    >5 Pesanan Terakhir</span
                >
            </div>

            <div
                v-if="profile.user.orders && profile.user.orders.length > 0"
                class="space-y-3"
            >
                <div
                    v-for="order in profile.user.orders"
                    :key="order.id"
                    class="flex items-center justify-between gap-3 rounded-xl border border-gray-100 bg-gray-50/50 p-4 transition-colors hover:border-gray-200"
                >
                    <div class="flex min-w-0 items-center gap-3 sm:gap-4">
                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-gray-100 bg-white text-xs font-bold text-gray-400"
                        >
                            #{{ order.id }}
                        </div>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-gray-800">
                                Order #{{ order.order_number }}
                            </p>
                            <p class="mt-0.5 text-xs text-gray-500">
                                {{ formatDate(order.created_at) }}
                            </p>
                        </div>
                    </div>
                    <span
                        class="shrink-0 rounded-md border border-brand-200 bg-white px-2.5 py-1 text-xs font-bold tracking-wide text-brand-700 uppercase shadow-sm"
                    >
                        Selesai
                    </span>
                </div>
            </div>

            <div
                v-else
                class="rounded-xl border border-dashed border-gray-200 bg-gray-50 py-10 text-center"
            >
                <ShoppingBag class="mx-auto mb-2 h-8 w-8 text-gray-300" />
                <p class="text-sm font-medium text-gray-500">
                    Belum ada pesanan selesai.
                </p>
                <p class="mt-1 text-xs text-gray-400">
                    Ini mungkin calon pelanggan baru.
                </p>
            </div>
        </div>
    </div>
</template>
