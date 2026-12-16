<script setup lang="ts">
import PaginationLinks from '@/components/Admin/PaginationLinks.vue';
import type { Paginator } from '@/lib/catalog-types';
import type { SkinProfileRow } from '@/lib/skin-types';
import { Link } from '@inertiajs/vue3';
import { ChevronRight, Search } from 'lucide-vue-next';

/**
 * Skin-analysis profiles table card with bulk selection
 * and pagination.
 * Extracted verbatim from pages/Admin/SkinAnalysis/Index.vue.
 */
defineProps<{
    profiles: Paginator<SkinProfileRow>;
    selectedIds: Set<number>;
    isProcessingBulk: boolean;
    getSkinTypeClass: (skinType: string) => string;
    formatDate: (date: string) => string;
}>();

defineEmits<{
    'toggle-all': [];
    toggle: [id: number];
}>();
</script>

<template>
    <div
        class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
    >
        <div class="overflow-x-auto">
            <table
                class="responsive-table min-w-full divide-y divide-slate-100"
            >
                <thead class="bg-slate-50/80">
                    <tr>
                        <th class="w-10 px-6 py-4">
                            <input
                                type="checkbox"
                                :checked="
                                    selectedIds.size === profiles.data.length &&
                                    profiles.data.length > 0
                                "
                                @change="$emit('toggle-all')"
                                class="h-4 w-4 cursor-pointer rounded border-slate-300 text-brand-700 focus:ring-brand-600"
                            />
                        </th>
                        <th
                            class="px-6 py-4 text-left text-xs font-bold tracking-wider text-slate-400 uppercase"
                        >
                            Customer Profile
                        </th>
                        <th
                            class="px-6 py-4 text-left text-xs font-bold tracking-wider text-slate-400 uppercase"
                        >
                            Diagnosis
                        </th>
                        <th
                            class="px-6 py-4 text-left text-xs font-bold tracking-wider text-slate-400 uppercase"
                        >
                            Primary Concerns
                        </th>
                        <th
                            class="px-6 py-4 text-left text-xs font-bold tracking-wider text-slate-400 uppercase"
                        >
                            Last Analysis
                        </th>
                        <th
                            class="px-6 py-4 text-right text-xs font-bold tracking-wider text-slate-400 uppercase"
                        >
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    <tr
                        v-for="profile in profiles.data"
                        :key="profile.id"
                        class="group transition-colors"
                        :class="
                            selectedIds.has(profile.id)
                                ? 'bg-brand-50/30'
                                : 'hover:bg-slate-50/50'
                        "
                    >
                        <td class="px-6 py-4">
                            <input
                                type="checkbox"
                                :checked="selectedIds.has(profile.id)"
                                @change="$emit('toggle', profile.id)"
                                class="h-4 w-4 cursor-pointer rounded border-slate-300 text-brand-700 focus:ring-brand-600"
                            />
                        </td>

                        <td data-label="Customer Profile" class="px-6 py-4">
                            <div class="flex items-center gap-3.5">
                                <div
                                    class="flex h-10 w-10 items-center justify-center rounded-full border border-white bg-gradient-to-br from-slate-100 to-slate-200 text-sm font-bold text-slate-600 shadow-inner"
                                >
                                    {{
                                        profile.user?.name
                                            .charAt(0)
                                            .toUpperCase()
                                    }}
                                </div>
                                <div>
                                    <p
                                        class="text-sm font-bold text-slate-800 transition-colors group-hover:text-brand-700"
                                    >
                                        {{ profile.user?.name }}
                                    </p>
                                    <p
                                        class="text-xs font-medium text-slate-500"
                                    >
                                        {{ profile.user?.email }}
                                    </p>
                                </div>
                            </div>
                        </td>

                        <td data-label="Diagnosis" class="px-6 py-4">
                            <span
                                class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-bold"
                                :class="getSkinTypeClass(profile.skin_type)"
                            >
                                {{ profile.skin_type }}
                            </span>
                        </td>

                        <td data-label="Primary Concerns" class="px-6 py-4">
                            <div class="flex flex-wrap gap-1.5">
                                <span
                                    v-for="(
                                        concern, idx
                                    ) in profile.skin_concerns.slice(0, 2)"
                                    :key="idx"
                                    class="rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 text-xs font-medium text-slate-600"
                                >
                                    {{ concern }}
                                </span>
                                <span
                                    v-if="profile.skin_concerns.length > 2"
                                    class="px-1 py-0.5 text-xs font-bold text-slate-400"
                                >
                                    +{{ profile.skin_concerns.length - 2 }}
                                </span>
                            </div>
                        </td>

                        <td
                            data-label="Last Analysis"
                            class="px-6 py-4 text-sm font-medium text-slate-500"
                        >
                            {{ formatDate(profile.updated_at) }}
                        </td>

                        <td class="px-6 py-4 text-right">
                            <Link
                                :href="
                                    route(
                                        'admin.skin-analysis.show',
                                        profile.id,
                                    )
                                "
                                class="group/btn inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-slate-600 transition-all hover:border-brand-100 hover:text-brand-700 hover:shadow-sm"
                            >
                                Analyze
                                <ChevronRight
                                    class="h-3.5 w-3.5 text-slate-400 transition-colors group-hover/btn:text-brand-600"
                                />
                            </Link>
                        </td>
                    </tr>

                    <tr v-if="profiles.data.length === 0">
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div
                                class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full border border-slate-100 bg-slate-50"
                            >
                                <Search class="h-8 w-8 text-slate-300" />
                            </div>
                            <h3 class="text-sm font-bold text-slate-900">
                                No Profiles Found
                            </h3>
                            <p class="mt-1 text-xs text-slate-500">
                                Try adjusting your search or filters.
                            </p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div
            v-if="profiles.links.length > 3"
            class="flex justify-center border-t border-slate-100 bg-slate-50/30 px-6 py-4"
        >
            <div class="flex gap-1">
                <PaginationLinks
                    :links="profiles.links"
                    item-class="inline-flex min-h-11 items-center rounded-lg px-3 py-1.5 text-xs font-bold transition-all"
                    active-class="bg-brand-600 text-white shadow-md shadow-brand-100"
                    inactive-class="text-slate-500 hover:bg-white hover:text-slate-700"
                />
            </div>
        </div>
    </div>
</template>
