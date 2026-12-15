<script setup lang="ts">
import { useRoutine } from '@/composables/useRoutine';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import type {
    RoutineEntry,
    RoutineSlot,
    StoreProductOption,
} from '@/lib/skin-types';
import { Head } from '@inertiajs/vue3';
import { Plus, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';

// Components
import RoutineCard from '@/components/skin/RoutineCard.vue';
import RoutineFormModal from '@/components/skin/RoutineFormModal.vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps<{
    routines: RoutineEntry[];
    storeProducts: StoreProductOption[];
}>();

const { groupedRoutines, progress, toggleCheck, deleteSingle, deleteAll } =
    useRoutine(props);

// State
const showFormModal = ref(false);
const showDeleteModal = ref(false);
const isEditMode = ref(false);
const editingId = ref<number | null>(null);
const editingData = ref<RoutineEntry | null>(null);

const deleteData = ref<{ type: string; id: number | null; name: string }>({
    type: 'single',
    id: null,
    name: '',
});

// Actions
const openAdd = () => {
    isEditMode.value = false;
    editingId.value = null;
    editingData.value = null;
    showFormModal.value = true;
};

const openEdit = (slot: RoutineSlot, groupName: string) => {
    isEditMode.value = true;
    editingId.value = slot.id;
    editingData.value = { ...slot.original_data, name: groupName };
    showFormModal.value = true;
};

const confirmDelete = (
    slot: RoutineSlot,
    groupName: string,
    type: string = 'single',
) => {
    deleteData.value = { type, id: slot.id, name: groupName };
    showDeleteModal.value = true;
};

const handleDeleteFromForm = () => {
    if (editingId.value == null || !editingData.value) return;
    confirmDelete(
        { id: editingId.value } as RoutineSlot,
        editingData.value.name,
        'single',
    );
};

const handleDelete = () => {
    if (deleteData.value.id == null) return;

    const onSuccess = () => {
        showDeleteModal.value = false;
        showFormModal.value = false;
    };
    if (deleteData.value.type === 'single') {
        deleteSingle(deleteData.value.id, onSuccess);
    } else {
        deleteAll(deleteData.value.id, onSuccess);
    }
};
</script>

<template>
    <Head title="Skincare Routine" />

    <div class="mx-auto max-w-5xl px-4 py-8 pb-32 sm:px-6 lg:px-8">
        <div
            class="relative mb-8 overflow-hidden rounded-3xl bg-gradient-to-r from-rose-500 to-pink-600 p-6 text-white shadow-lg sm:p-8"
        >
            <div class="relative z-10 flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold sm:text-3xl">My Routine</h1>
                    <p class="mt-1 text-sm text-rose-100 sm:text-base">
                        Consistency = Glowing Skin ✨
                    </p>
                </div>
                <div
                    class="min-w-[90px] rounded-2xl border border-white/20 bg-white/20 p-3 text-center backdrop-blur-sm sm:p-4"
                >
                    <span class="block text-2xl font-bold sm:text-3xl"
                        >{{ progress }}%</span
                    >
                    <span
                        class="text-[10px] font-bold tracking-wider uppercase opacity-90 sm:text-xs"
                        >Today</span
                    >
                </div>
            </div>
            <div
                class="pointer-events-none absolute top-0 right-0 -mt-10 -mr-10 h-48 w-48 rounded-full bg-white opacity-10 blur-3xl"
            ></div>
            <div
                class="pointer-events-none absolute bottom-0 left-0 -mb-10 -ml-10 h-32 w-32 rounded-full bg-rose-900 opacity-20 blur-2xl"
            ></div>
        </div>

        <button
            @click="openAdd"
            class="group mb-8 flex w-full items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-rose-300 bg-white py-4 font-bold text-rose-600 transition-all hover:border-rose-400 hover:bg-rose-50 hover:shadow-md sm:py-5"
        >
            <div
                class="rounded-full bg-rose-100 p-1.5 transition-colors group-hover:bg-rose-200"
            >
                <Plus class="h-5 w-5" />
            </div>
            <span class="text-base sm:text-lg">Add New Routine</span>
        </button>

        <div class="gap-6 space-y-4 md:grid md:grid-cols-2 md:space-y-0">
            <div
                v-if="groupedRoutines.length === 0"
                class="col-span-full rounded-3xl border border-dashed border-gray-200 bg-gray-50 py-16 text-center"
            >
                <div
                    class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-full bg-white shadow-sm"
                >
                    <Plus class="h-8 w-8 text-gray-300" />
                </div>
                <p class="font-bold text-gray-900">No routines yet</p>
                <p class="text-sm text-gray-400">
                    Start your journey by adding a routine!
                </p>
            </div>

            <RoutineCard
                v-for="(group, index) in groupedRoutines"
                :key="index"
                :group="group"
                @toggle="toggleCheck"
                @edit="openEdit"
                @delete-single="
                    (slot, name) => confirmDelete(slot, name, 'single')
                "
                @delete-all="(slot, name) => confirmDelete(slot, name, 'all')"
            />
        </div>

        <RoutineFormModal
            :show="showFormModal"
            :is-edit="isEditMode"
            :editing-id="editingId"
            :initial-data="editingData"
            :store-products="storeProducts"
            @close="showFormModal = false"
            @delete="handleDeleteFromForm"
        />

        <div
            v-if="showDeleteModal"
            class="fixed inset-0 z-[100] flex items-center justify-center p-4"
        >
            <div
                class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity"
                @click="showDeleteModal = false"
            ></div>

            <div
                class="relative w-full max-w-sm animate-in rounded-2xl bg-white p-6 text-center shadow-2xl duration-200 zoom-in-95"
            >
                <div
                    class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-red-100 text-red-600"
                >
                    <Trash2 class="h-7 w-7" />
                </div>
                <h3 class="mb-2 text-xl font-bold text-gray-900">
                    Delete Routine?
                </h3>
                <p class="mb-6 text-sm leading-relaxed text-gray-500">
                    Are you sure you want to delete
                    {{
                        deleteData.type === 'all'
                            ? 'ALL schedules for'
                            : 'this schedule for'
                    }}
                    <strong class="mt-1 block text-gray-900">{{
                        deleteData.name
                    }}</strong>
                </p>
                <div class="space-y-3">
                    <button
                        @click="handleDelete"
                        class="w-full rounded-xl bg-red-600 py-3.5 font-bold text-white shadow-lg shadow-red-200 transition-colors hover:bg-red-700"
                    >
                        Yes, Delete It
                    </button>
                    <button
                        @click="showDeleteModal = false"
                        class="w-full rounded-xl bg-gray-100 py-3.5 font-bold text-gray-700 transition-colors hover:bg-gray-200"
                    >
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
