<script setup lang="ts">
import PaginationLinks from '@/components/Admin/PaginationLinks.vue';
import { useTaxonomyCrud } from '@/composables/useTaxonomyCrud';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { AdminBrandRow } from '@/lib/admin-types';
import type { Paginator } from '@/lib/catalog-types';
import { Head } from '@inertiajs/vue3';

const props = defineProps<{
    brands: Paginator<AdminBrandRow>;
    filters: { search?: string | null };
}>();

const {
    search,
    showModal,
    isEditing,
    form,
    openCreateModal,
    openEditModal,
    closeModal,
    submit,
    deleteItem: deleteBrand,
} = useTaxonomyCrud(
    {
        index: 'admin.brands.index',
        store: 'admin.brands.store',
        update: 'admin.brands.update',
        destroy: 'admin.brands.destroy',
    },
    {
        updated: 'Brand berhasil diperbarui.',
        created: 'Brand baru ditambahkan.',
        deleteTitle: 'Hapus Brand?',
        deleteText: 'Ini dapat memengaruhi produk yang terhubung ke brand ini!',
        deleted: 'Brand terhapus.',
    },
    props.filters.search,
);
</script>

<template>
    <Head title="Brand" />

    <AdminLayout>
        <!-- Header -->
        <div
            class="mb-8 flex flex-col items-end justify-between gap-4 md:flex-row md:items-center"
        >
            <div>
                <h1
                    class="text-3xl font-extrabold tracking-tight text-gray-900"
                >
                    Brand
                </h1>
                <p class="mt-1 text-sm font-medium text-gray-600">
                    Kelola merek skincare (Somethinc, Avoskin, dll.).
                </p>
            </div>

            <button
                @click="openCreateModal"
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
                Brand Baru
            </button>
        </div>

        <!-- Table Card -->
        <div
            class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm"
        >
            <!-- Search -->
            <div class="border-b border-gray-100 bg-gray-50/30 p-5">
                <div class="relative w-full max-w-md">
                    <span
                        class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"
                    >
                        <svg
                            class="h-5 w-5 text-gray-400"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                            ></path>
                        </svg>
                    </span>
                    <input
                        v-model="search"
                        type="text"
                        class="w-full rounded-xl border border-gray-200 bg-white py-2.5 pr-4 pl-10 text-sm font-medium text-gray-900 transition-all placeholder:text-gray-400 focus:ring-2 focus:ring-brand-600 focus:outline-none"
                        placeholder="Cari merek…"
                    />
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table
                    class="responsive-table w-full border-collapse text-left"
                >
                    <thead>
                        <tr
                            class="bg-brand-50/30 text-xs font-extrabold tracking-wider text-gray-700 uppercase"
                        >
                            <th class="rounded-tl-2xl px-6 py-4">Nama Brand</th>
                            <th class="px-6 py-4">Slug</th>
                            <th class="px-6 py-4 text-center">Produk</th>
                            <th class="rounded-tr-2xl px-6 py-4 text-right">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <tr
                            v-for="brand in brands.data"
                            :key="brand.id"
                            class="group transition-colors hover:bg-brand-50/20"
                        >
                            <td class="px-6 py-4" data-label="Nama Brand">
                                <span
                                    class="text-sm font-bold text-gray-900 transition-colors group-hover:text-brand-700"
                                >
                                    {{ brand.name }}
                                </span>
                            </td>
                            <td class="px-6 py-4" data-label="Slug">
                                <span
                                    class="inline-flex items-center rounded-md border border-gray-200 bg-gray-100 px-2.5 py-1 font-mono text-xs font-medium text-gray-600"
                                >
                                    /{{ brand.slug }}
                                </span>
                            </td>
                            <td
                                class="px-6 py-4 text-center"
                                data-label="Produk"
                            >
                                <span
                                    class="inline-flex items-center rounded-full border border-brand-100 bg-brand-50 px-2.5 py-1 text-xs font-bold text-brand-600"
                                >
                                    {{ brand.products_count || 0 }} Products
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div
                                    class="flex items-center justify-end gap-2"
                                >
                                    <button
                                        @click="openEditModal(brand)"
                                        class="rounded-lg p-2 text-gray-400 transition-all hover:bg-brand-50 hover:text-brand-700"
                                        :aria-label="'Edit brand ' + brand.name"
                                        :title="'Edit brand ' + brand.name"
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
                                    </button>
                                    <button
                                        @click="deleteBrand(brand.id)"
                                        class="rounded-lg p-2 text-gray-400 transition-all hover:bg-red-50 hover:text-red-600"
                                        :aria-label="
                                            'Hapus brand ' + brand.name
                                        "
                                        :title="'Hapus brand ' + brand.name"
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
                        <tr v-if="brands.data.length === 0">
                            <td
                                colspan="4"
                                class="px-6 py-12 text-center font-medium text-gray-400"
                            >
                                Brand tidak ditemukan.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div
                class="flex items-center justify-between border-t border-gray-100 bg-gray-50/30 px-6 py-4"
                v-if="brands.data.length > 0"
            >
                <span class="text-xs font-medium text-gray-500">
                    Showing {{ brands.from }} - {{ brands.to }}
                </span>
                <div class="flex gap-1">
                    <PaginationLinks
                        :links="brands.links"
                        item-class="inline-flex min-h-11 items-center rounded-lg px-3 py-1.5 text-xs font-medium transition-all"
                        active-class="bg-brand-600 text-white shadow-md"
                        inactive-class="text-gray-500 hover:bg-white hover:text-brand-700"
                        disabled-class="opacity-50"
                    />
                </div>
            </div>
        </div>

        <!-- MODAL -->
        <div
            v-if="showModal"
            class="fixed inset-0 z-50 flex items-center justify-center px-4"
        >
            <div
                @click="closeModal"
                class="absolute inset-0 bg-gray-900/60 transition-opacity"
            ></div>
            <div
                class="relative z-10 w-full max-w-md space-y-5 rounded-2xl bg-white p-6 shadow-2xl"
            >
                <h3 class="text-lg font-bold text-gray-900">
                    {{ isEditing ? 'Ubah Brand' : 'Buat Brand' }}
                </h3>
                <form @submit.prevent="submit" class="space-y-5">
                    <div>
                        <label
                            class="text-xs font-extrabold text-gray-500 uppercase"
                            >Nama Brand</label
                        >
                        <input
                            v-model="form.name"
                            type="text"
                            class="mt-1 w-full rounded-xl border bg-white px-4 py-3 text-sm font-bold text-gray-900 transition-all placeholder:text-gray-400 focus:ring-2 focus:ring-brand-600"
                            placeholder="e.g. Somethinc"
                            autofocus
                        />
                        <p
                            v-if="form.errors.name"
                            class="mt-1 text-xs font-bold text-red-500"
                        >
                            {{ form.errors.name }}
                        </p>
                    </div>
                    <div class="flex gap-3">
                        <button
                            type="button"
                            @click="closeModal"
                            class="flex-1 rounded-xl border border-gray-200 px-4 py-3 text-sm font-bold text-gray-600 hover:bg-gray-50"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="flex-1 rounded-xl bg-brand-600 px-4 py-3 text-sm font-bold text-white shadow-lg hover:shadow-brand-100"
                        >
                            {{
                                form.processing
                                    ? 'Menyimpan…'
                                    : isEditing
                                      ? 'Perbarui'
                                      : 'Buat'
                            }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
