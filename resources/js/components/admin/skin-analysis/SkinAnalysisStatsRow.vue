<script setup lang="ts">
import { Activity, Droplets, Sun, Wind } from 'lucide-vue-next';

/**
 * Skin-type distribution stat cards (total/oily/dry/
 * combination) on the admin skin-analysis list page.
 * Extracted verbatim from pages/Admin/SkinAnalysis/Index.vue.
 */
defineProps<{
    counts: Record<string, number>;
}>();
</script>

<template>
    <div class="mb-10 grid grid-cols-2 gap-5 md:grid-cols-4">
        <div
            class="group rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition-shadow hover:shadow-md"
        >
            <div class="mb-2 flex items-start justify-between">
                <div
                    class="rounded-xl bg-brand-50 p-2.5 text-brand-600 transition-colors group-hover:bg-brand-600 group-hover:text-white"
                >
                    <Activity class="h-5 w-5" />
                </div>
                <span
                    class="rounded-full bg-brand-50 px-2 py-1 text-xs font-semibold text-brand-700"
                    >Total</span
                >
            </div>
            <p class="text-3xl font-bold text-slate-800">
                {{ counts.total }}
            </p>
            <p class="mt-1 text-xs font-medium text-slate-400">
                Analyzed Profiles
            </p>
        </div>

        <div
            class="group rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition-shadow hover:shadow-md"
        >
            <div class="mb-2 flex items-start justify-between">
                <div
                    class="rounded-xl bg-amber-50 p-2.5 text-amber-500 transition-colors group-hover:bg-amber-500 group-hover:text-white"
                >
                    <Sun class="h-5 w-5" />
                </div>
                <span
                    class="rounded-full bg-amber-50 px-2 py-1 text-xs font-semibold text-amber-600"
                    >Oily</span
                >
            </div>
            <p class="text-3xl font-bold text-slate-800">
                {{ counts.oily }}
            </p>
            <p class="mt-1 text-xs font-medium text-slate-400">Customers</p>
        </div>

        <div
            class="group rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition-shadow hover:shadow-md"
        >
            <div class="mb-2 flex items-start justify-between">
                <div
                    class="rounded-xl bg-sky-50 p-2.5 text-sky-500 transition-colors group-hover:bg-sky-500 group-hover:text-white"
                >
                    <Droplets class="h-5 w-5" />
                </div>
                <span
                    class="rounded-full bg-sky-50 px-2 py-1 text-xs font-semibold text-sky-600"
                    >Dry</span
                >
            </div>
            <p class="text-3xl font-bold text-slate-800">
                {{ counts.dry }}
            </p>
            <p class="mt-1 text-xs font-medium text-slate-400">Customers</p>
        </div>

        <div
            class="group rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition-shadow hover:shadow-md"
        >
            <div class="mb-2 flex items-start justify-between">
                <div
                    class="rounded-xl bg-violet-50 p-2.5 text-violet-500 transition-colors group-hover:bg-violet-500 group-hover:text-white"
                >
                    <Wind class="h-5 w-5" />
                </div>
                <span
                    class="rounded-full bg-violet-50 px-2 py-1 text-xs font-semibold text-violet-600"
                    >Combo</span
                >
            </div>
            <p class="text-3xl font-bold text-slate-800">
                {{ counts.combination }}
            </p>
            <p class="mt-1 text-xs font-medium text-slate-400">Customers</p>
        </div>
    </div>
</template>
