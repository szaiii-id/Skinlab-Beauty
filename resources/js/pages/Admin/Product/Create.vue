<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue';
import type {
    AdminProductEdit,
    AdminVariantForm,
    CatalogBrandRef,
    CatalogCategoryRef,
} from '@/lib/catalog-types';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { onMounted, ref } from 'vue';

// --- PROPS ---
const props = withDefaults(
    defineProps<{
        brands?: CatalogBrandRef[];
        categories?: CatalogCategoryRef[];
        skinTypes?: string[];
        skinConcerns?: string[];
        product?: AdminProductEdit | null;
    }>(),
    {
        brands: () => [],
        categories: () => [],
        skinTypes: () => [],
        skinConcerns: () => [],
        product: null,
    },
);

// --- CONSTANTS ---
const UNIT_OPTIONS = ['ml', 'gram', 'pcs', 'pack', 'set', 'sheet'];

// --- STATE ---
const isEditing = !!props.product;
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
    id: props.product?.id || null,
    name: props.product?.name || '',
    description: props.product?.description || '',
    brand_id: props.product?.brand_id || '',
    category_id: props.product?.category_id || '',
    suitability_tags: props.product?.suitability_tags || ([] as string[]),
    thumbnail: null as File | null,

    variants: props.product?.variants?.length
        ? props.product.variants.map((v) => {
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
    if (isEditing && props.product.thumbnail) {
        thumbnailPreview.value = props.product.thumbnail;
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
            text: 'Min 1 variant required.',
            confirmButtonColor: '#4c7a5b',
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
                title: isEditing ? 'Updated!' : 'Published!',
                confirmButtonColor: '#4c7a5b',
                timer: 2000,
            });
            router.visit(route('admin.products.index'));
        },
        onError: (errors) => {
            console.error(errors);
            Swal.fire({
                icon: 'error',
                title: 'Check Form',
                text: 'Please fix validation errors.',
                confirmButtonColor: '#4c7a5b',
            });
        },
    });
};
</script>

