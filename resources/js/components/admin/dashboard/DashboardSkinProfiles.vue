<script setup lang="ts">
import type { SkinStatRow } from '@/lib/admin-types';
import { Link } from '@inertiajs/vue3';

/**
 * Customer skin-profile distribution bars.
 * Extracted verbatim from pages/Admin/Dashboard.vue.
 */
defineProps<{
    skinStats: SkinStatRow[];
}>();
</script>

<template>
    <div class="rounded-[2rem] border border-slate-100 bg-white p-8 shadow-sm">
        <div class="mb-6 flex items-center justify-between">
            <h3 class="font-bold text-slate-800">Customer Skin Profiles</h3>
            <Link
                :href="route('admin.skin-analysis.index')"
                class="text-xs font-bold text-slate-400 transition hover:text-slate-600"
            >
                View Analysis
            </Link>
        </div>
        <div class="space-y-5">
            <div v-for="skin in skinStats" :key="skin.skin_type" class="group">
                <div class="mb-1.5 flex justify-between text-sm">
                    <span class="font-bold text-slate-700">{{
                        skin.skin_type
                    }}</span>
                    <span
                        class="text-xs font-bold text-slate-400 transition group-hover:text-brand-600"
                        >{{ skin.total }} Users</span
                    >
                </div>
                <div
                    class="h-2.5 w-full overflow-hidden rounded-full bg-slate-50"
                >
                    <div
                        class="h-full rounded-full bg-brand-600 transition-all duration-500 group-hover:bg-brand-600"
                        :style="{
                            width: `${(skin.total / (skinStats[0]?.total || 1)) * 100}%`,
                        }"
                    ></div>
                </div>
            </div>
            <div
                v-if="skinStats.length === 0"
                class="py-4 text-center text-sm text-slate-400 italic"
            >
                No skin profile data collected yet.
            </div>
        </div>
    </div>
</template>
