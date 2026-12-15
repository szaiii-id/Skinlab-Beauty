<script setup lang="ts">
import type {
    RoutineEntry,
    SelectedStoreProduct,
    StoreProductOption,
} from '@/lib/skin-types';
import { useForm } from '@inertiajs/vue3';
import {
    Calendar,
    ChevronDown,
    Clock,
    Minus,
    PenTool,
    Plus,
    Search,
    Trash2,
    X,
} from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';

const props = defineProps<{
    show?: boolean;
    isEdit?: boolean;
    editingId?: number | null;
    storeProducts: StoreProductOption[];
    initialData?: RoutineEntry | null;
}>();

const emit = defineEmits(['close', 'delete']);

const form = useForm<{
    product_id: number | null;
    custom_product_name: string | null;
    step_order: number;
    note: string;
    reminder_times: string[];
    is_reminder_active: boolean;
    repeat_frequency: number;
    timezone_input: string;
}>({
    product_id: null,
    custom_product_name: null,
    step_order: 1,
    note: '',
    reminder_times: [''],
    is_reminder_active: false,
    repeat_frequency: 1,
    timezone_input: Intl.DateTimeFormat().resolvedOptions().timeZone,
});

// State
const searchQuery = ref('');
const isDropdownOpen = ref(false);
const selectedStoreProduct = ref<SelectedStoreProduct | null>(null);
const isCustomRepeat = ref(false);

const filteredProducts = computed(() => {
    if (!searchQuery.value) return [];
    const query = searchQuery.value.toLowerCase();
    return props.storeProducts
        .filter(
            (p) =>
                p.name.toLowerCase().includes(query) ||
                (p.brand_name && p.brand_name.toLowerCase().includes(query)),
        )
        .slice(0, 5);
});

// --- WATCHERS & INITIALIZATION ---
watch(
    () => props.show,
    (newVal) => {
        if (newVal) {
            if (props.isEdit && props.initialData) {
                // --- EDIT MODE ---
                const item = props.initialData;

                form.clearErrors();
                form.step_order = item.step_order ?? 1;
                form.note = item.note || '';
                form.is_reminder_active = !!item.is_reminder_active;
                form.repeat_frequency = item.repeat_frequency || 1;
                form.timezone_input =
                    item.timezone ||
                    Intl.DateTimeFormat().resolvedOptions().timeZone;

                isCustomRepeat.value = form.repeat_frequency > 1;

                // --- TIME FORMATTER ---
                if (item.reminder_time) {
                    const date = new Date();
                    const [h, m] = item.reminder_time.split(':');
                    date.setUTCHours(parseInt(h), parseInt(m));
                    const localHours = date
                        .getHours()
                        .toString()
                        .padStart(2, '0');
                    const localMinutes = date
                        .getMinutes()
                        .toString()
                        .padStart(2, '0');
                    form.reminder_times = [`${localHours}:${localMinutes}`];
                } else {
                    form.reminder_times = [''];
                }

                // Product Handling
                if (item.product_id) {
                    const product = props.storeProducts.find(
                        (p) => p.id === item.product_id,
                    );
                    selectedStoreProduct.value = product || {
                        name: item.name,
                        image_url: item.image_url,
                        brand_name: item.brand_name,
                    };
                    form.product_id = item.product_id;
                } else {
                    selectedStoreProduct.value = null;
                    form.product_id = null;
                    form.custom_product_name = item.name;
                    searchQuery.value = item.name;
                }
            } else {
                // --- CREATE MODE ---
                form.reset();
                form.clearErrors();
                form.reminder_times = [''];
                searchQuery.value = '';
                selectedStoreProduct.value = null;
                isCustomRepeat.value = false;
            }
        }
    },
);

// Auto toggle reminder checkbox
watch(
    () => form.reminder_times,
    (val) => {
        const hasTime = val.some((t) => t && t.trim() !== '');
        if (hasTime && !form.is_reminder_active) {
            form.is_reminder_active = true;
        }
    },
    { deep: true },
);

// --- METHODS ---
const addTimeSlot = () => form.reminder_times.push('');
const removeTimeSlot = (idx: number) => form.reminder_times.splice(idx, 1);

const selectStoreProduct = (product: StoreProductOption) => {
    form.product_id = product.id;
    form.custom_product_name = null;
    selectedStoreProduct.value = product;
    searchQuery.value = '';
    isDropdownOpen.value = false;
};

