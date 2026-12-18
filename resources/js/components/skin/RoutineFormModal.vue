<script setup lang="ts">
import RoutineFormFields from '@/components/skin/RoutineFormFields.vue';
import { useRoutineForm } from '@/composables/useRoutineForm';
import type { RoutineEntry, StoreProductOption } from '@/lib/skin-types';
import { ChevronDown, Trash2, X } from 'lucide-vue-next';

const props = defineProps<{
    show?: boolean;
    isEdit?: boolean;
    editingId?: number | null;
    storeProducts: StoreProductOption[];
    initialData?: RoutineEntry | null;
}>();

const emit = defineEmits<{
    close: [];
    delete: [];
}>();

const {
    form,
    searchQuery,
    isDropdownOpen,
    selectedStoreProduct,
    isCustomRepeat,
    filteredProducts,
    addTimeSlot,
    removeTimeSlot,
    selectStoreProduct,
    clearSelectedProduct,
    toggleRepeatMode,
    submit,
} = useRoutineForm({
    show: () => props.show,
    isEdit: () => props.isEdit,
    editingId: () => props.editingId,
    initialData: () => props.initialData,
    storeProducts: () => props.storeProducts,
    onClose: () => emit('close'),
});

const setFormField = (field: 'step_order' | 'note', value: number | string) => {
    if (field === 'step_order') form.step_order = Number(value);
    else form.note = String(value);
};
</script>

