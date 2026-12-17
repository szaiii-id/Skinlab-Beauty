import type { RewardRow } from '@/lib/reward-types';
import { useForm, type InertiaForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { watch } from 'vue';

export interface RewardFormData {
    id: number | null;
    name: string;
    description: string;
    image: File | null;
    image_preview_url: string | null;
    points_required: number;
    type: string;
    value: number;
    min_spend: number;
    stock: number;
    max_per_user: number;
    validity_days: number;
    is_claim_only: boolean;
    is_active: boolean;
    _method: string;
}

export type RewardForm = InertiaForm<RewardFormData>;

/**
 * All state and actions for the admin reward form modal
 * (components/rewards/RewardFormModal.vue): form setup,
 * create/edit initialization watcher, image upload, and
 * submit with forceFormData. Extracted verbatim; getter
 * functions keep the watcher reactive to prop changes.
 */
export function useRewardForm(options: {
    show: () => boolean | undefined;
    isEdit: () => boolean | undefined;
    initialData: () => RewardRow | null | undefined;
    onClose: () => void;
}) {
    const { show, isEdit, initialData, onClose } = options;
    // --- FORM SETUP ---
    const form = useForm<{
        id: number | null;
        name: string;
        description: string;
        image: File | null;
        image_preview_url: string | null;
        points_required: number;
        type: string;
        value: number;
        min_spend: number;
        stock: number;
        max_per_user: number;
        validity_days: number;
        is_claim_only: boolean;
        is_active: boolean;
        _method: string;
    }>({
        id: null,
        name: '',
        description: '',
        image: null,
        image_preview_url: null,
        points_required: 0,
        type: 'percent', // 'fixed' atau 'percent'
        value: 0,
        min_spend: 0,
        stock: 999,
        max_per_user: 0,
        validity_days: 30,
        is_claim_only: false,
        is_active: true,
        _method: 'post',
    });

    // --- WATCHERS ---
    watch(show, (newVal) => {
        if (newVal) {
            const existing = initialData();
            if (isEdit() && existing) {
                const data = existing;
                form.id = data.id;
                form.name = data.name;
                form.description = data.description ?? '';
                form.points_required = data.points_required;
                form.type = data.type;
                form.value = Number(data.value ?? 0);
                form.min_spend = Number(data.min_spend ?? 0);
                form.stock = data.stock;
                form.max_per_user = data.max_per_user ?? 0;
                form.validity_days = data.validity_days ?? 30;
                form.is_claim_only = !!data.is_claim_only;
                form.is_active = !!data.is_active;
                form.image_preview_url = data.image
                    ? `/storage/${data.image}`
                    : null;
                form._method = 'put';
            } else {
                form.reset();
                form.image_preview_url = null;
                form._method = 'post';
                form.points_required = 100;
                form.stock = 100;
                form.validity_days = 30;
            }
        }
    });

    const handleImageUpload = (e: Event) => {
        const file = (e.target as HTMLInputElement).files?.[0];
        if (file) {
            form.image = file;
            form.image_preview_url = URL.createObjectURL(file);
        } else {
            form.image = null;
            form.image_preview_url = null;
        }
    };

    const submit = () => {
        const url = isEdit()
            ? route('admin.rewards.update', form.id ?? 0)
            : route('admin.rewards.store');

        form.post(url, {
            forceFormData: true,
            onSuccess: () => {
                onClose();
                form.reset();
                Swal.fire({
                    icon: 'success',
                    title: 'Tersimpan',
                    text: 'Data reward berhasil diperbarui.',
                    confirmButtonText: 'Mengerti',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton:
                            'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                        cancelButton:
                            'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                    },
                });
            },
            onError: (errors) => {
                console.error(errors);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal menyimpan',
                    text: 'Periksa kembali isian formulirnya.',
                    confirmButtonText: 'Mengerti',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton:
                            'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                        cancelButton:
                            'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                    },
                });
            },
        });
    };

    return {
        form,
        handleImageUpload,
        submit,
    };
}
