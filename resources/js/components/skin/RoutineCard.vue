<script setup lang="ts">
import type { RoutineGroup, RoutineSlot } from '@/lib/skin-types';
import { Check, Edit3, Repeat, Trash2, X } from 'lucide-vue-next';

defineProps<{
    group: RoutineGroup;
}>();

defineEmits<{
    toggle: [id: number];
    edit: [slot: RoutineSlot, groupName: string];
    'delete-single': [slot: RoutineSlot, groupName: string];
    'delete-all': [slot: RoutineSlot, groupName: string];
}>();

const onImageError = (event: Event) => {
    (event.target as HTMLElement).style.display = 'none';
};

const formatTimeDisplay = (utcTime?: string | null) => {
    if (!utcTime) return 'Flex';
    const date = new Date();
    const [h, m] = utcTime.split(':');
    date.setUTCHours(parseInt(h), parseInt(m));
    return date.toLocaleTimeString([], {
        hour: '2-digit',
        minute: '2-digit',
        hour12: false,
    });
};

// Helper: Fix Image URL
const getImageUrl = (path?: string | null) => {
    if (!path) return undefined;
    if (path.startsWith('http')) return path;
    return `/storage/${path}`;
};

// --- HELPER BARU: Format Frekuensi ---
const getFrequencyLabel = (freq?: number) => {
    if (freq === 1) return 'Daily';
    if (freq === 7) return 'Weekly';
    return `Every ${freq} Days`;
};
</script>

