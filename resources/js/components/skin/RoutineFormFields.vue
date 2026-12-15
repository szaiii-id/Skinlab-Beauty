<script setup lang="ts">
import type { RoutineForm } from '@/composables/useRoutineForm';
import type {
    SelectedStoreProduct,
    StoreProductOption,
} from '@/lib/skin-types';
import {
    Calendar,
    Clock,
    Minus,
    PenTool,
    Plus,
    Search,
    X,
} from 'lucide-vue-next';

/**
 * Routine form fields shared by the desktop modal and the
 * mobile bottom sheet (previously duplicated markup):
 * product picker with search dropdown, repeat frequency,
 * reminder times, step order and note.
 * Extracted from components/skin/RoutineFormModal.vue.
 */
defineProps<{
    form: RoutineForm;
    isEdit?: boolean;
    selectedStoreProduct: SelectedStoreProduct | null;
    searchQuery: string;
    isDropdownOpen: boolean;
    filteredProducts: StoreProductOption[];
    isCustomRepeat: boolean;
}>();

defineEmits<{
    'update:search': [value: string];
    'update:dropdown-open': [value: boolean];
    'select-product': [product: StoreProductOption];
    'clear-product': [];
    'toggle-repeat': [mode: string];
    'update-repeat-frequency': [value: number];
    'update-reminder-time': [index: number, value: string];
    'add-time': [];
    'remove-time': [index: number];
    'update-field': [field: 'step_order' | 'note', value: number | string];
}>();
</script>

