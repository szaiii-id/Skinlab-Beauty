import type {
    AvailableBannerVariant,
    BannerCampaignFormData,
    BannerRow,
    BannerVariantForm,
} from '@/lib/admin-types';
import { router, useForm, type InertiaForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { computed, ref } from 'vue';

export type BannerCampaignForm = InertiaForm<BannerCampaignFormData>;

/**
 * All state and actions for the admin promo-banner page
 * (pages/Admin/Banner/Index.vue): campaign form (create/edit),
 * client validation, image preview, variant discount picker,
 * submit/delete/toggle. Extracted verbatim from the page.
 */
export function useBannerCampaigns(
    getAvailableVariants: () => AvailableBannerVariant[],
) {
    const showModal = ref(false);
    const isEditing = ref(false);
    const previewUrl = ref<string | null>(null);
    const search = ref('');

    // State Validasi Manual
    const clientErrors = ref({
        title: '',
        subtitle: '',
        image: '',
        start_date: '',
        end_date: '',
        products: '', // Validasi baru untuk produk
    });

    // Helper: Get Local Datetime String for Input (YYYY-MM-DDTHH:mm)
    const getCurrentDateTime = () => {
        const now = new Date();
        now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
        return now.toISOString().slice(0, 16);
    };

    // Form
    const form = useForm({
        id: null as number | null,
        title: '',
        subtitle: '',
        start_date: '',
        end_date: '',
        image: null as File | null,
        products: [] as number[],
        // Varian lengkap untuk menyimpan nilai diskon
        variants: [] as BannerVariantForm[],
        _method: 'post',
    });

    // Computed: Filter Varian
    const filteredVariants = computed(() => {
        if (!search.value) return getAvailableVariants();
        return getAvailableVariants().filter((v: AvailableBannerVariant) =>
            v.full_name.toLowerCase().includes(search.value.toLowerCase()),
        );
    });

    // --- HELPER FUNCTIONS ---

    const isSelected = (id: number) => {
        return form.variants.some((v) => v.id === id);
    };

    const getVariantForm = (id: number): BannerVariantForm => {
        // Callers guard with isSelected()/v-if; the find result is present there.
        return form.variants.find((v) => v.id === id) as BannerVariantForm;
    };

    const toggleVariant = (id: number) => {
        const idx = form.variants.findIndex((v) => v.id === id);
        if (idx === -1) {
            // Add (Default diskon 0%)
            form.variants.push({
                id: id,
                discount_type: 'percent',
                discount_value: 0,
            });
        } else {
            // Remove
            form.variants.splice(idx, 1);
        }
    };

    // --- VALIDATION ---
    const validateForm = () => {
        let isValid = true;
        // Reset errors
        clientErrors.value = {
            title: '',
            subtitle: '',
            image: '',
            start_date: '',
            end_date: '',
            products: '',
        };

        if (!form.title) {
            clientErrors.value.title = 'Campaign title is required.';
            isValid = false;
        }

        if (!form.subtitle) {
            clientErrors.value.subtitle = 'Subtitle is required.';
            isValid = false;
        }

        // Validasi Gambar: Wajib ada preview (Entah dari upload baru atau data lama)
        if (!previewUrl.value) {
            clientErrors.value.image = 'Cover image is required.';
            isValid = false;
        }

        if (!form.start_date) {
            clientErrors.value.start_date = 'Start date is required.';
            isValid = false;
        }

        if (!form.end_date) {
            clientErrors.value.end_date = 'End date is required.';
            isValid = false;
        }

        // Validasi End Date harus setelah Start Date (jika diisi)
        if (
            form.end_date &&
            form.start_date &&
            new Date(form.end_date) <= new Date(form.start_date)
        ) {
            clientErrors.value.end_date = 'End date must be after start date.';
            isValid = false;
        }

        // Validasi Minimal 1 Produk Terpilih
        if (form.variants.length === 0) {
            clientErrors.value.products =
                'Please select at least one product variant for this campaign.';
            isValid = false;
        }

        return isValid;
    };

    // --- CRUD METHODS ---

    // --- CRUD METHODS ---

    const openModal = (banner: BannerRow | null = null) => {
        form.clearErrors();
        clientErrors.value = {
            title: '',
            subtitle: '',
            image: '',
            start_date: '',
            end_date: '',
            products: '',
        };

        // Reset bawaan Inertia
        form.reset();
        search.value = '';

        if (banner) {
            // --- MODE EDIT ---
            isEditing.value = true;
            form.id = banner.id;
            form.title = banner.title;
            form.subtitle = banner.subtitle ?? '';
            form.start_date = banner.start_date
                ? new Date(banner.start_date).toISOString().slice(0, 16)
                : '';
            form.end_date = banner.end_date
                ? new Date(banner.end_date).toISOString().slice(0, 16)
                : '';
            previewUrl.value = banner.image ?? null;

            form.variants = [];
            const selectedVariants = banner.selected_variants;
            if (selectedVariants) {
                Object.entries(selectedVariants).forEach(([key, data]) => {
                    const id = parseInt(key);
                    form.variants.push({
                        id: id,
                        discount_type: data.discount_type,
                        discount_value: data.discount_value,
                    });
                });
            }

            form._method = 'put';
        } else {
            // --- MODE CREATE ---
            isEditing.value = false;
            form.id = null;

            // FIX: Paksa kosongkan manual agar form benar-benar bersih
            form.title = '';
            form.subtitle = '';

            const now = getCurrentDateTime();
            form.start_date = now;
            form.end_date = '';

            previewUrl.value = null;
            form._method = 'post';
            form.variants = [];
        }
        showModal.value = true;
    };

    const handleImage = (e: Event) => {
        const file = (e.target as HTMLInputElement).files?.[0];
        if (file) {
            form.image = file;
            previewUrl.value = URL.createObjectURL(file);
        }
    };

    const submit = () => {
        // 1. Jalankan Validasi Client
        if (!validateForm()) {
            Swal.fire({
                icon: 'error',
                title: 'Formulir belum lengkap',
                text: 'Isi semua kolom yang wajib diisi.',
                confirmButtonText: 'Mengerti',
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton:
                        'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                    cancelButton:
                        'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                },
            });
            return;
        }

        const url = isEditing.value
            ? route('admin.banners.update', form.id ?? '')
            : route('admin.banners.store');
        form.post(url, {
            forceFormData: true,
            onSuccess: () => {
                showModal.value = false;
                Swal.fire({
                    title: 'Berhasil',
                    text: 'Banner berhasil disimpan!',
                    icon: 'success',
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
            onError: (err) => {
                console.error(err);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal menyimpan',
                    text: 'Periksa kembali isian formulirnya.',
                    confirmButtonText: 'Mengerti',
                });
            },
        });
    };

    const deleteBanner = (id: number) => {
        Swal.fire({
            title: 'Hapus banner?',
            icon: 'warning',
            showCancelButton: true,
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-2xl',
                confirmButton:
                    'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                cancelButton:
                    'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
            },
            confirmButtonText: 'Ya, hapus',
        }).then((r) => {
            if (r.isConfirmed)
                router.delete(route('admin.banners.destroy', id));
        });
    };

    const toggleActive = (id: number) => {
        router.post(
            route('admin.banners.toggle', id),
            {},
            { preserveScroll: true },
        );
    };

    return {
        showModal,
        isEditing,
        previewUrl,
        search,
        clientErrors,
        form,
        filteredVariants,
        isSelected,
        getVariantForm,
        toggleVariant,
        openModal,
        handleImage,
        submit,
        deleteBanner,
        toggleActive,
    };
}
