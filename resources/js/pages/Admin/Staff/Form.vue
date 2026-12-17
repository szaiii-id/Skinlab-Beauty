<script setup lang="ts">
import StaffIdCard from '@/components/StaffIdCard.vue'; // <--- Import
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { StaffRow } from '@/lib/admin-types';
import { Link, useForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { ref } from 'vue';

const props = defineProps<{
    staff?: StaffRow | null;
}>();

const isEdit = !!props.staff;
const showIdCardModal = ref(false); // <--- Modal State

const form = useForm<{
    name: string;
    email: string;
    role: string;
    password: string;
}>({
    name: props.staff?.name || '',
    email: props.staff?.email || '',
    role: props.staff?.role || 'warehouse',
    password: '',
});

const submit = () => {
    const options = {
        onSuccess: () => {
            Swal.fire({
                title: 'Berhasil',
                text: isEdit
                    ? 'Profil staf diperbarui.'
                    : 'Staf baru berhasil didaftarkan.',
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
                title: 'Gagal menyimpan',
                text: 'Periksa kembali isian formulirnya.',
                icon: 'error',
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
    };

    if (isEdit) {
        form.put(route('admin.staff.update', props.staff?.id ?? ''), options);
    } else {
        form.post(route('admin.staff.store'), options);
    }
};
</script>

<template>
    <AdminLayout :title="isEdit ? 'Ubah Staf' : 'Tambah Staf Baru'">
        <div class="mx-auto max-w-3xl font-sans">
            <div class="mb-8 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Link
                        :href="route('admin.staff.index')"
                        class="rounded-full border border-gray-100 bg-white p-3 text-gray-400 transition-all hover:text-gray-600 hover:shadow-md"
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
                                d="M10 19l-7-7m0 0l7-7m-7 7h18"
                            />
                        </svg>
                    </Link>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">
                            {{
                                isEdit
                                    ? 'Ubah Profil Staf'
                                    : 'Daftarkan Staf Baru'
                            }}
                        </h1>
                        <p class="text-sm text-gray-500">
                            Isi detail berikut untuk menetapkan akses.
                        </p>
                    </div>
                </div>

                <button
                    v-if="isEdit"
                    @click="showIdCardModal = true"
                    class="flex items-center gap-2 rounded-xl bg-brand-50 px-4 py-2 text-sm font-bold text-brand-600 transition-colors hover:bg-brand-100"
                >
                    <svg
                        class="h-4 w-4"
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
                    Lihat Kartu ID
                </button>
            </div>

            <div
                class="rounded-2xl border border-gray-50 bg-white p-8 shadow-sm"
            >
                <form @submit.prevent="submit" class="space-y-8">
                    <div class="space-y-5">
                        <h3
                            class="text-sm font-bold tracking-wider text-gray-400 uppercase"
                        >
                            Personal Information
                        </h3>
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div class="space-y-2">
                                <label
                                    class="text-sm font-semibold text-gray-700"
                                    >Nama Lengkap</label
                                >
                                <input
                                    v-model="form.name"
                                    type="text"
                                    class="w-full rounded-2xl border-none bg-gray-50 px-5 py-3.5 font-medium text-gray-800 placeholder-gray-400 transition-all focus:bg-white focus:ring-2 focus:ring-brand-100"
                                    placeholder="e.g. Sarah Jenkins"
                                    required
                                />
                                <p
                                    v-if="form.errors.name"
                                    class="text-xs font-medium text-brand-600"
                                >
                                    {{ form.errors.name }}
                                </p>
                            </div>
                            <div class="space-y-2">
                                <label
                                    class="text-sm font-semibold text-gray-700"
                                    >Alamat Email</label
                                >
                                <input
                                    v-model="form.email"
                                    type="email"
                                    class="w-full rounded-2xl border-none bg-gray-50 px-5 py-3.5 font-medium text-gray-800 placeholder-gray-400 transition-all focus:bg-white focus:ring-2 focus:ring-brand-100"
                                    placeholder="staff@skinlab.com"
                                    required
                                />
                                <p
                                    v-if="form.errors.email"
                                    class="text-xs font-medium text-brand-600"
                                >
                                    {{ form.errors.email }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <hr class="border-gray-100" />

                    <div class="space-y-5">
                        <h3
                            class="text-sm font-bold tracking-wider text-gray-400 uppercase"
                        >
                            Access Level
                        </h3>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <label class="group cursor-pointer">
                                <input
                                    type="radio"
                                    v-model="form.role"
                                    value="warehouse"
                                    class="peer sr-only"
                                />
                                <div
                                    class="relative h-full rounded-2xl border-2 border-gray-100 bg-white p-5 transition-all peer-checked:border-amber-400 peer-checked:bg-amber-50/50 hover:border-amber-200"
                                >
                                    <div class="mb-2 font-bold text-amber-500">
                                        Warehouse
                                    </div>
                                    <p class="text-xs text-gray-400">
                                        Kelola produk & stok.
                                    </p>
                                </div>
                            </label>
                            <label class="group cursor-pointer">
                                <input
                                    type="radio"
                                    v-model="form.role"
                                    value="marketing"
                                    class="peer sr-only"
                                />
                                <div
                                    class="relative h-full rounded-2xl border-2 border-gray-100 bg-white p-5 transition-all peer-checked:border-brand-400 peer-checked:bg-brand-50/50 hover:border-brand-200"
                                >
                                    <div class="mb-2 font-bold text-brand-500">
                                        Marketing
                                    </div>
                                    <p class="text-xs text-gray-400">
                                        Kelola pesanan & chat.
                                    </p>
                                </div>
                            </label>
                            <label class="group cursor-pointer">
                                <input
                                    type="radio"
                                    v-model="form.role"
                                    value="super_admin"
                                    class="peer sr-only"
                                />
                                <div
                                    class="relative h-full rounded-2xl border-2 border-gray-100 bg-white p-5 transition-all peer-checked:border-brand-600 peer-checked:bg-brand-50/50 hover:border-brand-100"
                                >
                                    <div class="mb-2 font-bold text-brand-600">
                                        Super Admin
                                    </div>
                                    <p class="text-xs text-gray-400">
                                        Full Access.
                                    </p>
                                </div>
                            </label>
                        </div>
                        <p
                            v-if="form.errors.role"
                            class="text-xs font-medium text-brand-600"
                        >
                            {{ form.errors.role }}
                        </p>
                    </div>

                    <hr class="border-gray-100" />

                    <div class="space-y-5">
                        <h3
                            class="text-sm font-bold tracking-wider text-gray-400 uppercase"
                        >
                            Security
                        </h3>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-700">
                                {{
                                    isEdit
                                        ? 'New Password (Optional)'
                                        : 'Set Password'
                                }}
                            </label>
                            <input
                                v-model="form.password"
                                type="password"
                                class="w-full rounded-2xl border-none bg-gray-50 px-5 py-3.5 font-medium text-gray-800 placeholder-gray-400 transition-all focus:bg-white focus:ring-2 focus:ring-brand-100"
                                :placeholder="
                                    isEdit
                                        ? 'Leave empty to keep current password'
                                        : 'Min. 6 characters'
                                "
                            />
                            <p
                                v-if="form.errors.password"
                                class="text-xs font-medium text-brand-600"
                            >
                                {{ form.errors.password }}
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4 pt-6">
                        <Link
                            :href="route('admin.staff.index')"
                            class="rounded-2xl border border-gray-200 px-8 py-4 font-bold text-gray-600 transition-colors hover:bg-gray-50"
                            >Batal</Link
                        >
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="flex-1 rounded-2xl bg-brand-600 px-8 py-4 font-bold text-white shadow-xl shadow-brand-100 transition-all hover:-translate-y-1 hover:bg-brand-700"
                        >
                            {{
                                isEdit ? 'Save Changes' : 'Create Staff Account'
                            }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <StaffIdCard
            v-if="isEdit"
            :show="showIdCardModal"
            :staff="props.staff"
            @close="showIdCardModal = false"
        />
    </AdminLayout>
</template>
