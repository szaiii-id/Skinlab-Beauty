<script setup lang="ts">
import StaffIdCard from '@/components/StaffIdCard.vue'; // <--- Import ini
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { StaffRow } from '@/lib/admin-types';
import { Link, router, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { ref } from 'vue';

const props = defineProps<{
    staffs: StaffRow[];
    filters: { search?: string | null };
}>();

const search = ref(props.filters.search || '');
const showIdCardModal = ref(false);
const selectedStaff = ref<StaffRow | null>(null);

const handleSearch = () => {
    router.get(
        route('admin.staff.index'),
        { search: search.value },
        { preserveState: true, replace: true },
    );
};

// Open ID Card Modal
const openIdCard = (staff: StaffRow) => {
    selectedStaff.value = staff;
    showIdCardModal.value = true;
};

const deleteStaff = (id: number, name: string) => {
    if (id === usePage().props.auth.user.id) return;

    Swal.fire({
        title: 'Hapus staf?',
        text: `Yakin ingin menghapus "${name}"? Tindakan ini tidak dapat dibatalkan.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal',
        customClass: {
            popup: 'rounded-2xl',
            confirmButton:
                'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
            cancelButton:
                'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
        },
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(route('admin.staff.destroy', id));
        }
    });
};

const toggleStatus = (staff: StaffRow) => {
    if (staff.id === usePage().props.auth.user.id) return;

    router.patch(
        route('admin.staff.toggle', staff.id),
        {},
        {
            preserveScroll: true,
            onSuccess: () => {
                const msg = staff.is_active
                    ? 'Account Deactivated'
                    : 'Account Activated';
                Swal.fire({
                    toast: true,
                    position: 'top',
                    icon: 'success',
                    title: msg,
                    showConfirmButton: false,
                    timer: 1500,
                    customClass: { popup: 'rounded-xl' },
                });
            },
        },
    );
};
</script>

<template>
    <AdminLayout title="Staf & Peran">
        <div class="space-y-8 font-sans text-gray-600">
            <div
                class="flex flex-col items-center justify-between gap-6 md:flex-row"
            >
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-gray-800">
                        Staf & Peran
                    </h1>
                    <p class="mt-2 text-lg font-light text-gray-500">
                        Kelola akses dan izin tim.
                    </p>
                </div>

                <Link
                    :href="route('admin.staff.create')"
                    class="group relative rounded-full bg-brand-600 px-8 py-3 font-bold text-white shadow-lg shadow-brand-100 transition-all hover:-translate-y-1 hover:shadow-brand-100"
                >
                    <span class="flex items-center gap-2">
                        <svg
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 4v16m8-8H4"
                            />
                        </svg>
                        Tambah Staf Baru
                    </span>
                </Link>
            </div>

            <div class="relative max-w-md">
                <input
                    v-model="search"
                    @keyup.enter="handleSearch"
                    type="text"
                    placeholder="Cari berdasarkan nama atau email…"
                    class="w-full rounded-2xl border border-gray-100 bg-white py-3 pr-4 pl-12 font-medium text-gray-800 placeholder-gray-400 shadow-sm transition-all focus:border-brand-600 focus:ring-2 focus:ring-brand-100"
                />
                <span
                    class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400"
                >
                    <svg
                        class="h-5 w-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                        />
                    </svg>
                </span>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                <div
                    v-for="staff in staffs"
                    :key="staff.id"
                    class="group relative rounded-2xl border border-gray-50 bg-white p-6 shadow-sm transition-all duration-300 hover:shadow-lg hover:shadow-brand-100"
                    :class="{ 'opacity-75 grayscale': !staff.is_active }"
                >
                    <div class="absolute top-6 right-6 flex items-center gap-2">
                        <span
                            class="h-2.5 w-2.5 rounded-full ring-2 ring-white"
                            :class="
                                staff.is_active
                                    ? 'bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.8)]'
                                    : 'bg-gray-300'
                            "
                        ></span>
                    </div>

                    <div class="mb-5 flex items-center gap-4">
                        <div
                            class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 text-2xl font-bold text-gray-500 shadow-inner"
                        >
                            {{ staff.name.charAt(0).toUpperCase() }}
                        </div>
                        <div>
                            <h3
                                class="line-clamp-1 text-lg leading-tight font-bold text-gray-800"
                            >
                                {{ staff.name }}
                            </h3>
                            <p class="mt-1 line-clamp-1 text-sm text-gray-400">
                                {{ staff.email }}
                            </p>
                        </div>
                    </div>

                    <div class="mb-6">
                        <span
                            class="rounded-full border px-4 py-1.5 text-xs font-bold tracking-wide uppercase"
                            :class="{
                                'border-brand-100 bg-brand-50 text-brand-700':
                                    staff.role === 'super_admin',
                                'border-amber-100 bg-amber-50 text-amber-600':
                                    staff.role === 'warehouse',
                                'border-brand-100 bg-brand-50 text-brand-600':
                                    staff.role === 'marketing',
                            }"
                        >
                            {{ staff.role.replace('_', ' ') }}
                        </span>
                    </div>

                    <div
                        class="flex items-center justify-between border-t border-gray-50 pt-4"
                    >
                        <button
                            v-if="staff.id !== $page.props.auth.user.id"
                            @click="toggleStatus(staff)"
                            class="flex items-center gap-2 text-xs font-bold tracking-wide uppercase transition-colors"
                            :class="
                                staff.is_active
                                    ? 'text-gray-400 hover:text-amber-500'
                                    : 'text-brand-600 hover:text-brand-700'
                            "
                        >
                            <svg
                                v-if="staff.is_active"
                                class="h-4 w-4"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"
                                />
                            </svg>
                            <svg
                                v-else
                                class="h-4 w-4"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                                />
                            </svg>
                            {{ staff.is_active ? 'Suspend' : 'Activate' }}
                        </button>
                        <span
                            v-else
                            class="text-xs font-medium text-gray-300 italic"
                            >Kamu</span
                        >

                        <div class="flex gap-2">
                            <button
                                @click="openIdCard(staff)"
                                class="rounded-xl p-2 text-gray-400 transition hover:bg-brand-50 hover:text-brand-500"
                                title="Lihat ID Card"
                                :aria-label="'Lihat ID Card staf ' + staff.name"
                            >
                                <svg
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"
                                    />
                                </svg>
                            </button>

                            <Link
                                :href="route('admin.staff.edit', staff.id)"
                                class="rounded-xl p-2 text-gray-400 transition hover:bg-brand-50 hover:text-brand-600"
                                :aria-label="'Edit staf ' + staff.name"
                                :title="'Edit staf ' + staff.name"
                            >
                                <svg
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                                    />
                                </svg>
                            </Link>

                            <button
                                v-if="staff.id !== $page.props.auth.user.id"
                                @click="deleteStaff(staff.id, staff.name)"
                                class="rounded-xl p-2 text-gray-400 transition hover:bg-brand-50 hover:text-brand-600"
                                :aria-label="'Hapus staf ' + staff.name"
                                :title="'Hapus staf ' + staff.name"
                            >
                                <svg
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                                    />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="staffs.length === 0" class="py-16 text-center">
                <p class="text-gray-400">
                    Staf tidak ditemukan untuk pencarianmu.
                </p>
            </div>
        </div>

        <StaffIdCard
            :show="showIdCardModal"
            :staff="selectedStaff"
            @close="showIdCardModal = false"
        />
    </AdminLayout>
</template>
