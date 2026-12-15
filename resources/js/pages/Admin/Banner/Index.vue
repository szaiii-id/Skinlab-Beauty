<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue';
import type {
    AvailableBannerVariant,
    BannerRow,
    BannerVariantForm,
} from '@/lib/admin-types';
import type { Paginator } from '@/lib/catalog-types';
import { formatIDR } from '@/lib/format';
import { Head, router, useForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { computed, ref } from 'vue';

// Props
const props = withDefaults(
    defineProps<{
        banners: Paginator<BannerRow>;
        availableVariants?: AvailableBannerVariant[];
    }>(),
    { availableVariants: () => [] },
);

// State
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
    if (!search.value) return props.availableVariants;
    return props.availableVariants.filter((v: AvailableBannerVariant) =>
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
            title: 'Validation Error',
            text: 'Please fill in all required fields.',
            confirmButtonColor: '#4c7a5b',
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
                title: 'Success',
                text: 'Campaign saved!',
                icon: 'success',
                confirmButtonColor: '#4c7a5b',
            });
        },
        onError: (err) => {
            console.error(err);
            Swal.fire('Error', 'Check form inputs', 'error');
        },
    });
};

const deleteBanner = (id: number) => {
    Swal.fire({
        title: 'Delete?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#4c7a5b',
        confirmButtonText: 'Yes',
    }).then((r) => {
        if (r.isConfirmed) router.delete(route('admin.banners.destroy', id));
    });
};

const toggleActive = (id: number) => {
    router.post(
        route('admin.banners.toggle', id),
        {},
        { preserveScroll: true },
    );
};
</script>

