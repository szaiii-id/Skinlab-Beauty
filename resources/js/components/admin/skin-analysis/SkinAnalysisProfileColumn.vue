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
            class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
        >
            <div
                class="flex items-center gap-5 border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white px-8 py-6"
            >
                <div
                    class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full border-2 border-brand-50 bg-white text-2xl font-bold text-brand-600 shadow-md"
                >
                    {{ profile.user.name.charAt(0).toUpperCase() }}
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">
                        {{ profile.user.name }}
                    </h2>
                    <div
                        class="mt-1 flex flex-wrap items-center gap-4 text-sm font-medium text-slate-500"
                    >
                        <span class="flex items-center gap-1.5">
                            <User class="h-3.5 w-3.5 text-slate-400" />
                            Member since
                            {{ formatDate(profile.user.created_at) }}
                        </span>
                        <span class="flex items-center gap-1.5">
                            <Calendar class="h-3.5 w-3.5 text-slate-400" />
                            Analyzed:
                            {{ formatDate(profile.updated_at) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="p-8">
                <div class="mb-4 flex items-center gap-3">
                    <div class="rounded-lg bg-brand-100 p-2 text-brand-700">
                        <Activity class="h-5 w-5" />
                    </div>
                    <h3 class="text-lg font-bold text-slate-800">
                        Skin Diagnosis
                    </h3>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div
                        class="flex flex-col justify-center rounded-2xl border border-brand-100 bg-brand-50/50 p-6"
                    >
                        <span
                            class="mb-2 text-xs font-bold tracking-wider text-brand-600 uppercase"
                            >Primary Skin Type</span
                        >
                        <p
                            class="text-3xl font-black tracking-tight text-brand-700"
                        >
                            {{ profile.skin_type }}
                        </p>
                        <p class="mt-2 text-sm font-medium text-brand-700/70">
                            Based on quiz analysis
                        </p>
                    </div>

                    <div
                        class="rounded-2xl border border-slate-100 bg-slate-50 p-6"
                    >
                        <span
                            class="mb-3 block text-xs font-bold tracking-wider text-slate-400 uppercase"
                            >Identified Concerns</span
                        >
                        <div class="flex flex-wrap gap-2">
                            <span
                                v-for="concern in profile.skin_concerns"
                                :key="concern"
                                class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-700 shadow-sm"
                            >
                                {{ concern }}
                            </span>
                            <span
                                v-if="!profile.skin_concerns.length"
                                class="text-sm text-slate-400 italic"
                                >No specific concerns identified.</span
                            >
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <div class="mb-6 flex items-center justify-between">
                <h3
                    class="flex items-center gap-2 text-lg font-bold text-slate-800"
                >
                    <ShoppingBag class="h-5 w-5 text-slate-400" />
                    Purchase History
                </h3>
                <span
                    class="rounded bg-slate-50 px-2 py-1 text-xs font-bold text-slate-400"
                    >Last 5 Orders</span
                >
            </div>

            <div
                v-if="profile.user.orders && profile.user.orders.length > 0"
                class="space-y-3"
            >
                <div
                    v-for="order in profile.user.orders"
                    :key="order.id"
                    class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50/50 p-4 transition-colors hover:border-slate-200"
                >
                    <div class="flex items-center gap-4">
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-100 bg-white text-xs font-bold text-slate-400"
                        >
                            #{{ order.id }}
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-800">
                                Order #{{ order.order_number }}
                            </p>
                            <p class="mt-0.5 text-xs text-slate-500">
                                {{ formatDate(order.created_at) }}
                            </p>
                        </div>
                    </div>
                    <span
                        class="rounded-md border border-emerald-100 bg-white px-2.5 py-1 text-[10px] font-bold tracking-wide text-emerald-700 uppercase shadow-sm"
                    >
                        Completed
                    </span>
                </div>
            </div>

            <div
                v-else
                class="rounded-xl border border-dashed border-slate-200 bg-slate-50 py-10 text-center"
            >
                <ShoppingBag class="mx-auto mb-2 h-8 w-8 text-slate-300" />
                <p class="text-sm font-medium text-slate-500">
                    No completed orders found.
                </p>
                <p class="mt-1 text-xs text-slate-400">
                    This might be a new potential customer.
                </p>
            </div>
        </div>
    </div>
</template>