const clearSelectedProduct = () => {
    form.product_id = null;
    selectedStoreProduct.value = null;
    searchQuery.value = '';
};

const toggleRepeatMode = (mode: string) => {
    if (mode === 'daily') {
        form.repeat_frequency = 1;
        isCustomRepeat.value = false;
    } else {
        isCustomRepeat.value = true;
        if (form.repeat_frequency === 1) form.repeat_frequency = 2;
    }
};

const submit = () => {
    if (!selectedStoreProduct.value) {
        form.product_id = null;
        form.custom_product_name = searchQuery.value;
    }

    form.reminder_times = form.reminder_times.filter((t) => t !== '');

    const options = {
        onSuccess: () => emit('close'),
        preserveScroll: true,
    };

    if (props.isEdit && props.editingId) {
        form.put(`/routine/${props.editingId}`, options);
    } else {
        form.post('/routine', options);
    }
};
</script>

<template>
    <div v-if="show">
        <div
            class="fixed inset-0 z-[100] bg-black/60 backdrop-blur-sm transition-opacity"
            @click="$emit('close')"
        ></div>

        <div
            class="pointer-events-none fixed inset-0 z-[101] hidden items-center justify-center p-4 md:flex"
        >
            <div
                class="pointer-events-auto flex max-h-[90vh] w-full max-w-md animate-in flex-col overflow-hidden rounded-[2rem] border border-white/20 bg-white shadow-2xl duration-300 fade-in zoom-in"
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
                            Build your glow habits
                        </p>
                    </div>
                    <button
                        @click="$emit('close')"
                        class="rounded-full bg-gray-50 p-2.5 text-gray-400 transition-colors hover:bg-gray-100 hover:text-rose-500"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <div
                    class="custom-scrollbar space-y-7 overflow-y-auto bg-white p-6"
                >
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
                                        selectedStoreProduct.image_url.startsWith(
                                            'http',
                                        )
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
                                    {{
                                        selectedStoreProduct.brand_name ||
                                        'Brand'
                                    }}
                                </p>
                                <p
                                    class="truncate text-sm font-bold text-gray-900"
                                >
                                    {{ selectedStoreProduct.name }}
                                </p>
                            </div>
                            <button
                                v-if="!isEdit"
                                @click="clearSelectedProduct"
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
                                v-model="searchQuery"
                                @focus="isDropdownOpen = true"
                                type="text"
                                placeholder="Type product name..."
                                class="w-full rounded-2xl border border-gray-200 bg-gray-50 py-3.5 pr-4 pl-12 font-medium text-gray-900 placeholder-gray-400 shadow-sm transition-all focus:border-rose-500 focus:bg-white focus:ring-2 focus:ring-rose-500/20"
                            />

                            <div
                                v-if="
                                    searchQuery &&
                                    isDropdownOpen &&
                                    filteredProducts.length > 0
                                "
                                class="custom-scrollbar absolute z-20 mt-2 max-h-56 w-full overflow-y-auto rounded-2xl border border-gray-100 bg-white shadow-xl"
                            >
                                <button
                                    v-for="p in filteredProducts"
                                    :key="p.id"
                                    @click="selectStoreProduct(p)"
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
                                        <p
                                            class="truncate text-xs font-bold text-gray-900"
                                        >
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
                                @click="toggleRepeatMode('daily')"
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
                                @click="toggleRepeatMode('custom')"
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
                                <span class="text-sm font-bold text-gray-700"
                                    >Every</span
                                >
                                <input
                                    v-model="form.repeat_frequency"
                                    type="number"
                                    min="2"
                                    class="w-20 rounded-lg border border-gray-300 bg-white text-center text-lg font-bold text-gray-900 focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20"
                                />
                                <span class="text-sm font-bold text-gray-700"
                                    >Days</span
                                >
                            </div>
                            <p
                                class="mt-2 text-[10px] font-medium text-gray-500"
                            >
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
                                        v-model="form.reminder_times[index]"
                                        type="time"
                                        class="w-full cursor-pointer rounded-xl border border-gray-200 bg-gray-50 py-3 pr-4 pl-12 font-bold text-gray-900 shadow-sm transition-all focus:border-rose-500 focus:bg-white focus:ring-2 focus:ring-rose-500/20"
                                    />
                                </div>

                                <button
                                    v-if="form.reminder_times.length > 1"
                                    @click="removeTimeSlot(index)"
                                    type="button"
                                    class="flex h-11 w-11 items-center justify-center rounded-xl border border-gray-200 bg-gray-50 text-gray-400 shadow-sm transition-all hover:border-red-200 hover:bg-red-50 hover:text-red-500"
                                >
                                    <Minus class="h-5 w-5" />
                                </button>
                            </div>

                            <button
                                @click="addTimeSlot"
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
                                v-model="form.step_order"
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
                                v-model="form.note"
                                type="text"
                                placeholder="e.g. 2 pumps"
                                class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 font-medium text-gray-900 placeholder-gray-400 shadow-sm focus:bg-white focus:ring-2 focus:ring-rose-500/20"
                            />
                        </div>
                    </div>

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
                            class="flex-1 rounded-2xl bg-gradient-to-r from-rose-500 to-pink-600 py-4 text-sm font-bold text-white transition-all hover:scale-[1.02] hover:shadow-lg hover:shadow-rose-500/30 active:scale-95 disabled:transform-none disabled:cursor-not-allowed disabled:opacity-50 disabled:shadow-none"
                        >
                            <span v-if="form.processing">Saving...</span>
                            <span v-else>{{
                                isEdit ? 'Save Changes' : 'Add to Routine'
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
                            Manage your skincare
                        </p>
                    </div>
                    <button
                        @click="$emit('close')"
                        class="rounded-full bg-gray-100 p-2 text-gray-500 hover:bg-gray-200"
                    >
                        <ChevronDown class="h-6 w-6" />
                    </button>
                </div>

                <div
                    class="flex-1 space-y-6 overflow-y-auto bg-white p-6 pb-32"
                >
                    <div
                        class="bg-white"
                        :class="{ 'pointer-events-none opacity-75': isEdit }"
                    >
                        <label
                            class="mb-2 block text-sm font-bold text-gray-900"
                            >Product Name</label
                        >

                        <div
                            v-if="selectedStoreProduct"
                            class="relative flex items-center gap-3 rounded-2xl border border-rose-100 bg-rose-50 p-3"
                        >
                            <div
                                class="h-14 w-14 shrink-0 overflow-hidden rounded-xl border border-rose-100 bg-white"
                            >
                                <img
                                    v-if="selectedStoreProduct.image_url"
                                    :src="
                                        selectedStoreProduct.image_url.startsWith(
                                            'http',
                                        )
                                            ? selectedStoreProduct.image_url
                                            : `/storage/${selectedStoreProduct.image_url}`
                                    "
                                    class="h-full w-full object-cover"
                                />
                            </div>
                            <div class="min-w-0 flex-1">
                                <p
                                    class="text-[10px] font-bold text-rose-500 uppercase"
                                >
                                    {{
                                        selectedStoreProduct.brand_name ||
                                        'Brand'
                                    }}
                                </p>
                                <p
                                    class="truncate text-sm font-bold text-gray-900"
                                >
                                    {{ selectedStoreProduct.name }}
                                </p>
                            </div>
                            <button
                                v-if="!isEdit"
                                @click="clearSelectedProduct"
                                class="rounded-full bg-white p-2 text-gray-400 shadow-sm"
                            >
                                <X class="h-4 w-4" />
                            </button>
                        </div>

                        <div v-else class="relative">
                            <input
                                v-model="searchQuery"
                                @focus="isDropdownOpen = true"
                                type="text"
                                placeholder="Search or type name..."
                                class="w-full rounded-xl border border-gray-300 bg-white py-3.5 pr-4 pl-4 text-gray-900 placeholder:text-gray-400 focus:border-rose-500 focus:ring-rose-500"
                            />

                            <div
                                v-if="
                                    searchQuery &&
                                    isDropdownOpen &&
                                    filteredProducts.length > 0
                                "
                                class="absolute z-50 mt-2 max-h-48 w-full overflow-y-auto rounded-xl border border-gray-100 bg-white shadow-xl"
                            >
                                <button
                                    v-for="p in filteredProducts"
                                    :key="p.id"
                                    @click="selectStoreProduct(p)"
                                    class="flex w-full items-center gap-3 border-b border-gray-50 bg-white p-3 text-left last:border-0"
                                >
                                    <div
                                        class="h-10 w-10 flex-shrink-0 overflow-hidden rounded-lg bg-gray-100"
                                    >
                                        <img
                                            v-if="p.image_url"
                                            :src="
                                                p.image_url.startsWith('http')
                                                    ? p.image_url
                                                    : `/storage/${p.image_url}`
                                            "
                                            class="h-full w-full rounded object-cover"
                                        />
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p
                                            class="text-[10px] font-bold text-gray-500 uppercase"
                                        >
                                            {{ p.brand_name }}
                                        </p>
                                        <p
                                            class="truncate text-sm font-bold text-gray-900"
                                        >
                                            {{ p.name }}
                                        </p>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label
                            class="mb-3 block text-sm font-bold text-gray-900"
                            >Frequency</label
                        >
                        <div class="mb-3 grid grid-cols-2 gap-3">
                            <button
                                type="button"
                                @click="toggleRepeatMode('daily')"
                                class="flex items-center justify-center gap-2 rounded-xl border-2 py-3 text-sm font-bold"
                                :class="
                                    !isCustomRepeat
                                        ? 'border-rose-500 bg-rose-50 text-rose-600'
                                        : 'border-gray-200 bg-white text-gray-500'
                                "
                            >
                                <Calendar class="h-4 w-4" /> Daily
                            </button>
                            <button
                                type="button"
                                @click="toggleRepeatMode('custom')"
                                class="flex items-center justify-center gap-2 rounded-xl border-2 py-3 text-sm font-bold"
                                :class="
                                    isCustomRepeat
                                        ? 'border-rose-500 bg-rose-50 text-rose-600'
                                        : 'border-gray-200 bg-white text-gray-500'
                                "
                            >
                                <Clock class="h-4 w-4" /> Interval
                            </button>
                        </div>
                        <div
                            v-if="isCustomRepeat"
                            class="flex items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 p-4"
                        >
                            <span class="text-sm font-bold text-gray-700"
                                >Every</span
                            >
                            <input
                                v-model="form.repeat_frequency"
                                type="number"
                                min="2"
                                class="w-20 rounded-lg border-gray-300 bg-white py-2 text-center text-lg font-bold text-gray-900"
                            />
                            <span class="text-sm font-bold text-gray-700"
                                >Days</span
                            >
                        </div>
                    </div>

                    <div>
                        <label
                            class="mb-2 block text-sm font-bold text-gray-900"
                            >Reminder Time</label
                        >
                        <div
                            v-for="(time, index) in form.reminder_times"
                            :key="index"
                            class="mb-3 flex gap-2"
                        >
                            <input
                                v-model="form.reminder_times[index]"
                                type="time"
                                class="flex-1 rounded-xl border-gray-300 bg-white px-4 py-3 font-bold text-gray-900 focus:border-rose-500"
                            />
                            <button
                                v-if="form.reminder_times.length > 1"
                                @click="removeTimeSlot(index)"
                                class="rounded-xl border border-red-100 bg-red-50 p-3 text-red-500"
                            >
                                <Minus class="h-5 w-5" />
                            </button>
                        </div>
                        <button
                            @click="addTimeSlot"
                            class="flex w-full items-center justify-center gap-2 rounded-xl border-2 border-dashed border-gray-300 py-3 text-sm font-bold text-gray-500 hover:border-rose-400 hover:text-rose-500"
                        >
                            <Plus class="h-4 w-4" /> Add Time
                        </button>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-1">
                            <label
                                class="mb-1 block text-xs font-bold text-gray-700 uppercase"
                                >Step</label
                            >
                            <input
                                v-model="form.step_order"
                                type="number"
                                class="w-full rounded-xl border-gray-300 bg-white py-3 text-center text-lg font-bold text-gray-900"
                            />
                        </div>
                        <div class="col-span-2">
                            <label
                                class="mb-1 block text-xs font-bold text-gray-700 uppercase"
                                >Note</label
                            >
                            <input
                                v-model="form.note"
                                type="text"
                                placeholder="e.g. 2 pumps"
                                class="w-full rounded-xl border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder:text-gray-400"
                            />
                        </div>
                    </div>
                </div>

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
                        class="flex-1 rounded-2xl bg-gradient-to-r from-rose-500 to-pink-600 py-4 text-base font-bold text-white shadow-lg shadow-rose-200 transition-all active:scale-95 disabled:opacity-50"
                    >
                        <span v-if="form.processing">Saving...</span>
                        <span v-else>{{
                            isEdit ? 'Save Changes' : 'Add to Routine'
                        }}</span>
                    </button>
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
