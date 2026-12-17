import type { CatalogProduct } from '@/lib/catalog-types';
import type { AdminSkinProfile } from '@/lib/skin-types';
import { useForm, type InertiaForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { computed, ref } from 'vue';

export interface SkinRecommendationFormData {
    product_id: number | string;
    message: string;
}

export type SkinRecommendationForm = InertiaForm<SkinRecommendationFormData>;

/**
 * State and actions for the admin skin-analysis detail page
 * (pages/Admin/SkinAnalysis/Show.vue): gift-voucher target,
 * product search/selection for the prescription form, and
 * recommendation submission. Extracted verbatim from the page.
 */
export function useSkinAnalysisShow(
    profile: AdminSkinProfile,
    products: CatalogProduct[],
) {
    const showGiftModal = ref(false);

    // Convert single user ID to Set (Required by GiftVoucherModal)
    const targetUserSet = computed(() => new Set([profile.user.id]));

    // --- 1. LOGIC PRODUCT SEARCH ---
    const isDropdownOpen = ref(false);
    const productSearch = ref('');
    const selectedProductDisplay = ref<CatalogProduct | null>(null);

    const filteredProducts = computed(() => {
        if (!productSearch.value) return products;
        return products.filter((p) =>
            p.name.toLowerCase().includes(productSearch.value.toLowerCase()),
        );
    });

    const selectProduct = (product: CatalogProduct) => {
        form.product_id = product.id;
        selectedProductDisplay.value = product;
        isDropdownOpen.value = false;
    };

    // --- 2. FORM SUBMISSION ---
    const form = useForm<{ product_id: number | string; message: string }>({
        product_id: '',
        message: '',
    });

    const submitRecommendation = () => {
        if (!form.product_id) {
            Swal.fire({
                icon: 'warning',
                title: 'Produk belum dipilih',
                text: 'Pilih produk yang akan direkomendasikan.',
                confirmButtonText: 'Mengerti',
            });
            return;
        }

        form.post(route('admin.skin-analysis.recommend', profile.id), {
            onSuccess: () => {
                form.reset();
                selectedProductDisplay.value = null;
                Swal.fire({
                    title: 'Terkirim',
                    text: 'Rekomendasi produk berhasil dikirim ke pelanggan.',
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
            onError: () => {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal mengirim',
                    text: 'Terjadi kesalahan. Coba lagi sebentar.',
                    confirmButtonText: 'Mengerti',
                });
            },
        });
    };

    const formatDate = (date: string) =>
        new Date(date).toLocaleDateString('en-GB', {
            day: 'numeric',
            month: 'long',
            year: 'numeric',
        });

    return {
        showGiftModal,
        targetUserSet,
        isDropdownOpen,
        productSearch,
        selectedProductDisplay,
        filteredProducts,
        selectProduct,
        form,
        submitRecommendation,
        formatDate,
    };
}