<template>
    <Head title="Promo Campaigns" />

    <AdminLayout>
        <!-- HEADER -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1
                    class="text-2xl font-extrabold tracking-tight text-gray-900"
                >
                    Promo Campaigns
                </h1>
                <p class="mt-1 text-sm font-medium text-gray-600">
                    Manage banners and variant discounts.
                </p>
            </div>
            <button
                @click="openModal()"
                class="flex items-center gap-2 rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition-all hover:shadow-md"
            >
                + New Campaign
            </button>
        </div>

        <!-- GRID CARD -->
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            <div
                v-for="banner in banners.data"
                :key="banner.id"
                class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition-all duration-300 hover:shadow-lg"
            >
                <div class="relative aspect-[21/9] bg-gray-100">
                    <img
                        :src="banner.image ?? undefined"
                        class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
                    />

                    <!-- STATUS BADGES -->
                    <div class="absolute top-3 left-3 z-10 flex gap-2">
                        <span
                            v-if="!banner.is_active"
                            class="rounded-lg bg-gray-900/90 px-2.5 py-1 text-[10px] font-extrabold text-white uppercase shadow-sm backdrop-blur-md"
                            >Disabled</span
                        >
                        <span
                            v-else-if="banner.status_label === 'LIVE NOW'"
                            class="animate-pulse rounded-lg bg-gradient-to-r from-green-500 to-emerald-600 px-2.5 py-1 text-[10px] font-extrabold text-white uppercase shadow-sm"
                            >Live</span
                        >
                        <span
                            v-else-if="banner.status_label === 'EXPIRED'"
                            class="rounded-lg bg-brand-600/90 px-2.5 py-1 text-[10px] font-extrabold text-white uppercase shadow-sm backdrop-blur-md"
                            >Expired</span
                        >
                        <span
                            v-else
                            class="rounded-lg bg-amber-500/90 px-2.5 py-1 text-[10px] font-extrabold text-white uppercase shadow-sm backdrop-blur-md"
                            >Upcoming</span
                        >
                    </div>

                    <!-- HOVER ACTIONS -->
                    <div
                        class="absolute inset-0 z-20 flex items-center justify-center gap-3 bg-black/40 opacity-0 backdrop-blur-[2px] transition-opacity group-hover:opacity-100"
                    >
                        <button
                            @click="openModal(banner)"
                            class="rounded-full bg-white p-2.5 text-gray-800 shadow-lg transition-all hover:scale-110 hover:text-brand-700"
                            title="Edit"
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
                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"
                                ></path>
                            </svg>
                        </button>
                        <button
                            @click="deleteBanner(banner.id)"
                            class="rounded-full bg-white p-2.5 text-gray-800 shadow-lg transition-all hover:scale-110 hover:text-brand-700"
                            title="Delete"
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
                    </div>
                </div>

                <div class="p-5">
                    <div class="mb-3 flex items-start justify-between">
                        <div class="overflow-hidden pr-4">
                            <h3
                                class="truncate text-base font-bold text-gray-900"
                            >
                                {{ banner.title }}
                            </h3>
                            <p
                                class="mt-1 truncate text-xs font-medium text-gray-600"
                            >
                                {{ banner.subtitle || 'No subtitle provided' }}
                            </p>
                        </div>
                        <button
                            @click="toggleActive(banner.id)"
                            :class="
                                banner.is_active
                                    ? 'bg-brand-600'
                                    : 'bg-gray-300'
                            "
                            class="relative h-6 w-11 shrink-0 cursor-pointer rounded-full transition-colors duration-300 focus:outline-none"
                        >
                            <span
                                :class="
                                    banner.is_active
                                        ? 'translate-x-5'
                                        : 'translate-x-1'
                                "
                                class="absolute top-1 left-0 h-4 w-4 rounded-full bg-white shadow-sm transition-transform duration-300"
                            ></span>
                        </button>
                    </div>

                    <div
                        class="flex items-center justify-between border-t border-gray-100 pt-3 text-[11px]"
                    >
                        <div
                            class="flex items-center gap-1.5 font-bold text-gray-500"
                        >
                            <svg
                                class="h-3.5 w-3.5 text-brand-600"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                                ></path>
                            </svg>
                            <span
                                :class="{
                                    'text-green-600':
                                        banner.status_label === 'LIVE NOW',
                                    'text-red-500':
                                        banner.status_label === 'EXPIRED',
                                }"
                                >{{ banner.status_label }}</span
                            >
                        </div>

                        <div
                            class="flex items-center gap-1.5 rounded-md border border-brand-100 bg-brand-50 px-2.5 py-1 font-extrabold text-brand-700"
                        >
                            <svg
                                class="h-3.5 w-3.5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"
                                ></path>
                            </svg>
                            {{ banner.variants ? banner.variants.length : 0 }}
                            Items
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL -->
        <div
            v-if="showModal"
            class="fixed inset-0 z-50 flex items-center justify-center px-4"
        >
            <div
                @click="showModal = false"
                class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"
            ></div>

            <form
                @submit.prevent="submit"
                class="relative z-10 flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-2xl"
            >
                <div
                    class="flex shrink-0 items-center justify-between border-b border-gray-100 bg-gray-50/80 px-6 py-4 backdrop-blur"
                >
                    <h3 class="text-lg font-extrabold text-gray-900">
                        {{ isEditing ? 'Edit Campaign' : 'New Campaign' }}
                    </h3>
                    <button
                        type="button"
                        @click="showModal = false"
                        class="rounded-full p-1 text-gray-400 transition-colors hover:bg-gray-200 hover:text-gray-700"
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
                                d="M6 18L18 6M6 6l12 12"
                            ></path>
                        </svg>
                    </button>
                </div>

                <div
                    class="custom-scrollbar space-y-6 overflow-y-auto bg-white p-6"
                >
                    <!-- Image Upload -->
                    <div
                        class="group relative flex aspect-[21/9] cursor-pointer flex-col items-center justify-center overflow-hidden rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 transition-all hover:border-brand-600 hover:bg-brand-50/10"
                    >
                        <img
                            v-if="previewUrl"
                            :src="previewUrl"
                            class="absolute inset-0 h-full w-full object-cover"
                        />
                        <div v-else class="p-4 text-center">
                            <svg
                                class="mx-auto mb-2 h-10 w-10 text-gray-300 transition-colors group-hover:text-brand-600"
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
                            <span
                                class="text-xs font-bold text-gray-500 uppercase group-hover:text-brand-700"
                                >Click to Upload Cover
                                <span class="text-red-500">*</span></span
                            >
                        </div>
                        <input
                            type="file"
                            class="absolute inset-0 cursor-pointer opacity-0"
                            @change="handleImage"
                            accept="image/*"
                        />
                    </div>
                    <p
                        v-if="form.errors.image || clientErrors.image"
                        class="mt-1 text-xs font-bold text-red-600"
                    >
                        {{ form.errors.image || clientErrors.image }}
                    </p>

                    <!-- Basic Info -->
                    <div class="grid grid-cols-2 gap-5">
                        <div>
                            <label
                                class="mb-1.5 block text-xs font-extrabold tracking-wide text-gray-800 uppercase"
                                >Title
                                <span class="text-red-500">*</span></label
                            >
                            <input
                                v-model="form.title"
                                class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-900 transition-all placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600"
                                placeholder="e.g. 12.12 Sale"
                            />
                            <p
                                v-if="form.errors.title || clientErrors.title"
                                class="mt-1 text-xs font-bold text-red-600"
                            >
                                {{ form.errors.title || clientErrors.title }}
                            </p>
                        </div>
                        <div>
                            <label
                                class="mb-1.5 block text-xs font-extrabold tracking-wide text-gray-800 uppercase"
                                >Subtitle
                                <span class="text-red-500">*</span></label
                            >
                            <input
                                v-model="form.subtitle"
                                class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-900 transition-all placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600"
                                placeholder="e.g. Up to 50% Off"
                            />
                            <p
                                v-if="clientErrors.subtitle"
                                class="mt-1 text-xs font-bold text-red-600"
                            >
                                {{ clientErrors.subtitle }}
                            </p>
                        </div>
                    </div>

                    <!-- Date -->
                    <div
                        class="grid grid-cols-2 gap-4 rounded-xl border border-brand-100 bg-brand-50 p-4"
                    >
                        <div>
                            <label
                                class="mb-1.5 block text-xs font-extrabold text-brand-700"
                                >Start Date (Live)
                                <span class="text-red-500">*</span></label
                            >
                            <input
                                type="datetime-local"
                                v-model="form.start_date"
                                class="w-full rounded-lg border border-brand-100 bg-white px-3 py-2 text-xs font-bold text-gray-900 transition-all focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20"
                            />
                            <p
                                v-if="
                                    form.errors.start_date ||
                                    clientErrors.start_date
                                "
                                class="mt-1 text-xs font-bold text-red-600"
                            >
                                {{
                                    form.errors.start_date ||
                                    clientErrors.start_date
                                }}
                            </p>
                        </div>
                        <div>
                            <label
                                class="mb-1.5 block text-xs font-extrabold text-brand-700"
                                >End Date (Expire)
                                <span class="text-red-500">*</span></label
                            >
                            <input
                                type="datetime-local"
                                v-model="form.end_date"
                                class="w-full rounded-lg border border-brand-100 bg-white px-3 py-2 text-xs font-bold text-gray-900 transition-all focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20"
                            />
                            <p
                                v-if="
                                    form.errors.end_date ||
                                    clientErrors.end_date
                                "
                                class="mt-1 text-xs font-bold text-red-600"
                            >
                                {{
                                    form.errors.end_date ||
                                    clientErrors.end_date
                                }}
                            </p>
                        </div>
                    </div>

                    <!-- VARIANT SELECTOR -->
                    <div
                        class="flex h-80 flex-col overflow-hidden rounded-xl border border-gray-200 shadow-sm"
                    >
                        <div
                            class="flex shrink-0 items-center justify-between border-b border-gray-200 bg-gray-50 px-4 py-3"
                        >
                            <label
                                class="text-xs font-extrabold text-gray-700 uppercase"
                                >Select Variants & Discount</label
                            >
                            <input
                                v-model="search"
                                placeholder="Search variant..."
                                class="w-40 rounded-lg border border-gray-300 py-1.5 pl-3 text-xs font-medium text-gray-900 focus:ring-brand-600"
                            />
                        </div>

                        <div
                            class="custom-scrollbar flex-1 overflow-y-auto bg-white p-2"
                        >
                            <div class="grid grid-cols-1 gap-1">
                                <div
                                    v-for="v in filteredVariants"
                                    :key="v.id"
                                    class="flex items-center gap-3 rounded-lg border p-2 transition-all"
                                    :class="
                                        isSelected(v.id)
                                            ? 'border-brand-100 bg-brand-50'
                                            : 'border-transparent bg-white hover:bg-gray-50'
                                    "
                                >
                                    <!-- Checkbox -->
                                    <input
                                        type="checkbox"
                                        :checked="isSelected(v.id)"
                                        @change="toggleVariant(v.id)"
                                        class="h-4 w-4 cursor-pointer rounded border-gray-300 text-brand-700 focus:ring-brand-600"
                                    />

                                    <!-- Thumb -->
                                    <div
                                        class="h-8 w-8 shrink-0 overflow-hidden rounded border border-gray-200 bg-gray-100"
                                    >
                                        <img
                                            :src="v.thumbnail ?? undefined"
                                            class="h-full w-full object-cover"
                                        />
                                    </div>

                                    <!-- Name -->
                                    <div class="min-w-0 flex-1">
                                        <p
                                            class="truncate text-xs font-bold text-gray-800"
                                        >
                                            {{ v.full_name }}
                                        </p>
                                        <p
                                            class="text-[10px] font-medium text-gray-500"
                                        >
                                            {{ formatIDR(v.price) }}
                                        </p>
                                    </div>

                                    <!-- DISCOUNT INPUT -->
                                    <div
                                        v-if="
                                            isSelected(v.id) &&
                                            getVariantForm(v.id)
                                        "
                                        class="flex animate-in items-center gap-1 fade-in slide-in-from-right-2"
                                    >
                                        <select
                                            v-model="
                                                getVariantForm(v.id)
                                                    .discount_type
                                            "
                                            class="h-7 cursor-pointer rounded-md border-gray-300 bg-white py-1 pr-5 pl-1 text-[10px] font-bold text-gray-800 focus:ring-brand-600"
                                        >
                                            <option value="percent">%</option>
                                            <option value="fixed">Rp</option>
                                        </select>
                                        <input
                                            type="number"
                                            v-model="
                                                getVariantForm(v.id)
                                                    .discount_value
                                            "
                                            class="h-7 w-16 rounded-md border-gray-300 px-2 py-1 text-center text-[10px] font-bold text-brand-700 focus:ring-brand-600"
                                            placeholder="0"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div
                            class="border-t border-gray-200 bg-gray-50 px-4 py-2 text-right text-[10px] font-bold text-gray-600"
                        >
                            {{ form.variants.length }} variants selected.
                        </div>
                        <p
                            v-if="clientErrors.products"
                            class="border-t border-red-100 bg-red-50 py-1 text-center text-xs font-bold text-red-600"
                        >
                            {{ clientErrors.products }}
                        </p>
                    </div>
                </div>

                <div
                    class="flex shrink-0 justify-end gap-3 border-t border-gray-100 bg-gray-50 px-6 py-4"
                >
                    <button
                        type="button"
                        @click="showModal = false"
                        class="rounded-xl border border-gray-300 px-5 py-2.5 text-sm font-bold text-gray-700 transition-all hover:bg-gray-100"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="flex items-center gap-2 rounded-xl bg-brand-600 px-6 py-2.5 text-sm font-bold text-white shadow-md transition-all hover:bg-brand-700 hover:shadow-lg"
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
                        {{ form.processing ? 'Saving...' : 'Save Campaign' }}
                    </button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
