<script setup lang="ts">
import PaginationLinks from '@/components/Admin/PaginationLinks.vue';
import AdminLayout from '@/layouts/AdminLayout.vue'; // Sesuaikan path layout Anda
import type { AdminCategoryRow } from '@/lib/admin-types';
import type { Paginator } from '@/lib/catalog-types';
import { Head, router, useForm } from '@inertiajs/vue3';
import debounce from 'lodash/debounce';
import Swal from 'sweetalert2';
import { ref, watch } from 'vue';

// --- PROPS & STATE ---
const props = defineProps<{
    categories: Paginator<AdminCategoryRow>;
    filters: { search?: string | null };
}>();

const search = ref(props.filters.search || '');
const showModal = ref(false);
const isEditing = ref(false);

const form = useForm<{
    id: number | null;
    name: string;
}>({
    id: null,
    name: '',
});

// --- SEARCH LOGIC ---
watch(
    search,
    debounce((value) => {
        router.get(
            route('admin.categories.index'),
            { search: value },
            {
                preserveState: true,
                replace: true,
            },
        );
    }, 300),
);

// --- MODAL LOGIC ---
const openCreateModal = () => {
    isEditing.value = false;
    form.reset();
    form.clearErrors();
    showModal.value = true;
};

const openEditModal = (category: AdminCategoryRow) => {
    isEditing.value = true;
    form.reset();
    form.clearErrors();
    form.id = category.id;
    form.name = category.name;
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    form.reset();
};

const submit = () => {
    if (isEditing.value) {
        form.put(route('admin.categories.update', form.id ?? ''), {
            onSuccess: () => {
                closeModal();
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: 'Category has been updated successfully.',
                    timer: 1500,
                    showConfirmButton: false,
                    confirmButtonColor: '#4c7a5b', // Pink-600
                });
            },
        });
    } else {
        form.post(route('admin.categories.store'), {
            onSuccess: () => {
                closeModal();
                Swal.fire({
                    icon: 'success',
                    title: 'Created!',
                    text: 'New category added successfully.',
                    timer: 1500,
                    showConfirmButton: false,
                    confirmButtonColor: '#4c7a5b',
                });
            },
        });
    }
};

// --- DELETE LOGIC (SWEETALERT2) ---
const deleteCategory = (id: number) => {
    Swal.fire({
        title: 'Delete Category?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#4c7a5b', // Pink-600
        cancelButtonColor: '#9ca3af', // Gray-400
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
        reverseButtons: true, // Tombol cancel di kiri
        background: '#ffffff',
        customClass: {
            popup: 'rounded-2xl font-sans', // Style rounded modern
            confirmButton:
                'px-5 py-2.5 rounded-xl font-bold shadow-lg shadow-brand-100',
            cancelButton: 'px-5 py-2.5 rounded-xl font-bold hover:bg-gray-100',
        },
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(route('admin.categories.destroy', id), {
                onSuccess: () => {
                    Swal.fire({
                        title: 'Deleted!',
                        text: 'Category has been removed.',
                        icon: 'success',
                        confirmButtonColor: '#4c7a5b',
                        customClass: { popup: 'rounded-2xl font-sans' },
                    });
                },
            });
        }
    });
};
</script>