<template>
    <div
        class="group/card relative mb-4 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm transition-all hover:shadow-md sm:p-5"
    >
        <div class="flex flex-col gap-4 sm:flex-row sm:gap-6">
            <div class="flex w-full min-w-0 flex-1 items-start gap-4">
                <div
                    class="relative mt-1 h-16 w-16 shrink-0 overflow-hidden rounded-xl border border-gray-100 bg-gray-50"
                >
                    <img
                        v-if="group.image_url"
                        :src="getImageUrl(group.image_url)"
                        class="h-full w-full object-cover mix-blend-multiply"
                        @error="onImageError"
                    />
                    <div
                        v-else
                        class="flex h-full w-full items-center justify-center text-[10px] font-bold text-gray-300"
                    >
                        IMG
                    </div>
                </div>

                <div class="min-w-0 flex-1">
                    <div
                        class="mb-1 flex flex-wrap items-center gap-x-2 gap-y-1"
                    >
                        <span
                            v-if="group.brand_name"
                            class="max-w-[120px] truncate text-[10px] font-extrabold tracking-widest text-rose-500 uppercase"
                        >
                            {{ group.brand_name }}
                        </span>
                        <span
                            v-if="group.brand_name && group.category_name"
                            class="hidden text-[10px] text-gray-300 sm:inline"
                            >•</span
                        >
                        <span
                            v-if="group.category_name"
                            class="max-w-[100px] truncate text-[10px] font-bold tracking-wide text-gray-400 uppercase"
                        >
                            {{ group.category_name }}
                        </span>
                    </div>

                    <h3
                        class="mb-2 line-clamp-2 text-sm leading-tight font-bold text-gray-900"
                    >
                        {{ group.name || 'Unnamed Product' }}
                    </h3>

                    <div class="flex flex-wrap items-center gap-2">
                        <div
                            class="flex items-center gap-1 rounded border border-blue-100 bg-blue-50 px-2 py-0.5 text-blue-600"
                        >
                            <Repeat class="h-3 w-3" />
                            <span
                                class="text-[9px] font-bold tracking-wide uppercase"
                            >
                                {{ getFrequencyLabel(group.repeat_frequency) }}
                            </span>
                        </div>

                        <span
                            v-for="tag in (group.tags || []).slice(0, 2)"
                            :key="tag"
                            class="rounded border border-gray-200 bg-gray-100 px-1.5 py-0.5 text-[9px] font-medium whitespace-nowrap text-gray-500"
                        >
                            {{ tag }}
                        </span>

                        <span
                            v-if="group.is_manual"
                            class="rounded border border-gray-200 bg-gray-100 px-1.5 py-0.5 text-[9px] font-bold whitespace-nowrap text-gray-500 uppercase"
                            >Manual</span
                        >

                        <p
                            v-if="group.note"
                            class="flex max-w-[150px] items-center gap-1 truncate text-xs text-gray-500"
                        >
                            <span
                                class="h-1 w-1 shrink-0 rounded-full bg-rose-400"
                            ></span>
                            <span class="truncate italic">{{
                                group.note
                            }}</span>
                        </p>
                    </div>
                </div>
            </div>

            <div
                class="flex w-full shrink-0 flex-col gap-2 border-t border-gray-100 pt-3 sm:w-auto sm:border-t-0 sm:border-l sm:pt-0 sm:pl-5"
            >
                <div
                    v-for="slot in group.slots"
                    :key="slot.id"
                    class="flex w-full items-center justify-between overflow-hidden rounded-lg border border-gray-200 bg-gray-50 shadow-sm transition-all hover:shadow-md sm:w-auto"
                    :class="{
                        'border-emerald-200 bg-emerald-50':
                            slot.is_completed_today,
                    }"
                >
                    <button
                        @click="$emit('toggle', slot.id)"
                        class="group/check flex flex-1 items-center gap-3 px-3 py-2 transition-colors sm:min-w-[110px] sm:flex-none"
                        :class="
                            slot.is_completed_today
                                ? 'bg-emerald-50'
                                : 'hover:bg-gray-100'
                        "
                        title="Click to complete"
                    >
                        <div
                            class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full border-2 transition-all"
                            :class="
                                slot.is_completed_today
                                    ? 'border-emerald-500 bg-emerald-500'
                                    : 'border-gray-300 bg-white group-hover/check:border-rose-400'
                            "
                        >
                            <Check
                                v-if="slot.is_completed_today"
                                class="h-2.5 w-2.5 stroke-[3] text-white"
                            />
                        </div>
                        <span
                            class="text-xs font-bold"
                            :class="
                                slot.is_completed_today
                                    ? 'text-emerald-700 line-through'
                                    : 'text-gray-700'
                            "
                        >
                            {{ formatTimeDisplay(slot.reminder_time) }}
                        </span>
                    </button>

                    <div
                        class="flex h-full items-center border-l border-gray-200 bg-white"
                    >
                        <button
                            @click.stop="$emit('edit', slot, group.name)"
                            class="flex h-full items-center justify-center border-r border-gray-100 px-2.5 py-2 text-gray-400 transition-colors hover:bg-blue-50 hover:text-blue-600"
                            title="Edit Time"
                        >
                            <Edit3 class="h-3.5 w-3.5" />
                        </button>
                        <button
                            @click.stop="
                                $emit('delete-single', slot, group.name)
                            "
                            class="flex h-full items-center justify-center px-2.5 py-2 text-gray-400 transition-colors hover:bg-red-50 hover:text-red-600"
                            title="Delete this time only"
                        >
                            <X class="h-3.5 w-3.5" />
                        </button>
                    </div>
                </div>
            </div>

            <div
                v-if="group.slots.length > 0"
                class="flex w-full items-center justify-center border-t border-gray-100 pt-4 sm:w-auto sm:border-t-0 sm:border-l sm:pt-0 sm:pl-6"
            >
                <button
                    @click="$emit('delete-all', group.slots[0], group.name)"
                    class="group/del flex w-full flex-col items-center justify-center gap-1 text-gray-300 transition-all hover:text-red-600 sm:w-auto"
                    title="Delete Entire Product Routine"
                >
                    <div
                        class="rounded-xl border border-gray-200 bg-gray-50 p-3 shadow-sm transition-all group-hover/del:border-red-200 group-hover/del:bg-red-50"
                    >
                        <Trash2 class="h-5 w-5 stroke-[2] sm:h-6 sm:w-6" />
                    </div>

                    <span
                        class="hidden text-[9px] font-bold tracking-wider uppercase opacity-0 transition-opacity group-hover/del:opacity-100 sm:block"
                    >
                        Delete All
                    </span>
                    <span
                        class="mt-1 text-[10px] font-bold text-red-500 uppercase sm:hidden"
                        >Delete All</span
                    >
                </button>
            </div>
        </div>
    </div>
</template>