<template>
    <Head :title="isEditing ? 'Edit Product' : 'Create Product'" />

    <AdminLayout>
        <div
            class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <h1
                    class="text-3xl font-extrabold tracking-tight text-gray-900"
                >
                    {{ isEditing ? 'Edit Product' : 'Add Product' }}
                </h1>
                <p class="mt-1 text-sm font-medium text-gray-600">
                    Create a new product card for your catalog.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <Link
                    :href="route('admin.products.index')"
                    class="rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-bold text-gray-700 transition-all hover:bg-gray-50"
                >
                    Cancel
                </Link>
                <button
                    @click="submit"
                    :disabled="form.processing"
                    class="flex items-center gap-2 rounded-xl bg-brand-600 px-6 py-2.5 text-sm font-bold text-white shadow-lg shadow-brand-100 transition-all hover:-translate-y-0.5 hover:shadow-brand-100"
                >
                    <svg
                        v-if="form.processing"
                        class="h-4 w-4 animate-spin text-white"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                    >
                        <circle
                            class="opacity-25"
                            cx="12"
                            cy="12"
                            r="10"
                            stroke="currentColor"
                            stroke-width="4"
                        ></circle>
                        <path
                            class="opacity-75"
                            fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                        ></path>
                    </svg>
                    {{ form.processing ? 'Saving...' : 'Save Product' }}
                </button>
            </div>
        </div>

        <form @submit.prevent="submit" class="space-y-8 pb-10">
            <div
                class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm"
            >
                <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-4">
                    <h3
                        class="text-sm font-bold tracking-wide text-gray-900 uppercase"
                    >
                        General Information
                    </h3>
                </div>
                <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">
                    <div class="md:col-span-1">
                        <label
                            class="mb-2 block text-sm font-bold text-gray-700"
                            >Product Name</label
                        >
                        <input
                            v-model="form.name"
                            type="text"
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 font-medium text-gray-900 transition-all placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-none"
                            placeholder="e.g. 5% Niacinamide Barrier Serum"
                        />
                        <p
                            v-if="form.errors.name"
                            class="mt-1 text-xs font-medium text-red-500"
                        >
                            {{ form.errors.name }}
                        </p>
                    </div>
                    <div class="md:col-span-2">
                        <label
                            class="mb-2 block text-sm font-bold text-gray-700"
                            >Description</label
                        >
                        <textarea
                            v-model="form.description"
                            rows="3"
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 font-medium text-gray-900 transition-all placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-none"
                            placeholder="Describe the product benefits..."
                        ></textarea>
                        <p
                            v-if="form.errors.description"
                            class="mt-1 text-xs font-medium text-red-500"
                        >
                            {{ form.errors.description }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid h-full grid-cols-1 gap-6 md:grid-cols-3">
                <div
                    class="flex h-full flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm"
                >
                    <div
                        class="border-b border-gray-100 bg-gray-50/50 px-6 py-4"
                    >
                        <h3
                            class="text-xs font-extrabold tracking-wide text-gray-500 uppercase"
                        >
                            1. Organization
                        </h3>
                    </div>
                    <div class="flex-1 space-y-5 p-6">
                        <div>
                            <label
                                class="mb-1.5 block text-xs font-bold text-gray-700"
                                >Brand</label
                            >
                            <select
                                v-model="form.brand_id"
                                class="w-full cursor-pointer rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-900 shadow-sm transition-all hover:border-brand-600 focus:ring-2 focus:ring-brand-600"
                            >
                                <option value="" disabled>Select Brand</option>
                                <option
                                    v-for="brand in brands"
                                    :key="brand.id"
                                    :value="brand.id"
                                >
                                    {{ brand.name }}
                                </option>
                            </select>
                            <p
                                v-if="form.errors.brand_id"
                                class="mt-1 text-[10px] font-bold text-red-500"
                            >
                                {{ form.errors.brand_id }}
                            </p>
                        </div>
                        <div>
                            <label
                                class="mb-1.5 block text-xs font-bold text-gray-700"
                                >Category</label
                            >
                            <select
                                v-model="form.category_id"
                                class="w-full cursor-pointer rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-900 shadow-sm transition-all hover:border-brand-600 focus:ring-2 focus:ring-brand-600"
                            >
                                <option value="" disabled>
                                    Select Category
                                </option>
                                <option
                                    v-for="cat in categories"
                                    :key="cat.id"
                                    :value="cat.id"
                                >
                                    {{ cat.name }}
                                </option>
                            </select>
                            <p
                                v-if="form.errors.category_id"
                                class="mt-1 text-[10px] font-bold text-red-500"
                            >
                                {{ form.errors.category_id }}
                            </p>
                        </div>
                    </div>
                </div>

                <div
                    class="flex h-full flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm"
                >
                    <div
                        class="border-b border-gray-100 bg-gray-50/50 px-6 py-4"
                    >
                        <h3
                            class="text-xs font-extrabold tracking-wide text-gray-500 uppercase"
                        >
                            2. Main Image
                        </h3>
                    </div>
                    <div class="flex flex-1 flex-col justify-center p-6">
                        <div
                            class="group relative flex aspect-[4/3] w-full cursor-pointer flex-col items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50 transition-all hover:border-brand-600 hover:bg-brand-50/30"
                        >
                            <img
                                v-if="thumbnailPreview"
                                :src="thumbnailPreview"
                                class="absolute inset-0 h-full w-full rounded-2xl object-cover"
                            />
                            <div v-else class="p-6 text-center">
                                <div
                                    class="mb-3 inline-block rounded-full border border-gray-100 bg-white p-3 shadow-sm transition-transform group-hover:scale-110"
                                >
                                    <svg
                                        class="h-8 w-8 text-brand-600"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.5"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                                        ></path>
                                    </svg>
                                </div>
                                <p
                                    class="text-xs font-extrabold tracking-wide text-gray-700 uppercase"
                                >
                                    Upload Cover
                                </p>
                                <p class="mt-1 text-[10px] text-gray-400">
                                    Max 2MB (PNG/JPG)
                                </p>
                            </div>
                            <input
                                type="file"
                                class="absolute inset-0 cursor-pointer opacity-0"
                                @change="handleThumbnailChange"
                                accept="image/*"
                            />
                        </div>
                        <p
                            v-if="form.errors.thumbnail"
                            class="mt-2 text-center text-[10px] font-bold text-red-500"
                        >
                            {{ form.errors.thumbnail }}
                        </p>
                    </div>
                </div>

                <div
                    class="flex h-full flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm"
                >
                    <div
                        class="border-b border-gray-100 bg-gray-50/50 px-6 py-4"
                    >
                        <h3
                            class="text-xs font-extrabold tracking-wide text-gray-500 uppercase"
                        >
                            3. Suitability Tags
                        </h3>
                    </div>
                    <div
                        class="custom-scrollbar flex-1 space-y-6 overflow-y-auto p-6"
                    >
                        <div>
                            <p
                                class="mb-3 text-[10px] font-bold tracking-wider text-gray-400 uppercase"
                            >
                                Skin Type
                            </p>
                            <div class="flex flex-wrap gap-2.5">
                                <label
                                    v-for="type in skinTypes"
                                    :key="type"
                                    class="group cursor-pointer select-none"
                                >
                                    <input
                                        type="checkbox"
                                        v-model="form.suitability_tags"
                                        :value="type"
                                        class="hidden"
                                    />
                                    <span
                                        :class="[
                                            'inline-block rounded-xl border px-4 py-2 text-xs font-bold shadow-sm transition-all duration-200',
                                            form.suitability_tags.includes(type)
                                                ? 'scale-105 transform border-brand-600 bg-brand-600 text-white shadow-brand-100'
                                                : 'border-gray-200 bg-white text-gray-600 hover:border-brand-600 hover:text-brand-700',
                                        ]"
                                    >
                                        {{ type }}
                                    </span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <p
                                class="mb-3 text-[10px] font-bold tracking-wider text-gray-400 uppercase"
                            >
                                Concerns
                            </p>
                            <div class="flex flex-wrap gap-2.5">
                                <label
                                    v-for="concern in skinConcerns"
                                    :key="concern"
                                    class="group cursor-pointer select-none"
                                >
                                    <input
                                        type="checkbox"
                                        v-model="form.suitability_tags"
                                        :value="concern"
                                        class="hidden"
                                    />
                                    <span
                                        :class="[
                                            'inline-block rounded-xl border px-4 py-2 text-xs font-bold shadow-sm transition-all duration-200',
                                            form.suitability_tags.includes(
                                                concern,
                                            )
                                                ? 'scale-105 transform border-brand-600 bg-brand-600 text-white shadow-brand-100'
                                                : 'border-gray-200 bg-white text-gray-600 hover:border-brand-600 hover:text-brand-700',
                                        ]"
                                    >
                                        {{ concern }}
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div
                class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm"
            >
                <div
                    class="flex items-center justify-between border-b border-gray-100 bg-gray-50/50 px-6 py-4"
                >
                    <div>
                        <h3
                            class="text-sm font-bold tracking-wide text-gray-900 uppercase"
                        >
                            Product Variants
                        </h3>
                        <p class="mt-0.5 text-[10px] text-gray-500">
                            Add sizes, prices, and stock levels.
                        </p>
                    </div>
                    <button
                        type="button"
                        @click="addVariant"
                        class="rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-bold text-white shadow-sm shadow-brand-100 transition-colors hover:bg-brand-700"
                    >
                        + Add Row
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table
                        class="w-full min-w-[800px] border-collapse text-left"
                    >
                        <thead>
                            <tr
                                class="border-b border-gray-200 bg-gray-50 text-xs font-extrabold tracking-wider text-gray-500 uppercase"
                            >
                                <th class="w-16 px-4 py-3 text-center">
                                    Image
                                </th>
                                <th class="w-48 px-4 py-3">
                                    Size / Volume
                                    <span class="text-red-500">*</span>
                                </th>
                                <th class="px-4 py-3">
                                    Price (Rp)
                                    <span class="text-red-500">*</span>
                                </th>
                                <th class="w-28 px-4 py-3">
                                    Stock <span class="text-red-500">*</span>
                                </th>
                                <th class="px-4 py-3">SKU Code</th>
                                <th class="w-10 px-2 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr
                                v-for="(variant, index) in form.variants"
                                :key="index"
                                class="group transition-colors hover:bg-brand-50/10"
                            >
                                <td class="px-4 py-3 text-center align-middle">
                                    <div
                                        class="group/img relative mx-auto h-10 w-10 cursor-pointer overflow-hidden rounded-lg border border-gray-200 bg-gray-100 transition-colors hover:border-brand-600"
                                    >
                                        <img
                                            v-if="variant.preview"
                                            :src="variant.preview"
                                            class="h-full w-full object-cover"
                                        />
                                        <div
                                            v-else
                                            class="flex h-full w-full items-center justify-center text-gray-300 group-hover/img:text-brand-600"
                                        >
                                            <svg
                                                class="h-5 w-5"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                                                ></path>
                                            </svg>
                                        </div>
                                        <input
                                            type="file"
                                            class="absolute inset-0 cursor-pointer opacity-0"
                                            @change="
                                                (e) =>
                                                    handleVariantImage(index, e)
                                            "
                                            accept="image/*"
                                            title="Change Image"
                                        />
                                    </div>
                                </td>

                                <td class="px-4 py-3 align-middle">
                                    <div
                                        class="flex h-10 w-full overflow-hidden rounded-lg border border-gray-300 shadow-sm transition-all focus-within:border-brand-600 focus-within:ring-2 focus-within:ring-brand-600"
                                    >
                                        <input
                                            v-model="variant.volume_val"
                                            type="text"
                                            class="h-full w-full border-none px-2 text-center text-sm font-bold text-gray-900 placeholder:font-normal focus:ring-0"
                                            placeholder="0"
                                        />
                                        <div
                                            class="h-full w-px bg-gray-300"
                                        ></div>
                                        <div
                                            class="relative h-full bg-gray-100 transition-colors hover:bg-gray-200"
                                        >
                                            <select
                                                v-model="variant.volume_unit"
                                                class="block h-full w-[60px] cursor-pointer appearance-none truncate border-none bg-transparent pr-4 pl-1 text-center text-xs font-bold text-gray-700 focus:ring-0"
                                            >
                                                <option
                                                    v-for="opt in UNIT_OPTIONS"
                                                    :key="opt"
                                                    :value="opt"
                                                >
                                                    {{ opt }}
                                                </option>
                                            </select>
                                            <div
                                                class="pointer-events-none absolute inset-y-0 right-0.5 flex items-center px-1 text-gray-500"
                                            >
                                                <svg
                                                    class="h-3 w-3"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    viewBox="0 0 24 24"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 9l-7 7-7-7"
                                                    ></path>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                    <p
                                        v-if="
                                            form.errors[
                                                `variants.${index}.volume`
                                            ]
                                        "
                                        class="mt-1 text-[10px] font-bold text-red-500"
                                    >
                                        Required
                                    </p>
                                </td>

                                <td class="px-4 py-3 align-middle">
                                    <input
                                        v-model="variant.price"
                                        type="number"
                                        class="h-10 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm font-medium text-gray-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-600"
                                        placeholder="0"
                                    />
                                </td>

                                <td class="px-4 py-3 align-middle">
                                    <input
                                        v-model="variant.stock"
                                        type="number"
                                        class="h-10 w-24 rounded-lg border border-gray-300 bg-white px-3 text-sm font-medium text-gray-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-600"
                                        placeholder="0"
                                    />
                                </td>

                                <td class="px-4 py-3 align-middle">
                                    <input
                                        v-model="variant.sku"
                                        type="text"
                                        class="h-10 w-full rounded-lg border border-gray-300 bg-gray-50 px-3 font-mono text-xs text-gray-500 transition-colors focus:border-brand-600 focus:bg-white focus:ring-1 focus:ring-brand-600"
                                        placeholder="Auto-generated"
                                    />
                                </td>

                                <td class="px-2 py-3 text-center align-middle">
                                    <button
                                        v-if="form.variants.length > 1"
                                        type="button"
                                        @click="removeVariant(index)"
                                        class="rounded-md p-2 text-gray-300 transition-colors hover:text-red-500"
                                    >
                                        <svg
                                            class="h-5 w-5"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                                            ></path>
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div
                    v-if="form.variants.length === 0"
                    class="p-8 text-center text-sm text-gray-400"
                >
                    No variants added. Click "+ Add Row" to start.
                </div>
            </div>
        </form>
    </AdminLayout>
</template>
