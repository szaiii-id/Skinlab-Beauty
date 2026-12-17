import type {
    AdminProductEdit,
    AdminProductFormData,
    AdminVariantForm,
} from '@/lib/catalog-types';
import { router, useForm, type InertiaForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { onMounted, ref } from 'vue';

export type AdminProductForm = InertiaForm<AdminProductFormData>;

/**
 * All state and actions for the admin product create/edit
 * page (pages/Admin/Product/Create.vue): form initialization
 * (including volume value/unit splitting for edit mode),
 * thumbnail and variant-image previews, variant row
 * add/remove, and submit with forceFormData.
 * Extracted verbatim from the page component.
 */
export const UNIT_OPTIONS = ['ml', 'gram', 'pcs', 'pack', 'set', 'sheet'];

export function useProductForm(product: AdminProductEdit | null) {
    // --- STATE ---
    const isEditing = !!product;
    const thumbnailPreview = ref<string | null>(null);

    // Helper untuk memecah "50ml" menjadi { val: 50, unit: 'ml' }
    const parseVolume = (volumeStr: string) => {
        if (!volumeStr) return { val: '', unit: 'ml' };

        // Regex untuk memisahkan angka dan huruf
        const match = volumeStr.match(/^(\d+)\s*([a-zA-Z]+)$/);
        if (match) {
            return { val: match[1], unit: match[2].toLowerCase() }; // Contoh: {val: "50", unit: "ml"}
        }
        // Jika format tidak standar, anggap sbg value saja, unit default ml
        return { val: volumeStr, unit: 'ml' };
    };

    // Form Initialization
    const form = useForm<{
        _method: string;
        id: number | null;
        name: string;
        description: string;
        brand_id: number | string;
        category_id: number | string;
        suitability_tags: string[];
        thumbnail: File | null;
        variants: AdminVariantForm[];
    }>({
        _method: isEditing ? 'put' : 'post',
        id: product?.id || null,
        name: product?.name || '',
        description: product?.description || '',
        brand_id: product?.brand_id || '',
        category_id: product?.category_id || '',
        suitability_tags: product?.suitability_tags || ([] as string[]),
        thumbnail: null as File | null,

        variants: product?.variants?.length
            ? product.variants.map((v) => {
                  const parsed = parseVolume(v.volume ?? '');
                  return {
                      ...v,
                      volume: v.volume ?? '',
                      image_file: null,
                      preview: v.image_url,
                      // Field Khusus UI (Pisah Angka & Satuan)
                      volume_val: parsed.val,
                      volume_unit: parsed.unit,
                  };
              })
            : [
                  {
                      volume: '',
                      price: '',
                      stock: '',
                      sku: '',
                      image_file: null,
                      preview: null,
                      // Default UI State
                      volume_val: '',
                      volume_unit: 'ml',
                  },
              ],
    });

    onMounted(() => {
        if (isEditing && product.thumbnail) {
            thumbnailPreview.value = product.thumbnail;
        }
    });

    // --- METHODS ---
    const handleThumbnailChange = (event: Event) => {
        const file = (event.target as HTMLInputElement).files?.[0];
        if (file) {
            form.thumbnail = file;
            thumbnailPreview.value = URL.createObjectURL(file);
        }
    };

    const handleVariantImage = (index: number, event: Event) => {
        const file = (event.target as HTMLInputElement).files?.[0];
        if (file) {
            form.variants[index].image_file = file;
            form.variants[index].preview = URL.createObjectURL(file);
        }
    };

    const addVariant = () => {
        form.variants.push({
            volume: '',
            price: '',
            stock: '',
            sku: '',
            image_file: null,
            preview: null,
            volume_val: '',
            volume_unit: 'ml', // Default unit
        });
    };

    const removeVariant = (index: number) => {
        if (form.variants.length > 1) form.variants.splice(index, 1);
        else
            Swal.fire({
                icon: 'warning',
                title: 'Varian belum lengkap',
                text: 'Tambahkan minimal 1 varian produk.',
                confirmButtonText: 'Mengerti',
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton:
                        'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                    cancelButton:
                        'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                },
            });
    };

    const submit = () => {
        // SEBELUM SUBMIT: GABUNGKAN VAL + UNIT JADI STRING "50ml"
        form.variants.forEach((v) => {
            if (v.volume_val) {
                v.volume = `${v.volume_val}${v.volume_unit}`;
            }
        });

        const routeName: string = isEditing
            ? 'admin.products.update'
            : 'admin.products.store';
        const routeParams = isEditing ? (form.id ?? undefined) : undefined;

        form.post(route(routeName, routeParams), {
            forceFormData: true,
            onSuccess: () => {
                Swal.fire({
                    icon: 'success',
                    title: isEditing ? 'Diperbarui' : 'Diterbitkan',
                    confirmButtonText: 'Mengerti',
                    timer: 2000,
                });
                router.visit(route('admin.products.index'));
            },
            onError: (errors) => {
                console.error(errors);
                Swal.fire({
                    icon: 'error',
                    title: 'Periksa formulir',
                    text: 'Perbaiki kolom yang ditandai error lalu coba lagi.',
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
        isEditing,
        thumbnailPreview,
        form,
        handleThumbnailChange,
        handleVariantImage,
        addVariant,
        removeVariant,
        submit,
    };
}
