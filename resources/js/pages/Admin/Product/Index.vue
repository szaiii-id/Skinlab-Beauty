<script setup lang="ts">
import PaginationLinks from '@/components/Admin/PaginationLinks.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { CatalogProduct, Paginator } from '@/lib/catalog-types';
import { Head, Link, router } from '@inertiajs/vue3';
import debounce from 'lodash/debounce';
import Swal from 'sweetalert2';
import { ref, watch } from 'vue';

const props = defineProps<{
    products: Paginator<CatalogProduct>;
    filters: { search?: string | null };
}>();

const search = ref(props.filters.search || '');

// Search Logic
watch(
    search,
    debounce((value) => {
        router.get(
            route('admin.products.index'),
            { search: value },
            {
                preserveState: true,
                replace: true,
            },
        );
    }, 300),
);

// Delete Logic
const deleteProduct = (id: number) => {
    Swal.fire({
        title: 'Hapus produk?',
        text: 'Seluruh varian produk ini ikut terhapus!',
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
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(route('admin.products.destroy', id), {
                onSuccess: () =>
                    Swal.fire({
                        icon: 'success',
                        title: 'Terhapus',
                        text: 'Produk berhasil dihapus.',
                        confirmButtonText: 'Mengerti',
                    }),
            });
        }
    });
};
</script>

<template>
    <Head title="Produk" />

    <AdminLayout>
        <div
            class="mb-8 flex flex-col items-end justify-between gap-4 md:flex-row md:items-center"
        >
            <div>
                <h1
                    class="text-3xl font-extrabold tracking-tight text-gray-900"
                >
                    Produk
                </h1>
                <p class="mt-1 text-sm font-medium text-gray-600">
                    Kelola katalog produk dan inventaris.
                </p>
            </div>

            <Link
                :href="route('admin.products.create')"
                class="flex items-center gap-2 rounded-xl bg-brand-600 px-5 py-2.5 font-bold text-white shadow-lg shadow-brand-100 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-brand-100"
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
                        d="M12 4v16m8-8H4"
                    ></path>
                </svg>
                Tambah Produk
            </Link>
        </div>

        <div
            class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm"
        >
            <div class="border-b border-gray-100 bg-gray-50/30 p-5">
                <input
                    v-model="search"
                    type="text"
                    class="w-full max-w-md rounded-xl border border-gray-200 bg-white py-2.5 pr-4 pl-4 text-sm font-medium text-gray-900 transition-all placeholder:text-gray-400 focus:ring-2 focus:ring-brand-600 focus:outline-none"
                    placeholder="Cari berdasarkan nama, SKU, atau merek…"
                />
            </div>

            <div class="overflow-x-auto">
                <table
                    class="responsive-table w-full border-collapse text-left"
                >
                    <thead>
                        <tr
                            class="bg-brand-50/30 text-xs font-extrabold tracking-wider text-gray-700 uppercase"
                        >
                            <th class="rounded-tl-2xl px-6 py-4">
                                Info Produk
                            </th>
                            <th class="px-6 py-4">Brand & Kategori</th>
                            <th class="px-6 py-4 text-center">Variants</th>
                            <th class="rounded-tr-2xl px-6 py-4 text-right">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <tr
                            v-for="product in products.data"
                            :key="product.id"
                            class="group transition-colors hover:bg-brand-50/20"
                        >
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="h-12 w-12 shrink-0 overflow-hidden rounded-lg border border-gray-200 bg-gray-100"
                                    >
                                        <img
                                            v-if="product.thumbnail"
                                            :src="product.thumbnail"
                                            class="h-full w-full object-cover"
                                            :alt="product.name"
                                            loading="lazy"
                                            decoding="async"
                                        />
                                        <div
                                            v-else
                                            class="flex h-full w-full items-center justify-center text-gray-300"
                                        >
                                            <svg
                                                class="h-6 w-6"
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
                                    </div>
                                    <div>
                                        <div
                                            class="text-sm font-bold text-gray-900"
                                        >
                                            {{ product.name }}
                                        </div>
                                        <div
                                            class="max-w-[200px] truncate text-xs text-gray-500"
                                        >
                                            {{ product.description }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4" data-label="Brand & Kategori">
                                <div class="flex flex-col gap-1">
                                    <span
                                        class="inline-flex w-fit items-center rounded border border-brand-100 bg-brand-50 px-2 py-0.5 text-xs font-bold text-brand-700"
                                    >
                                        {{
                                            product.brand
                                                ? product.brand.name
                                                : 'No Brand'
                                        }}
                                    </span>
                                    <span
                                        class="inline-flex w-fit items-center rounded border border-brand-100 bg-brand-50 px-2 py-0.5 text-xs font-bold text-brand-700"
                                    >
                                        {{
                                            product.category
                                                ? product.category.name
                                                : 'No Category'
                                        }}
                                    </span>
                                </div>
                            </td>

                            <td
                                class="px-6 py-4 text-center"
                                data-label="Variants"
                            >
                                <span class="text-sm font-bold text-gray-700">{{
                                    product.variants_count || 0
                                }}</span>
                                <span class="block text-xs text-gray-400"
                                    >Types</span
                                >
                            </td>

                            <td class="px-6 py-4 text-right">
                                <div
                                    class="flex items-center justify-end gap-2"
                                >
                                    <Link
                                        :href="
                                            route(
                                                'admin.products.edit',
                                                product.id,
                                            )
                                        "
                                        class="rounded-lg p-2 text-gray-400 transition-all hover:bg-brand-50 hover:text-brand-700"
                                        :aria-label="
                                            'Edit produk ' + product.name
                                        "
                                        :title="'Edit produk ' + product.name"
                                    >
                                        <svg
                                            class="h-4 w-4"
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
                                    </Link>
                                    <button
                                        @click="deleteProduct(product.id)"
                                        class="rounded-lg p-2 text-gray-400 transition-all hover:bg-red-50 hover:text-red-600"
                                        :aria-label="
                                            'Hapus produk ' + product.name
                                        "
                                        :title="'Hapus produk ' + product.name"
                                    >
                                        <svg
                                            class="h-4 w-4"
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
                            </td>
                        </tr>
                        <tr v-if="products.data.length === 0">
                            <td
                                colspan="4"
                                class="px-6 py-12 text-center font-medium text-gray-400"
                            >
                                Produk tidak ditemukan.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div
                class="flex items-center justify-between border-t border-gray-100 bg-gray-50/30 px-6 py-4"
                v-if="products.data.length > 0"
            >
                <span class="text-xs text-gray-500">
                    Showing {{ products.from }} - {{ products.to }}
                </span>
                <div class="flex gap-1">
                    <PaginationLinks
                        :links="products.links"
                        item-class="inline-flex min-h-11 items-center rounded-lg px-3 py-1.5 text-xs font-medium transition-all"
                        active-class="bg-brand-600 text-white shadow-md"
                        inactive-class="text-gray-500 hover:bg-white hover:text-brand-700"
                        disabled-class="opacity-50"
                    />
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