<template>
    <div v-if="show">
        <div
            class="fixed inset-0 z-[100] bg-black/60 transition-opacity"
            @click="$emit('close')"
        ></div>

        <div
            class="pointer-events-none fixed inset-0 z-[101] hidden items-center justify-center p-4 md:flex"
        >
            <div
                class="pointer-events-auto flex max-h-[90vh] w-full max-w-md animate-in flex-col overflow-hidden rounded-2xl border border-white/20 bg-white shadow-2xl duration-300 fade-in zoom-in"
            >
                <div
                    class="flex shrink-0 items-center justify-between border-b border-gray-100 bg-white p-6"
                >
                    <div>
                        <h3
                            class="flex items-center gap-2 text-xl font-black tracking-tight text-gray-900"
                        >
                            {{ isEdit ? 'Edit Routine' : 'Add Routine' }}
                        </h3>
                        <p class="mt-0.5 text-xs font-medium text-gray-400">
                            Bangun kebiasaan kulit bercahayamu
                        </p>
                    </div>
                    <button
                        @click="$emit('close')"
                        class="rounded-full bg-gray-50 p-2.5 text-gray-400 transition-colors hover:bg-gray-100 hover:text-brand-500"
                        aria-label="Tutup"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <div
                    class="custom-scrollbar space-y-7 overflow-y-auto bg-white p-6"
                >
                    <RoutineFormFields
                        :form="form"
                        :is-edit="isEdit"
                        :selected-store-product="selectedStoreProduct"
                        :search-query="searchQuery"
                        :is-dropdown-open="isDropdownOpen"
                        :filtered-products="filteredProducts"
                        :is-custom-repeat="isCustomRepeat"
                        @update:search="(v) => (searchQuery = v)"
                        @update:dropdown-open="(v) => (isDropdownOpen = v)"
                        @select-product="selectStoreProduct"
                        @clear-product="clearSelectedProduct"
                        @toggle-repeat="toggleRepeatMode"
                        @update-repeat-frequency="
                            (v) => (form.repeat_frequency = v)
                        "
                        @update-reminder-time="
                            (i, v) => (form.reminder_times[i] = v)
                        "
                        @add-time="addTimeSlot"
                        @remove-time="removeTimeSlot"
                        @update-field="setFormField"
                    />

                    <div class="mt-4 flex gap-3 border-t border-gray-100 pt-4">
                        <button
                            v-if="isEdit"
                            type="button"
                            @click="$emit('delete')"
                            class="flex w-14 items-center justify-center rounded-2xl border-2 border-red-100 bg-white text-red-500 shadow-sm transition-colors hover:border-red-200 hover:bg-red-50"
                        >
                            <Trash2 class="h-5 w-5" />
                        </button>

                        <button
                            @click="submit"
                            :disabled="
                                form.processing ||
                                (!selectedStoreProduct && !searchQuery)
                            "
                            class="flex-1 rounded-2xl bg-brand-600 py-4 text-sm font-bold text-white transition-all hover:shadow-lg hover:shadow-brand-500/30 active:scale-95 disabled:transform-none disabled:cursor-not-allowed disabled:opacity-50 disabled:shadow-none"
                        >
                            <span v-if="form.processing">Menyimpan…</span>
                            <span v-else>{{
                                isEdit
                                    ? 'Simpan Perubahan'
                                    : 'Tambah ke Rutinitas'
                            }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div
            class="fixed inset-x-0 bottom-0 z-[101] flex max-h-[95vh] animate-in flex-col duration-300 slide-in-from-bottom md:hidden"
        >
            <div
                class="flex flex-1 flex-col overflow-hidden rounded-t-[2rem] bg-white shadow-[0_-10px_40px_rgba(0,0,0,0.2)] ring-1 ring-black/5"
            >
                <div
                    class="flex w-full justify-center bg-white pt-3 pb-2"
                    @click="$emit('close')"
                >
                    <div class="h-1.5 w-12 rounded-full bg-gray-300"></div>
                </div>

                <div
                    class="sticky top-0 z-10 flex items-center justify-between border-b border-gray-100 bg-white px-6 pb-4"
                >
                    <div>
                        <h3
                            class="flex items-center gap-2 text-xl font-bold text-gray-900"
                        >
                            {{ isEdit ? 'Edit Routine' : 'Add Routine' }}
                        </h3>
                        <p class="text-xs text-gray-500">
                            Kelola rutinitas skincare-mu
                        </p>
                    </div>
                    <button
                        @click="$emit('close')"
                        class="rounded-full bg-gray-100 p-2 text-gray-500 hover:bg-gray-200"
                        aria-label="Tutup"
                    >
                        <ChevronDown class="h-6 w-6" />
                    </button>
                </div>

                <div
                    class="flex-1 space-y-6 overflow-y-auto bg-white p-6 pb-32"
                >
                    <RoutineFormFields
                        :form="form"
                        :is-edit="isEdit"
                        :selected-store-product="selectedStoreProduct"
                        :search-query="searchQuery"
                        :is-dropdown-open="isDropdownOpen"
                        :filtered-products="filteredProducts"
                        :is-custom-repeat="isCustomRepeat"
                        @update:search="(v) => (searchQuery = v)"
                        @update:dropdown-open="(v) => (isDropdownOpen = v)"
                        @select-product="selectStoreProduct"
                        @clear-product="clearSelectedProduct"
                        @toggle-repeat="toggleRepeatMode"
                        @update-repeat-frequency="
                            (v) => (form.repeat_frequency = v)
                        "
                        @update-reminder-time="
                            (i, v) => (form.reminder_times[i] = v)
                        "
                        @add-time="addTimeSlot"
                        @remove-time="removeTimeSlot"
                        @update-field="setFormField"
                    />

                    <div
                        class="flex gap-3 border-t border-gray-100 bg-white p-5 shadow-[0_-4px_20px_rgba(0,0,0,0.05)]"
                    >
                        <button
                            v-if="isEdit"
                            type="button"
                            @click="$emit('delete')"
                            class="rounded-2xl border border-red-100 bg-red-50 p-4 text-red-600"
                        >
                            <Trash2 class="h-6 w-6" />
                        </button>
                        <button
                            @click="submit"
                            :disabled="
                                form.processing ||
                                (!selectedStoreProduct && !searchQuery)
                            "
                            class="flex-1 rounded-2xl bg-brand-600 py-4 text-base font-bold text-white shadow-lg shadow-brand-200 transition-all active:scale-95 disabled:opacity-50"
                        >
                            <span v-if="form.processing">Menyimpan…</span>
                            <span v-else>{{
                                isEdit
                                    ? 'Simpan Perubahan'
                                    : 'Tambah ke Rutinitas'
                            }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Scrollbar styling for desktop */
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background-color: #e5e7eb;
    border-radius: 20px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background-color: #d1d5db;
}
</style>
