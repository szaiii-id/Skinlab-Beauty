import type {
    RoutineEntry,
    SelectedStoreProduct,
    StoreProductOption,
} from '@/lib/skin-types';
import { useForm, type InertiaForm } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

export interface RoutineFormData {
    product_id: number | null;
    custom_product_name: string | null;
    step_order: number;
    note: string;
    reminder_times: string[];
    is_reminder_active: boolean;
    repeat_frequency: number;
    timezone_input: string;
}

export type RoutineForm = InertiaForm<RoutineFormData>;

/**
 * All state and actions for the routine entry modal
 * (components/skin/RoutineFormModal.vue): create/edit
 * initialization from initialData, store-product search,
 * reminder auto-activation, repeat mode, and submit.
 * Extracted verbatim from the modal component. Getter
 * functions keep the watchers reactive to prop changes.
 */
export function useRoutineForm(options: {
    show: () => boolean | undefined;
    isEdit: () => boolean | undefined;
    editingId: () => number | null | undefined;
    initialData: () => RoutineEntry | null | undefined;
    storeProducts: () => StoreProductOption[];
    onClose: () => void;
}) {
    const { show, isEdit, editingId, initialData, storeProducts, onClose } =
        options;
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
        return storeProducts()
            .filter(
                (p) =>
                    p.name.toLowerCase().includes(query) ||
                    (p.brand_name &&
                        p.brand_name.toLowerCase().includes(query)),
            )
            .slice(0, 5);
    });

    // --- WATCHERS & INITIALIZATION ---
    watch(show, (newVal) => {
        if (newVal) {
            const existing = initialData();
            if (isEdit() && existing) {
                // --- EDIT MODE ---
                const item = existing;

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
                    const product = storeProducts().find(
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
    });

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
            onSuccess: () => onClose(),
            preserveScroll: true,
        };

        if (isEdit() && editingId()) {
            form.put(`/routine/${editingId()}`, options);
        } else {
            form.post('/routine', options);
        }
    };

    return {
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
    };
}
