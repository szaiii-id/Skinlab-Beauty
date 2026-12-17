<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { StockOpnameRow } from '@/lib/admin-types';
import { Link, router } from '@inertiajs/vue3';
import Swal from 'sweetalert2';

defineProps<{
    opnames: StockOpnameRow[];
}>();

// --- ACTION: START SESSION ---
const startNewSession = () => {
    Swal.fire({
        title: 'Opname baru',
        text: 'Sistem akan membekukan stok saat ini. Siap memulai sesi?',
        icon: 'question',
        showCancelButton: true,
        cancelButtonText: 'Batal',
        confirmButtonText: 'Mulai sesi',
        customClass: {
            popup: 'rounded-2xl',
            confirmButton:
                'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
            cancelButton:
                'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
        },
    }).then((result) => {
        if (result.isConfirmed) {
            router.post(route('admin.stock-opname.store'));
        }
    });
};

// --- ACTION: DELETE SESSION ---
const deleteOpname = (id: number) => {
    Swal.fire({
        title: 'Hapus sesi?',
        text: 'Yakin ingin menghapus draft ini? Tindakan tidak dapat dibatalkan.',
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
            router.delete(route('admin.stock-opname.destroy', id));
        }
    });
};

const formatDate = (dateString?: string | null) => {
    if (!dateString) return '-';
    return new Date(dateString).toLocaleDateString('en-US', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });
};
</script>

<template>
    <AdminLayout title="Stock Opname">
        <div class="space-y-8 font-sans text-gray-600">
            <div
                class="flex flex-col items-center justify-between gap-6 md:flex-row"
            >
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-gray-800">
                        Stock Opname
                    </h1>
                    <p class="mt-2 text-lg font-light text-gray-500">
                        Pantau dan validasi akurasi inventarismu.
                    </p>
                </div>

                <button
                    @click="startNewSession"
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
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"
                            />
                        </svg>
                        Sesi Baru
                    </span>
                </button>
            </div>

            <div class="grid gap-4">
                <div
                    v-for="opname in opnames"
                    :key="opname.id"
                    class="flex flex-col items-center justify-between gap-6 rounded-2xl border border-gray-50 bg-white p-6 shadow-sm transition-all duration-300 hover:shadow-md md:flex-row"
                >
                    <div class="flex w-full items-center gap-5 md:w-auto">
                        <div
                            class="flex h-16 w-16 flex-shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-600"
                        >
                            <svg
                                class="h-8 w-8"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.5"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
                                />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">
                                {{ opname.opname_number }}
                            </h3>
                            <div
                                class="mt-1 flex flex-wrap items-center gap-3 text-sm font-medium text-gray-500"
                            >
                                <span>{{
                                    formatDate(opname.opname_date)
                                }}</span>
                                <span
                                    class="hidden h-1 w-1 rounded-full bg-gray-300 sm:inline"
                                ></span>
                                <span
                                    class="rounded bg-gray-100 px-2 py-0.5 text-xs tracking-wider text-gray-600 uppercase"
                                >
                                    {{ opname.created_by || 'ADMIN' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex-shrink-0">
                        <span
                            class="rounded-full border px-5 py-2 text-xs font-bold tracking-wide uppercase"
                            :class="{
                                'border-amber-100 bg-amber-50 text-amber-600':
                                    opname.status === 'processing',
                                'border-emerald-100 bg-emerald-50 text-emerald-600':
                                    opname.status === 'completed',
                                'border-gray-100 bg-gray-50 text-gray-500':
                                    opname.status === 'draft',
                            }"
                        >
                            {{
                                opname.status === 'processing'
                                    ? 'Berlangsung'
                                    : opname.status === 'completed'
                                      ? 'Selesai'
                                      : 'Draft'
                            }}
                        </span>
                    </div>

                    <div class="flex w-full items-center gap-2 md:w-auto">
                        <button
                            v-if="opname.status !== 'completed'"
                            @click="deleteOpname(opname.id)"
                            class="flex h-10 w-10 items-center justify-center rounded-full border border-brand-100 text-brand-600 transition hover:bg-brand-50 hover:text-brand-700"
                            title="Hapus Sesi"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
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

                        <Link
                            :href="route('admin.stock-opname.edit', opname.id)"
                            class="block w-full rounded-full border px-8 py-3 text-center text-sm font-bold shadow-sm transition-all md:w-auto"
                            :class="
                                opname.status === 'completed'
                                    ? 'border-gray-200 bg-white text-gray-600 hover:bg-gray-50 hover:text-gray-800'
                                    : 'border-brand-100 bg-brand-50 text-brand-700 hover:bg-brand-100 hover:shadow-md'
                            "
                        >
                            {{
                                opname.status === 'completed'
                                    ? 'Lihat Laporan'
                                    : 'Lanjutkan Pengecekan'
                            }}
                        </Link>
                    </div>
                </div>

                <div
                    v-if="opnames.length === 0"
                    class="rounded-2xl border border-dashed border-gray-200 bg-white py-24 text-center"
                >
                    <div
                        class="mb-4 inline-flex h-16 w-16 items-center justify-center rounded-full bg-gray-50"
                    >
                        <svg
                            class="h-8 w-8 text-gray-300"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"
                            />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-700">
                        Belum Ada Riwayat Audit
                    </h3>
                    <p class="mt-1 text-gray-400">
                        Mulai sesi baru untuk memverifikasi stokmu.
                    </p>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