<template>
    <div :class="{ 'pointer-events-none opacity-75': isEdit }">
        <label
            class="mb-2 ml-1 block text-xs font-extrabold tracking-widest text-gray-700 uppercase"
            >Product</label
        >

        <div
            v-if="selectedStoreProduct"
            class="group relative flex items-center gap-4 rounded-2xl border border-rose-200 bg-rose-50/50 p-3 shadow-sm"
        >
            <div
                class="h-14 w-14 shrink-0 overflow-hidden rounded-xl border border-rose-100 bg-white"
            >
                <img
                    v-if="selectedStoreProduct.image_url"
                    :src="
                        selectedStoreProduct.image_url.startsWith('http')
                            ? selectedStoreProduct.image_url
                            : `/storage/${selectedStoreProduct.image_url}`
                    "
                    class="h-full w-full object-cover"
                />
            </div>
            <div class="min-w-0 flex-1">
                <p
                    class="text-[10px] font-black tracking-wide text-rose-500 uppercase"
                >
                    {{ selectedStoreProduct.brand_name || 'Brand' }}
                </p>
                <p class="truncate text-sm font-bold text-gray-900">
                    {{ selectedStoreProduct.name }}
                </p>
            </div>
            <button
                v-if="!isEdit"
                @click="$emit('clear-product')"
                class="rounded-full p-2 text-gray-400 transition-all hover:bg-red-50 hover:text-red-500"
            >
                <X class="h-4 w-4" />
            </button>
        </div>

        <div v-else class="group relative">
            <Search
                class="absolute top-3.5 left-4 z-10 h-5 w-5 text-gray-400 transition-colors group-focus-within:text-rose-500"
            />

            <input
                :value="searchQuery"
                @input="
                    $emit(
                        'update:search',
                        ($event.target as HTMLInputElement).value,
                    )
                "
                @focus="$emit('update:dropdown-open', true)"
                type="text"
                placeholder="Type product name..."
                class="w-full rounded-2xl border border-gray-200 bg-gray-50 py-3.5 pr-4 pl-12 font-medium text-gray-900 placeholder-gray-400 shadow-sm transition-all focus:border-rose-500 focus:bg-white focus:ring-2 focus:ring-rose-500/20"
            />

            <div
                v-if="
                    searchQuery && isDropdownOpen && filteredProducts.length > 0
                "
                class="custom-scrollbar absolute z-20 mt-2 max-h-56 w-full overflow-y-auto rounded-2xl border border-gray-100 bg-white shadow-xl"
            >
                <button
                    v-for="p in filteredProducts"
                    :key="p.id"
                    @click="$emit('select-product', p)"
                    class="flex w-full items-center gap-3 border-b border-gray-50 p-3 text-left transition-colors last:border-0 hover:bg-rose-50"
                >
                    <div
                        class="h-10 w-10 flex-shrink-0 overflow-hidden rounded-lg border border-gray-100 bg-gray-100"
                    >
                        <img
                            v-if="p.image_url"
                            :src="
                                p.image_url.startsWith('http')
                                    ? p.image_url
                                    : `/storage/${p.image_url}`
                            "
                            class="h-full w-full object-cover"
                        />
                    </div>
                    <div class="min-w-0 flex-1">
                        <p
                            class="text-[10px] font-bold text-rose-500 uppercase"
                        >
                            {{ p.brand_name }}
                        </p>
                        <p class="truncate text-xs font-bold text-gray-900">
                            {{ p.name }}
                        </p>
                    </div>
                </button>
            </div>

            <div
                v-if="searchQuery && !selectedStoreProduct"
                class="mt-2 flex items-center gap-2 rounded-xl border border-rose-100 bg-rose-50 p-3 text-xs text-rose-600"
            >
                <PenTool class="h-3.5 w-3.5" /> Use manual name:
                <b class="text-gray-900">"{{ searchQuery }}"</b>
            </div>
        </div>
    </div>

    <div>
        <label
            class="mb-3 ml-1 block text-xs font-extrabold tracking-widest text-gray-700 uppercase"
            >Frequency</label
        >
        <div class="mb-3 grid grid-cols-2 gap-3">
            <button
                type="button"
                @click="$emit('toggle-repeat', 'daily')"
                class="flex items-center justify-center gap-2 rounded-xl border-2 px-4 py-3 text-sm font-bold transition-all"
                :class="
                    !isCustomRepeat
                        ? 'border-rose-500 bg-rose-50 text-rose-600'
                        : 'border-gray-200 bg-gray-50 text-gray-500 hover:border-gray-300 hover:bg-gray-100'
                "
            >
                <Calendar class="h-4 w-4" /> Daily
            </button>
            <button
                type="button"
                @click="$emit('toggle-repeat', 'custom')"
                class="flex items-center justify-center gap-2 rounded-xl border-2 px-4 py-3 text-sm font-bold transition-all"
                :class="
                    isCustomRepeat
                        ? 'border-rose-500 bg-rose-50 text-rose-600'
                        : 'border-gray-200 bg-gray-50 text-gray-500 hover:border-gray-300 hover:bg-gray-100'
                "
            >
                <Clock class="h-4 w-4" /> Interval
            </button>
        </div>

        <div
            v-if="isCustomRepeat"
            class="animate-in rounded-xl border border-rose-100 bg-rose-50/50 p-4 shadow-sm slide-in-from-top-2"
        >
            <div class="flex items-center gap-3">
                <span class="text-sm font-bold text-gray-700">Every</span>
                <input
                    :value="form.repeat_frequency"
                    @input="
                        $emit(
                            'update-repeat-frequency',
                            Number(($event.target as HTMLInputElement).value),
                        )
                    "
                    type="number"
                    min="2"
                    class="w-20 rounded-lg border border-gray-300 bg-white text-center text-lg font-bold text-gray-900 focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20"
                />
                <span class="text-sm font-bold text-gray-700">Days</span>
            </div>
            <p class="mt-2 text-[10px] font-medium text-gray-500">
                Example: 2 = Every other day (Skin Cycling)
            </p>
        </div>
    </div>

    <div>
        <label
            class="mb-3 ml-1 block text-xs font-extrabold tracking-widest text-gray-700 uppercase"
            >Reminder Time</label
        >

        <div class="space-y-3">
            <div
                v-for="(time, index) in form.reminder_times"
                :key="index"
                class="group flex items-center gap-2"
            >
                <div class="relative flex-1">
                    <div
                        class="absolute top-1/2 left-3 -translate-y-1/2 rounded-md bg-gray-200 p-1 text-gray-500"
                    >
                        <Clock class="h-3.5 w-3.5" />
                    </div>
                    <input
                        :value="form.reminder_times[index]"
                        @input="
                            $emit(
                                'update-reminder-time',
                                index,
                                ($event.target as HTMLInputElement).value,
                            )
                        "
                        type="time"
                        class="w-full cursor-pointer rounded-xl border border-gray-200 bg-gray-50 py-3 pr-4 pl-12 font-bold text-gray-900 shadow-sm transition-all focus:border-rose-500 focus:bg-white focus:ring-2 focus:ring-rose-500/20"
                    />
                </div>

                <button
                    v-if="form.reminder_times.length > 1"
                    @click="$emit('remove-time', index)"
                    type="button"
                    class="flex h-11 w-11 items-center justify-center rounded-xl border border-gray-200 bg-gray-50 text-gray-400 shadow-sm transition-all hover:border-red-200 hover:bg-red-50 hover:text-red-500"
                >
                    <Minus class="h-5 w-5" />
                </button>
            </div>

            <button
                @click="$emit('add-time')"
                type="button"
                class="group mt-2 flex w-full items-center justify-center gap-2 rounded-xl border-2 border-dashed border-gray-300 py-3 text-xs font-bold text-gray-500 transition-all hover:border-rose-400 hover:bg-rose-50 hover:text-rose-500"
            >
                <span
                    class="rounded-md bg-gray-200 p-1 text-gray-600 transition-colors group-hover:bg-rose-100 group-hover:text-rose-600"
                    ><Plus class="h-3 w-3"
                /></span>
                Add Another Time
            </button>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-4">
        <div class="col-span-1">
            <label
                class="mb-2 ml-1 block text-[10px] font-extrabold text-gray-500 uppercase"
                >Step</label
            >
            <input
                :value="form.step_order"
                @input="
                    $emit(
                        'update-field',
                        'step_order',
                        Number(($event.target as HTMLInputElement).value),
                    )
                "
                type="number"
                min="1"
                class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-center text-lg font-bold text-gray-900 shadow-sm focus:bg-white focus:ring-2 focus:ring-rose-500/20"
            />
        </div>
        <div class="col-span-2">
            <label
                class="mb-2 ml-1 block text-[10px] font-extrabold text-gray-500 uppercase"
                >Note</label
            >
            <input
                :value="form.note"
                @input="
                    $emit(
                        'update-field',
                        'note',
                        ($event.target as HTMLInputElement).value,
                    )
                "
                type="text"
                placeholder="e.g. 2 pumps"
                class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 font-medium text-gray-900 placeholder-gray-400 shadow-sm focus:bg-white focus:ring-2 focus:ring-rose-500/20"
            />
        </div>
    </div>
</template>