<template>
    <Head title="Categories" />

    <AdminLayout>
        <!-- HEADER -->
        <div
            class="mb-8 flex flex-col items-end justify-between gap-4 md:flex-row md:items-center"
        >
            <div>
                <!-- Text Gray-900 agar hitam pekat tajam -->
                <h1
                    class="text-3xl font-extrabold tracking-tight text-gray-900"
                >
                    Categories
                </h1>
                <p class="mt-1 text-sm font-medium text-gray-600">
                    Manage product categories for catalog organization.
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
                New Category
            </button>
        </div>

        <!-- CONTENT CARD -->
        <div
            class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm"
        >
            <!-- Toolbar -->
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
                    <!-- Input Text diubah ke Gray-900 -->
                    <input
                        v-model="search"
                        type="text"
                        class="w-full rounded-xl border border-gray-200 bg-white py-2.5 pr-4 pl-10 text-sm font-medium text-gray-900 shadow-sm transition-all placeholder:text-gray-400 focus:border-transparent focus:ring-2 focus:ring-brand-600 focus:outline-none"
                        placeholder="Search categories..."
                    />
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <!-- Header Table lebih kontras -->
                        <tr
                            class="bg-brand-50/30 text-xs font-extrabold tracking-wider text-gray-700 uppercase"
                        >
                            <th class="rounded-tl-2xl px-6 py-4">
                                Category Name
                            </th>
                            <th class="px-6 py-4">Slug</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="rounded-tr-2xl px-6 py-4 text-right">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <tr
                            v-for="category in categories.data"
                            :key="category.id"
                            class="group transition-colors duration-150 hover:bg-brand-50/20"
                        >
                            <!-- Name: Hitam Pekat -->
                            <td class="px-6 py-4">
                                <span
                                    class="text-sm font-bold text-gray-900 transition-colors group-hover:text-brand-700"
                                >
                                    {{ category.name }}
                                </span>
                            </td>

                            <!-- Slug -->
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center rounded-md border border-gray-200 bg-gray-100 px-2.5 py-1 font-mono text-xs font-medium text-gray-600"
                                >
                                    /{{ category.slug }}
                                </span>
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="inline-flex items-center rounded-full border border-emerald-100 bg-emerald-50 px-2.5 py-1 text-[10px] font-bold tracking-wide text-emerald-600 uppercase"
                                >
                                    Active
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 text-right">
                                <div
                                    class="flex items-center justify-end gap-2"
                                >
                                    <button
                                        @click="openEditModal(category)"
                                        class="rounded-lg p-2 text-gray-400 transition-all hover:bg-brand-50 hover:text-brand-700"
                                        title="Edit"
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
                                        @click="deleteCategory(category.id)"
                                        class="rounded-lg p-2 text-gray-400 transition-all hover:bg-red-50 hover:text-red-600"
                                        title="Delete"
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

                        <!-- Empty State -->
                        <tr v-if="categories.data.length === 0">
                            <td
                                colspan="4"
                                class="px-6 py-12 text-center text-gray-400"
                            >
                                <div
                                    class="flex flex-col items-center justify-center"
                                >
                                    <div
                                        class="mb-3 rounded-full bg-gray-50 p-4"
                                    >
                                        <svg
                                            class="h-8 w-8 text-gray-300"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"
                                            ></path>
                                        </svg>
                                    </div>
                                    <p class="font-medium text-gray-500">
                                        No categories found.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div
                class="flex items-center justify-between border-t border-gray-100 bg-gray-50/30 px-6 py-4"
                v-if="categories.data.length > 0"
            >
                <span class="text-xs font-medium text-gray-500">
                    Showing data {{ categories.from }} to {{ categories.to }}
                </span>
                <div class="flex gap-1">
                    <PaginationLinks
                        :links="categories.links"
                        item-class="inline-flex min-h-11 items-center rounded-lg px-3 py-1.5 text-xs font-medium transition-all"
                        active-class="bg-brand-600 text-white shadow-md shadow-brand-100"
                        inactive-class="text-gray-500 hover:bg-white hover:text-brand-700 hover:shadow-sm"
                        disabled-class="cursor-not-allowed opacity-50"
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
                class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"
            ></div>

            <div
                class="relative z-10 w-full max-w-md transform overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-2xl transition-all"
            >
                <div
                    class="flex items-center justify-between border-b border-gray-100 bg-gray-50/50 px-6 py-4"
                >
                    <h3 class="text-lg font-bold text-gray-800">
                        {{
                            isEditing ? 'Edit Category' : 'Create New Category'
                        }}
                    </h3>
                    <button
                        @click="closeModal"
                        class="text-gray-400 transition-colors hover:text-red-500"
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

                <form @submit.prevent="submit" class="space-y-5 p-6">
                    <div class="space-y-1.5">
                        <label
                            class="text-xs font-extrabold tracking-wide text-gray-500 uppercase"
                            >Category Name</label
                        >
                        <!-- Input Text di Modal juga dibuat Hitam Pekat (text-gray-900) -->
                        <input
                            v-model="form.name"
                            type="text"
                            class="w-full rounded-xl border bg-white px-4 py-3 font-sans text-sm font-bold text-gray-900 transition-all placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-none"
                            :class="
                                form.errors.name
                                    ? 'border-red-500'
                                    : 'border-gray-200'
                            "
                            placeholder="e.g., Facial Wash"
                            autofocus
                        />
                        <p
                            v-if="form.errors.name"
                            class="mt-1 text-xs font-bold text-red-500"
                        >
                            {{ form.errors.name }}
                        </p>
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button
                            type="button"
                            @click="closeModal"
                            class="flex-1 rounded-xl border border-gray-200 px-4 py-3 text-sm font-bold text-gray-600 transition-colors hover:bg-gray-50"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="flex flex-1 items-center justify-center rounded-xl bg-brand-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-brand-100 transition-all hover:-translate-y-0.5 hover:shadow-brand-100"
                        >
                            <span v-if="form.processing">Saving...</span>
                            <span v-else>{{
                                isEditing ? 'Update Changes' : 'Create Category'
                            }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
